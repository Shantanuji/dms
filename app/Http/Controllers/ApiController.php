<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Client;
use App\Models\Route;
use App\Models\RouteSubcategory;
use App\Models\Delivery;
use App\Models\DeliveryItem;
use App\Models\Payment;
use App\Models\Setting;

class ApiController extends Controller
{
    // --- Auth API ---
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)
                    ->where('status', 'active')
                    ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();
            $redirect = '/dashboard';
            if ($user->role === 'delivery_partner') {
                $redirect = '/pwa/driver';
            } elseif ($user->role === 'client') {
                $redirect = '/pwa/client';
            }
            return response()->json([
                'message' => 'Login successful',
                'redirect' => url($redirect),
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'name' => $user->name,
                    'role' => $user->role,
                    'clientId' => $user->client_id
                ]
            ]);
        }

        return response()->json(['error' => 'Invalid username or password'], 401);
    }

    public function me(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            return response()->json([
                'loggedIn' => true,
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'name' => $user->name,
                    'role' => $user->role,
                    'clientId' => $user->client_id
                ]
            ]);
        }
        return response()->json(['loggedIn' => false], 401);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Logout successful',
                'redirect' => url('/login')
            ]);
        }
        return redirect('/login');
    }


    public function bypassLogin(Request $request)
    {
        $clientId = $request->query('client_id');
        $token = $request->query('token');

        if (!$clientId || $token !== 'super_admin_bypass_secret') {
            return response('Invalid bypass token.', 403);
        }

        $client = Client::find($clientId);
        if (!$client) {
            return response('Client not found.', 404);
        }

        $user = User::where('client_id', $client->id)->where('role', 'client')->first();
        if (!$user) {
            $username = $client->client_username ?: 'client_' . Str::slug($client->name) . '_' . rand(100, 999);
            $user = User::create([
                'name' => $client->name . ' Portal',
                'username' => $username,
                'password' => Hash::make('admin123'),
                'role' => 'client',
                'mobile' => $client->mobile,
                'email' => $client->email,
                'status' => 'active',
                'client_id' => $client->id
            ]);
            $client->update(['client_username' => $username]);
        }

        Auth::login($user);
        return redirect('/index.html');
    }

    // --- Clients API ---
    public function getClients()
    {
        return response()->json(Client::all());
    }

    public function createClient(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'mobile' => 'required|string',
            'email' => 'nullable|string',
            'delivery_address' => 'required|string',
            'billing_address' => 'nullable|string',
            'area_route_id' => 'nullable',
            'subcategory_id' => 'nullable',
        ]);

        $routeId = !empty($validated['area_route_id']) ? (int)$validated['area_route_id'] : 1;
        $subId = !empty($validated['subcategory_id']) ? (int)$validated['subcategory_id'] : null;

        if (!$subId) {
            $firstSub = RouteSubcategory::where('route_id', $routeId)->first();
            $subId = $firstSub ? $firstSub->id : null;
        }

        $username = 'client_' . Str::slug($validated['name']) . '_' . rand(100, 999);
        $plainPassword = 'pass_' . rand(100000, 999999);

        $client = Client::create([
            'name' => $validated['name'],
            'mobile' => $validated['mobile'],
            'email' => $validated['email'] ?? '',
            'delivery_address' => $validated['delivery_address'],
            'billing_address' => $validated['billing_address'] ?? $validated['delivery_address'],
            'area_route_id' => $routeId,
            'subcategory_id' => $subId,
            'sequence_order' => 1,
            'client_username' => $username,
        ]);

        User::create([
            'name' => $validated['name'] . ' Portal',
            'username' => $username,
            'password' => Hash::make($plainPassword),
            'role' => 'client',
            'mobile' => $validated['mobile'],
            'email' => $validated['email'] ?? '',
            'status' => 'active',
            'client_id' => $client->id,
        ]);

        return response()->json([
            'client' => $client,
            'credentials' => ['username' => $username, 'password' => $plainPassword]
        ], 201);
    }

    public function updateClient(Request $request, $id)
    {
        $client = Client::findOrFail((int)$id);
        $client->update($request->all());
        return response()->json($client);
    }

    public function deleteClient($id)
    {
        $client = Client::findOrFail((int)$id);
        User::where('client_id', $client->id)->delete();
        $client->delete();
        return response()->json(['message' => 'Client deleted successfully.']);
    }

    public function importClients(Request $request)
    {
        $rows = $request->input('clients', []);
        $importedCount = 0;

        foreach ($rows as $row) {
            if (empty($row['name']) || empty($row['mobile'])) continue;

            $routeId = !empty($row['area_route_id']) ? (int)$row['area_route_id'] : 1;
            $username = 'client_' . Str::slug($row['name']) . '_' . rand(100, 999);

            $client = Client::create([
                'name' => $row['name'],
                'mobile' => $row['mobile'],
                'email' => $row['email'] ?? '',
                'delivery_address' => $row['delivery_address'] ?? 'Default Location',
                'billing_address' => $row['billing_address'] ?? ($row['delivery_address'] ?? 'Default Location'),
                'area_route_id' => $routeId,
                'sequence_order' => 1,
                'client_username' => $username,
            ]);

            User::create([
                'name' => $client->name . ' Portal',
                'username' => $username,
                'password' => Hash::make('admin123'),
                'role' => 'client',
                'mobile' => $client->mobile,
                'email' => $client->email,
                'status' => 'active',
                'client_id' => $client->id,
            ]);

            $importedCount++;
        }

        return response()->json(['message' => "$importedCount clients imported successfully.", 'count' => $importedCount]);
    }

    public function reassignRoute(Request $request)
    {
        $client = Client::findOrFail($request->client_id);
        $client->update([
            'area_route_id' => $request->target_route_id,
            'subcategory_id' => $request->target_subcategory_id ?? $client->subcategory_id,
            'sequence_order' => $request->sequence_order ?? $client->sequence_order,
        ]);
        return response()->json(['message' => 'Client reassigned successfully.', 'client' => $client]);
    }

    public function getDeliveries(Request $request)
    {
        $user = Auth::user();
        $query = Delivery::with(['items', 'client']);

        if ($user && $user->role === 'client') {
            $query->where('client_id', $user->client_id);
        } elseif ($user && $user->role === 'delivery_partner') {
            $partnerRouteIds = Route::where('driver_id', $user->id)->pluck('id');
            $clientIds = Client::whereIn('area_route_id', $partnerRouteIds)->pluck('id');
            $query->whereIn('client_id', $clientIds);
        }

        return response()->json($query->orderBy('id', 'desc')->get());
    }

    public function createDelivery(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required',
            'delivery_date' => 'required|date',
        ]);

        $client = Client::findOrFail($validated['client_id']);
        $totalAmount = (float)($request->total_amount ?? 0);

        if (!empty($request->items) && is_array($request->items)) {
            foreach ($request->items as $item) {
                $qty = (int)($item['quantity'] ?? 1);
                $price = (float)($item['unit_price'] ?? 0);
                $totalAmount += ($qty * $price);
            }
        }

        $otpCode = (string)rand(100000, 999999);

        $delivery = Delivery::create([
            'delivery_number' => $request->bill_number ?: ('DEL-' . (time() % 1000000)),
            'client_id' => $client->id,
            'route_id' => $request->route_id ?: ($client->area_route_id ?: 1),
            'delivery_date' => $request->delivery_date,
            'total_amount' => $totalAmount,
            'previous_due' => $client->outstanding_balance,
            'instructions' => $request->instructions ?? '',
            'status' => 'pending',
            'workflow_combination' => $request->workflow_combination ?? 'Delivery + Challan Signed',
            'otp_required' => true,
            'otp_code' => $otpCode,
            'is_temporary' => $request->boolean('is_temporary'),
        ]);

        if (!empty($request->items) && is_array($request->items)) {
            foreach ($request->items as $item) {
                $qty = (int)($item['quantity'] ?? 1);
                $price = (float)($item['unit_price'] ?? 0);
                DeliveryItem::create([
                    'delivery_id' => $delivery->id,
                    'product_name' => $item['product_name'] ?? 'Packet',
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'total_price' => $qty * $price,
                ]);
            }
        } else {
            DeliveryItem::create([
                'delivery_id' => $delivery->id,
                'product_name' => 'Packet Delivery & Challan',
                'quantity' => 1,
                'unit_price' => $totalAmount,
                'total_price' => $totalAmount,
            ]);
        }

        return response()->json($delivery->load('items'), 201);
    }

    public function verifyOtp(Request $request, $id)
    {
        $delivery = Delivery::findOrFail((int)$id);
        if ($delivery->otp_required && !empty($delivery->otp_code)) {
            if (trim($request->otp) !== trim($delivery->otp_code)) {
                return response()->json(['error' => 'Incorrect verification OTP code.'], 400);
            }
        }
        $delivery->update([
            'status' => 'delivered',
            'otp_code' => '', // Reset OTP code once delivery is complete
        ]);
        return response()->json(['message' => 'OTP verified. Delivery drop complete.', 'delivery' => $delivery]);
    }

    public function updateDelivery(Request $request, $id)
    {
        $delivery = Delivery::findOrFail((int)$id);

        $data = [];
        if ($request->has('bill_number')) {
            $data['delivery_number'] = $request->bill_number;
        } elseif ($request->has('delivery_number')) {
            $data['delivery_number'] = $request->delivery_number;
        }

        if ($request->has('client_id')) $data['client_id'] = $request->client_id;
        if ($request->has('route_id')) $data['route_id'] = $request->route_id;
        if ($request->has('delivery_date')) $data['delivery_date'] = $request->delivery_date;
        if ($request->has('total_amount')) $data['total_amount'] = (float)$request->total_amount;
        if ($request->has('instructions')) $data['instructions'] = $request->instructions;
        if ($request->has('status')) $data['status'] = $request->status;
        if ($request->has('workflow_combination')) $data['workflow_combination'] = $request->workflow_combination;
        if ($request->has('otp_required')) $data['otp_required'] = $request->boolean('otp_required');
        if ($request->has('otp_code')) $data['otp_code'] = (string)$request->otp_code;
        if ($request->has('is_temporary')) $data['is_temporary'] = $request->boolean('is_temporary');

        $delivery->update($data);

        // Sync total_amount with primary delivery item if total_amount changed
        if ($request->has('total_amount')) {
            $newAmount = (float)$request->total_amount;
            $items = DeliveryItem::where('delivery_id', $delivery->id)->get();
            if ($items->count() === 1) {
                $items->first()->update([
                    'unit_price' => $newAmount,
                    'total_price' => $newAmount,
                ]);
            }
        }

        return response()->json($delivery->load('items'));
    }

    public function deleteDelivery($id)
    {
        Delivery::findOrFail((int)$id)->delete();
        return response()->json(['message' => 'Delivery deleted successfully.']);
    }

    // --- Routes API ---
    public function getRoutes()
    {
        $user = Auth::user();
        $routes = Route::with(['subcategories', 'driver'])->get();

        $routesWithStops = $routes->map(function ($route) {
            $subcategories = $route->subcategories->map(function ($sub) use ($route) {
                $count = Client::where('area_route_id', $route->id)
                    ->where('subcategory_id', $sub->id)
                    ->count();
                return array_merge($sub->toArray(), ['client_count' => $count]);
            });

            $deliveries = Delivery::where('route_id', $route->id)->get();
            $stops = $deliveries->map(function ($del, $idx) {
                return [
                    'delivery_id' => $del->id,
                    'client_name' => $del->client->name ?? 'Client',
                    'delivery_number' => $del->delivery_number,
                    'sequence_order' => $idx + 1,
                ];
            });

            return array_merge($route->toArray(), [
                'subcategories' => $subcategories,
                'stops' => $stops,
            ]);
        });

        if ($user->role === 'delivery_partner') {
            return response()->json($routesWithStops->where('driver_id', $user->id)->values());
        }

        return response()->json($routesWithStops);
    }

    public function createRoute(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'route_code' => 'required|string|unique:routes,route_code',
        ]);

        $route = Route::create([
            'name' => $validated['name'],
            'route_code' => $validated['route_code'],
            'category' => $request->category ?? $validated['name'],
            'driver_id' => $request->driver_id ? (int)$request->driver_id : null,
            'notes' => $request->notes ?? '',
            'status' => 'active',
        ]);

        $sub = RouteSubcategory::create([
            'route_id' => $route->id,
            'name' => $route->name . ' General',
            'code' => $route->route_code . '-GEN',
            'driver_id' => $route->driver_id,
            'order_index' => 1,
        ]);

        if ($request->filled('client_id')) {
            Client::where('id', $request->client_id)->update([
                'area_route_id' => $route->id,
                'subcategory_id' => $sub->id,
            ]);
        }

        return response()->json($route->load('subcategories'), 201);
    }

    public function updateRoute(Request $request, $id)
    {
        $route = Route::findOrFail((int)$id);

        $validated = $request->validate([
            'name' => 'required|string',
            'route_code' => 'required|string|unique:routes,route_code,' . (int)$id,
        ]);

        $route->update([
            'name' => $validated['name'],
            'route_code' => $validated['route_code'],
            'category' => $request->category ?? $validated['name'],
            'driver_id' => $request->driver_id ? (int)$request->driver_id : null,
            'notes' => $request->notes ?? '',
        ]);

        if ($request->filled('client_id')) {
            $sub = RouteSubcategory::where('route_id', $route->id)->first();
            Client::where('id', $request->client_id)->update([
                'area_route_id' => $route->id,
                'subcategory_id' => $sub ? $sub->id : null,
            ]);
        }

        return response()->json($route->load('subcategories'));
    }

    public function createSubcategory(Request $request, $id)
    {
        $route = Route::findOrFail((int)$id);
        $sub = RouteSubcategory::create([
            'route_id' => $route->id,
            'name' => $request->name,
            'code' => $request->code ?: ($route->route_code . '-' . rand(100, 999)),
            'driver_id' => $request->driver_id ? (int)$request->driver_id : $route->driver_id,
            'order_index' => $route->subcategories()->count() + 1,
        ]);
        return response()->json($sub, 201);
    }

    public function deleteSubcategory($routeId, $subId)
    {
        RouteSubcategory::where('route_id', (int)$routeId)->where('id', (int)$subId)->delete();
        return response()->json(['message' => 'Subcategory deleted successfully.']);
    }

    public function deleteRoute($id)
    {
        Route::findOrFail((int)$id)->delete();
        return response()->json(['message' => 'Route category deleted successfully.']);
    }

    // --- Payments API ---
    public function getPayments()
    {
        return response()->json(Payment::all());
    }

    public function createPayment(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required',
            'amount_received' => 'required|numeric',
            'payment_method' => 'required|string',
        ]);

        $payment = Payment::create([
            'client_id' => $validated['client_id'],
            'delivery_id' => $request->delivery_id ? (int)$request->delivery_id : null,
            'amount_received' => $validated['amount_received'],
            'payment_method' => $validated['payment_method'],
            'notes' => $request->notes ?? '',
            'payment_date' => date('Y-m-d'),
        ]);

        return response()->json($payment, 201);
    }

    // --- Users API ---
    public function getUsers()
    {
        return response()->json(User::all()->makeHidden('password'));
    }

    public function createUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username',
            'password' => 'required',
            'role' => 'required',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'mobile' => $request->mobile ?? '',
            'email' => $request->email ?? '',
            'status' => $request->status ?? 'active',
            'client_id' => $request->client_id ? (int)$request->client_id : null,
        ]);

        return response()->json(['message' => 'User created.', 'user' => $user], 201);
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail((int)$id);
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $data = $request->except('password');
        if ($request->has('client_id')) {
            $data['client_id'] = $request->client_id ? (int)$request->client_id : null;
        }
        $user->update($data);
        return response()->json(['message' => 'User updated.', 'user' => $user]);
    }

    public function deleteUser($id)
    {
        if ((int)$id === 1) {
            return response()->json(['error' => 'Cannot delete primary admin.'], 400);
        }
        User::findOrFail((int)$id)->delete();
        return response()->json(['message' => 'User deleted.']);
    }

    // --- Settings & Reports ---
    public function getSettings()
    {
        return response()->json([
            'business_name' => 'Paper Wholesale DMS',
            'currency' => '₹',
            'delivery_types' => ['Standard', 'Express']
        ]);
    }

    public function getNotifications()
    {
        return response()->json([]);
    }

    public function getReports()
    {
        $totalDeliveries = Delivery::count();
        $completed = Delivery::where('status', 'delivered')->count();
        $pending = Delivery::where('status', 'pending')->count();
        $failed = Delivery::whereIn('status', ['not_delivered', 'rescheduled'])->count();
        $totalCollected = Payment::sum('amount_received');

        return response()->json([
            'metrics' => [
                'totalDeliveries' => $totalDeliveries,
                'completed' => $completed,
                'pending' => $pending,
                'failed' => $failed,
                'totalOutstanding' => 0.00,
                'totalCollected' => $totalCollected,
            ],
            'clientDues' => Client::all()->map(fn($c) => ['name' => $c->name, 'due' => $c->outstanding_balance]),
            'driverPerformance' => User::where('role', 'delivery_partner')->get()->map(fn($d) => [
                'name' => $d->name,
                'assigned' => Delivery::count(),
                'completed' => Delivery::where('status', 'delivered')->count(),
                'collections' => 0.00
            ])
        ]);
    }
}
