<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Delivery;
use App\Models\DeliveryItem;
use App\Models\Client;
use App\Models\Route;

class DeliveryController extends Controller
{
    public function index(Request $request)
    {
        $query = Delivery::with(['client', 'route', 'items']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('delivery_date', $request->date);
        }

        $deliveries = $query->latest()->get();
        $clients = Client::all();
        $routes = Route::all();

        return view('deliveries.index', compact('deliveries', 'clients', 'routes'));
    }

    public function create()
    {
        $clients = Client::all();
        $routes = Route::all();
        $nextDeliveryNo = 'DEL-' . rand(1004, 9999);
        return view('deliveries.create', compact('clients', 'routes', 'nextDeliveryNo'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'delivery_number' => 'required|string|unique:deliveries,delivery_number',
            'route_id' => 'nullable|exists:routes,id',
            'delivery_date' => 'required|date',
            'instructions' => 'nullable|string',
            'workflow_combination' => 'required|in:delivery_only,delivery_payment,delivery_payment_challan',
            'otp_required' => 'nullable|boolean',
            'items' => 'required|array|min:1',
            'items.*.product_name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $client = Client::findOrFail($request->client_id);
        $totalAmount = 0;
        foreach ($request->items as $item) {
            $totalAmount += ($item['quantity'] * $item['unit_price']);
        }

        $otpCode = $request->boolean('otp_required') ? str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT) : null;

        $delivery = Delivery::create([
            'delivery_number' => $request->delivery_number,
            'client_id' => $request->client_id,
            'route_id' => $request->route_id ?: $client->area_route_id,
            'delivery_date' => $request->delivery_date,
            'total_amount' => $totalAmount,
            'previous_due' => $client->outstanding_balance,
            'instructions' => $request->instructions,
            'status' => 'pending',
            'workflow_combination' => $request->workflow_combination,
            'otp_required' => $request->boolean('otp_required'),
            'otp_code' => $otpCode,
        ]);

        foreach ($request->items as $itemData) {
            DeliveryItem::create([
                'delivery_id' => $delivery->id,
                'product_name' => $itemData['product_name'],
                'quantity' => $itemData['quantity'],
                'unit_price' => $itemData['unit_price'],
                'total_price' => $itemData['quantity'] * $itemData['unit_price'],
            ]);
        }

        return redirect()->route('deliveries.index')->with('success', 'Delivery created successfully!');
    }

    public function updateStatus(Request $request, Delivery $delivery)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,delivered,partially_delivered,not_delivered,rescheduled',
            'remarks' => 'nullable|string',
            'otp_code' => 'nullable|string',
            'challan_number' => 'nullable|string',
            'photo' => 'nullable|image|max:5120',
            'signature_data' => 'nullable|string',
        ]);

        if ($delivery->otp_required && $request->filled('otp_code')) {
            if ($request->otp_code !== $delivery->otp_code) {
                return back()->withErrors(['otp_code' => 'Invalid OTP code.']);
            }
        }

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('deliveries', 'public');
            $delivery->photo_url = '/storage/' . $path;
        }

        if ($request->filled('signature_data')) {
            $delivery->signature_data = $request->signature_data;
        }

        $delivery->status = $request->status;
        $delivery->remarks = $request->remarks;
        if ($request->filled('challan_number')) {
            $delivery->challan_number = $request->challan_number;
        }
        $delivery->save();

        // Create in-app Notification record
        if (\Illuminate\Support\Facades\Auth::check()) {
            \App\Models\NotificationModel::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'title' => 'Status Updated',
                'message' => "Wholesale Order #{$delivery->delivery_number} status updated to " . strtoupper($request->status) . ".",
                'type' => 'status_update',
                'is_read' => false,
            ]);
        }

        return back()->with('success', "Delivery #{$delivery->delivery_number} status updated to " . strtoupper($request->status) . " successfully!");
    }

    public function destroy(Delivery $delivery)
    {
        $delivery->delete();
        return redirect()->route('deliveries.index')->with('success', 'Delivery deleted successfully.');
    }
}
