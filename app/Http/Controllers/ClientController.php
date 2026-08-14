<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Route;
use App\Models\RouteSubcategory;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::with(['route', 'subcategory']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('route_id')) {
            $query->where('area_route_id', $request->route_id);
        }

        $clients = $query->orderBy('sequence_order')->get();
        $routes = Route::with('subcategories')->get();

        return view('clients.index', compact('clients', 'routes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'delivery_address' => 'required|string',
            'billing_address' => 'nullable|string',
            'area_route_id' => 'nullable|exists:routes,id',
            'subcategory_id' => 'nullable|exists:route_subcategories,id',
            'sequence_order' => 'nullable|integer',
        ]);

        $client = Client::create($validated);

        // Auto-generate Client Portal user account
        $username = 'client_' . Str::slug($client->name) . '_' . rand(100, 999);
        User::create([
            'name' => $client->name . ' Portal',
            'username' => $username,
            'email' => $client->email,
            'mobile' => $client->mobile,
            'role' => 'client',
            'status' => 'active',
            'client_id' => $client->id,
            'password' => Hash::make('admin123'),
        ]);

        $client->update(['client_username' => $username]);

        return redirect()->route('clients.index')->with('success', 'Client created successfully! Default password: admin123');
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'delivery_address' => 'required|string',
            'billing_address' => 'nullable|string',
            'area_route_id' => 'nullable|exists:routes,id',
            'subcategory_id' => 'nullable|exists:route_subcategories,id',
            'sequence_order' => 'nullable|integer',
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        // Delete associated portal user as well
        User::where('client_id', $client->id)->delete();
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Client deleted successfully.');
    }
}
