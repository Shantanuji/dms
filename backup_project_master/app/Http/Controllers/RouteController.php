<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Route;
use App\Models\RouteSubcategory;
use App\Models\User;
use App\Models\Client;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::with(['subcategories.driver', 'driver', 'clients'])->get();
        $drivers = User::where('role', 'delivery_partner')->where('status', 'active')->get();
        $clients = Client::orderBy('sequence_order')->get();

        return view('routes.index', compact('routes', 'drivers', 'clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'route_code' => 'required|string|max:50',
            'category' => 'nullable|string|max:100',
            'driver_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        Route::create($validated);

        return redirect()->route('routes.index')->with('success', 'Route zone created successfully!');
    }

    public function storeSubcategory(Request $request, Route $route)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'driver_id' => 'nullable|exists:users,id',
            'order_index' => 'nullable|integer',
        ]);

        $route->subcategories()->create($validated);

        return redirect()->route('routes.index')->with('success', 'Subcategory route created!');
    }

    public function updateSequence(Request $request)
    {
        $validated = $request->validate([
            'sequences' => 'required|array',
            'sequences.*.client_id' => 'required|exists:clients,id',
            'sequences.*.sequence_order' => 'required|integer',
        ]);

        foreach ($request->sequences as $seq) {
            Client::where('id', $seq['client_id'])->update(['sequence_order' => $seq['sequence_order']]);
        }

        return response()->json(['message' => 'Sequences updated successfully.']);
    }

    public function destroy(Route $route)
    {
        $route->delete();
        return redirect()->route('routes.index')->with('success', 'Route zone deleted successfully.');
    }
}
