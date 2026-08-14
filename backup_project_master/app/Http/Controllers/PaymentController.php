<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Client;
use App\Models\Delivery;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['client', 'delivery']);

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $payments = $query->latest()->get();
        $clients = Client::all();
        $deliveries = Delivery::where('status', '!=', 'delivered')->get();

        return view('payments.index', compact('payments', 'clients', 'deliveries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'delivery_id' => 'nullable|exists:deliveries,id',
            'amount_received' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,upi,bank_transfer,card',
            'notes' => 'nullable|string',
            'payment_date' => 'required|date',
        ]);

        Payment::create($validated);

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully!');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Payment entry deleted.');
    }
}
