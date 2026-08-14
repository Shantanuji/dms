<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\User;
use App\Models\Delivery;
use App\Models\Payment;
use App\Models\Route;

class DashboardController extends Controller
{
    public function index()
    {
        $today = date('Y-m-d');
        
        $totalClients = Client::count();
        $totalDrivers = User::where('role', 'delivery_partner')->where('status', 'active')->count();
        $todaysDeliveries = Delivery::whereDate('delivery_date', $today)->count();
        $pendingDeliveries = Delivery::where('status', 'pending')->count();
        $completedDeliveries = Delivery::where('status', 'delivered')->count();
        
        $totalDeliveryAmount = Delivery::where('status', '!=', 'not_delivered')->sum('total_amount');
        $totalPaidAmount = Payment::sum('amount_received');
        $pendingPayments = max(0, $totalDeliveryAmount - $totalPaidAmount);

        $recentDeliveries = Delivery::with(['client', 'route'])->latest()->take(6)->get();
        $routes = Route::withCount('clients')->get();

        return view('dashboard.index', compact(
            'totalClients',
            'totalDrivers',
            'todaysDeliveries',
            'pendingDeliveries',
            'completedDeliveries',
            'pendingPayments',
            'recentDeliveries',
            'routes'
        ));
    }
}
