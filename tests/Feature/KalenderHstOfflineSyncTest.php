<?php

namespace Tests\Feature;

use App\Models\Crop;
use App\Models\CropActivity;
use App\Services\CloudinaryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class KalenderHstOfflineSyncTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_can_sync_offline_created_activity_without_photos(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit',
            'varietas' => 'Ori 212',
            'tanggal_tanam' => now()->subDays(10)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $payload = [
            'mutations' => [
                [
                    'type' => 'crop_activity',
                    'action' => 'create',
                    'crop_id' => $crop->id,
                    'local_id' => 'offline_act_12345',
                    'data' => [
                        'nama_kegiatan' => 'Penyemprotan Fungisida Offline',
                        'target_hst' => 10,
                        'aplikasi_obat' => 'Dithane 2 sendok / tangki',
                        'sasaran' => 'Pencegahan Antraknosa',
                        'keterangan' => 'Disemprot pagi hari jam 06.30',
                    ],
                ],
            ],
        ];

        $response = $this->postJson('/api/kalender-hst/sync', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'processed_count' => 1,
        ]);

        $this->assertDatabaseHas('crop_activities', [
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Penyemprotan Fungisida Offline',
            'target_hst' => 10,
            'aplikasi_obat' => 'Dithane 2 sendok / tangki',
        ]);
    }

    public function test_can_sync_offline_created_activity_with_base64_photos(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Tomat Servvo',
            'tanggal_tanam' => now()->subDays(5)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        // Mock CloudinaryService
        $mockCloudinary = Mockery::mock(CloudinaryService::class);
        $mockCloudinary->shouldReceive('upload')
            ->once()
            ->andReturn([
                'url' => 'https://res.cloudinary.com/demo/image/upload/v1234/agri_hst/sample.webp',
                'public_id' => 'agri_hst/sample',
                'storage_type' => 'cloudinary',
            ]);
        $this->app->instance(CloudinaryService::class, $mockCloudinary);

        // 1x1 transparent PNG data url
        $dummyBase64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';

        $payload = [
            'mutations' => [
                [
                    'type' => 'crop_activity',
                    'action' => 'create',
                    'crop_id' => $crop->id,
                    'local_id' => 'offline_act_photo_1',
                    'data' => [
                        'nama_kegiatan' => 'Dokumentasi Kocor Pupuk',
                        'target_hst' => 5,
                        'photos_base64' => [$dummyBase64],
                    ],
                ],
            ],
        ];

        $response = $this->postJson('/api/kalender-hst/sync', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'processed_count' => 1,
        ]);

        $act = CropActivity::where('nama_kegiatan', 'Dokumentasi Kocor Pupuk')->first();
        $this->assertNotNull($act);
        $this->assertNotEmpty($act->foto_kegiatan);
        $this->assertEquals('https://res.cloudinary.com/demo/image/upload/v1234/agri_hst/sample.webp', $act->foto_urls[0]);
    }

    public function test_can_sync_offline_updated_activity(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Bawang Merah',
            'tanggal_tanam' => now()->subDays(15)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $act = $crop->activities()->create([
            'nama_kegiatan' => 'Kegiatan Lama',
            'target_hst' => 15,
            'status' => 'Belum',
        ]);

        $payload = [
            'mutations' => [
                [
                    'type' => 'crop_activity',
                    'action' => 'update',
                    'crop_id' => $crop->id,
                    'data' => [
                        'id' => $act->id,
                        'nama_kegiatan' => 'Kegiatan Baru Diedit Offline',
                        'aplikasi_obat' => 'Gandasil B',
                    ],
                ],
            ],
        ];

        $response = $this->postJson('/api/kalender-hst/sync', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'processed_count' => 1,
        ]);

        $this->assertDatabaseHas('crop_activities', [
            'id' => $act->id,
            'nama_kegiatan' => 'Kegiatan Baru Diedit Offline',
            'aplikasi_obat' => 'Gandasil B',
        ]);
    }

    public function test_can_sync_offline_deleted_activity(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Jagung Manis',
            'tanggal_tanam' => now()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $act = $crop->activities()->create([
            'nama_kegiatan' => 'Kegiatan Akan Dihapus',
            'target_hst' => 1,
            'status' => 'Belum',
        ]);

        $payload = [
            'mutations' => [
                [
                    'type' => 'crop_activity',
                    'action' => 'delete',
                    'data' => [
                        'id' => $act->id,
                    ],
                ],
            ],
        ];

        $response = $this->postJson('/api/kalender-hst/sync', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'processed_count' => 1,
        ]);

        $this->assertDatabaseMissing('crop_activities', [
            'id' => $act->id,
        ]);
    }

    public function test_can_sync_offline_harvest(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Timun Suri',
            'tanggal_tanam' => now()->subDays(40)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $payload = [
            'mutations' => [
                [
                    'type' => 'crop_activity',
                    'action' => 'record_harvest',
                    'crop_id' => $crop->id,
                    'data' => [
                        'tanggal_panen' => now()->toDateString(),
                        'total_panen' => '50 kg',
                        'harga_panen' => '10000',
                        'total_harga_kotor' => '500.000',
                        'ongkos_panen' => '50.000',
                        'modal_benih' => '75.000',
                        'biaya_obat' => '60.000',
                        'catatan' => 'Petikan perdana',
                    ],
                ],
            ],
        ];

        $response = $this->postJson('/api/kalender-hst/sync', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'processed_count' => 1,
        ]);

        $this->assertDatabaseHas('crop_harvests', [
            'crop_id' => $crop->id,
            'total_panen' => '50 kg',
            'total_harga_kotor' => '500.000',
            'ongkos_panen' => '50.000',
            'modal_benih' => '75.000',
            'biaya_obat' => '60.000',
            'catatan' => 'Petikan perdana',
        ]);
    }

    public function test_can_sync_half_tank_semprot_and_wadah_kocor(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Keriting',
            'tanggal_tanam' => now()->subDays(10)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $payload = [
            'mutations' => [
                [
                    'type' => 'crop_activity',
                    'action' => 'create_activity',
                    'crop_id' => $crop->id,
                    'local_id' => 'local_semprot_half',
                    'data' => [
                        'nama_kegiatan' => 'Semprot Offline 1/2 Tank',
                        'target_hst' => 10,
                        'metode_aplikasi' => 'Semprot',
                        'jumlah_tank' => 0.5,
                        'aplikasi_obat' => 'Abamectin: 10 ml',
                    ],
                ],
                [
                    'type' => 'crop_activity',
                    'action' => 'create_activity',
                    'crop_id' => $crop->id,
                    'local_id' => 'local_kocor_60',
                    'data' => [
                        'nama_kegiatan' => 'Kocor Offline 60L',
                        'target_hst' => 10,
                        'metode_aplikasi' => 'Kocor',
                        'wadah_kocor' => 60,
                        'jumlah_tank' => 3,
                        'aplikasi_obat' => 'NPK Mutiara: 400 gr',
                    ],
                ],
            ],
        ];

        $response = $this->postJson('/api/kalender-hst/sync', $payload);
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'processed_count' => 2,
        ]);

        $this->assertDatabaseHas('crop_activities', [
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Semprot Offline 1/2 Tank',
            'metode_aplikasi' => 'Semprot',
            'jumlah_tank' => 0.5,
            'wadah_kocor' => null,
        ]);

        $this->assertDatabaseHas('crop_activities', [
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Kocor Offline 60L',
            'metode_aplikasi' => 'Kocor',
            'wadah_kocor' => 60,
            'jumlah_tank' => 3.0,
        ]);
    }

    public function test_can_sync_kocor_dosis_per_tanaman_and_tabur_takaran(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Keriting',
            'populasi' => '800 Pohon',
            'tanggal_tanam' => now()->subDays(10)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $payload = [
            'mutations' => [
                [
                    'type' => 'crop_activity',
                    'action' => 'create_activity',
                    'crop_id' => $crop->id,
                    'local_id' => 'local_kocor_150ml',
                    'data' => [
                        'nama_kegiatan' => 'Kocor Offline 150ml',
                        'target_hst' => 10,
                        'metode_aplikasi' => 'Kocor',
                        'wadah_kocor' => 150,
                        'jumlah_tank' => 1,
                        'dosis_per_tanaman' => 150,
                        'aplikasi_obat' => 'NPK Mutiara: 4 sendok (1 sendok = 15 gr)',
                    ],
                ],
                [
                    'type' => 'crop_activity',
                    'action' => 'create_activity',
                    'crop_id' => $crop->id,
                    'local_id' => 'local_tabur_munjung',
                    'data' => [
                        'nama_kegiatan' => 'Tabur Offline Munjung',
                        'target_hst' => 11,
                        'metode_aplikasi' => 'Tabur',
                        'takaran_tabur' => '1_sdm_munjung',
                        'aplikasi_obat' => 'Dolomit: 5 sendok (1 sendok = 20 gr)',
                    ],
                ],
            ],
        ];

        $response = $this->postJson('/api/kalender-hst/sync', $payload);
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'processed_count' => 2,
        ]);

        $this->assertDatabaseHas('crop_activities', [
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Kocor Offline 150ml',
            'metode_aplikasi' => 'Kocor',
            'wadah_kocor' => 150,
            'dosis_per_tanaman' => 150.0,
            'takaran_tabur' => null,
        ]);

        $this->assertDatabaseHas('crop_activities', [
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Tabur Offline Munjung',
            'metode_aplikasi' => 'Tabur',
            'wadah_kocor' => null,
            'takaran_tabur' => '1_sdm_munjung',
        ]);
    }

    public function test_can_sync_offline_crop_create_update_pindah_tanam_end_and_delete(): void
    {
        $payload = [
            'mutations' => [
                [
                    'type' => 'crop',
                    'action' => 'create_crop',
                    'local_id' => 'local_crop_hss_1',
                    'data' => [
                        'nama_tanaman' => 'Cabai Offline',
                        'varietas' => 'Ori 212',
                        'populasi' => '500',
                        'tanggal_tanam' => now()->subDays(12)->toDateString(),
                        'tipe' => 'hss',
                        'emoji' => '🌶️',
                    ],
                ],
                [
                    'type' => 'crop',
                    'action' => 'update_crop',
                    'crop_id' => 'local_crop_hss_1',
                    'data' => [
                        'id' => 'local_crop_hss_1',
                        'nama_tanaman' => 'Cabai Offline Updated',
                        'populasi' => '600',
                    ],
                ],
                [
                    'type' => 'crop',
                    'action' => 'pindah_tanam',
                    'crop_id' => 'local_crop_hss_1',
                    'local_id' => 'local_crop_hss_1',
                    'data' => [
                        'id' => 'local_crop_hss_1',
                        'tanggal_tanam' => now()->toDateString(),
                        'populasi' => '580',
                        'catatan' => 'Pindah tanam ke lahan utama',
                    ],
                ],
            ],
        ];

        $response = $this->postJson('/api/kalender-hst/sync', $payload);
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'processed_count' => 3,
        ]);

        $this->assertDatabaseHas('crops', [
            'nama_tanaman' => 'Cabai Offline Updated',
            'tipe' => 'hss',
            'status' => 'Sudah Pindah Tanam',
        ]);

        $hstCrop = Crop::where('nama_tanaman', 'Cabai Offline Updated')->where('tipe', 'hst')->first();
        $this->assertNotNull($hstCrop);

        $endRes = $this->postJson('/api/kalender-hst/sync', [
            'mutations' => [
                [
                    'type' => 'crop',
                    'action' => 'end_crop',
                    'crop_id' => $hstCrop->id,
                    'data' => [
                        'id' => $hstCrop->id,
                        'tanggal_akhir' => now()->toDateString(),
                        'alasan' => 'Selesai siklus uji',
                    ],
                ],
            ],
        ]);
        $endRes->assertStatus(200);
        $this->assertDatabaseHas('crops', [
            'id' => $hstCrop->id,
            'status' => 'Diakhiri',
        ]);
    }
}
