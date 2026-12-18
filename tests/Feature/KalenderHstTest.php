<?php

namespace Tests\Feature;

use App\Models\Crop;
use App\Models\CropActivity;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KalenderHstTest extends TestCase
{
    use RefreshDatabase;

    public function test_kalender_hst_page_loads_successfully(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Padi Ciherang',
            'varietas' => 'Inpari 32',
            'tanggal_tanam' => Carbon::now()->subDays(10)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        CropActivity::create([
            'crop_id' => $crop->id,
            'target_hst' => 14,
            'nama_kegiatan' => 'Pemupukan Susulan 1',
            'status' => 'Belum',
        ]);

        $response = $this->get('/kalender-hst');
        $response->assertStatus(200);
        $response->assertSee('Padi Ciherang');
        $response->assertSee('Pemupukan Susulan 1');
    }

    public function test_can_create_new_crop(): void
    {
        $response = $this->post('/kalender-hst/tanaman', [
            'nama_tanaman' => 'Jagung Manis',
            'varietas' => 'Bonanza F1',
            'tanggal_tanam' => Carbon::now()->subDays(5)->toDateString(),
            'catatan' => 'Bibit unggul',
        ]);

        $response->assertRedirect('/kalender-hst?tab=aktif');
        $this->assertDatabaseHas('crops', [
            'nama_tanaman' => 'Jagung Manis',
            'status' => 'Sedang Ditanam',
        ]);
    }

    public function test_can_create_crop_activity(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit',
            'varietas' => 'Ori 212',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $response = $this->post("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'target_hst' => 7,
            'nama_kegiatan' => 'Semprot Fungisida',
            'catatan' => 'Dosis 2ml/L',
        ]);

        $response->assertRedirect('/kalender-hst?tab=aktif');
        $this->assertDatabaseHas('crop_activities', [
            'crop_id' => $crop->id,
            'target_hst' => 7,
            'nama_kegiatan' => 'Semprot Fungisida',
            'status' => 'Belum',
        ]);
    }

    public function test_can_toggle_activity_status(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Bawang Merah',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $activity = CropActivity::create([
            'crop_id' => $crop->id,
            'target_hst' => 5,
            'nama_kegiatan' => 'Siram Pagi',
            'status' => 'Belum',
        ]);

        $response = $this->postJson("/kalender-hst/kegiatan/{$activity->id}/toggle");
        $response->assertJson([
            'success' => true,
            'status' => 'Selesai',
        ]);

        $this->assertEquals('Selesai', $activity->fresh()->status);
        $this->assertNotNull($activity->fresh()->tanggal_selesai);

        // Toggle back to Belum
        $response2 = $this->postJson("/kalender-hst/kegiatan/{$activity->id}/toggle");
        $response2->assertJson([
            'success' => true,
            'status' => 'Belum',
        ]);
        $this->assertEquals('Belum', $activity->fresh()->status);
        $this->assertNull($activity->fresh()->tanggal_selesai);
    }

    public function test_can_record_repeated_harvests_and_end_crop(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit Kaliber',
            'tanggal_tanam' => Carbon::now()->subDays(80)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        // 1. Panen pertama (ke-1)
        $firstHarvestDate = Carbon::now()->subDays(5)->toDateString();
        $response1 = $this->post("/kalender-hst/tanaman/{$crop->id}/panen", [
            'tanggal_panen' => $firstHarvestDate,
            'total_panen' => '45 kg',
            'harga_panen' => 'Rp 30.000 / kg',
            'catatan' => 'Petikan perdana',
        ]);

        $response1->assertRedirect();
        $crop->refresh();

        // Tanaman tetap Sedang Ditanam
        $this->assertEquals('Sedang Ditanam', $crop->status);
        $this->assertEquals(1, $crop->harvest_count);
        $this->assertEquals(2, $crop->next_harvest_number);
        $this->assertDatabaseHas('crop_harvests', [
            'crop_id' => $crop->id,
            'panen_ke' => 1,
            'total_panen' => '45 kg',
        ]);

        // Verifikasi view menampilkan tombol Panen ke-2
        $showResponse1 = $this->get("/kalender-hst/tanaman/{$crop->id}");
        $showResponse1->assertStatus(200);
        $showResponse1->assertSee('Panen ke-2');
        $showResponse1->assertSee('1x Panen');

        // 2. Panen kedua (ke-2)
        $secondHarvestDate = Carbon::now()->toDateString();
        $response2 = $this->post("/kalender-hst/tanaman/{$crop->id}/panen", [
            'tanggal_panen' => $secondHarvestDate,
            'total_panen' => '60 kg',
            'harga_panen' => 'Rp 32.000 / kg',
            'catatan' => 'Petikan kedua makin lebat',
        ]);

        $response2->assertRedirect();
        $crop->refresh();

        $this->assertEquals('Sedang Ditanam', $crop->status);
        $this->assertEquals(2, $crop->harvest_count);
        $this->assertEquals(3, $crop->next_harvest_number);
        $this->assertDatabaseHas('crop_harvests', [
            'crop_id' => $crop->id,
            'panen_ke' => 2,
            'total_panen' => '60 kg',
        ]);

        // Verifikasi view menampilkan tombol Panen ke-3
        $showResponse2 = $this->get("/kalender-hst/tanaman/{$crop->id}");
        $showResponse2->assertStatus(200);
        $showResponse2->assertSee('Panen ke-3');
        $showResponse2->assertSee('2x Panen');

        // 3. Akhiri Tanaman Ini
        $endResponse = $this->post("/kalender-hst/tanaman/{$crop->id}/akhiri", [
            'tanggal_akhir' => Carbon::now()->toDateString(),
            'alasan' => 'Siklus panen selesai',
        ]);

        $endResponse->assertRedirect('/kalender-hst?tab=riwayat');
        $crop->refresh();
        $this->assertEquals('Sudah Dipanen', $crop->status);
        $this->assertEquals(80, $crop->total_hst_panen);

        // 4. Verifikasi tab Riwayat Panen (dipisah per tanaman)
        $panenTabResponse = $this->get('/kalender-hst?tab=panen');
        $panenTabResponse->assertStatus(200);
        $panenTabResponse->assertSee('Cabai Rawit Kaliber');
        $panenTabResponse->assertSee('Panen ke-1');
        $panenTabResponse->assertSee('45 kg');
        $panenTabResponse->assertSee('Panen ke-2');
        $panenTabResponse->assertSee('60 kg');

        // 5. Verifikasi tab Riwayat Tanaman (masih ada link kalender HST-nya)
        $riwayatTabResponse = $this->get('/kalender-hst?tab=riwayat');
        $riwayatTabResponse->assertStatus(200);
        $riwayatTabResponse->assertSee('Cabai Rawit Kaliber');
        $riwayatTabResponse->assertSee("/kalender-hst/tanaman/{$crop->id}");
        $riwayatTabResponse->assertSee('Buka Menu HST Tanaman (Log Harian');

        // 6. Verifikasi kalender HST tanaman yang diakhiri masih ada & bisa diakses, tetapi tombol catat & tambah baris disembunyikan
        $endedCropHstResponse = $this->get("/kalender-hst/tanaman/{$crop->id}");
        $endedCropHstResponse->assertStatus(200);
        $endedCropHstResponse->assertSee('Cabai Rawit Kaliber');
        $endedCropHstResponse->assertSee('HST 80');
        $endedCropHstResponse->assertSee('Sudah Dipanen');
        $endedCropHstResponse->assertDontSee('Catat Kegiatan');
        $endedCropHstResponse->assertDontSee('+ Tambah 15 Baris HST');
    }

    public function test_can_delete_crop(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Jagung Hibrida',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $response = $this->delete("/kalender-hst/tanaman/{$crop->id}");
        $response->assertRedirect('/kalender-hst?tab=aktif');
        $this->assertDatabaseMissing('crops', ['id' => $crop->id]);
    }

    public function test_can_delete_harvested_crop_redirects_to_riwayat(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Tomat Rampai',
            'tanggal_tanam' => Carbon::today()->subDays(60)->toDateString(),
            'status' => 'Sudah Dipanen',
        ]);

        $response = $this->delete("/kalender-hst/tanaman/{$crop->id}");
        $response->assertRedirect('/kalender-hst?tab=riwayat');
        $this->assertDatabaseMissing('crops', ['id' => $crop->id]);
    }

    public function test_can_view_crop_hst_menu(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit Merah',
            'varietas' => 'Ori 212',
            'tanggal_tanam' => Carbon::now()->subDays(12)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        CropActivity::create([
            'crop_id' => $crop->id,
            'target_hst' => 12,
            'nama_kegiatan' => 'Penyiraman & Penyiangan Gulma',
            'status' => 'Belum',
        ]);

        $response = $this->get("/kalender-hst/tanaman/{$crop->id}");
        $response->assertStatus(200);
        $response->assertSee('Cabai Rawit Merah');
        $response->assertSee('HST 12');
        $response->assertSee('Penyiraman &amp; Penyiangan Gulma', false);
        $response->assertSee('Log Kegiatan Per HST');
    }

    public function test_can_create_activity_with_automatic_date_sync(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Padi Mekongga',
            'tanggal_tanam' => Carbon::parse('2026-09-01')->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        // Input tanggal_kegiatan tanpa target_hst -> sistem menghitung target_hst otomatis (2026-09-15 - 2026-09-01 = 14)
        $response = $this->post("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'nama_kegiatan' => 'Pemupukan Susulan Urea',
            'tanggal_kegiatan' => '2026-09-15',
            'catatan' => 'Dosis 50kg/ha',
        ]);

        $this->assertDatabaseHas('crop_activities', [
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Pemupukan Susulan Urea',
            'target_hst' => 14,
        ]);
    }

    public function test_can_update_activity(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Tomat Servvo',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $activity = CropActivity::create([
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Kegiatan Lama',
            'target_hst' => 5,
            'status' => 'Belum',
        ]);

        $response = $this->put("/kalender-hst/kegiatan/{$activity->id}", [
            'nama_kegiatan' => 'Kegiatan Diperbarui',
            'target_hst' => 10,
            'catatan' => 'Catatan baru',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('crop_activities', [
            'id' => $activity->id,
            'nama_kegiatan' => 'Kegiatan Diperbarui',
            'target_hst' => 10,
            'catatan' => 'Catatan baru',
        ]);
    }

    public function test_harvested_crop_shows_log_button_in_riwayat_panen(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Padi Pandan Wangi',
            'varietas' => 'Lokal',
            'tanggal_tanam' => Carbon::now()->subDays(100)->toDateString(),
            'status' => 'Sudah Dipanen',
            'tanggal_panen' => Carbon::now()->subDays(10)->toDateString(),
            'total_hst_panen' => 90,
            'catatan' => 'Hasil 6 ton/ha',
        ]);

        CropActivity::create([
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Pemupukan Dasar',
            'target_hst' => 0,
            'status' => 'Selesai',
        ]);

        // Verifikasi di tab riwayat pada halaman index terdapat tombol menu HST
        $response = $this->get('/kalender-hst?tab=riwayat');
        $response->assertStatus(200);
        $response->assertSee('Padi Pandan Wangi');
        $response->assertSee('HST 90');
        $response->assertSee('Buka Menu HST Tanaman (Log Harian)');
        $response->assertSee("/kalender-hst/tanaman/{$crop->id}");

        // Verifikasi bahwa halaman show tanaman panen menampilkan riwayat milestone panen
        $showResponse = $this->get("/kalender-hst/tanaman/{$crop->id}");
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Padi Pandan Wangi');
        $showResponse->assertSee('Sudah Dipanen');
        $showResponse->assertSee('Pemupukan Dasar');
        $showResponse->assertSee('HST 90');
    }

    public function test_monthly_calendar_only_shows_hst_up_to_tomorrow(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Padi Rojolele',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $response = $this->get('/kalender-hst?tab=kalender');
        $response->assertStatus(200);

        // Hari ini adalah HST 0, besok adalah HST 1
        $response->assertSee('HST 0');
        $response->assertSee('HST 1');
        // Tidak boleh menghasilkan HST 10 atau HST 20 di tanggal mendatang
        $response->assertDontSee('HST 10');
        $response->assertDontSee('HST 20');
        $response->assertSee('Besok');
    }

    public function test_crop_table_layout_shows_benih_populasi_and_auto_hari_menanam_on_0hst(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit Merah',
            'varietas' => 'Kaliber',
            'populasi' => '2.500 Pohon',
            'tanggal_tanam' => Carbon::parse('2026-09-09')->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        CropActivity::create([
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Nyemprot',
            'aplikasi_obat' => 'Fungisida : Dithane 2 sendok (16 liter), Insektisida : Curacron 15 ml (16 liter), Vitamin : Gandasil D 2 sendok (16 liter)',
            'sasaran' => 'Ulat Grayak & Patek',
            'target_hst' => 1,
            'status' => 'Belum',
            'keterangan' => 'Semprot kabut merata',
        ]);

        $response = $this->get("/kalender-hst/tanaman/{$crop->id}");
        $response->assertStatus(200);

        // Header check
        $response->assertSee('Benih yang Ditanam');
        $response->assertSee('Kaliber');
        $response->assertSee('Populasi');
        $response->assertSee('2.500 Pohon');
        $response->assertSee('Tanggal Menanam');

        // Table headers check
        $response->assertSee('KALENDER');
        $response->assertSee('KEGIATAN');
        $response->assertSee('APLIKASI OBAT');
        $response->assertSee('SASARAN');
        $response->assertSee('KETERANGAN');

        // 0HST check: automatic 'Hari Menanam'
        $response->assertSee('0HST');
        $response->assertSee('Hari Menanam');

        // 1HST row check: Nyemprot, obat, sasaran, keterangan
        $response->assertSee('1HST');
        $response->assertSee('Nyemprot');
        $response->assertSee('Dithane 2 sendok');
        $response->assertSee('Curacron 15 ml');
        $response->assertSee('Gandasil D 2 sendok');
        $response->assertSee('Ulat Grayak &amp; Patek', false);
        $response->assertSee('Semprot kabut merata');
    }

    public function test_can_create_activity_with_aplikasi_obat_sasaran_and_keterangan(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Bawang Merah',
            'varietas' => 'Tajuk',
            'populasi' => '1.000 kg bibit',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $response = $this->post("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'nama_kegiatan' => 'Nyemprot Pagi',
            'aplikasi_obat' => 'Insektisida : Curacron 500 EC 15 ml (16 liter)',
            'sasaran' => 'Ulat Grayak',
            'keterangan' => 'Aplikasi pagi pukul 06:30',
            'target_hst' => 3,
        ]);

        $this->assertDatabaseHas('crop_activities', [
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Nyemprot Pagi',
            'aplikasi_obat' => 'Insektisida : Curacron 500 EC 15 ml (16 liter)',
            'sasaran' => 'Ulat Grayak',
            'keterangan' => 'Aplikasi pagi pukul 06:30',
            'target_hst' => 3,
        ]);
    }

    public function test_aplikasi_obat_supports_seven_or_more_items_with_detail_modal(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Merah',
            'varietas' => 'Lokal',
            'populasi' => '2.000 Pohon',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $sevenObat = implode(', ', [
            'Fungisida Dithane: 2 sendok',
            'Insektisida Curacron: 15 ml',
            'Perekat Agristik: 10 ml',
            'Pupuk Daun Gandasil D: 25 g',
            'Kalsium Karate Plus: 30 g',
            'ZPT Atonik: 10 ml',
            'Akarisida Abamectin: 15 ml',
        ]);

        $postResponse = $this->post("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'nama_kegiatan' => 'Semprot Lengkap 7 Obat',
            'metode_aplikasi' => 'Semprot',
            'jumlah_tank' => 2,
            'total_biaya_obat' => 175000,
            'aplikasi_obat' => $sevenObat,
            'sasaran' => 'Jamur & Hama Daun',
            'target_hst' => 1,
        ]);
        $postResponse->assertStatus(302);

        $this->assertDatabaseHas('crop_activities', [
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Semprot Lengkap 7 Obat',
            'aplikasi_obat' => $sevenObat,
            'target_hst' => 1,
        ]);

        $response = $this->get("/kalender-hst/tanaman/{$crop->id}");
        $response->assertStatus(200);
        $response->assertSee('id="modal-obat-detail"', false);
        $response->assertSee('openObatDetailModal(this)', false);
        $response->assertSee('Lihat semua (7 obat)');
        $response->assertSee('Fungisida Dithane: 2 sendok');
        $response->assertSee('Kalsium Karate Plus: 30 g');
        $response->assertSee('ZPT Atonik: 10 ml');
        $response->assertSee('Akarisida Abamectin: 15 ml');
    }

    public function test_limit_hst_persists_on_reload(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        // Secara default hanya sampai besok (HST 1)
        $defaultResponse = $this->get("/kalender-hst/tanaman/{$crop->id}");
        $defaultResponse->assertStatus(200);
        $defaultResponse->assertSee('id="hst-row-1"', false);
        $defaultResponse->assertDontSee('id="hst-row-16"', false);

        // Tambah 15 baris (menjadi HST 16)
        $expandedResponse = $this->get("/kalender-hst/tanaman/{$crop->id}?limit_hst=16");
        $expandedResponse->assertStatus(200);
        $expandedResponse->assertSessionHas("crop_{$crop->id}_limit_hst", 16);
        $expandedResponse->assertSee('id="hst-row-16"', false);

        // Simulasi reload halaman tanpa query parameter limit_hst
        $reloadResponse = $this->get("/kalender-hst/tanaman/{$crop->id}");
        $reloadResponse->assertStatus(200);
        // Baris HST 16 harus masih ada (tidak kembali ke limit besok)
        $reloadResponse->assertSee('id="hst-row-16"', false);
        $reloadResponse->assertSee('Menampilkan baris HST 0 sampai HST 16');
        $reloadResponse->assertSee('Reset ke Besok');
    }

    public function test_can_reset_limit_hst(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Tomat',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        // Set limit ke 25
        $this->withSession(["crop_{$crop->id}_limit_hst" => 25])
            ->get("/kalender-hst/tanaman/{$crop->id}")
            ->assertSee('id="hst-row-25"', false);

        // Reset limit
        $resetResponse = $this->get("/kalender-hst/tanaman/{$crop->id}?limit_hst=reset");
        $resetResponse->assertStatus(200);
        $resetResponse->assertSessionMissing("crop_{$crop->id}_limit_hst");
        $resetResponse->assertSee('id="hst-row-1"', false);
        $resetResponse->assertDontSee('id="hst-row-25"', false);
    }

    public function test_can_mark_crop_as_harvested_with_yield_and_price(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit Merah',
            'tanggal_tanam' => Carbon::now()->subDays(80)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $harvestDate = Carbon::now()->toDateString();
        $response = $this->post("/kalender-hst/tanaman/{$crop->id}/panen", [
            'tanggal_panen' => $harvestDate,
            'total_panen' => '100 kg',
            'harga_panen' => 'Rp 35.000 / kg',
            'catatan' => 'Kualitas super grade A',
        ]);

        $response->assertRedirect();

        $crop->refresh();
        $this->assertEquals('Sedang Ditanam', $crop->status);
        $this->assertEquals('100 kg', $crop->total_panen);
        $this->assertEquals('Rp 35.000 / kg', $crop->harga_panen);
        $this->assertEquals(1, $crop->harvest_count);

        // Setelah tanaman diakhiri, masuk ke riwayat sebagai Sudah Dipanen
        $endResponse = $this->post("/kalender-hst/tanaman/{$crop->id}/akhiri", [
            'tanggal_akhir' => $harvestDate,
            'alasan' => 'Siklus panen selesai',
        ]);
        $endResponse->assertRedirect('/kalender-hst?tab=riwayat');

        $crop->refresh();
        $this->assertEquals('Sudah Dipanen', $crop->status);
        $this->assertEquals(80, $crop->total_hst_panen);

        // Cek di halaman riwayat
        $historyResponse = $this->get('/kalender-hst?tab=riwayat');
        $historyResponse->assertSee('100 kg');
        $historyResponse->assertSee('Rp 35.000 / kg');
    }

    public function test_can_end_crop(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Tomat Servvo',
            'tanggal_tanam' => Carbon::now()->subDays(30)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $endDate = Carbon::now()->toDateString();
        $response = $this->post("/kalender-hst/tanaman/{$crop->id}/akhiri", [
            'tanggal_akhir' => $endDate,
            'alasan' => 'Gagal Panen (Hama / Penyakit)',
            'catatan' => 'Terserang virus kuning gemini',
        ]);

        $response->assertRedirect('/kalender-hst?tab=riwayat');

        $crop->refresh();
        $this->assertEquals('Diakhiri', $crop->status);
        $this->assertEquals(30, $crop->total_hst_panen);
        $this->assertStringContainsString('Gagal Panen (Hama / Penyakit)', $crop->catatan);

        // Pastikan masuk di riwayat dan berstatus Diakhiri
        $historyResponse = $this->get('/kalender-hst?tab=riwayat');
        $historyResponse->assertSee('Tomat Servvo');
        $historyResponse->assertSee('Tanaman Diakhiri');
    }

    public function test_harvest_records_and_displays_total_harga_kotor(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Semangka Inul',
            'tanggal_tanam' => Carbon::now()->subDays(60)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        // 1. Panen dengan explicit total_harga_kotor
        $res1 = $this->post("/kalender-hst/tanaman/{$crop->id}/panen", [
            'tanggal_panen' => Carbon::now()->subDays(2)->toDateString(),
            'total_panen' => '100 kg',
            'harga_panen' => '3.000',
            'total_harga_kotor' => '300.000',
        ]);
        $res1->assertRedirect();

        $crop->refresh();
        $this->assertEquals(1, $crop->harvest_count);
        $this->assertDatabaseHas('crop_harvests', [
            'crop_id' => $crop->id,
            'panen_ke' => 1,
            'total_harga_kotor' => '300.000',
        ]);

        // 2. Panen dengan auto-fallback calculation
        $res2 = $this->post("/kalender-hst/tanaman/{$crop->id}/panen", [
            'tanggal_panen' => Carbon::now()->toDateString(),
            'total_panen' => '50 kg',
            'harga_panen' => '4.000',
        ]);
        $res2->assertRedirect();

        $crop->refresh();
        $this->assertEquals(2, $crop->harvest_count);
        $this->assertEquals(500000.0, $crop->total_pendapatan_kotor);
        $this->assertEquals('Rp 500.000', $crop->formatted_total_pendapatan_kotor);

        // 3. Verifikasi tampilan di tab Riwayat Panen
        $panenResponse = $this->get('/kalender-hst?tab=panen');
        $panenResponse->assertStatus(200);
        $panenResponse->assertSee('Total Harga Kotor');
        $panenResponse->assertSee('Rp 300.000');
        $panenResponse->assertSee('Rp 200.000');
        $panenResponse->assertSee('Rp 500.000');

        // 4. Verifikasi tampilan di halaman detail show
        $showResponse = $this->get("/kalender-hst/tanaman/{$crop->id}");
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Total Kotor: Rp 500.000');
    }

    public function test_medicine_cost_divided_by_population_calculation_and_display(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Tomat Servo',
            'varietas' => 'F1',
            'populasi' => '1.250 Tanaman',
            'tanggal_tanam' => Carbon::now()->subDays(10)->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $this->assertEquals(1250.0, $crop->numeric_populasi);
        $this->assertEquals('tanaman', $crop->populasi_unit_label);
        $this->assertEquals('1.250 Tanaman', $crop->formatted_populasi_label);

        // Buat kegiatan dengan total_biaya_obat = 25.000 (2 tank x 12.500)
        // 25.000 / 1250 = 20 / tanaman
        $activity = CropActivity::create([
            'crop_id' => $crop->id,
            'target_hst' => 5,
            'nama_kegiatan' => 'Penyemprotan Fungisida',
            'aplikasi_obat' => 'Antracol: 20 gram (Rp 25.000)',
            'jumlah_tank' => 2,
            'total_biaya_obat' => 25000,
            'status' => 'Selesai',
        ]);

        $this->assertEquals(20.0, $activity->biaya_per_populasi);
        $this->assertEquals('Rp 20 / tanaman', $activity->formatted_biaya_per_populasi);

        // Medicine summary
        $summary = $crop->medicine_summary;
        $this->assertEquals(25000.0, $summary['total_biaya']);
        $this->assertEquals(20.0, $summary['biaya_per_populasi']);
        $this->assertEquals('Rp 20 / tanaman', $summary['formatted_biaya_per_populasi']);

        // Check show page output
        $response = $this->get("/kalender-hst/tanaman/{$crop->id}");
        $response->assertStatus(200);
        $response->assertSee('Biaya per Populasi');
        $response->assertSee('Rp 20 / tanaman');
        $response->assertSee('Rp 25.000');
    }

    public function test_can_store_crop_with_custom_emoji(): void
    {
        $response = $this->post('/kalender-hst/tanaman', [
            'nama_tanaman' => 'Tanaman Eksperimen',
            'varietas' => 'Uji Coba',
            'emoji' => '🍉',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'tipe' => 'hst',
        ]);

        $response->assertRedirect('/kalender-hst?tab=aktif');
        $this->assertDatabaseHas('crops', [
            'nama_tanaman' => 'Tanaman Eksperimen',
            'emoji' => '🍉',
        ]);

        $crop = Crop::where('nama_tanaman', 'Tanaman Eksperimen')->first();
        $this->assertEquals('🍉', $crop->emoji);
    }

    public function test_can_update_crop_with_custom_emoji(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'test',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        // Default emoji for 'test' is 🌱
        $this->assertEquals('🌱', $crop->emoji);

        // Update with custom emoji 🍅
        $response = $this->put("/kalender-hst/tanaman/{$crop->id}", [
            'nama_tanaman' => 'test',
            'emoji' => '🍅',
            'tanggal_tanam' => Carbon::today()->toDateString(),
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals('🍅', $crop->fresh()->emoji);
    }

    public function test_can_get_biaya_obat_panen_endpoint_until_harvest_date(): void
    {
        $plantDate = Carbon::now()->subDays(30)->toDateString();
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit Merah',
            'tanggal_tanam' => $plantDate,
            'status' => 'Sedang Ditanam',
            'modal_benih' => '75.000',
        ]);

        // Kegiatan pada HST 10 (biaya 25.000)
        CropActivity::create([
            'crop_id' => $crop->id,
            'target_hst' => 10,
            'nama_kegiatan' => 'Insektisida Kutu Daun',
            'total_biaya_obat' => 25000,
            'status' => 'Selesai',
        ]);

        // Kegiatan pada HST 20 (biaya 35.000)
        CropActivity::create([
            'crop_id' => $crop->id,
            'target_hst' => 20,
            'nama_kegiatan' => 'Fungisida Antraknosa',
            'total_biaya_obat' => 35000,
            'status' => 'Selesai',
        ]);

        // Kegiatan pada HST 30 (biaya 50.000)
        CropActivity::create([
            'crop_id' => $crop->id,
            'target_hst' => 30,
            'nama_kegiatan' => 'Booster Buah',
            'total_biaya_obat' => 50000,
            'status' => 'Belum',
        ]);

        // Panen pada HST 22 (subDays(8)) -> Kegiatan HST 30 tidak boleh dihitung
        $harvestDate = Carbon::parse($plantDate)->addDays(22)->toDateString();

        $response = $this->getJson("/kalender-hst/tanaman/{$crop->id}/biaya-obat?tanggal_panen={$harvestDate}");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'crop_id' => $crop->id,
            'hst_saat_panen' => 22,
            'total_biaya_obat' => 60000,
            'formatted_biaya_obat' => '60.000',
            'modal_benih_saran' => '75000',
        ]);
    }

    public function test_record_harvest_with_ongkos_modal_benih_and_biaya_obat(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit Premium',
            'tanggal_tanam' => Carbon::now()->subDays(60)->toDateString(),
            'status' => 'Sedang Ditanam',
            'modal_benih' => '100.000',
        ]);

        $harvestDate = Carbon::now()->toDateString();

        $response = $this->post("/kalender-hst/tanaman/{$crop->id}/panen", [
            'tanggal_panen' => $harvestDate,
            'total_panen' => '120 kg',
            'harga_panen' => '25.000',
            'total_harga_kotor' => '3.000.000',
            'ongkos_panen' => '200.000',
            'modal_benih' => '100.000',
            'biaya_obat' => '300.000',
            'catatan' => 'Panen raya kualitas A',
        ]);

        $response->assertRedirect('/kalender-hst?tab=panen');

        $this->assertDatabaseHas('crop_harvests', [
            'crop_id' => $crop->id,
            'panen_ke' => 1,
            'total_panen' => '120 kg',
            'total_harga_kotor' => '3.000.000',
            'ongkos_panen' => '200.000',
            'modal_benih' => '100.000',
            'biaya_obat' => '300.000',
        ]);

        $harvest = $crop->harvests()->first();
        $this->assertNotNull($harvest);
        $this->assertEquals(3000000, $harvest->numeric_harga_kotor);
        $this->assertEquals(200000, $harvest->numeric_ongkos_panen);
        $this->assertEquals(100000, $harvest->numeric_modal_benih);
        $this->assertEquals(300000, $harvest->numeric_biaya_obat);
        $this->assertEquals(600000, $harvest->numeric_total_biaya);
        $this->assertEquals(2400000, $harvest->numeric_pendapatan_bersih);
        $this->assertEquals('Rp 2.400.000', $harvest->formatted_pendapatan_bersih);

        // Periksa tampilan di tab Riwayat Panen
        $panenTabResponse = $this->get('/kalender-hst?tab=panen');
        $panenTabResponse->assertStatus(200);
        $panenTabResponse->assertSee('Cabai Rawit Premium');
        $panenTabResponse->assertSee('Rp 3.000.000');
        $panenTabResponse->assertSee('Rp 2.400.000');
        $panenTabResponse->assertSee('Ongkos: Rp 200.000');
        $panenTabResponse->assertSee('Benih: Rp 100.000');
        $panenTabResponse->assertSee('Obat: Rp 300.000');
    }

    public function test_can_store_activity_with_zero_or_null_population_and_tank_without_validation_min_numeric_error(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Tomat Mawar',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
            'numeric_populasi' => 0,
        ]);

        $response = $this->postJson("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'nama_kegiatan' => 'Penyemprotan Pestisida Ringan',
            'target_hst' => 3,
            'populasi_target' => 0,
            'jumlah_tank' => 0,
            'dosis_per_tanaman' => 0,
            'total_biaya_obat' => 0,
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('crop_activities', [
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Penyemprotan Pestisida Ringan',
            'target_hst' => 3,
        ]);
    }

    public function test_can_update_activity_with_zero_or_null_population_and_tank_without_validation_min_numeric_error(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Melon Madu',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
            'numeric_populasi' => 0,
        ]);

        $activity = CropActivity::create([
            'crop_id' => $crop->id,
            'target_hst' => 4,
            'nama_kegiatan' => 'Kegiatan Awal',
            'status' => 'Belum',
        ]);

        $response = $this->putJson("/kalender-hst/kegiatan/{$activity->id}", [
            'nama_kegiatan' => 'Kegiatan Diperbarui Bebas Error',
            'target_hst' => 5,
            'populasi_target' => 0,
            'jumlah_tank' => 0,
            'dosis_per_tanaman' => 0,
            'total_biaya_obat' => 0,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('crop_activities', [
            'id' => $activity->id,
            'nama_kegiatan' => 'Kegiatan Diperbarui Bebas Error',
            'target_hst' => 5,
        ]);
    }

    public function test_activity_validation_shows_indonesian_message_when_negative(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit Merah',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $response = $this->postJson("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'nama_kegiatan' => 'Penyiraman',
            'populasi_target' => -1,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['populasi_target']);
        $errorMsg = $response->json('errors.populasi_target.0');
        $this->assertStringNotContainsString('validation.min.numeric', $errorMsg);
        $this->assertStringContainsString('tidak boleh kurang dari 0', $errorMsg);
    }

    public function test_can_store_and_display_half_tank_and_one_tank_for_semprot(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $resHalf = $this->postJson("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'nama_kegiatan' => 'Semprot Setengah Tangki',
            'metode_aplikasi' => 'Semprot',
            'aplikasi_obat' => 'Antracol: 25 gr',
            'jumlah_tank' => 0.5,
            'target_hst' => 1,
        ]);

        $resHalf->assertStatus(201);
        $this->assertDatabaseHas('crop_activities', [
            'crop_id' => $crop->id,
            'nama_kegiatan' => 'Semprot Setengah Tangki',
            'metode_aplikasi' => 'Semprot',
            'jumlah_tank' => 0.5,
            'wadah_kocor' => null,
        ]);

        $resOne = $this->postJson("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'nama_kegiatan' => 'Semprot Satu Tangki',
            'metode_aplikasi' => 'Semprot',
            'aplikasi_obat' => 'Curacron: 15 ml',
            'jumlah_tank' => 1,
            'target_hst' => 2,
        ]);

        $resOne->assertStatus(201);

        $show = $this->get("/kalender-hst/tanaman/{$crop->id}?limit_hst=5");
        $show->assertStatus(200);
        $show->assertSee('1/2 Tank');
        $show->assertSee('1 Tank');
    }

    public function test_can_store_update_and_validate_kocor_wadah_options(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Tomat Servo',
            'populasi' => '500 Pohon',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $invalid = $this->postJson("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'nama_kegiatan' => 'Kocor Invalid',
            'metode_aplikasi' => 'Kocor',
            'wadah_kocor' => 99,
            'jumlah_tank' => 2,
            'target_hst' => 1,
        ]);
        $invalid->assertStatus(422);
        $invalid->assertJsonValidationErrors(['wadah_kocor']);

        foreach ([150 => '150L (Besar)', 60 => '60L (Sedang)', 15 => '15L (Galon)'] as $kapasitas => $label) {
            $res = $this->postJson("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
                'nama_kegiatan' => "Kocor {$kapasitas}L",
                'metode_aplikasi' => 'Kocor',
                'wadah_kocor' => $kapasitas,
                'jumlah_tank' => 2,
                'aplikasi_obat' => 'NPK 16-16-16: 500 gr',
                'target_hst' => 1,
            ]);
            $res->assertStatus(201);
            $this->assertDatabaseHas('crop_activities', [
                'crop_id' => $crop->id,
                'nama_kegiatan' => "Kocor {$kapasitas}L",
                'metode_aplikasi' => 'Kocor',
                'wadah_kocor' => $kapasitas,
                'jumlah_tank' => 2.0,
            ]);
        }

        $show = $this->get("/kalender-hst/tanaman/{$crop->id}?limit_hst=5");
        $show->assertStatus(200);
        $show->assertSee('2× 150L (Besar)');
        $show->assertSee('2× 60L (Sedang)');
        $show->assertSee('2× 15L (Galon)');

        $activity = CropActivity::where('crop_id', $crop->id)->where('wadah_kocor', 150)->firstOrFail();

        $switched = $this->putJson("/kalender-hst/kegiatan/{$activity->id}", [
            'nama_kegiatan' => 'Ubah Ke Semprot',
            'metode_aplikasi' => 'Semprot',
            'jumlah_tank' => 0.5,
            'target_hst' => 1,
        ]);
        $switched->assertStatus(200);

        $this->assertDatabaseHas('crop_activities', [
            'id' => $activity->id,
            'metode_aplikasi' => 'Semprot',
            'wadah_kocor' => null,
            'jumlah_tank' => 0.5,
        ]);
    }

    public function test_can_store_kocor_per_plant_doses_and_tabur_takaran_options(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Rawit',
            'populasi' => '1.000 Pohon',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        // Validasi takaran_tabur tidak valid
        $invalidTabur = $this->postJson("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'nama_kegiatan' => 'Tabur Invalid',
            'metode_aplikasi' => 'Tabur',
            'takaran_tabur' => '2_sdm_penuh',
            'target_hst' => 1,
        ]);
        $invalidTabur->assertStatus(422);
        $invalidTabur->assertJsonValidationErrors(['takaran_tabur']);

        // Kocor 100ml, 150ml, 200ml per tanaman
        foreach ([100, 150, 200] as $ml) {
            $res = $this->postJson("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
                'nama_kegiatan' => "Kocor {$ml}ml",
                'metode_aplikasi' => 'Kocor',
                'wadah_kocor' => 150,
                'jumlah_tank' => 1,
                'dosis_per_tanaman' => $ml,
                'aplikasi_obat' => 'NPK 16-16-16: 3 sendok (1 sendok = 15 gr)',
                'target_hst' => 1,
            ]);
            $res->assertStatus(201);
            $this->assertDatabaseHas('crop_activities', [
                'crop_id' => $crop->id,
                'nama_kegiatan' => "Kocor {$ml}ml",
                'metode_aplikasi' => 'Kocor',
                'dosis_per_tanaman' => $ml,
                'takaran_tabur' => null,
            ]);
        }

        // Tabur 1 sdm/sdt rata & munjung
        $taburCases = [
            '1_sdm_rata' => '1 sdm rata',
            '1_sdm_munjung' => '1 sdm munjung',
            '1_sdt_rata' => '1 sdt rata',
            '1_sdt_munjung' => '1 sdt munjung',
        ];

        foreach ($taburCases as $key => $label) {
            $res = $this->postJson("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
                'nama_kegiatan' => "Tabur {$label}",
                'metode_aplikasi' => 'Tabur',
                'takaran_tabur' => $key,
                'aplikasi_obat' => 'Furadan 3GR: 2 sendok (1 sendok = 12 gr)',
                'target_hst' => 2,
            ]);
            $res->assertStatus(201);
            $this->assertDatabaseHas('crop_activities', [
                'crop_id' => $crop->id,
                'nama_kegiatan' => "Tabur {$label}",
                'metode_aplikasi' => 'Tabur',
                'takaran_tabur' => $key,
                'wadah_kocor' => null,
            ]);
        }

        $show = $this->get("/kalender-hst/tanaman/{$crop->id}?limit_hst=5");
        $show->assertStatus(200);
        $show->assertSee('1× 150L (Besar) • 100 ml/pohon');
        $show->assertSee('1× 150L (Besar) • 150 ml/pohon');
        $show->assertSee('1× 150L (Besar) • 200 ml/pohon');
        $show->assertSee('1 sdm rata/pohon');
        $show->assertSee('1 sdm munjung/pohon');
        $show->assertSee('1 sdt rata/pohon');
        $show->assertSee('1 sdt munjung/pohon');

        // Pastikan switch dari Tabur ke Semprot mengosongkan takaran_tabur dan dosis_per_tanaman
        $taburActivity = CropActivity::where('crop_id', $crop->id)->where('takaran_tabur', '1_sdm_munjung')->firstOrFail();
        $switched = $this->putJson("/kalender-hst/kegiatan/{$taburActivity->id}", [
            'nama_kegiatan' => 'Switch Tabur ke Semprot',
            'metode_aplikasi' => 'Semprot',
            'jumlah_tank' => 1,
            'target_hst' => 2,
        ]);
        $switched->assertStatus(200);

        $this->assertDatabaseHas('crop_activities', [
            'id' => $taburActivity->id,
            'metode_aplikasi' => 'Semprot',
            'takaran_tabur' => null,
            'dosis_per_tanaman' => null,
        ]);
    }

    public function test_medicine_summary_computes_spoon_to_gram_equivalence_and_keeps_ml_liter_unchanged(): void
    {
        $crop = Crop::create([
            'nama_tanaman' => 'Cabai Merah',
            'populasi' => '500 Pohon',
            'tanggal_tanam' => Carbon::today()->toDateString(),
            'status' => 'Sedang Ditanam',
        ]);

        $this->postJson("/kalender-hst/tanaman/{$crop->id}/kegiatan", [
            'nama_kegiatan' => 'Semprot Fungisida + Perekat',
            'metode_aplikasi' => 'Semprot',
            'jumlah_tank' => 2,
            'aplikasi_obat' => 'Antracol: 3 sendok (1 sendok = 15 gr), Abamectin: 15 ml, POC Cair: 1 liter',
            'total_biaya_obat' => 60000,
            'target_hst' => 1,
        ])->assertStatus(201);

        $summary = $crop->fresh()->getMedicineSummary();
        $itemsByName = collect($summary['items'])->keyBy('nama');

        // 3 sendok * 2 tank = 6 sendok * 15 gr = 90 gr
        $this->assertSame('6 sendok (90 gr)', $itemsByName['Antracol']['total_dosis_text']);
        $this->assertSame('3 sendok/tank @ 15 gr/sendok', $itemsByName['Antracol']['riwayat'][0]['dosis_per_tank_text']);

        // ml & liter tetap tanpa konversi sendok
        $this->assertSame('30 ml', $itemsByName['Abamectin']['total_dosis_text']);
        $this->assertSame('2 liter', $itemsByName['POC Cair']['total_dosis_text']);
    }
}
