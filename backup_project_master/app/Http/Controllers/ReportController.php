<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Delivery;
use App\Models\Payment;
use App\Models\User;
use App\Models\Client;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', date('Y-m-01'));
        $endDate = $request->get('end_date', date('Y-m-t'));

        $deliveries = Delivery::with(['client', 'route'])
            ->whereBetween('delivery_date', [$startDate, $endDate])
            ->get();

        $payments = Payment::with('client')
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->get();

        $drivers = User::where('role', 'delivery_partner')->withCount(['client as delivered_count' => function($q) {
            $q->whereHas('deliveries', function($d) {
                $d->where('status', 'delivered');
            });
        }])->get();

        $totalRevenue = $payments->sum('amount_received');
        $deliveredCount = $deliveries->where('status', 'delivered')->count();
        $pendingCount = $deliveries->where('status', 'pending')->count();
        $failedCount = $deliveries->whereIn('status', ['not_delivered', 'rescheduled'])->count();

        return view('reports.index', compact(
            'deliveries',
            'payments',
            'drivers',
            'startDate',
            'endDate',
            'totalRevenue',
            'deliveredCount',
            'pendingCount',
            'failedCount'
        ));
    }
}
