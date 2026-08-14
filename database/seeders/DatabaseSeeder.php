<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Route;
use App\Models\RouteSubcategory;
use App\Models\Client;
use App\Models\Delivery;
use App\Models\DeliveryItem;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\NotificationModel;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed System Users
        $admin = User::create([
            'id' => 1,
            'name' => 'Super Admin',
            'username' => 'admin',
            'email' => 'admin@dms.com',
            'mobile' => '9876543210',
            'role' => 'super_admin',
            'status' => 'active',
            'password' => Hash::make('admin123'),
        ]);

        $driver1 = User::create([
            'id' => 2,
            'name' => 'John Driver',
            'username' => 'driver1',
            'email' => 'driver1@dms.com',
            'mobile' => '9876543211',
            'role' => 'delivery_partner',
            'status' => 'active',
            'password' => Hash::make('admin123'),
        ]);

        $driver2 = User::create([
            'id' => 3,
            'name' => 'Jane Smith',
            'username' => 'driver2',
            'email' => 'jane@dms.com',
            'mobile' => '9876543212',
            'role' => 'delivery_partner',
            'status' => 'active',
            'password' => Hash::make('admin123'),
        ]);

        // 2. Seed Route Zones
        $route1 = Route::create([
            'id' => 1,
            'route_code' => 'R-KLN',
            'name' => 'Kalyan & Dombivli Zone',
            'category' => 'Kalyan',
            'driver_id' => $driver2->id,
            'status' => 'active',
            'notes' => 'Kalyan City, Station Road & Dombivli Book Markets',
        ]);
        RouteSubcategory::create(['id' => 101, 'route_id' => $route1->id, 'name' => 'Kalyan West Station', 'code' => 'KLN-W', 'driver_id' => $driver2->id, 'order_index' => 1]);
        RouteSubcategory::create(['id' => 102, 'route_id' => $route1->id, 'name' => 'Kalyan East Market', 'code' => 'KLN-E', 'driver_id' => $driver2->id, 'order_index' => 2]);
        RouteSubcategory::create(['id' => 103, 'route_id' => $route1->id, 'name' => 'Dombivli Station Belt', 'code' => 'DMB', 'driver_id' => $driver2->id, 'order_index' => 3]);

        $route2 = Route::create([
            'id' => 2,
            'route_code' => 'R-THN',
            'name' => 'Thane & Mulund Zone',
            'category' => 'Thane',
            'driver_id' => $driver1->id,
            'status' => 'active',
            'notes' => 'Thane West, Gokhale Road & Mulund Wholesale Outlets',
        ]);
        RouteSubcategory::create(['id' => 201, 'route_id' => $route2->id, 'name' => 'Thane West Station', 'code' => 'THN-W', 'driver_id' => $driver1->id, 'order_index' => 1]);
        RouteSubcategory::create(['id' => 202, 'route_id' => $route2->id, 'name' => 'Mulund Commercial Hub', 'code' => 'MLD', 'driver_id' => $driver1->id, 'order_index' => 2]);

        $route3 = Route::create([
            'id' => 3,
            'route_code' => 'R-MUM',
            'name' => 'Central Mumbai Zone',
            'category' => 'Mumbai',
            'driver_id' => $driver1->id,
            'status' => 'active',
            'notes' => 'Dadar Book Market, Charni Road & Grant Road Wholesale Hub',
        ]);

        $route4 = Route::create([
            'id' => 4,
            'route_code' => 'R-NAV',
            'name' => 'Navi Mumbai Zone',
            'category' => 'Navi Mumbai',
            'driver_id' => $driver2->id,
            'status' => 'active',
            'notes' => 'Vashi Sector 17 & Nerul Educational Outlets',
        ]);

        // 3. Seed 20 Wholesale Book Shop Clients & Portal Logins
        $clientData = [
            ['name' => 'Saraswati Book Depot', 'mobile' => '9820112233', 'email' => 'saraswati@books.com', 'address' => 'Shop 12, Station Road, Kalyan West', 'route_id' => 1, 'due' => 4500],
            ['name' => 'Vidyarthi Pustak Bhandar', 'mobile' => '9820223344', 'email' => 'vidyarthi@books.com', 'address' => 'Opp Railway Station, Kalyan East', 'route_id' => 1, 'due' => 1200],
            ['name' => 'Gurukul School Stationers', 'mobile' => '9820334455', 'email' => 'gurukul@books.com', 'address' => 'Phadke Road, Dombivli East', 'route_id' => 1, 'due' => 0],
            ['name' => 'Navneet Book Centre', 'mobile' => '9820445566', 'email' => 'navneet@books.com', 'address' => 'Gokhale Road, Thane West', 'route_id' => 2, 'due' => 3200],
            ['name' => 'Ideal Book Company', 'mobile' => '9820556677', 'email' => 'ideal@books.com', 'address' => 'Ranade Road, Dadar West, Mumbai', 'route_id' => 3, 'due' => 8900],
            ['name' => 'Chetana Book Stall', 'mobile' => '9820667788', 'email' => 'chetana@books.com', 'address' => 'Sector 17 Market, Vashi, Navi Mumbai', 'route_id' => 4, 'due' => 1500],
            ['name' => 'National Book House', 'mobile' => '9820778899', 'email' => 'national@books.com', 'address' => 'SV Road, Borivali West', 'route_id' => 3, 'due' => 0],
            ['name' => 'Student Emporium', 'mobile' => '9820889900', 'email' => 'student@books.com', 'address' => 'MG Road, Ghatkopar West', 'route_id' => 2, 'due' => 2400],
            ['name' => 'Pragati Stationery Mart', 'mobile' => '9820990011', 'email' => 'pragati@books.com', 'address' => 'Sector 10, Nerul, Navi Mumbai', 'route_id' => 4, 'due' => 600],
            ['name' => 'Standard Book Shop', 'mobile' => '9821001122', 'email' => 'standard@books.com', 'address' => 'Zaver Road, Mulund West', 'route_id' => 2, 'due' => 5100],
            ['name' => 'Popular Book Depot', 'mobile' => '9821112233', 'email' => 'popular@books.com', 'address' => 'Hill Road, Bandra West', 'route_id' => 3, 'due' => 0],
            ['name' => 'Balaji Book Distributors', 'mobile' => '9821223344', 'email' => 'balaji@books.com', 'address' => 'Line Alley, Panvel Market', 'route_id' => 4, 'due' => 1800],
            ['name' => 'Gyan Ganga Book Store', 'mobile' => '9821334455', 'email' => 'gyanganga@books.com', 'address' => 'Main Market Road, Bhiwandi', 'route_id' => 1, 'due' => 7400],
            ['name' => 'Modern Educational Supplies', 'mobile' => '9821445566', 'email' => 'modern@books.com', 'address' => 'MIDC Central Road, Andheri East', 'route_id' => 3, 'due' => 0],
            ['name' => 'Oxford Stationers', 'mobile' => '9821556677', 'email' => 'oxford@books.com', 'address' => 'LBS Marg, Kurla West', 'route_id' => 2, 'due' => 3100],
            ['name' => 'Shree Ganesh Book World', 'mobile' => '9821667788', 'email' => 'ganesh@books.com', 'address' => 'Nehru Chowk, Ulhasnagar 3', 'route_id' => 1, 'due' => 2900],
            ['name' => 'Reliable Book Agency', 'mobile' => '9821778899', 'email' => 'reliable@books.com', 'address' => 'Charni Road Book Market, South Mumbai', 'route_id' => 3, 'due' => 11200],
            ['name' => 'Mahavir Educational Depot', 'mobile' => '9821889900', 'email' => 'mahavir@books.com', 'address' => 'Marve Road, Malad West', 'route_id' => 3, 'due' => 950],
            ['name' => 'Apex Book House', 'mobile' => '9821990011', 'email' => 'apex@books.com', 'address' => 'Sector 5, Airoli', 'route_id' => 4, 'due' => 0],
            ['name' => 'Vikas Pustak Kendra', 'mobile' => '9822001122', 'email' => 'vikas@books.com', 'address' => 'Station Road, Mira Road', 'route_id' => 3, 'due' => 4200],
        ];

        $clients = [];
        foreach ($clientData as $idx => $cd) {
            $id = $idx + 1;
            $username = 'client_' . str_replace(' ', '', strtolower($cd['name'])) . '_' . rand(100, 999);
            
            $c = Client::create([
                'id' => $id,
                'name' => $cd['name'],
                'mobile' => $cd['mobile'],
                'email' => $cd['email'],
                'delivery_address' => $cd['address'],
                'billing_address' => $cd['address'],
                'area_route_id' => $cd['route_id'],
                'outstanding_balance' => $cd['due'],
                'client_username' => $username,
            ]);

            User::create([
                'name' => $c->name . ' Portal',
                'username' => $id === 1 ? 'clientb_991' : $username,
                'email' => $c->email,
                'mobile' => $c->mobile,
                'role' => 'client',
                'status' => 'active',
                'client_id' => $c->id,
                'password' => Hash::make('admin123'),
            ]);

            $clients[] = $c;
        }

        // 4. Seed 20 Wholesale Book Delivery Orders with Workflow Requirements & OTP Codes
        $today = date('Y-m-d');
        $workflows = [
            'Delivery Packet Drop',
            'Challan Copy Signed',
            'Payment Collection',
            'Delivery + Challan Signed',
            'Delivery + Payment Collection',
            'Delivery + Challan Signed + Payment Collection'
        ];

        $bookItems = [
            ['NCERT Mathematics Class 10 Textbook Carton', 10, 150.00],
            ['Navneet Science Digest Standard 12 Pack', 5, 220.00],
            ['Standard School Notebooks 200 Pages Bundle', 20, 45.00],
            ['Oxford English Dictionary Edition Pack', 4, 350.00],
            ['State Board History & Civics Guide Bundle', 15, 80.00],
            ['Commercial Accountancy & Bookkeeping Volumes', 8, 190.00]
        ];

        for ($i = 1; $i <= 20; $i++) {
            $client = $clients[($i - 1) % count($clients)];
            $wf = $workflows[$i % count($workflows)];
            $otp = (string)rand(100000, 999999);
            $amt = rand(800, 5500);

            $del = Delivery::create([
                'id' => $i,
                'delivery_number' => 'DEL-' . (1000 + $i),
                'client_id' => $client->id,
                'route_id' => $client->area_route_id,
                'delivery_date' => $today,
                'total_amount' => $amt,
                'previous_due' => $client->outstanding_balance,
                'instructions' => 'Handle book bundles with care. Check challan signed.',
                'status' => ($i % 5 === 0) ? 'delivered' : 'pending',
                'workflow_combination' => $wf,
                'otp_required' => true,
                'otp_code' => $otp,
            ]);

            $itemSample = $bookItems[$i % count($bookItems)];
            DeliveryItem::create([
                'delivery_id' => $del->id,
                'product_name' => $itemSample[0],
                'quantity' => $itemSample[1],
                'unit_price' => $itemSample[2],
                'total_price' => $itemSample[1] * $itemSample[2],
            ]);
        }

        // 5. Seed Payments
        Payment::create([
            'id' => 1,
            'client_id' => $clients[0]->id,
            'amount_received' => 1500,
            'payment_method' => 'upi',
            'notes' => 'Cheque cleared for textbook wholesale order',
            'payment_date' => $today,
        ]);
        Payment::create([
            'id' => 2,
            'client_id' => $clients[3]->id,
            'amount_received' => 2200,
            'payment_method' => 'cash',
            'notes' => 'Cash collected on delivery for stationery bundle',
            'payment_date' => $today,
        ]);

        // 6. Seed Notifications
        NotificationModel::create([
            'user_id' => $driver1->id,
            'title' => 'New Delivery Assigned',
            'message' => 'Wholesale Delivery #DEL-1002 for Navneet Book Centre assigned to your Thane route.',
            'type' => 'delivery_assigned',
            'is_read' => false,
        ]);
        NotificationModel::create([
            'user_id' => $driver2->id,
            'title' => 'New Delivery Assigned',
            'message' => 'Wholesale Delivery #DEL-1001 for Saraswati Book Depot assigned to your Kalyan route.',
            'type' => 'delivery_assigned',
            'is_read' => false,
        ]);

        // 7. System Settings
        Setting::create(['key' => 'business_name', 'value' => 'Paper & Book Wholesale DMS']);
        Setting::create(['key' => 'business_tagline', 'value' => 'Book Shop Wholesaler & Stationers Distribution']);
        Setting::create(['key' => 'business_address', 'value' => 'Wholesaler Complex, Station Road, Kalyan West']);
        Setting::create(['key' => 'business_phone', 'value' => '9876543210']);
        Setting::create(['key' => 'business_email', 'value' => 'info@bookwholesaledms.com']);
        Setting::create(['key' => 'currency', 'value' => '₹']);
        Setting::create(['key' => 'default_otp_required', 'value' => '1']);
    }
}
