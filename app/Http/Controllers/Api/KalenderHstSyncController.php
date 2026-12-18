<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Crop;
use App\Models\CropActivity;
use App\Services\CloudinaryService;
use App\Services\ImageCompressionService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class KalenderHstSyncController extends Controller
{
    public function __construct(
        protected ImageCompressionService $compressionService,
        protected CloudinaryService $cloudinaryService
    ) {}

    /**
     * Process offline mutations queue for Kalender HST activities and harvests.
     */
    public function sync(Request $request): JsonResponse
    {
        $mutations = $request->input('mutations', []);

        if (! is_array($mutations) || empty($mutations)) {
            return response()->json([
                'success' => true,
                'message' => 'Tidak ada antrean sinkronisasi kegiatan.',
                'processed_count' => 0,
            ]);
        }

        $processedCount = 0;
        $idMappings = [];
        $cropIdMappings = [];

        DB::beginTransaction();

        try {
            foreach ($mutations as $item) {
                $action = $item['action'] ?? null;
                $cropId = $item['crop_id'] ?? null;
                if ($cropId && isset($cropIdMappings[$cropId])) {
                    $cropId = $cropIdMappings[$cropId];
                }
                $data = $item['data'] ?? [];
                $localId = $item['local_id'] ?? null;

                if ($action === 'create_crop') {
                    $tipe = (($data['tipe'] ?? 'hst') === 'hss') ? 'hss' : 'hst';
                    $crop = Crop::create([
                        'nama_tanaman' => $data['nama_tanaman'] ?? 'Tanaman Baru',
                        'varietas' => $data['varietas'] ?? null,
                        'emoji' => $data['emoji'] ?? null,
                        'populasi' => $data['populasi'] ?? null,
                        'tanggal_tanam' => $data['tanggal_tanam'] ?? now()->toDateString(),
                        'catatan' => $data['catatan'] ?? null,
                        'tipe' => $tipe,
                        'status' => $tipe === 'hss' ? 'Sedang Disemai' : 'Sedang Ditanam',
                    ]);
                    if ($localId) {
                        $cropIdMappings[$localId] = $crop->id;
                        $idMappings[$localId] = $crop->id;
                    }
                    $processedCount++;
                } elseif ($action === 'update_crop') {
                    $targetCropId = $data['id'] ?? $cropId;
                    if ($targetCropId && isset($cropIdMappings[$targetCropId])) {
                        $targetCropId = $cropIdMappings[$targetCropId];
                    }
                    $crop = $targetCropId ? Crop::find($targetCropId) : null;
                    if ($crop) {
                        $crop->update(array_filter([
                            'nama_tanaman' => $data['nama_tanaman'] ?? null,
                            'varietas' => $data['varietas'] ?? null,
                            'emoji' => $data['emoji'] ?? null,
                            'populasi' => $data['populasi'] ?? null,
                            'tanggal_tanam' => $data['tanggal_tanam'] ?? null,
                            'catatan' => $data['catatan'] ?? null,
                        ], fn ($v) => $v !== null));
                        $processedCount++;
                    }
                } elseif ($action === 'end_crop') {
                    $targetCropId = $data['id'] ?? $cropId;
                    if ($targetCropId && isset($cropIdMappings[$targetCropId])) {
                        $targetCropId = $cropIdMappings[$targetCropId];
                    }
                    $crop = $targetCropId ? Crop::find($targetCropId) : null;
                    if ($crop && ! empty($data['tanggal_akhir'])) {
                        $plantDate = Carbon::parse($crop->tanggal_tanam)->startOfDay();
                        $endDate = Carbon::parse($data['tanggal_akhir'])->startOfDay();
                        $totalHst = max(0, (int) $plantDate->diffInDays($endDate));
                        $endNotes = array_filter([
                            ! empty($data['alasan']) ? 'Alasan: '.$data['alasan'] : null,
                            $data['catatan'] ?? null,
                        ]);
                        $endCatatanStr = ! empty($endNotes) ? implode(' • ', $endNotes) : 'Diakhiri';
                        $newCatatan = $crop->catatan ? ($crop->catatan."\n[Diakhiri]: ".$endCatatanStr) : '[Diakhiri]: '.$endCatatanStr;
                        $finalStatus = $crop->harvests()->count() > 0 ? 'Sudah Dipanen' : 'Diakhiri';
                        $crop->update([
                            'status' => $finalStatus,
                            'tanggal_panen' => $data['tanggal_akhir'],
                            'total_hst_panen' => $totalHst,
                            'catatan' => $newCatatan,
                        ]);
                        $processedCount++;
                    }
                } elseif ($action === 'pindah_tanam') {
                    $targetCropId = $data['id'] ?? $cropId;
                    if ($targetCropId && isset($cropIdMappings[$targetCropId])) {
                        $targetCropId = $cropIdMappings[$targetCropId];
                    }
                    $crop = $targetCropId ? Crop::find($targetCropId) : null;
                    if ($crop && ! empty($data['tanggal_tanam'])) {
                        $plantDate = Carbon::parse($crop->tanggal_tanam)->startOfDay();
                        $tanamDate = Carbon::parse($data['tanggal_tanam'])->startOfDay();
                        $totalHss = max(0, (int) $plantDate->diffInDays($tanamDate));
                        $crop->update([
                            'status' => 'Sudah Pindah Tanam',
                            'tanggal_panen' => $data['tanggal_tanam'],
                            'total_hst_panen' => $totalHss,
                            'catatan' => trim(($crop->catatan ? $crop->catatan."\n" : '')."[Mulai Tanam ke Lahan HST]: Tanggal {$data['tanggal_tanam']} (HSS {$totalHss}). ".($data['catatan'] ?? '')),
                        ]);
                        $newCrop = Crop::create([
                            'nama_tanaman' => $crop->nama_tanaman,
                            'varietas' => $crop->varietas,
                            'emoji' => $crop->attributes['emoji'] ?? null,
                            'populasi' => ! empty($data['populasi']) ? $data['populasi'] : $crop->populasi,
                            'tanggal_tanam' => $data['tanggal_tanam'],
                            'status' => 'Sedang Ditanam',
                            'tipe' => 'hst',
                            'catatan' => "Berasal dari bibit semai {$crop->nama_tanaman} (Selesai pada HSS {$totalHss}). ".($data['catatan'] ?? ''),
                        ]);
                        if ($localId) {
                            $cropIdMappings[$localId] = $newCrop->id;
                            $idMappings[$localId] = $newCrop->id;
                        }
                        $processedCount++;
                    }
                } elseif ($action === 'delete_crop') {
                    $targetCropId = $data['id'] ?? $cropId;
                    if ($targetCropId && isset($cropIdMappings[$targetCropId])) {
                        $targetCropId = $cropIdMappings[$targetCropId];
                    }
                    $crop = $targetCropId ? Crop::find($targetCropId) : null;
                    if ($crop) {
                        foreach ($crop->activities as $act) {
                            foreach ($act->foto_urls as $url) {
                                $this->cloudinaryService->deleteImage($url);
                            }
                        }
                        $crop->delete();
                        $processedCount++;
                    }
                } elseif ($action === 'create' || $action === 'create_activity') {
                    $crop = Crop::find($cropId);
                    if (! $crop) {
                        continue;
                    }

                    $uploadedPhotos = [];
                    if (! empty($data['photos_base64']) && is_array($data['photos_base64'])) {
                        $uploadedPhotos = $this->saveBase64Photos(array_slice($data['photos_base64'], 0, 5));
                    }

                    $keterangan = $data['keterangan'] ?? $data['catatan'] ?? null;

                    $targetHst = isset($data['target_hst']) ? (int) $data['target_hst'] : $crop->current_hst;
                    if (isset($data['tanggal_kegiatan']) && ! isset($data['target_hst'])) {
                        $plantDate = Carbon::parse($crop->tanggal_tanam)->startOfDay();
                        $actDate = Carbon::parse($data['tanggal_kegiatan'])->startOfDay();
                        $targetHst = max(0, (int) $plantDate->diffInDays($actDate, false));
                    }

                    $metodeSync = $data['metode_aplikasi'] ?? 'Semprot';
                    $wadahKocorSync = $metodeSync === 'Kocor' && ! empty($data['wadah_kocor']) && in_array((int) $data['wadah_kocor'], [15, 60, 150], true)
                        ? (int) $data['wadah_kocor']
                        : null;
                    $allowedTabur = ['1_sdm_rata', '1_sdm_munjung', '1_sdt_rata', '1_sdt_munjung'];
                    $takaranTaburSync = $metodeSync === 'Tabur' && ! empty($data['takaran_tabur']) && in_array($data['takaran_tabur'], $allowedTabur, true)
                        ? $data['takaran_tabur']
                        : null;

                    $activity = $crop->activities()->create([
                        'nama_kegiatan' => $data['nama_kegiatan'] ?? 'Kegiatan Offline',
                        'metode_aplikasi' => $metodeSync,
                        'wadah_kocor' => $wadahKocorSync,
                        'takaran_tabur' => $takaranTaburSync,
                        'populasi_target' => isset($data['populasi_target']) ? (float) $data['populasi_target'] : ($crop->numeric_populasi ?: null),
                        'dosis_per_tanaman' => isset($data['dosis_per_tanaman']) ? (float) $data['dosis_per_tanaman'] : null,
                        'aplikasi_obat' => $data['aplikasi_obat'] ?? null,
                        'jumlah_tank' => isset($data['jumlah_tank']) ? (float) $data['jumlah_tank'] : 1.0,
                        'total_biaya_obat' => isset($data['total_biaya_obat']) ? (float) $data['total_biaya_obat'] : null,
                        'sasaran' => $data['sasaran'] ?? null,
                        'target_hst' => $targetHst,
                        'status' => in_array($data['status'] ?? null, ['Belum', 'Selesai'], true) ? $data['status'] : 'Belum',
                        'keterangan' => $keterangan,
                        'catatan' => $keterangan,
                        'foto_kegiatan' => ! empty($uploadedPhotos) ? $uploadedPhotos : null,
                    ]);

                    if ($localId) {
                        $idMappings[$localId] = $activity->id;
                    }
                    $processedCount++;
                } elseif ($action === 'toggle_status') {
                    $id = $data['id'] ?? null;
                    if ($id && isset($idMappings[$id])) {
                        $id = $idMappings[$id];
                    }
                    if ($id) {
                        $activity = CropActivity::find($id);
                        if ($activity) {
                            $newStatus = in_array($data['status'] ?? null, ['Belum', 'Selesai'], true)
                                ? $data['status']
                                : ($activity->status === 'Selesai' ? 'Belum' : 'Selesai');
                            $activity->update(['status' => $newStatus]);
                            $processedCount++;
                        }
                    }
                } elseif ($action === 'update' || $action === 'update_activity') {
                    $id = $data['id'] ?? null;
                    if ($id && isset($idMappings[$id])) {
                        $id = $idMappings[$id];
                    }
                    if ($id) {
                        $activity = CropActivity::find($id);
                        if ($activity) {
                            $updateData = [];
                            if (isset($data['nama_kegiatan'])) {
                                $updateData['nama_kegiatan'] = $data['nama_kegiatan'];
                            }
                            if (isset($data['target_hst'])) {
                                $updateData['target_hst'] = (int) $data['target_hst'];
                            }
                            if (isset($data['metode_aplikasi'])) {
                                $updateData['metode_aplikasi'] = $data['metode_aplikasi'];
                                if ($data['metode_aplikasi'] !== 'Kocor') {
                                    $updateData['wadah_kocor'] = null;
                                }
                                if ($data['metode_aplikasi'] !== 'Tabur') {
                                    $updateData['takaran_tabur'] = null;
                                }
                            }
                            if (array_key_exists('wadah_kocor', $data)) {
                                $valWadah = $data['wadah_kocor'];
                                $updateData['wadah_kocor'] = (! empty($valWadah) && in_array((int) $valWadah, [15, 60, 150], true)) ? (int) $valWadah : null;
                            }
                            if (array_key_exists('takaran_tabur', $data)) {
                                $valTabur = $data['takaran_tabur'];
                                $allowedTabur = ['1_sdm_rata', '1_sdm_munjung', '1_sdt_rata', '1_sdt_munjung'];
                                $updateData['takaran_tabur'] = (! empty($valTabur) && in_array($valTabur, $allowedTabur, true)) ? $valTabur : null;
                            }
                            if (isset($data['populasi_target'])) {
                                $updateData['populasi_target'] = (float) $data['populasi_target'];
                            }
                            if (isset($data['dosis_per_tanaman'])) {
                                $updateData['dosis_per_tanaman'] = (float) $data['dosis_per_tanaman'];
                            }
                            if (isset($data['aplikasi_obat'])) {
                                $updateData['aplikasi_obat'] = $data['aplikasi_obat'];
                            }
                            if (isset($data['jumlah_tank'])) {
                                $updateData['jumlah_tank'] = (float) $data['jumlah_tank'];
                            }
                            if (array_key_exists('total_biaya_obat', $data)) {
                                $updateData['total_biaya_obat'] = ($data['total_biaya_obat'] !== null && $data['total_biaya_obat'] !== '') ? (float) $data['total_biaya_obat'] : null;
                            }
                            if (isset($data['sasaran'])) {
                                $updateData['sasaran'] = $data['sasaran'];
                            }
                            if (isset($data['keterangan']) || isset($data['catatan'])) {
                                $val = $data['keterangan'] ?? $data['catatan'];
                                $updateData['keterangan'] = $val;
                                $updateData['catatan'] = $val;
                            }

                            // If new photos were attached while offline
                            if (! empty($data['photos_base64']) && is_array($data['photos_base64'])) {
                                $newUploaded = $this->saveBase64Photos($data['photos_base64']);
                                $existing = $activity->foto_kegiatan ?? [];
                                if (is_string($existing)) {
                                    $existing = json_decode($existing, true) ?: [];
                                }
                                $updateData['foto_kegiatan'] = array_merge($existing, $newUploaded);
                            }

                            $activity->update($updateData);
                            $processedCount++;
                        }
                    }
                } elseif ($action === 'delete' || $action === 'delete_activity') {
                    $id = $data['id'] ?? null;
                    if ($id && isset($idMappings[$id])) {
                        $id = $idMappings[$id];
                    }
                    if ($id) {
                        $activity = CropActivity::find($id);
                        if ($activity) {
                            // Destroy physical photos
                            $photos = $activity->foto_kegiatan ?? [];
                            if (is_string($photos)) {
                                $photos = json_decode($photos, true) ?: [];
                            }
                            if (is_array($photos)) {
                                foreach ($photos as $p) {
                                    $publicId = is_array($p) ? ($p['public_id'] ?? null) : null;
                                    $url = is_array($p) ? ($p['url'] ?? null) : $p;
                                    $target = $url ?: $publicId;
                                    if ($target) {
                                        $this->cloudinaryService->deleteImage((string) $target);
                                    }
                                }
                            }
                            $activity->delete();
                            $processedCount++;
                        }
                    }
                } elseif ($action === 'delete_photo') {
                    $activityId = $data['activity_id'] ?? null;
                    if ($activityId && isset($idMappings[$activityId])) {
                        $activityId = $idMappings[$activityId];
                    }
                    $targetUrl = $data['target'] ?? null;
                    if ($activityId && $targetUrl) {
                        $activity = CropActivity::find($activityId);
                        if ($activity) {
                            $photos = $activity->foto_kegiatan ?? [];
                            if (is_string($photos)) {
                                $photos = json_decode($photos, true) ?: [];
                            }
                            $updated = [];
                            foreach ($photos as $p) {
                                $url = is_array($p) ? ($p['url'] ?? $p['secure_url'] ?? null) : $p;
                                if ($url === $targetUrl) {
                                    $publicId = is_array($p) ? ($p['public_id'] ?? null) : null;
                                    $target = $url ?: $publicId;
                                    if ($target) {
                                        $this->cloudinaryService->deleteImage((string) $target);
                                    }
                                } else {
                                    $updated[] = $p;
                                }
                            }
                            $activity->foto_kegiatan = ! empty($updated) ? $updated : null;
                            $activity->save();
                            $processedCount++;
                        }
                    }
                } elseif ($action === 'record_harvest') {
                    $crop = Crop::find($cropId);
                    if ($crop && ! empty($data['tanggal_panen'])) {
                        $plantDate = Carbon::parse($crop->tanggal_tanam)->startOfDay();
                        $harvestDate = Carbon::parse($data['tanggal_panen'])->startOfDay();
                        $hstSaatPanen = max(0, (int) $plantDate->diffInDays($harvestDate));
                        $panenKe = $crop->harvests()->count() + 1;
                        $totalHargaKotor = $data['total_harga_kotor'] ?? $data['total_harga'] ?? null;

                        $crop->harvests()->create([
                            'panen_ke' => $panenKe,
                            'tanggal_panen' => $data['tanggal_panen'],
                            'hst_saat_panen' => $hstSaatPanen,
                            'total_panen' => $data['total_panen'] ?? null,
                            'harga_panen' => $data['harga_panen'] ?? null,
                            'total_harga_kotor' => $totalHargaKotor,
                            'ongkos_panen' => $data['ongkos_panen'] ?? null,
                            'modal_benih' => $data['modal_benih'] ?? null,
                            'biaya_obat' => $data['biaya_obat'] ?? null,
                            'catatan' => $data['catatan'] ?? null,
                        ]);

                        $crop->update([
                            'total_panen' => $data['total_panen'] ?? $crop->total_panen,
                            'harga_panen' => $data['harga_panen'] ?? $crop->harga_panen,
                            'total_harga_kotor' => $totalHargaKotor ?? $crop->total_harga_kotor,
                            'ongkos_panen' => $data['ongkos_panen'] ?? $crop->ongkos_panen,
                            'modal_benih' => $data['modal_benih'] ?? $crop->modal_benih,
                            'biaya_obat' => $data['biaya_obat'] ?? $crop->biaya_obat,
                        ]);
                        $processedCount++;
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sinkronisasi berhasil diproses.',
                'processed_count' => $processedCount,
                'id_mappings' => $idMappings,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Kalender HST offline sync error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses sinkronisasi kegiatan: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Decode base64 photos, compress them, and upload to Cloudinary/local storage.
     *
     * @param  array<int, string>  $base64List
     * @return array<int, array{url: string, public_id: string|null, storage_type: string}>
     */
    protected function saveBase64Photos(array $base64List): array
    {
        $uploaded = [];

        foreach ($base64List as $base64) {
            if (! is_string($base64) || empty($base64)) {
                continue;
            }

            $extension = 'jpg';
            $data = $base64;

            if (preg_match('/^data:image\/(\w+);base64,/', $base64, $matches)) {
                $ext = strtolower($matches[1]);
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $extension = $ext === 'jpeg' ? 'jpg' : $ext;
                }
                $data = substr($base64, strpos($base64, ',') + 1);
            }

            $binary = base64_decode($data);
            if ($binary === false || strlen($binary) === 0) {
                continue;
            }

            $tempFile = tempnam(sys_get_temp_dir(), 'agri_hst_').'.'.$extension;
            file_put_contents($tempFile, $binary);

            try {
                $compressed = $this->compressionService->compress($tempFile);
                $res = $this->cloudinaryService->upload($compressed['path']);

                $uploaded[] = [
                    'url' => $res['url'],
                    'public_id' => $res['public_id'],
                    'storage_type' => $res['storage_type'],
                ];

                if (file_exists($compressed['path'])) {
                    @unlink($compressed['path']);
                }
            } catch (\Throwable $e) {
                Log::warning('Gagal kompres/upload foto base64 offline: '.$e->getMessage());
            } finally {
                if (file_exists($tempFile)) {
                    @unlink($tempFile);
                }
            }
        }

        return $uploaded;
    }
}
