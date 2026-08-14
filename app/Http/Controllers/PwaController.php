<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Delivery;
use App\Models\Client;
use App\Models\Payment;
use App\Models\ClientRequest;
use App\Models\NotificationModel;
use Illuminate\Support\Facades\Auth;

class PwaController extends Controller
{
    public function driverApp()
    {
        $user = Auth::user();
        // Find routes assigned to this driver
        $routeIds = \App\Models\Route::where('driver_id', $user->id)->pluck('id')->toArray();
        $subRouteIds = \App\Models\RouteSubcategory::where('driver_id', $user->id)->pluck('route_id')->toArray();
        $assignedRouteIds = array_unique(array_merge($routeIds, $subRouteIds));

        $deliveriesQuery = Delivery::with(['client', 'route', 'items']);

        if (!empty($assignedRouteIds)) {
            $deliveriesQuery->whereIn('route_id', $assignedRouteIds);
        }

        $deliveries = $deliveriesQuery->orderBy('id', 'asc')->get();

        $completedCount = $deliveries->where('status', 'delivered')->count();
        $pendingCount = $deliveries->where('status', 'pending')->count();
        $failedCount = $deliveries->where('status', 'not_delivered')->count();

        $notifications = NotificationModel::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        $unreadNotificationCount = $notifications->where('is_read', false)->count();

        return view('pwa.driver-app', compact(
            'deliveries', 
            'completedCount', 
            'pendingCount', 
            'failedCount',
            'user',
            'notifications',
            'unreadNotificationCount'
        ));
    }

    public function toggleDuty(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->duty_status === 'on_duty') {
            $user->duty_status = 'off_duty';
            $user->duty_started_at = null;
        } else {
            $user->duty_status = 'on_duty';
            $user->duty_started_at = now();
        }

        $user->save();

        NotificationModel::create([
            'user_id' => $user->id,
            'title' => 'Duty Status Changed',
            'message' => 'Your duty status has been updated to ' . strtoupper(str_replace('_', ' ', $user->duty_status)) . '.',
            'type' => 'duty_toggle',
            'is_read' => false,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'duty_status' => $user->duty_status,
                'duty_started_at' => $user->duty_started_at ? $user->duty_started_at->toIso8601String() : null,
                'active_duration' => $user->active_duty_duration,
            ]);
        }

        $statusName = $user->duty_status === 'on_duty' ? 'ON DUTY' : 'OFF DUTY';
        return back()->with('success', "Duty status changed to {$statusName}!");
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
