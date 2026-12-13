<?php

namespace Tests\Feature;

use App\Models\Crop;
use App\Models\Medicine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MedicineStockDeductionTest extends TestCase
{
    use RefreshDatabase;

    public function test_toggling_activity_status_does_not_deduct_or_restore_medicine_stock(): void
    {
        $medicine = Medicine::create([
            'nama' => 'Decis 25 EC',
            'jenis' => 'Insektisida',
            'tanaman_sasaran' => 'Cabai, Tomat',
            'harga' => 50000,
            'stok' => 2,
            'stok_volume' => 200.0,
            'kemasan_jumlah' => 100,
            'kemasan_satuan' => 'ml',
        ]);

        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit Merah',
            'varietas' => 'Ori 212',
            'populasi' => '1.000 Tanaman',
            'tanggal_tanam' => now()->subDays(10)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $activity = $crop->activities()->create([
            'nama_kegiatan' => 'Nyemprot Ulat',
            'aplikasi_obat' => 'Decis 25 EC: 15 ml',
            'jumlah_tank' => 2,
            'total_biaya_obat' => 25000,
            'target_hst' => 10,
            'status' => 'Belum',
        ]);

        $response = $this->postJson("/kalender-hst/kegiatan/{$activity->id}/toggle");
        $response->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'Selesai',
                'stok_dipotong' => false,
            ]);

        $activity->refresh();
        $medicine->refresh();

        $this->assertEquals('Selesai', $activity->status);
        $this->assertFalse((bool) $activity->stok_dipotong);
        $this->assertEquals(200.0, (float) $medicine->stok_volume);
        $this->assertEquals(2, $medicine->stok);

        // Toggle back to Belum does not alter medicine stock
        $this->postJson("/kalender-hst/kegiatan/{$activity->id}/toggle")
            ->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'Belum',
                'stok_dipotong' => false,
            ]);

        $medicine->refresh();
        $this->assertEquals(200.0, (float) $medicine->stok_volume);
    }

    public function test_creating_updating_and_deleting_activity_never_modifies_medicine_stock_even_when_exceeding_stock(): void
    {
        $medicine = Medicine::create([
            'nama' => 'Curacron 500 EC',
            'jenis' => 'Insektisida',
            'tanaman_sasaran' => 'Cabai',
            'harga' => 85000,
            'stok' => 1,
            'stok_volume' => 50.0,
            'kemasan_jumlah' => 100,
            'kemasan_satuan' => 'ml',
        ]);

        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit',
            'varietas' => 'Kaliber',
            'populasi' => '500 Tanaman',
            'tanggal_tanam' => now()->subDays(15)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        // Dosage 20 ml x 5 tank = 100 ml > 50 ml stock, status Selesai
        $storeResponse = $this->post("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'nama_kegiatan' => 'Semprot Kutu Kebul',
            'metode_aplikasi' => 'Semprot',
            'aplikasi_obat' => 'Curacron 500 EC: 20 ml',
            'jumlah_tank' => 5,
            'total_biaya_obat' => 60000,
            'target_hst' => 15,
            'status' => 'Selesai',
        ]);

        $storeResponse->assertRedirect();
        $storeResponse->assertSessionHas('success', function ($msg) {
            return ! str_contains((string) $msg, 'Peringatan: Stok obat')
                && ! str_contains((string) $msg, 'stok obat');
        });

        $activity = $crop->activities()->latest('id')->first();
        $this->assertNotNull($activity);
        $this->assertEquals('Selesai', $activity->status);
        $this->assertFalse((bool) $activity->stok_dipotong);

        $medicine->refresh();
        $this->assertEquals(50.0, (float) $medicine->stok_volume);

        // Update activity to Kocor with manual medicine & cost
        $this->put("/kalender-hst/kegiatan/{$activity->id}", [
            'nama_kegiatan' => 'Kocor Susulan',
            'metode_aplikasi' => 'Kocor',
            'populasi_target' => 500,
            'dosis_per_tanaman' => 100,
            'aplikasi_obat' => 'Pupuk Cair Buatan Sendiri: 2 liter',
            'total_biaya_obat' => 45000,
            'target_hst' => 15,
        ])->assertRedirect();

        $activity->refresh();
        $medicine->refresh();
        $this->assertEquals(45000.0, (float) $activity->total_biaya_obat);
        $this->assertEquals(90.0, $activity->biaya_per_populasi);
        $this->assertEquals(50.0, (float) $medicine->stok_volume);

        // Delete activity does not alter medicine stock
        $this->delete("/kalender-hst/kegiatan/{$activity->id}")->assertRedirect();
        $this->assertDatabaseMissing('crop_activities', ['id' => $activity->id]);

        $medicine->refresh();
        $this->assertEquals(50.0, (float) $medicine->stok_volume);
    }

    public function test_manual_medicine_and_manual_total_cost_divided_by_population(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit Kaliber',
            'varietas' => 'Kaliber',
            'populasi' => '2.000 Pohon',
            'tanggal_tanam' => now()->subDays(12)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        // Obat diisi bebas (tidak ada di database medicines) termasuk satuan ketik sendiri + total_biaya_obat manual
        $response = $this->post("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'nama_kegiatan' => 'Semprot & Pupuk Daun Manual',
            'metode_aplikasi' => 'Semprot',
            'jumlah_tank' => 3,
            'aplikasi_obat' => 'Obat Racikan Sendiri: 25 ml, Perekat Manual: 2 tutup botol',
            'total_biaya_obat' => 50000,
            'target_hst' => 12,
            'status' => 'Selesai',
        ]);

        $response->assertRedirect();

        $activity = $crop->activities()->latest('id')->first();
        $this->assertNotNull($activity);
        $this->assertEquals(50000.0, (float) $activity->total_biaya_obat);
        $this->assertEquals(25.0, $activity->biaya_per_populasi);
        $this->assertEquals('Rp 25 / pohon', $activity->formatted_biaya_per_populasi);

        $summary = $crop->fresh('activities')->getMedicineSummary();
        $this->assertEquals(50000.0, $summary['total_biaya']);
        $this->assertEquals('Rp 50.000', $summary['formatted_total_biaya']);
        $this->assertEquals(25.0, $summary['biaya_per_populasi']);
        $this->assertEquals('Rp 25 / pohon', $summary['formatted_biaya_per_populasi']);
        $this->assertEquals(2, $summary['total_jenis_obat']);
        $this->assertEquals('Obat Racikan Sendiri', $summary['items'][0]['nama']);
        $this->assertEquals('75 ml', $summary['items'][0]['total_dosis_text']);
        $this->assertEquals('Perekat Manual', $summary['items'][1]['nama']);
        $this->assertEquals('6 tutup botol', $summary['items'][1]['total_dosis_text']);

        // Render show page and index page successfully
        $showResponse = $this->get("/kalender-hst/tanaman/{$crop->id}");
        $showResponse->assertOk()
            ->assertSee('Obat Racikan Sendiri')
            ->assertSee('Perekat Manual')
            ->assertSee('6 tutup botol')
            ->assertSee('+ Ketik satuan sendiri...')
            ->assertSee('Rp 50.000')
            ->assertSee('Rp 25 / pohon');

        $indexResponse = $this->get('/kalender-hst');
        $indexResponse->assertOk()
            ->assertSee('Obat Racikan Sendiri')
            ->assertSee('Rp 50.000')
            ->assertSee('Rp 25 / pohon');
    }

    public function test_manual_total_biaya_obat_without_medicine_items_is_summarized_and_can_be_cleared(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Tomat Servo',
            'populasi' => '1.000 Tanaman',
            'tanggal_tanam' => now()->subDays(8)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        // Simpan biaya obat manual tanpa mengisi daftar nama obat
        $this->post("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'nama_kegiatan' => 'Kocor Pupuk Kandang Cair',
            'metode_aplikasi' => 'Kocor',
            'total_biaya_obat' => 30000,
            'target_hst' => 8,
        ])->assertRedirect();

        $activity = $crop->activities()->latest('id')->first();
        $this->assertNotNull($activity);
        $this->assertEquals(30000.0, (float) $activity->total_biaya_obat);
        $this->assertEquals(30.0, $activity->biaya_per_populasi);

        $summary = $crop->fresh('activities')->getMedicineSummary();
        $this->assertEquals(30000.0, $summary['total_biaya']);
        $this->assertEquals(1, $summary['total_aplikasi_count']);
        $this->assertEquals(30.0, $summary['biaya_per_populasi']);

        $showResponse = $this->get("/kalender-hst/tanaman/{$crop->id}");
        $showResponse->assertOk()
            ->assertSee('Total Biaya Obat Manual Tercatat: Rp 30.000')
            ->assertSee('Rp 30 / tanaman');

        $indexResponse = $this->get('/kalender-hst');
        $indexResponse->assertOk()
            ->assertSee('Catatan biaya obat manual')
            ->assertSee('Rp 30.000')
            ->assertSee('Rp 30 / tanaman');

        // Edit activity dan kosongkan total_biaya_obat
        $this->put("/kalender-hst/kegiatan/{$activity->id}", [
            'nama_kegiatan' => 'Kocor Pupuk Kandang Cair',
            'metode_aplikasi' => 'Kocor',
            'total_biaya_obat' => '',
            'target_hst' => 8,
        ])->assertRedirect();

        $activity->refresh();
        $this->assertNull($activity->total_biaya_obat);

        // Offline sync update juga dapat mengosongkan total_biaya_obat jika null
        $activity->update(['total_biaya_obat' => 15000]);
        $this->postJson('/api/kalender-hst/sync', [
            'mutations' => [
                [
                    'action' => 'update',
                    'crop_id' => $crop->id,
                    'data' => [
                        'id' => $activity->id,
                        'total_biaya_obat' => null,
                    ],
                ],
            ],
        ])->assertOk();

        $this->assertNull($activity->fresh()->total_biaya_obat);
    }
}
