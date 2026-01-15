<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Sepeda;
use App\Models\JenisSepeda;
use App\Models\Penyewaan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class PenyewaanTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test stock logic when renting bikes.
     */
    public function test_stock_logic_on_rental()
    {
        // Create a user
        $user = User::factory()->create();

        // Create a jenis sepeda
        $jenisSepeda = JenisSepeda::factory()->create(['tarif_per_jam' => 10000]);

        // Create a sepeda with initial stock of 3
        $sepeda = Sepeda::factory()->create([
            'jenis_sepeda_id' => $jenisSepeda->id,
            'stok' => 3,
            'status' => 'tersedia'
        ]);

        // Act as the user
        $this->actingAs($user);

        // Rent the bike once
        $response = $this->post(route('penyewaan.store'), [
            'sepeda_id' => $sepeda->id,
            'tanggal_sewa' => now()->format('Y-m-d'),
            'jam_sewa' => now()->format('H:i'),
            'durasi_jam' => 1,
        ]);

        $response->assertRedirect(route('penyewaan.index'));

        // Check that stock decreased to 2 and status remains 'tersedia'
        $sepeda->refresh();
        $this->assertEquals(2, $sepeda->stok);
        $this->assertEquals('tersedia', $sepeda->status);

        // Rent again
        $response = $this->post(route('penyewaan.store'), [
            'sepeda_id' => $sepeda->id,
            'tanggal_sewa' => now()->format('Y-m-d'),
            'jam_sewa' => now()->format('H:i'),
            'durasi_jam' => 1,
        ]);

        $response->assertRedirect(route('penyewaan.index'));

        // Check that stock decreased to 1 and status remains 'tersedia'
        $sepeda->refresh();
        $this->assertEquals(1, $sepeda->stok);
        $this->assertEquals('tersedia', $sepeda->status);

        // Rent again
        $response = $this->post(route('penyewaan.store'), [
            'sepeda_id' => $sepeda->id,
            'tanggal_sewa' => now()->format('Y-m-d'),
            'jam_sewa' => now()->format('H:i'),
            'durasi_jam' => 1,
        ]);

        $response->assertRedirect(route('penyewaan.index'));

        // Check that stock decreased to 0 and status changes to 'disewa'
        $sepeda->refresh();
        $this->assertEquals(0, $sepeda->stok);
        $this->assertEquals('disewa', $sepeda->status);

        // Try to rent again, should fail
        $response = $this->post(route('penyewaan.store'), [
            'sepeda_id' => $sepeda->id,
            'tanggal_sewa' => now()->format('Y-m-d'),
            'jam_sewa' => now()->format('H:i'),
            'durasi_jam' => 1,
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('sepeda_id');
    }

    /**
     * Test the full rental and payment flow.
     */
    public function test_rental_payment_flow()
    {
        // Create a user
        $user = User::factory()->create();

        // Create a jenis sepeda
        $jenisSepeda = JenisSepeda::factory()->create(['tarif_per_jam' => 10000]);

        // Create a sepeda
        $sepeda = Sepeda::factory()->create([
            'jenis_sepeda_id' => $jenisSepeda->id,
            'stok' => 1,
            'status' => 'tersedia'
        ]);

        // Act as the user
        $this->actingAs($user);

        // Step 1: Create rental (store)
        $response = $this->post(route('penyewaan.store'), [
            'sepeda_id' => $sepeda->id,
            'tanggal_sewa' => now()->format('Y-m-d'),
            'jam_sewa' => now()->format('H:i'),
            'durasi_jam' => 1,
        ]);

        $response->assertRedirect(route('penyewaan.payment', Penyewaan::latest()->first()));

        // Get the created penyewaan
        $penyewaan = Penyewaan::latest()->first();
        $this->assertEquals('pending', $penyewaan->status);
        $this->assertEquals('pending', $penyewaan->payment_status);

        // Step 2: Access payment form
        $response = $this->get(route('penyewaan.payment', $penyewaan));
        $response->assertStatus(200);
        $response->assertViewIs('penyewaan.payment');
        $response->assertViewHas('penyewaan', $penyewaan);

        // Step 3: Process payment
        $response = $this->post(route('penyewaan.process-payment', $penyewaan), [
            'payment_method' => 'cash',
        ]);

        $response->assertRedirect(route('penyewaan.show', $penyewaan));
        $response->assertSessionHas('success', 'Pembayaran berhasil! Penyewaan Anda telah aktif.');

        // Refresh penyewaan and assert status updates
        $penyewaan->refresh();
        $this->assertEquals('sewa', $penyewaan->status);
        $this->assertEquals('paid', $penyewaan->payment_status);

        // Step 4: Check that rental appears in index with active status
        $response = $this->get(route('penyewaan.index'));
        $response->assertStatus(200);
        $response->assertViewIs('penyewaan.index');
        $response->assertViewHas('penyewaan');
        $penyewaanList = $response->viewData('penyewaan');
        $this->assertTrue($penyewaanList->contains('id', $penyewaan->id));
        $this->assertEquals('sewa', $penyewaanList->firstWhere('id', $penyewaan->id)->status);
    }
}
