<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FinancialCategory;
use App\Models\FinancialTransaction;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Services\CloudinaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MedicineSyncController extends Controller
{
    public function __construct(
        protected CloudinaryService $cloudinaryService
    ) {}

    /**
     * Get all medicines for offline cache initial load.
     */
    public function index(): JsonResponse
    {
        $medicines = Medicine::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $medicines,
        ]);
    }

    /**
     * Process offline mutations queue (creates, updates, deletes).
     */
    public function sync(Request $request): JsonResponse
    {
        $mutations = $request->input('mutations', []);

        if (! is_array($mutations) || empty($mutations)) {
            return response()->json([
                'success' => true,
                'message' => 'Tidak ada antrean sinkronisasi.',
                'medicines' => Medicine::latest()->get(),
            ]);
        }

        $processedCount = 0;
        $idMappings = [];

        DB::beginTransaction();

        try {
            foreach ($mutations as $item) {
                $action = $item['action'] ?? null;
                $data = $item['data'] ?? [];
                $localId = $item['local_id'] ?? null;

                $validTypes = MedicineCategory::pluck('nama')->toArray();
                if (empty($validTypes)) {
                    $validTypes = ['Fungisida', 'Insektisida', 'Pupuk', 'Vitamin', 'Bibit', 'Perlengkapan', 'Peralatan'];
                }

                if ($action === 'create') {
                    $newPhotos = [];
                    if (! empty($data['photos_base64']) && is_array($data['photos_base64'])) {
                        $newPhotos = $this->saveBase64Photos($data['photos_base64']);
                    }

                    $jenisInput = trim((string) ($data['jenis'] ?? ''));
                    $jenis = ! empty($jenisInput) ? $jenisInput : 'Fungisida';
                    if (! in_array($jenis, $validTypes)) {
                        MedicineCategory::firstOrCreate(['nama' => $jenis], ['warna' => MedicineCategory::getNextAvailableColor(), 'urutan' => 99]);
                    }

                    $medicine = Medicine::create([
                        'nama' => $data['nama'] ?? 'Tanpa Nama',
                        'jenis' => $jenis,
                        'cara_kerja' => $data['cara_kerja'] ?? null,
                        'formulasi' => $data['formulasi'] ?? null,
                        'sasaran_obat' => $data['sasaran_obat'] ?? null,
                        'tanaman_sasaran' => $data['tanaman_sasaran'] ?? '-',
                        'dosis_anjuran' => $data['dosis_anjuran'] ?? null,
                        'interval_aplikasi' => $data['interval_aplikasi'] ?? null,
                        'harga' => isset($data['harga']) && is_numeric($data['harga']) ? (int) $data['harga'] : null,
                        'stok' => isset($data['stok']) && is_numeric($data['stok']) ? (int) $data['stok'] : 0,
                        'kemasan_jumlah' => isset($data['kemasan_jumlah']) && is_numeric($data['kemasan_jumlah']) ? (float) $data['kemasan_jumlah'] : null,
                        'kemasan_satuan' => $data['kemasan_satuan'] ?? null,
                        'unsur_bahan' => $data['unsur_bahan'] ?? null,
                        'fase' => $data['fase'] ?? null,
                        'foto_nota' => ! empty($newPhotos) ? json_encode($newPhotos) : null,
                        'catatan_keamanan' => $data['catatan_keamanan'] ?? null,
                        'keterangan' => $data['keterangan'] ?? null,
                        'tanggal_beli' => $data['tanggal_beli'] ?? null,
                        'toko_obat' => $data['toko_obat'] ?? null,
                    ]);

                    if (! empty($data['toko_obat']) || ! empty($data['harga']) || ! empty($data['tanggal_beli'])) {
                        $medicine->purchases()->create([
                            'toko_obat' => $data['toko_obat'] ?? null,
                            'harga' => isset($data['harga']) && is_numeric($data['harga']) ? (int) $data['harga'] : null,
                            'tanggal_beli' => $data['tanggal_beli'] ?? null,
                            'catatan' => null,
                            'foto_nota' => $newPhotos[0] ?? null,
                        ]);
                    }

                    if ($localId) {
                        $idMappings[$localId] = $medicine->id;
                    }
                    $processedCount++;
                } elseif ($action === 'update') {
                    $id = $data['id'] ?? null;
                    if ($id) {
                        $medicine = Medicine::find($id);
                        if ($medicine) {
                            $updateData = [];
                            if (isset($data['nama'])) {
                                $updateData['nama'] = $data['nama'];
                            }
                            if (isset($data['jenis']) && trim((string) $data['jenis']) !== '') {
                                $cleanJenis = trim((string) $data['jenis']);
                                if (! in_array($cleanJenis, $validTypes)) {
                                    MedicineCategory::firstOrCreate(['nama' => $cleanJenis], ['warna' => MedicineCategory::getNextAvailableColor(), 'urutan' => 99]);
                                }
                                $updateData['jenis'] = $cleanJenis;
                            }
                            if (array_key_exists('cara_kerja', $data)) {
                                $updateData['cara_kerja'] = $data['cara_kerja'];
                            }
                            if (array_key_exists('formulasi', $data)) {
                                $updateData['formulasi'] = $data['formulasi'];
                            }
                            if (array_key_exists('sasaran_obat', $data)) {
                                $updateData['sasaran_obat'] = $data['sasaran_obat'];
                            }
                            if (isset($data['tanaman_sasaran'])) {
                                $updateData['tanaman_sasaran'] = $data['tanaman_sasaran'];
                            }
                            if (array_key_exists('dosis_anjuran', $data)) {
                                $updateData['dosis_anjuran'] = $data['dosis_anjuran'];
                            }
                            if (array_key_exists('interval_aplikasi', $data)) {
                                $updateData['interval_aplikasi'] = $data['interval_aplikasi'];
                            }
                            if (array_key_exists('harga', $data)) {
                                $updateData['harga'] = is_numeric($data['harga']) ? (int) $data['harga'] : null;
                            }
                            if (array_key_exists('stok', $data)) {
                                $updateData['stok'] = is_numeric($data['stok']) ? (int) $data['stok'] : 0;
                            }
                            if (array_key_exists('kemasan_jumlah', $data)) {
                                $updateData['kemasan_jumlah'] = is_numeric($data['kemasan_jumlah']) ? (float) $data['kemasan_jumlah'] : null;
                            }
                            if (array_key_exists('kemasan_satuan', $data)) {
                                $updateData['kemasan_satuan'] = $data['kemasan_satuan'];
                            }
                            if (array_key_exists('unsur_bahan', $data)) {
                                $updateData['unsur_bahan'] = $data['unsur_bahan'];
                            }
                            if (array_key_exists('fase', $data)) {
                                $updateData['fase'] = $data['fase'];
                            }
                            if (array_key_exists('catatan_keamanan', $data)) {
                                $updateData['catatan_keamanan'] = $data['catatan_keamanan'];
                            }
                            if (array_key_exists('keterangan', $data)) {
                                $updateData['keterangan'] = $data['keterangan'];
                            }
                            if (array_key_exists('tanggal_beli', $data)) {
                                $updateData['tanggal_beli'] = $data['tanggal_beli'];
                            }
                            if (array_key_exists('toko_obat', $data)) {
                                $updateData['toko_obat'] = $data['toko_obat'];
                            }

                            if (! empty($data['photos_base64']) && is_array($data['photos_base64'])) {
                                $newPhotos = $this->saveBase64Photos($data['photos_base64']);
                                if (! empty($newPhotos)) {
                                    $existingPaths = $medicine->foto_paths;
                                    $mergedPaths = array_values(array_unique(array_merge($existingPaths, $newPhotos)));
                                    $updateData['foto_nota'] = json_encode($mergedPaths);
                                }
                            }

                            $medicine->update($updateData);
                            $processedCount++;
                        }
                    }
                } elseif ($action === 'create_purchase') {
                    $nama = trim((string) ($data['nama'] ?? ''));
                    $medicine = null;
                    if (! empty($data['medicine_id'])) {
                        $idTarget = $idMappings[$data['medicine_id']] ?? $data['medicine_id'];
                        $medicine = Medicine::find($idTarget);
                    }
                    if (! $medicine && $nama !== '') {
                        $medicine = Medicine::whereRaw('LOWER(TRIM(nama)) = ?', [strtolower($nama)])->first();
                    }

                    $jumlahBeli = max(1, (int) ($data['jumlah'] ?? 1));
                    $cleanHarga = isset($data['harga']) && $data['harga'] !== '' && $data['harga'] !== null
                        ? (int) preg_replace('/\D/', '', (string) $data['harga'])
                        : 0;
                    $toko = trim((string) ($data['toko_obat'] ?? 'Toko Pertanian'));
                    if ($toko === '') {
                        $toko = 'Toko Pertanian';
                    }
                    $tanggalBeli = ! empty($data['tanggal_beli']) ? $data['tanggal_beli'] : now()->toDateString();
                    $catatan = $data['catatan'] ?? null;
                    $kemasanJumlah = isset($data['kemasan_jumlah']) && is_numeric($data['kemasan_jumlah']) && (float) $data['kemasan_jumlah'] > 0
                        ? (float) $data['kemasan_jumlah']
                        : null;
                    $kemasanSatuan = ! empty($data['kemasan_satuan']) ? $data['kemasan_satuan'] : null;

                    $newPhotos = [];
                    if (! empty($data['photos_base64']) && is_array($data['photos_base64'])) {
                        $newPhotos = $this->saveBase64Photos($data['photos_base64']);
                    }
                    $fotoNotaPath = $newPhotos[0] ?? null;

                    if ($medicine) {
                        if ($kemasanSatuan !== null) {
                            $medicine->kemasan_satuan = $kemasanSatuan;
                        }
                        if ($kemasanJumlah !== null) {
                            $medicine->kemasan_jumlah = $kemasanJumlah;
                        }
                        $baseTotal = (float) ($medicine->base_total_unit ?: 1.0);
                        $currentVolume = ((float) ($medicine->stok_volume ?? 0) > 0)
                            ? (float) $medicine->stok_volume
                            : ((float) ($medicine->stok ?? 0) * $baseTotal);
                        $newVolume = $currentVolume + ((float) $jumlahBeli * $baseTotal);
                        $medicine->stok = $baseTotal > 0 ? (int) ceil($newVolume / $baseTotal) : (int) $newVolume;
                        $medicine->stok_volume = $newVolume;
                        $medicine->tanggal_beli = $tanggalBeli;
                        $medicine->toko_obat = $toko;
                        if ($cleanHarga > 0) {
                            $medicine->harga = $cleanHarga;
                        }
                        if ($fotoNotaPath) {
                            $combined = array_values(array_unique(array_merge($medicine->foto_paths, [$fotoNotaPath])));
                            $medicine->foto_nota = json_encode($combined);
                        }
                        $medicine->save();
                    } elseif ($nama !== '') {
                        $jenisInput = trim((string) ($data['jenis'] ?? ''));
                        $jenis = $jenisInput !== '' ? $jenisInput : 'Fungisida';
                        if (! in_array($jenis, $validTypes)) {
                            MedicineCategory::firstOrCreate(['nama' => $jenis], ['warna' => MedicineCategory::getNextAvailableColor(), 'urutan' => 99]);
                        }
                        $medicine = Medicine::create([
                            'nama' => $nama,
                            'jenis' => $jenis,
                            'tanaman_sasaran' => ! empty($data['tanaman_sasaran']) ? $data['tanaman_sasaran'] : 'Umum / Semua Tanaman',
                            'dosis_anjuran' => $data['dosis_anjuran'] ?? null,
                            'kemasan_jumlah' => $kemasanJumlah ?? 1.0,
                            'kemasan_satuan' => $kemasanSatuan ?? 'pcs',
                            'harga' => $cleanHarga,
                            'stok' => $jumlahBeli,
                            'toko_obat' => $toko,
                            'tanggal_beli' => $tanggalBeli,
                            'foto_nota' => $fotoNotaPath ? json_encode([$fotoNotaPath]) : null,
                        ]);
                        $baseTotal = (float) ($medicine->base_total_unit ?: 1.0);
                        $medicine->updateQuietly(['stok_volume' => (float) $jumlahBeli * $baseTotal]);
                    }

                    if ($medicine) {
                        $existingPurchase = $medicine->purchases()
                            ->whereRaw('LOWER(TRIM(toko_obat)) = ?', [strtolower($toko)])
                            ->first();

                        if ($existingPurchase) {
                            $existingPurchase->update([
                                'jumlah' => ($existingPurchase->jumlah ?? 0) + $jumlahBeli,
                                'tanggal_beli' => $tanggalBeli,
                                'catatan' => $catatan ?? $existingPurchase->catatan,
                                'harga' => $cleanHarga > 0 ? $cleanHarga : $existingPurchase->harga,
                                'kemasan_jumlah' => $kemasanJumlah ?? $existingPurchase->kemasan_jumlah,
                                'kemasan_satuan' => $kemasanSatuan ?? $existingPurchase->kemasan_satuan,
                                'foto_nota' => $fotoNotaPath ?? $existingPurchase->foto_nota,
                            ]);
                        } else {
                            $medicine->purchases()->create([
                                'toko_obat' => $toko,
                                'harga' => $cleanHarga > 0 ? $cleanHarga : ($medicine->harga ?? 0),
                                'jumlah' => $jumlahBeli,
                                'kemasan_jumlah' => $kemasanJumlah ?? $medicine->kemasan_jumlah,
                                'kemasan_satuan' => $kemasanSatuan ?? $medicine->kemasan_satuan,
                                'tanggal_beli' => $tanggalBeli,
                                'catatan' => $catatan,
                                'foto_nota' => $fotoNotaPath,
                            ]);
                        }

                        $unitHarga = $cleanHarga > 0 ? $cleanHarga : (int) ($medicine->harga ?? 0);
                        $nominal = $unitHarga * $jumlahBeli;
                        if ($nominal > 0) {
                            FinancialCategory::ensureCategoryHierarchy('Pembelian Obat/Pupuk', null, 'pengeluaran');
                            $ket = "Toko: {$toko}".($catatan ? " • {$catatan}" : '');
                            FinancialTransaction::create([
                                'tipe' => 'pengeluaran',
                                'kategori' => 'Pembelian Obat/Pupuk',
                                'judul' => "Pembelian {$medicine->nama}",
                                'nominal' => $nominal,
                                'tanggal' => $tanggalBeli,
                                'keterangan' => $ket,
                                'foto_nota' => $fotoNotaPath,
                            ]);
                        }
                        if ($localId) {
                            $idMappings[$localId] = $medicine->id;
                        }
                        $processedCount++;
                    }
                } elseif ($action === 'delete') {
                    $id = $data['id'] ?? null;
                    if ($id) {
                        $medicine = Medicine::find($id);
                        if ($medicine) {
                            $medicine->delete();
                            $processedCount++;
                        }
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Berhasil menyinkronkan {$processedCount} perubahan data.",
                'processed_count' => $processedCount,
                'id_mappings' => $idMappings,
                'medicines' => Medicine::latest()->get(),
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Offline sync error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses sinkronisasi: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Decode and save base64 photos to Cloudinary (or local storage fallback).
     */
    private function saveBase64Photos(array $base64List): array
    {
        $paths = [];
        foreach ($base64List as $base64) {
            if (! is_string($base64)) {
                continue;
            }

            $data = $base64;
            $extension = 'jpg';

            if (preg_match('/^data:image\/(\w+);base64,/', $base64, $type)) {
                $data = substr($base64, strpos($base64, ',') + 1);
                $ext = strtolower($type[1]);
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $extension = $ext === 'jpeg' ? 'jpg' : $ext;
                }
            }

            $binary = base64_decode($data);
            if ($binary !== false && strlen($binary) > 0) {
                $tempFile = tempnam(sys_get_temp_dir(), 'agri_med_').'.'.$extension;
                file_put_contents($tempFile, $binary);
                try {
                    $res = $this->cloudinaryService->upload($tempFile, 'pertanian/medicines');
                    if (! empty($res['url'])) {
                        $paths[] = ($res['storage_type'] ?? '') === 'cloudinary' ? $res['url'] : ($res['public_id'] ?? $res['url']);
                    }
                } catch (\Throwable $e) {
                    Log::warning('Gagal upload foto obat base64: '.$e->getMessage());
                } finally {
                    if (file_exists($tempFile)) {
                        @unlink($tempFile);
                    }
                }
            }
        }

        return $paths;
    }
}
