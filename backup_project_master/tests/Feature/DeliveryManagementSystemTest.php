<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Client;
use App\Models\Route;
use App\Models\Delivery;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Http\Middleware\VerifyCsrfToken;

class DeliveryManagementSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(VerifyCsrfToken::class);
        $this->seed();
    }

    /** @test */
    public function database_uses_mysql_and_seeds_properly()
    {
        $this->assertDatabaseHas('users', ['username' => 'admin', 'role' => 'super_admin']);
        $this->assertDatabaseHas('users', ['username' => 'driver2', 'role' => 'delivery_partner']);
        $this->assertDatabaseHas('routes', ['route_code' => 'R-KLN']);
        $this->assertDatabaseHas('clients', ['name' => 'Client A Paper Mart']);
        $this->assertDatabaseHas('deliveries', ['delivery_number' => 'DEL-1001']);
    }

    /** @test */
    public function admin_can_login_and_access_dashboard()
    {
        $admin = User::where('username', 'admin')->first();

        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin);

        $dashboardResponse = $this->get('/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Dashboard');
    }

    /** @test */
    public function driver_is_redirected_to_driver_pwa_on_login()
    {
        $driver = User::where('username', 'driver2')->first();

        $response = $this->post('/login', [
            'username' => 'driver2',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/pwa/driver');
        $this->assertAuthenticatedAs($driver);

        $driverPwaResponse = $this->get('/pwa/driver');
        $driverPwaResponse->assertStatus(200);
    }

    /** @test */
    public function driver_cannot_access_admin_dashboard()
    {
        $driver = User::where('username', 'driver2')->first();
        $this->actingAs($driver);

        $response = $this->get('/dashboard');
        $response->assertRedirect('/pwa/driver');
    }

    /** @test */
    public function admin_can_create_read_update_delete_clients()
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        // 1. Create
        $response = $this->post('/clients', [
            'name' => 'Test Wholesale Client',
            'mobile' => '9988776655',
            'email' => 'testclient@example.com',
            'delivery_address' => '123 Test Street, Kalyan',
            'billing_address' => '123 Test Street, Kalyan',
            'area_route_id' => 1,
            'sequence_order' => 1,
        ]);

        $response->assertRedirect(route('clients.index'));
        $this->assertDatabaseHas('clients', ['name' => 'Test Wholesale Client']);

        $client = Client::where('name', 'Test Wholesale Client')->first();

        // 2. Read index page
        $indexRes = $this->get('/clients');
        $indexRes->assertStatus(200);
        $indexRes->assertSee('Clients Master Registry');

        // 3. Update
        $updateRes = $this->put("/clients/{$client->id}", [
            'name' => 'Updated Wholesale Client',
            'mobile' => '9988776655',
            'email' => 'updatedclient@example.com',
            'delivery_address' => '456 Updated Street, Thane',
            'billing_address' => '456 Updated Street, Thane',
            'area_route_id' => 2,
            'sequence_order' => 2,
        ]);
        $updateRes->assertRedirect(route('clients.index'));
        $this->assertDatabaseHas('clients', ['name' => 'Updated Wholesale Client']);

        // 4. Delete
        $deleteRes = $this->delete("/clients/{$client->id}");
        $deleteRes->assertRedirect(route('clients.index'));
        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
    }

    /** @test */
    public function driver_can_update_delivery_status()
    {
        $driver = User::where('username', 'driver2')->first();
        $this->actingAs($driver);

        $delivery = Delivery::first();

        $response = $this->put("/driver/deliveries/{$delivery->id}/status", [
            'status' => 'delivered',
            'remarks' => 'Dropped off safely',
            'otp_code' => $delivery->otp_code,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('deliveries', [
            'id' => $delivery->id,
            'status' => 'delivered',
            'remarks' => 'Dropped off safely',
        ]);
    }

    /** @test */
    public function logout_invalidates_session()
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        $response = $this->post('/logout');
        $response->assertRedirect('/login');
        $this->assertGuest();
    }
}
