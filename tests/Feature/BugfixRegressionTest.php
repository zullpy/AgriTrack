<?php

namespace Tests\Feature;

use App\Models\Crop;
use App\Models\CropActivity;
use App\Models\FertilizerFermentationStep;
use App\Models\FinancialTransaction;
use App\Models\LandPreparationStep;
use App\Models\Medicine;
use App\Models\PlantCatalog;
use App\Services\CloudinaryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class BugfixRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_run_migrate_rejects_default_token_and_never_leaks_expected_token(): void
    {
        $response = $this->get('/run-migrate?token=pertanian2026');

        $response->assertStatus(403);
        $this->assertStringNotContainsString('pertanian2026', $response->getContent());
    }

    public function test_fonnte_webhook_rejects_unauthorized_sender(): void
    {
        config([
            'services.fonnte.token' => 'test-token',
            'services.fonnte.target_phone' => '08123456789',
            'services.fonnte.enabled' => true,
        ]);

        $response = $this->postJson('/api/webhook/fonnte', [
            'sender' => '08999888777',
            'message' => 'AGENDA',
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'status' => false,
            ]);
    }

    public function test_kalender_hst_sync_delete_does_not_modify_medicine_stock_and_deletes_photos(): void
    {
        $photoUrl = 'https://res.cloudinary.com/demo/image/upload/pertanian/kegiatan_hst/sample_photo.jpg';
        $mockCloudinary = Mockery::mock(CloudinaryService::class);
        $mockCloudinary->shouldReceive('deleteImage')
            ->once()
            ->with($photoUrl)
            ->andReturn(true);
        $this->app->instance(CloudinaryService::class, $mockCloudinary);

        $medicine = Medicine::create([
            'nama' => 'Fungisida Test',
            'jenis' => 'Fungisida',
            'tanaman_sasaran' => 'Cabai',
            'harga' => 50000,
            'kemasan_jumlah' => 100,
            'kemasan_satuan' => 'gram',
            'stok' => 1,
            'stok_volume' => 80,
        ]);

        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit',
            'tanggal_tanam' => now()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $activity = CropActivity::create([
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Semprot Fungisida',
            'target_hst' => 7,
            'status' => 'Selesai',
            'stok_dipotong' => true,
            'stok_deductions' => [
                [
                    'medicine_id' => $medicine->id,
                    'medicine_name' => $medicine->nama,
                    'dose_per_tank' => 20,
                    'amount' => 20,
                    'unit' => 'gram',
                    'is_equipment' => false,
                ],
            ],
            'foto_kegiatan' => [
                [
                    'url' => $photoUrl,
                    'public_id' => 'pertanian/kegiatan_hst/sample_photo',
                    'storage_type' => 'cloudinary',
                ],
            ],
        ]);

        $response = $this->postJson('/api/kalender-hst/sync', [
            'mutations' => [
                [
                    'type' => 'crop_activity',
                    'action' => 'delete',
                    'data' => ['id' => $activity->id],
                ],
            ],
        ]);

        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertDatabaseMissing('crop_activities', ['id' => $activity->id]);

        $medicine->refresh();
        $this->assertEquals(80.0, (float) $medicine->stok_volume);
    }

    public function test_destroy_crop_does_not_modify_medicine_stock(): void
    {
        $medicine = Medicine::create([
            'nama' => 'Insektisida Test',
            'jenis' => 'Insektisida',
            'tanaman_sasaran' => 'Tomat',
            'harga' => 45000,
            'kemasan_jumlah' => 500,
            'kemasan_satuan' => 'ml',
            'stok' => 1,
            'stok_volume' => 450,
        ]);

        $crop = Crop::create([
            'nama_tanaman' => 'Tomat',
            'tanggal_tanam' => now()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        CropActivity::create([
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Semprot Hama',
            'target_hst' => 5,
            'status' => 'Selesai',
            'stok_dipotong' => true,
            'stok_deductions' => [
                [
                    'medicine_id' => $medicine->id,
                    'medicine_name' => $medicine->nama,
                    'dose_per_tank' => 50,
                    'amount' => 50,
                    'unit' => 'ml',
                    'is_equipment' => false,
                ],
            ],
        ]);

        $response = $this->delete('/kalender-hst/tanaman/'.$crop->id);
        $response->assertRedirect('/kalender-hst?tab=aktif');

        $this->assertDatabaseMissing('crops', ['id' => $crop->id]);
        $medicine->refresh();
        $this->assertEquals(450.0, (float) $medicine->stok_volume);
    }

    public function test_keuangan_destroy_cleans_up_foto_nota(): void
    {
        $mockCloudinary = Mockery::mock(CloudinaryService::class);
        $mockCloudinary->shouldReceive('deleteImage')
            ->once()
            ->with('/storage/keuangan/nota-test.webp')
            ->andReturn(true);
        $this->app->instance(CloudinaryService::class, $mockCloudinary);

        $trx = FinancialTransaction::create([
            'tipe' => 'pengeluaran',
            'kategori' => 'BBM & Mesin',
            'judul' => 'Beli Solar',
            'nominal' => 50000,
            'tanggal' => now()->toDateString(),
            'foto_nota' => '/storage/keuangan/nota-test.webp',
        ]);

        $response = $this->delete('/keuangan/'.$trx->id);
        $response->assertRedirect('/keuangan');

        $this->assertDatabaseMissing('financial_transactions', ['id' => $trx->id]);
    }

    public function test_step_sync_pengolahan_tanah_resolves_local_id_mapping_in_same_batch(): void
    {
        $localId = 'uuid_test_step_123';

        $response = $this->postJson('/api/steps/pengolahan-tanah/sync', [
            'mutations' => [
                [
                    'action' => 'create',
                    'local_id' => $localId,
                    'data' => [
                        'nomor' => '1',
                        'judul' => 'Judul Awal',
                        'deskripsi' => 'Deskripsi awal',
                    ],
                ],
                [
                    'action' => 'update',
                    'data' => [
                        'id' => $localId,
                        'nomor' => '1',
                        'judul' => 'Judul Diedit Offline',
                        'deskripsi' => 'Deskripsi terbaru',
                    ],
                ],
            ],
        ]);

        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertDatabaseHas('land_preparation_steps', [
            'judul' => 'Judul Diedit Offline',
            'deskripsi' => 'Deskripsi terbaru',
        ]);
    }

    public function test_crop_medicine_summary_ignores_medicine_db_and_uses_manual_cost(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Merah',
            'populasi' => '1.000 Tanaman',
            'tanggal_tanam' => now()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $activity = CropActivity::create([
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Semprot Pupuk',
            'target_hst' => 10,
            'status' => 'Belum',
            'aplikasi_obat' => 'Pupuk Baru: 10 gram',
        ]);

        $firstSummary = $crop->getMedicineSummary();
        $this->assertSame(0.0, (float) $firstSummary['total_biaya']);

        Medicine::create([
            'nama' => 'Pupuk Baru',
            'jenis' => 'Pupuk Daun',
            'tanaman_sasaran' => 'Cabai',
            'harga' => 100000,
            'kemasan_jumlah' => 100,
            'kemasan_satuan' => 'gram',
            'stok' => 1,
        ]);

        $freshCrop = Crop::with('activities')->findOrFail($crop->id);
        $secondSummary = $freshCrop->getMedicineSummary();
        $this->assertSame(0.0, (float) $secondSummary['total_biaya']);

        $activity->update(['total_biaya_obat' => 25000]);
        $updatedCrop = Crop::with('activities')->findOrFail($crop->id);
        $thirdSummary = $updatedCrop->getMedicineSummary();
        $this->assertSame(25000.0, (float) $thirdSummary['total_biaya']);
        $this->assertSame(25.0, (float) $thirdSummary['biaya_per_populasi']);
    }

    public function test_steps_views_escape_judul_to_prevent_xss(): void
    {
        $xss = '<script>alert("xss")</script>';

        LandPreparationStep::create([
            'nomor' => '1',
            'urutan' => 1,
            'judul' => $xss,
            'deskripsi' => 'Desc',
        ]);

        FertilizerFermentationStep::create([
            'nomor' => '1',
            'urutan' => 1,
            'judul' => $xss,
            'deskripsi' => 'Desc',
        ]);

        $landResp = $this->get('/steps/pengolahan-tanah');
        $landResp->assertStatus(200);
        $this->assertStringNotContainsString($xss, $landResp->getContent());
        $landResp->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);

        $fermResp = $this->get('/steps/fermentasi-pupuk');
        $fermResp->assertStatus(200);
        $this->assertStringNotContainsString($xss, $fermResp->getContent());
        $fermResp->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }

    public function test_layout_renders_favicon_links_and_valid_ico_file(): void
    {
        $icoBytes = file_get_contents(public_path('favicon.ico'));
        $this->assertNotFalse($icoBytes);
        $this->assertSame("\x00\x00\x01\x00", substr($icoBytes, 0, 4));

        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('<link rel="icon" type="image/png"', false);
        $response->assertSee('<link rel="shortcut icon"', false);
    }

    public function test_pwa_offline_page_and_service_worker_exist_and_avoid_redirect_precache(): void
    {
        $this->assertFileExists(public_path('offline.html'));
        $swContent = file_get_contents(public_path('sw.js'));
        $this->assertNotFalse($swContent);
        $this->assertStringContainsString("OFFLINE_FALLBACK_URL = '/offline.html'", $swContent);
        $this->assertStringContainsString('isChallengeHtml', $swContent);
        $this->assertStringNotContainsString("    '/',\n", $swContent);
    }

    public function test_get_activity_endpoints_redirect_to_crop_show_instead_of_405(): void
    {
        $hstCrop = Crop::create([
            'nama_tanaman' => 'Cabai Merah',
            'tipe' => 'hst',
            'tanggal_tanam' => now()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $hssCrop = Crop::create([
            'nama_tanaman' => 'Semai Cabai',
            'tipe' => 'hss',
            'tanggal_tanam' => now()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $activity = CropActivity::create([
            'crop_id' => $hstCrop->id,
            'nama_kegiatan' => 'Pemupukan Awal',
            'target_hst' => 3,
            'status' => 'Belum',
        ]);

        $this->get("/kalender-hst/tanaman/{$hstCrop->id}/kegiatan")
            ->assertRedirect(route('kalender-hst.crop.show', $hstCrop));

        $this->get("/kalender-hss/tanaman/{$hssCrop->id}/kegiatan")
            ->assertRedirect(route('kalender-hss.crop.show', $hssCrop));

        $this->get("/kalender-hst/kegiatan/{$activity->id}")
            ->assertRedirect(route('kalender-hst.crop.show', $hstCrop));
    }

    public function test_activity_update_accepts_post_without_method_override_and_rejects_over_limit_photos_with_422_json(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Tomat',
            'tipe' => 'hst',
            'tanggal_tanam' => now()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $activity = CropActivity::create([
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Kocor Awal',
            'target_hst' => 2,
            'status' => 'Belum',
        ]);

        $this->postJson("/kalender-hst/kegiatan/{$activity->id}", [
            'nama_kegiatan' => 'Kocor Lanjutan',
            'target_hst' => 4,
        ])->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('crop_activities', [
            'id' => $activity->id,
            'nama_kegiatan' => 'Kocor Lanjutan',
            'target_hst' => 4,
        ]);

        $tooManyPhotos = array_map(
            fn (int $i): UploadedFile => UploadedFile::fake()->image("foto-{$i}.jpg"),
            range(1, 6)
        );

        $this->postJson("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'nama_kegiatan' => 'Semprot Daun',
            'target_hst' => 5,
            'foto_kegiatan' => $tooManyPhotos,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['foto_kegiatan']);
    }

    public function test_run_migrate_accepts_configured_app_migrate_token_even_when_config_cached(): void
    {
        config(['app.migrate_token' => 'secret-prod-token']);

        $this->get('/run-migrate?token=wrong-token')
            ->assertStatus(403);

        $this->get('/run-migrate?token=secret-prod-token&action=status')
            ->assertStatus(200)
            ->assertSee('Artisan Hosting Runner', false)
            ->assertSee('php artisan migrate:status', false);
    }

    public function test_zero_reload_activity_and_harvest_json_endpoints_return_formatted_payloads(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Merah',
            'tipe' => 'hst',
            'populasi' => '1000 pohon',
            'tanggal_tanam' => now()->subDays(10)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $storeResp = $this->postJson("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'target_hst' => 10,
            'nama_kegiatan' => 'Semprot Fungisida',
            'metode_aplikasi' => 'Semprot',
            'jumlah_tank' => 2,
            'aplikasi_obat' => 'Antracol (Rp 20.000)',
            'total_biaya_obat' => 20000,
        ]);

        $storeResp->assertStatus(201)
            ->assertJson([
                'success' => true,
                'activity' => [
                    'nama_kegiatan' => 'Semprot Fungisida',
                    'formatted_jumlah_tank' => '2 Tank',
                    'formatted_total_biaya_obat' => 'Rp 20.000',
                    'formatted_biaya_per_populasi' => 'Rp 20 / pohon',
                ],
                'medicine_summary' => [
                    'total_biaya' => 20000,
                    'total_aplikasi_count' => 1,
                    'total_jenis_obat' => 1,
                ],
            ]);

        $activityId = $storeResp->json('activity.id');

        $updateResp = $this->postJson("/kalender-hst/kegiatan/{$activityId}", [
            'target_hst' => 12,
            'nama_kegiatan' => 'Semprot Fungisida Update',
            'metode_aplikasi' => 'Semprot',
            'jumlah_tank' => 3,
            'aplikasi_obat' => 'Antracol (Rp 30.000)',
            'total_biaya_obat' => 30000,
        ]);

        $updateResp->assertStatus(200)
            ->assertJson([
                'success' => true,
                'activity' => [
                    'id' => $activityId,
                    'target_hst' => 12,
                    'nama_kegiatan' => 'Semprot Fungisida Update',
                    'formatted_jumlah_tank' => '3 Tank',
                    'formatted_total_biaya_obat' => 'Rp 30.000',
                ],
                'medicine_summary' => [
                    'total_biaya' => 30000,
                    'total_aplikasi_count' => 1,
                ],
            ]);

        $harvestResp = $this->postJson("/kalender-hst/tanaman/{$crop->id}/panen", [
            'tanggal_panen' => now()->toDateString(),
            'total_panen' => '50 kg',
            'harga_panen' => '25000',
            'total_harga_kotor' => '1250000',
        ]);

        $harvestResp->assertStatus(200)
            ->assertJson([
                'success' => true,
                'crop' => [
                    'id' => $crop->id,
                    'harvest_count' => 1,
                    'next_harvest_number' => 2,
                    'formatted_total_pendapatan_kotor' => 'Rp 1.250.000',
                ],
                'harvest' => [
                    'panen_ke' => 1,
                    'formatted_harga_kotor' => 'Rp 1.250.000',
                ],
            ]);

        $deleteResp = $this->deleteJson("/kalender-hst/kegiatan/{$activityId}");
        $deleteResp->assertStatus(200)
            ->assertJson([
                'success' => true,
                'medicine_summary' => [
                    'total_biaya' => 0,
                    'total_aplikasi_count' => 0,
                ],
            ]);
    }

    public function test_pwa_root_assets_are_served_by_laravel_routes(): void
    {
        $this->get('/sw.js')
            ->assertStatus(200)
            ->assertHeader('Service-Worker-Allowed', '/')
            ->assertHeader('Content-Type', 'application/javascript; charset=utf-8');

        $this->get('/manifest.json')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/manifest+json; charset=utf-8');

        $this->get('/offline.html')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'text/html; charset=utf-8');

        $this->get('/favicon.ico?v=2')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'image/x-icon');
    }

    public function test_plant_catalog_pages_degrade_gracefully_when_hama_table_is_missing(): void
    {
        $catalog = PlantCatalog::create([
            'key' => 'timun',
            'name' => 'Timun',
            'emoji' => '🥒',
            'cycle' => '35 – 45 Hari',
            'theme' => 'emerald',
            'hama_penyakit' => "1. Hama Utama & Pengendalian:\n• Kutu Daun (Aphis):\n  - Gejala: Daun melengkung.\n  - Solusi: Semprot Abamektin.",
            'urutan' => 1,
            'aktif' => true,
        ]);

        Schema::dropIfExists('plant_catalog_hamas');

        $this->get('/tanaman-katalog')->assertStatus(200)->assertSee('Timun');
        $this->get('/tanaman-katalog/create')->assertStatus(200);
        $this->get("/tanaman-katalog/{$catalog->id}")->assertStatus(200)->assertSee('Kutu Daun (Aphis)');
        $this->get("/tanaman-katalog/{$catalog->id}/edit")->assertStatus(200)->assertSee('Timun');
        $this->get('/tanaman-katalog/nonexistent-test-404')->assertStatus(404);

        $this->postJson("/tanaman-katalog/{$catalog->id}/hama", [
            'judul' => 'Ulat Grayak',
        ])->assertStatus(503)->assertJson(['success' => false]);
    }
}
