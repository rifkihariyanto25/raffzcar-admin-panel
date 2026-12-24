<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\User;
use Filament\Panel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private function car(array $extra = []): Car
    {
        return Car::create($extra + [
            'nama_mobil' => 'Avanza', 'tipe_mobil' => 'MPV', 'year' => 2023,
            'harga_per_hari' => 300000, 'status' => true, 'jumlah_unit' => 1,
        ]);
    }

    private function user(string $email = 'a@example.com'): User
    {
        return User::create(['name' => 'A', 'email' => $email, 'password' => 'rahasia123', 'role' => 'user']);
    }

    private function data(Car $car, array $extra = []): array
    {
        return $extra + [
            'car_id' => $car->id,
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'pickup_location' => 'Purwokerto', 'return_location' => 'Purwokerto',
            'nama_lengkap' => 'A', 'whatsapp' => '081234567890', 'email' => 'a@example.com',
            'driver_option' => 'no', 'total_price' => 1,
        ];
    }

    public function test_daftar_mobil_terbuka(): void
    {
        $this->car();
        $this->getJson('/api/cars')->assertOk()->assertJsonPath('0.nama_mobil', 'Avanza');
    }

    public function test_harga_dihitung_server_dan_unit_dibatasi(): void
    {
        $car = $this->car();
        Sanctum::actingAs($this->user());
        $this->postJson('/api/bookings', $this->data($car))->assertOk()->assertJsonPath('data.total_price', 900000);
        $this->postJson('/api/bookings', $this->data($car))->assertStatus(400);
        $this->postJson('/api/bookings', $this->data($car, [
            'start_date' => now()->addDays(4)->toDateString(),
            'end_date' => now()->addDays(4)->toDateString(),
        ]))->assertOk()->assertJsonPath('data.total_price', 300000);
        $this->postJson('/api/bookings', $this->data($car, ['start_date' => '2020-01-01']))->assertStatus(422);
        $this->getJson('/api/bookings/user')->assertOk()->assertJsonCount(2);
    }

    public function test_batal_hanya_pemilik_dan_status_pending(): void
    {
        $car = $this->car();
        $owner = $this->user();
        Sanctum::actingAs($owner);
        $id = $this->postJson('/api/bookings', $this->data($car))->json('data.id');

        Sanctum::actingAs($this->user('b@example.com'));
        $this->postJson("/api/bookings/$id/cancel")->assertNotFound();

        Sanctum::actingAs($owner);
        $this->postJson("/api/bookings/$id/cancel")->assertOk()->assertJsonPath('data.status', 'cancelled');
        $this->postJson("/api/bookings/$id/cancel")->assertStatus(400);
        $this->postJson('/api/bookings', $this->data($car))->assertOk();
    }

    public function test_panel_admin_hanya_untuk_admin(): void
    {
        $user = $this->user();
        $this->assertFalse($user->canAccessPanel(new Panel()));
        $user->role = 'admin';
        $this->assertTrue($user->canAccessPanel(new Panel()));
    }
}
