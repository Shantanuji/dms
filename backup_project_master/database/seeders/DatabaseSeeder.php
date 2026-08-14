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

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users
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
            'password' => Hash::make('driver123'),
        ]);

        $driver = User::create([
            'id' => 3,
            'name' => 'Jane Smith',
            'username' => 'driver2',
            'email' => 'jane@dms.com',
            'mobile' => '9876543212',
            'role' => 'delivery_partner',
            'status' => 'active',
            'password' => Hash::make('admin123'),
        ]);

        // 2. Seed Routes & Subcategories
        $route1 = Route::create([
            'id' => 1,
            'route_code' => 'R-KLN',
            'name' => 'Kalyan Zone',
            'category' => 'Kalyan',
            'driver_id' => $driver->id,
            'status' => 'active',
            'notes' => 'Kalyan City & Suburbs Operations',
        ]);
        RouteSubcategory::create(['id' => 101, 'route_id' => $route1->id, 'name' => 'Kalyan West', 'code' => 'KLN-W', 'driver_id' => $driver->id, 'order_index' => 1]);
        RouteSubcategory::create(['id' => 103, 'route_id' => $route1->id, 'name' => 'Kala Talav', 'code' => 'KLN-KT', 'driver_id' => $driver->id, 'order_index' => 3]);
        RouteSubcategory::create(['id' => 104, 'route_id' => $route1->id, 'name' => 'Dombivli', 'code' => 'DMB', 'driver_id' => $driver->id, 'order_index' => 4]);

        $route2 = Route::create([
            'id' => 2,
            'route_code' => 'R-THN',
            'name' => 'Thane Zone',
            'category' => 'Thane',
            'driver_id' => $driver->id,
            'status' => 'active',
            'notes' => 'Thane City & Highway Belts',
        ]);
        RouteSubcategory::create(['id' => 201, 'route_id' => $route2->id, 'name' => 'Thane West', 'code' => 'THN-W', 'driver_id' => $driver->id, 'order_index' => 1]);
        RouteSubcategory::create(['id' => 202, 'route_id' => $route2->id, 'name' => 'Majiwada', 'code' => 'THN-MJ', 'driver_id' => $driver->id, 'order_index' => 2]);
        RouteSubcategory::create(['id' => 203, 'route_id' => $route2->id, 'name' => 'Ghodbunder Road', 'code' => 'THN-GB', 'driver_id' => $driver->id, 'order_index' => 3]);

        $route3 = Route::create([
            'id' => 3,
            'route_code' => 'R-NVM',
            'name' => 'Navi Mumbai Zone',
            'category' => 'Navi Mumbai',
            'driver_id' => $driver->id,
            'status' => 'active',
            'notes' => 'Navi Mumbai Commercial Sectors',
        ]);
        RouteSubcategory::create(['id' => 301, 'route_id' => $route3->id, 'name' => 'Vashi Sector 17', 'code' => 'NVM-VSH', 'driver_id' => $driver->id, 'order_index' => 1]);
        RouteSubcategory::create(['id' => 302, 'route_id' => $route3->id, 'name' => 'Nerul MIDC', 'code' => 'NVM-NRL', 'driver_id' => $driver->id, 'order_index' => 2]);

        // 3. Seed Clients
        $client1 = Client::create([
            'id' => 1,
            'name' => 'Client A Paper Mart',
            'mobile' => '9123456781',
            'email' => 'clienta@example.com',
            'delivery_address' => 'Shop 12, Kalyan West Market',
            'billing_address' => 'Shop 12, Kalyan West Market',
            'area_route_id' => 1,
            'subcategory_id' => 101,
            'sequence_order' => 1,
            'client_username' => 'clienta_101',
        ]);

        $client2 = Client::create([
            'id' => 2,
            'name' => 'Client B',
            'mobile' => '9123456782',
            'email' => 'clientb@example.com',
            'delivery_address' => '456 East Lane, Suite 10, Thane West',
            'billing_address' => '456 East Lane, Suite 10, Thane West',
            'area_route_id' => 2,
            'subcategory_id' => 201,
            'sequence_order' => 1,
            'client_username' => 'clientb_991',
        ]);

        $client3 = Client::create([
            'id' => 3,
            'name' => 'Client C Print Works',
            'mobile' => '9123456783',
            'email' => 'clientc@example.com',
            'delivery_address' => '789 South Road, Kala Talav',
            'billing_address' => '789 South Road, Kala Talav',
            'area_route_id' => 1,
            'subcategory_id' => 101,
            'sequence_order' => 1,
            'client_username' => 'clientc_223',
        ]);

        $client4 = Client::create([
            'id' => 4,
            'name' => 'Client D Traders',
            'mobile' => '9123456784',
            'email' => 'clientd@example.com',
            'delivery_address' => '101 West Blvd, Majiwada, Thane',
            'billing_address' => '101 West Blvd, Majiwada, Thane',
            'area_route_id' => 2,
            'subcategory_id' => 202,
            'sequence_order' => 2,
            'client_username' => 'clientd_401',
        ]);

        $client5 = Client::create([
            'id' => 5,
            'name' => 'shantanu kumar',
            'mobile' => '6201147897',
            'email' => 'shantanujha.62@gmail.com',
            'delivery_address' => 'Shantanu Kumar Kalyan East',
            'billing_address' => 'Shantanu Kumar Kalyan East',
            'area_route_id' => 1,
            'subcategory_id' => 101,
            'sequence_order' => 1,
            'client_username' => 'client_shantanukumar_896',
        ]);

        // Client portal users
        User::create([
            'id' => 4,
            'name' => 'Client B Portal',
            'username' => 'clientb_991',
            'email' => 'clientb@example.com',
            'mobile' => '9123456782',
            'role' => 'client',
            'status' => 'active',
            'client_id' => $client2->id,
            'password' => Hash::make('admin123'),
        ]);

        User::create([
            'id' => 5,
            'name' => 'shantanu kumar Portal',
            'username' => 'client_shantanukumar_896',
            'email' => 'shantanujha.62@gmail.com',
            'mobile' => '6201147897',
            'role' => 'client',
            'status' => 'active',
            'client_id' => $client5->id,
            'password' => Hash::make('admin123'),
        ]);

        // 4. Seed Deliveries & Items
        $del1 = Delivery::create([
            'id' => 1,
            'delivery_number' => 'DEL-1001',
            'client_id' => $client1->id,
            'route_id' => 1,
            'delivery_date' => '2026-08-08',
            'total_amount' => 1200,
            'previous_due' => 0,
            'instructions' => 'Leave at front desk',
            'status' => 'pending',
            'workflow_combination' => 'delivery_payment',
            'otp_required' => true,
            'otp_code' => '481516',
        ]);
        DeliveryItem::create(['delivery_id' => $del1->id, 'product_name' => 'Pan Kraft Paper 80GSM', 'quantity' => 10, 'unit_price' => 100, 'total_price' => 1000]);
        DeliveryItem::create(['delivery_id' => $del1->id, 'product_name' => 'Duplex Board 250GSM', 'quantity' => 2, 'unit_price' => 100, 'total_price' => 200]);

        $del2 = Delivery::create([
            'id' => 2,
            'delivery_number' => 'DEL-1002',
            'client_id' => $client2->id,
            'route_id' => 2,
            'delivery_date' => '2026-08-08',
            'total_amount' => 450,
            'previous_due' => 0,
            'instructions' => '',
            'status' => 'pending',
            'workflow_combination' => 'delivery_only',
            'otp_required' => false,
        ]);
        DeliveryItem::create(['delivery_id' => $del2->id, 'product_name' => 'Writing Paper A4 Bundle', 'quantity' => 3, 'unit_price' => 150, 'total_price' => 450]);

        $del3 = Delivery::create([
            'id' => 3,
            'delivery_number' => 'DEL-1003',
            'client_id' => $client3->id,
            'route_id' => 1,
            'delivery_date' => '2026-08-08',
            'total_amount' => 350,
            'previous_due' => 0,
            'instructions' => '',
            'status' => 'pending',
            'workflow_combination' => 'delivery_payment_challan',
            'otp_required' => true,
            'otp_code' => '234299',
        ]);
        DeliveryItem::create(['delivery_id' => $del3->id, 'product_name' => 'Newsprint Rolls', 'quantity' => 1, 'unit_price' => 350, 'total_price' => 350]);

        // 5. Seed Payments
        Payment::create([
            'id' => 1,
            'client_id' => $client3->id,
            'amount_received' => 500,
            'payment_method' => 'cash',
            'notes' => 'Opening payment',
            'payment_date' => '2026-07-30',
        ]);

        // 6. Settings
        Setting::create(['key' => 'business_name', 'value' => 'Paper Wholesale DMS']);
        Setting::create(['key' => 'currency', 'value' => '₹']);
    }
}
