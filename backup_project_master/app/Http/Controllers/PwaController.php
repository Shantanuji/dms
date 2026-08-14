<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Delivery;
use App\Models\Client;
use App\Models\Payment;
use App\Models\ClientRequest;
use Illuminate\Support\Facades\Auth;

class PwaController extends Controller
{
    public function driverApp()
    {
        $user = Auth::user();
        $today = date('Y-m-d');
        
        $deliveries = Delivery::with(['client', 'route', 'items'])
            ->whereDate('delivery_date', $today)
            ->get();

        $completedCount = $deliveries->where('status', 'delivered')->count();
        $pendingCount = $deliveries->where('status', 'pending')->count();

        return view('pwa.driver-app', compact('deliveries', 'completedCount', 'pendingCount', 'user'));
    }

    public function clientApp()
    {
        $user = Auth::user();
        $client = $user->client ?: Client::first();

        $deliveries = Delivery::with('items')->where('client_id', $client->id)->latest()->get();
        $payments = Payment::where('client_id', $client->id)->latest()->get();
        $outstandingBalance = $client->outstanding_balance;

        return view('pwa.client-app', compact('client', 'deliveries', 'payments', 'outstandingBalance', 'user'));
    }

    public function submitClientUpdate(Request $request)
    {
        $user = Auth::user();
        $client = $user->client;

        if (!$client) {
            return back()->withErrors(['client' => 'Client profile not found.']);
        }

        $validated = $request->validate([
            'name' => 'nullable|string',
            'mobile' => 'nullable|string',
            'delivery_address' => 'nullable|string',
            'instructions' => 'nullable|string',
        ]);

        ClientRequest::create([
            'client_id' => $client->id,
            'type' => 'profile_update',
            'details' => $validated,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Update request submitted to Super Admin for approval.');
    }
}
