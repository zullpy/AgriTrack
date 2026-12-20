<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use App\Models\CropActivity;
use App\Models\CropHarvest;
use App\Models\PlantCatalog;
use App\Services\CloudinaryService;
use App\Services\ImageCompressionService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\View\View;

class KalenderHstController extends Controller
{
    public function __construct(
        protected ImageCompressionService $compressionService,
        protected CloudinaryService $cloudinaryService
    ) {}

    public function index(Request $request): View
    {
        // Parameter Bulan & Tahun
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);

        if ($month < 1 || $month > 12) {
            $month = now()->month;
        }
        if ($year < 2000 || $year > 2100) {
            $year = now()->year;
        }

        $currentMonth = Carbon::createFromDate($year, $month, 1)->startOfDay();
        $prevMonth = $currentMonth->copy()->subMonth();
        $nextMonth = $currentMonth->copy()->addMonth();

        $startOfMonth = $currentMonth->copy()->startOfMonth();
        $endOfMonth = $currentMonth->copy()->endOfMonth();

        // Kalender grid dimulai Senin (Carbon::MONDAY)
        $calendarStart = $startOfMonth->copy()->startOfWeek(Carbon::MONDAY);
        $calendarEnd = $endOfMonth->copy()->endOfWeek(Carbon::SUNDAY);

        $isHss = $request->is('kalender-hss*') || $request->input('tipe') === 'hss';
        $cropScope = $isHss ? 'hss' : 'hst';

        // Ambil tanaman aktif beserta kegiatannya dan riwayat panen
        $activeCrops = Crop::$cropScope()->active()->with(['activities', 'harvests'])->get();

        // Ambil tanaman yang memiliki riwayat panen (dipisah per tanaman)
        $cropsWithHarvests = Crop::$cropScope()->whereHas('harvests')
            ->with(['harvests' => function ($query) {
                $query->orderBy('panen_ke');
            }])
            ->latest('updated_at')
            ->get();

        $totalHarvestCount = CropHarvest::whereHas('crop', function ($query) use ($cropScope) {
            $query->$cropScope();
        })->count();

        // Ambil riwayat tanaman sudah dipanen / diakhiri
        $harvestedCrops = Crop::$cropScope()->harvested()
            ->with(['activities', 'harvests'])
            ->latest('tanggal_panen')
            ->paginate(10, ['*'], 'history_page')
            ->withQueryString();

        // Batas maksimal HST tanaman aktif yang ditampilkan harian di kalender adalah sampai besok
        $maxDisplayDate = now()->addDay()->endOfDay();

        // Buat struktur grid hari kalender
        $calendarDays = [];
        $cursor = $calendarStart->copy();

        while ($cursor->lte($calendarEnd)) {
            $dayDate = $cursor->copy();
            $dateString = $dayDate->toDateString();

            // Kumpulkan tanaman yang berjalan pada tanggal ini (hanya sampai besok)
            $dayCrops = [];
            if ($dayDate->lte($maxDisplayDate)) {
                foreach ($activeCrops as $crop) {
                    $hstOnDay = $crop->getHstOnDate($dayDate);
                    if ($hstOnDay !== null) {
                        $dayCrops[] = [
                            'crop' => $crop,
                            'hst' => $hstOnDay,
                        ];
                    }
                }
            }

            // Kumpulkan kegiatan yang jatuh tempo pada tanggal ini
            $dayActivities = [];
            foreach ($activeCrops as $crop) {
                foreach ($crop->activities as $act) {
                    $targetDate = $act->target_date;
                    if ($targetDate && $targetDate->toDateString() === $dateString) {
                        $dayActivities[] = [
                            'activity' => $act,
                            'crop' => $crop,
                        ];
                    }
                }
            }

            $calendarDays[] = [
                'date' => $dayDate,
                'dayNumber' => $dayDate->day,
                'isCurrentMonth' => $dayDate->month === $month,
                'isToday' => $dayDate->isToday(),
                'isTomorrow' => $dayDate->isTomorrow(),
                'crops' => $dayCrops,
                'activities' => $dayActivities,
            ];

            $cursor->addDay();
        }

        // Pecah jadi baris-baris minggu
        $calendarWeeks = array_chunk($calendarDays, 7);

        // Hitung kegiatan jatuh tempo minggu ini (HST <= saat ini dan status belum)
        $dueThisWeekCount = 0;
        foreach ($activeCrops as $crop) {
            foreach ($crop->activities as $act) {
                if ($act->status === 'Belum' && $crop->current_hst >= $act->target_hst) {
                    $dueThisWeekCount++;
                }
            }
        }

        // Ambil tanaman yang memiliki catatan aplikasi obat atau total biaya obat (aktif maupun riwayat)
        $cropsWithMedicines = Crop::$cropScope()->with(['activities' => function ($query) {
            $query->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->whereNotNull('aplikasi_obat')->where('aplikasi_obat', '!=', '');
                })->orWhere('total_biaya_obat', '>', 0);
            })->orderBy('target_hst');
        }])
            ->whereHas('activities', function ($query) {
                $query->where(function ($q) {
                    $q->where(function ($sub) {
                        $sub->whereNotNull('aplikasi_obat')->where('aplikasi_obat', '!=', '');
                    })->orWhere('total_biaya_obat', '>', 0);
                });
            })
            ->latest('tanggal_tanam')
            ->get();

        $overallMedicineSummary = [
            'total_biaya' => 0.0,
            'formatted_total_biaya' => 'Rp 0',
            'total_tank' => 0.0,
            'formatted_total_tank' => '0 Tank',
            'total_aplikasi' => 0,
            'total_jenis_obat' => 0,
            'crop_summaries' => [],
        ];

        $uniqueMedicinesAll = [];
        foreach ($cropsWithMedicines as $cropItem) {
            $sum = $cropItem->medicine_summary;
            if ($sum['total_aplikasi_count'] > 0 || ! empty($sum['items'])) {
                $overallMedicineSummary['crop_summaries'][$cropItem->id] = $sum;
                $overallMedicineSummary['total_biaya'] += $sum['total_biaya'];
                $overallMedicineSummary['total_tank'] += $sum['total_tank_count'];
                $overallMedicineSummary['total_aplikasi'] += $sum['total_aplikasi_count'];
                foreach ($sum['items'] as $item) {
                    $uniqueMedicinesAll[strtolower($item['nama'])] = true;
                }
            }
        }

        $overallMedicineSummary['total_jenis_obat'] = count($uniqueMedicinesAll);
        $overallMedicineSummary['formatted_total_biaya'] = $overallMedicineSummary['total_biaya'] > 0
            ? 'Rp '.number_format($overallMedicineSummary['total_biaya'], 0, ',', '.')
            : 'Rp 0';
        $fmtOverallTank = (float) $overallMedicineSummary['total_tank'] == (int) $overallMedicineSummary['total_tank']
            ? (string) (int) $overallMedicineSummary['total_tank']
            : (string) round($overallMedicineSummary['total_tank'], 1);
        $overallMedicineSummary['formatted_total_tank'] = $fmtOverallTank.' Tank';

        return view('kalender-hst.index', compact(
            'calendarWeeks',
            'currentMonth',
            'prevMonth',
            'nextMonth',
            'activeCrops',
            'cropsWithHarvests',
            'totalHarvestCount',
            'harvestedCrops',
            'dueThisWeekCount',
            'cropsWithMedicines',
            'overallMedicineSummary',
            'isHss'
        ));
    }

    public function storeCrop(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'nama_tanaman' => 'required|string|max:255',
            'varietas' => 'nullable|string|max:255',
            'emoji' => 'nullable|string|max:16',
            'populasi' => 'nullable|string|max:255',
            'tanggal_tanam' => 'required|date',
            'catatan' => 'nullable|string|max:1000',
            'tipe' => 'nullable|string|in:hst,hss',
        ]);

        $isHss = ($validated['tipe'] ?? null) === 'hss' || $request->is('kalender-hss*');
        $validated['tipe'] = $isHss ? 'hss' : 'hst';
        $validated['status'] = $isHss ? 'Sedang Disemai' : 'Sedang Ditanam';

        $createdCrop = Crop::create($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $isHss ? 'Data tanaman semai baru berhasil ditambahkan.' : 'Data tanaman baru berhasil ditambahkan.',
                'crop' => $createdCrop,
            ], 201);
        }

        if ($isHss) {
            return redirect('/kalender-hss?tab=aktif')->with('success', 'Data tanaman semai baru berhasil ditambahkan.');
        }

        return redirect('/kalender-hst?tab=aktif')->with('success', 'Data tanaman baru berhasil ditambahkan.');
    }

    public function updateCrop(Request $request, Crop $crop): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'nama_tanaman' => 'required|string|max:255',
            'varietas' => 'nullable|string|max:255',
            'emoji' => 'nullable|string|max:16',
            'populasi' => 'nullable|string|max:255',
            'tanggal_tanam' => 'required|date',
            'catatan' => 'nullable|string|max:1000',
            'tipe' => 'nullable|string|in:hst,hss',
        ]);

        $crop->update($validated);

        $label = $crop->is_hss ? 'tanaman semai' : 'tanaman';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Informasi {$label} berhasil diperbarui.",
                'crop' => $crop->fresh(),
            ]);
        }

        return redirect()->back()->with('success', "Informasi {$label} berhasil diperbarui.");
    }

    public function destroyCrop(Request $request, Crop $crop): RedirectResponse|JsonResponse
    {
        $id = $crop->id;
        $nama = $crop->nama_tanaman;
        $status = $crop->status;
        $isHss = $crop->is_hss;

        // Bersihkan file fisik foto kegiatan tanaman ini
        foreach ($crop->activities as $act) {
            foreach ($act->foto_urls as $url) {
                $this->cloudinaryService->deleteImage($url);
            }
        }

        $crop->delete();

        // Bersihkan catalog stub otomatis jika tidak memiliki panduan (0 guides) dan bukan katalog bawaan
        if (! Crop::where('nama_tanaman', $nama)->exists()) {
            $orphanCatalog = PlantCatalog::where('name', $nama)
                ->orWhere('key', \Str::slug($nama, '_'))
                ->first();

            if ($orphanCatalog && $orphanCatalog->guides()->count() === 0 && ! in_array($orphanCatalog->key, ['timun', 'cabe', 'jagung'])) {
                $orphanCatalog->delete();
            }
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Tanaman {$nama} berhasil dihapus.",
                'id' => $id,
            ]);
        }

        $tab = $request->input('redirect_tab') ?? $request->input('tab') ?? (in_array($status, ['Sudah Dipanen', 'Diakhiri', 'Sudah Pindah Tanam']) ? 'riwayat' : 'aktif');
        $base = $isHss ? '/kalender-hss' : '/kalender-hst';

        return redirect("{$base}?tab={$tab}")->with('success', "Tanaman {$nama} berhasil dihapus.");
    }

    public function getBiayaObatPanen(Request $request, Crop $crop): JsonResponse
    {
        $tanggalPanen = $request->input('tanggal_panen', now()->toDateString());
        $calculated = $crop->calculateBiayaObatUntilDate($tanggalPanen);

        $latestBenih = $crop->latest_modal_benih;
        $formattedBenih = $latestBenih ? (str_starts_with($latestBenih, 'Rp') ? $latestBenih : 'Rp '.$latestBenih) : null;

        return response()->json([
            'success' => true,
            'crop_id' => $crop->id,
            'tanggal_panen' => $tanggalPanen,
            'hst_saat_panen' => $calculated['max_hst'],
            'total_biaya_obat' => $calculated['total_biaya'],
            'formatted_biaya_obat' => $calculated['total_biaya'] > 0 ? number_format($calculated['total_biaya'], 0, ',', '.') : '0',
            'total_aplikasi_count' => $calculated['total_aplikasi_count'],
            'modal_benih_saran' => $latestBenih ? preg_replace('/[^0-9]/', '', (string) $latestBenih) : null,
            'formatted_modal_benih_saran' => $formattedBenih,
        ]);
    }

    public function markAsHarvested(Request $request, Crop $crop): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'tanggal_panen' => 'required|date|after_or_equal:'.$crop->tanggal_tanam->toDateString(),
            'total_panen' => 'nullable|string|max:255',
            'harga_panen' => 'nullable|string|max:255',
            'total_harga_kotor' => 'nullable|string|max:255',
            'ongkos_panen' => 'nullable|string|max:255',
            'modal_benih' => 'nullable|string|max:255',
            'biaya_obat' => 'nullable|string|max:255',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $plantDate = Carbon::parse($crop->tanggal_tanam)->startOfDay();
        $harvestDate = Carbon::parse($validated['tanggal_panen'])->startOfDay();
        $hstSaatPanen = max(0, (int) $plantDate->diffInDays($harvestDate));
        $panenKe = $crop->harvests()->count() + 1;

        $totalHargaKotor = $validated['total_harga_kotor'] ?? null;
        if (empty($totalHargaKotor) && ! empty($validated['total_panen']) && ! empty($validated['harga_panen'])) {
            $totalStr = str_replace(',', '.', (string) $validated['total_panen']);
            if (preg_match('/[0-9]+(?:\.[0-9]+)?/', $totalStr, $matches)) {
                $qty = (float) $matches[0];
                $unitPrice = (float) preg_replace('/[^0-9]/', '', (string) $validated['harga_panen']);
                if ($qty > 0 && $unitPrice > 0) {
                    $totalHargaKotor = number_format($qty * $unitPrice, 0, ',', '.');
                }
            }
        }

        $createdHarvest = $crop->harvests()->create([
            'panen_ke' => $panenKe,
            'tanggal_panen' => $validated['tanggal_panen'],
            'hst_saat_panen' => $hstSaatPanen,
            'total_panen' => $validated['total_panen'] ?? null,
            'harga_panen' => $validated['harga_panen'] ?? null,
            'total_harga_kotor' => $totalHargaKotor,
            'ongkos_panen' => $validated['ongkos_panen'] ?? null,
            'modal_benih' => $validated['modal_benih'] ?? null,
            'biaya_obat' => $validated['biaya_obat'] ?? null,
            'catatan' => $validated['catatan'] ?? null,
        ]);

        $panenNotes = [];
        if (! empty($validated['total_panen'])) {
            $panenNotes[] = 'Total: '.$validated['total_panen'];
        }
        if (! empty($validated['harga_panen'])) {
            $panenNotes[] = 'Harga: '.$validated['harga_panen'];
        }
        if (! empty($totalHargaKotor)) {
            $panenNotes[] = 'Kotor: '.(str_starts_with($totalHargaKotor, 'Rp') ? $totalHargaKotor : 'Rp '.$totalHargaKotor);
        }
        if (! empty($validated['ongkos_panen'])) {
            $panenNotes[] = 'Ongkos Panen: '.(str_starts_with($validated['ongkos_panen'], 'Rp') ? $validated['ongkos_panen'] : 'Rp '.$validated['ongkos_panen']);
        }
        if (! empty($validated['modal_benih'])) {
            $panenNotes[] = 'Modal Benih: '.(str_starts_with($validated['modal_benih'], 'Rp') ? $validated['modal_benih'] : 'Rp '.$validated['modal_benih']);
        }
        if (! empty($validated['biaya_obat'])) {
            $panenNotes[] = 'Biaya Obat: '.(str_starts_with($validated['biaya_obat'], 'Rp') ? $validated['biaya_obat'] : 'Rp '.$validated['biaya_obat']);
        }
        if (! empty($validated['catatan'])) {
            $panenNotes[] = $validated['catatan'];
        }
        $panenCatatanStr = ! empty($panenNotes) ? implode(' • ', $panenNotes) : null;

        $lbl = $crop->is_hss ? 'HSS' : 'HST';
        $newCatatan = $crop->catatan;
        if ($panenCatatanStr) {
            $newCatatan = $newCatatan ? ($newCatatan."\n[Panen ke-{$panenKe} - {$lbl} {$hstSaatPanen}]: ".$panenCatatanStr) : "[Panen ke-{$panenKe} - {$lbl} {$hstSaatPanen}]: ".$panenCatatanStr;
        }

        $crop->update([
            'total_panen' => $validated['total_panen'] ?? $crop->total_panen,
            'harga_panen' => $validated['harga_panen'] ?? $crop->harga_panen,
            'total_harga_kotor' => $totalHargaKotor ?? $crop->total_harga_kotor,
            'ongkos_panen' => $validated['ongkos_panen'] ?? $crop->ongkos_panen,
            'modal_benih' => $validated['modal_benih'] ?? $crop->modal_benih,
            'biaya_obat' => $validated['biaya_obat'] ?? $crop->biaya_obat,
            'catatan' => $newCatatan,
        ]);

        $labelHst = $crop->is_hss ? "HSS {$hstSaatPanen}" : "HST {$hstSaatPanen}";
        $successMsg = $crop->is_hss
            ? "Pencatatan panen bibit / semai untuk tanaman {$crop->nama_tanaman} berhasil dicatat ({$labelHst})."
            : "Panen ke-{$panenKe} untuk tanaman {$crop->nama_tanaman} berhasil dicatat ({$labelHst}).";

        if ($request->expectsJson() || $request->ajax()) {
            $harvestPayload = $createdHarvest->fresh();
            $harvestPayload->append([
                'numeric_harga_kotor',
                'formatted_harga_kotor',
                'numeric_ongkos_panen',
                'formatted_ongkos_panen',
                'numeric_modal_benih',
                'formatted_modal_benih',
                'numeric_biaya_obat',
                'formatted_biaya_obat',
                'numeric_total_biaya',
                'formatted_total_biaya',
                'numeric_pendapatan_bersih',
                'formatted_pendapatan_bersih',
            ]);

            $cropPayload = $crop->fresh('harvests');
            $cropPayload->makeHidden('harvests')->append([
                'harvest_count',
                'next_harvest_number',
                'total_pendapatan_kotor',
                'formatted_total_pendapatan_kotor',
                'total_biaya_panen',
                'total_pendapatan_bersih',
                'formatted_total_pendapatan_bersih',
            ]);

            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'crop' => $cropPayload,
                'harvest' => $harvestPayload,
            ]);
        }

        if ($request->header('referer') && (str_contains($request->header('referer'), '/kalender-hst/tanaman/') || str_contains($request->header('referer'), '/kalender-hss/tanaman/'))) {
            return redirect()->back()->with('success', $successMsg);
        }

        $base = $crop->is_hss ? '/kalender-hss' : '/kalender-hst';

        return redirect("{$base}?tab=panen")->with('success', $successMsg.' Data telah dimasukkan ke Riwayat Panen.');
    }

    public function endCrop(Request $request, Crop $crop): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'tanggal_akhir' => 'required|date|after_or_equal:'.$crop->tanggal_tanam->toDateString(),
            'alasan' => 'nullable|string|max:255',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $plantDate = Carbon::parse($crop->tanggal_tanam)->startOfDay();
        $endDate = Carbon::parse($validated['tanggal_akhir'])->startOfDay();
        $totalHst = (int) $plantDate->diffInDays($endDate);

        $endNotes = [];
        if (! empty($validated['alasan'])) {
            $endNotes[] = 'Alasan: '.$validated['alasan'];
        }
        if (! empty($validated['catatan'])) {
            $endNotes[] = $validated['catatan'];
        }
        $endCatatanStr = ! empty($endNotes) ? implode(' • ', $endNotes) : 'Diakhiri';

        $newCatatan = $crop->catatan;
        $newCatatan = $newCatatan ? ($newCatatan."\n[Diakhiri]: ".$endCatatanStr) : '[Diakhiri]: '.$endCatatanStr;

        $finalStatus = $crop->harvests()->count() > 0 ? 'Sudah Dipanen' : 'Diakhiri';

        $crop->update([
            'status' => $finalStatus,
            'tanggal_panen' => $validated['tanggal_akhir'],
            'total_hst_panen' => $totalHst,
            'catatan' => $newCatatan,
        ]);

        $labelHari = $crop->is_hss ? "HSS {$totalHst}" : "HST {$totalHst}";
        $labelRiwayat = $crop->is_hss ? 'Riwayat Semai' : 'Riwayat Tanaman';
        $base = $crop->is_hss ? '/kalender-hss' : '/kalender-hst';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Tanaman {$crop->nama_tanaman} telah diakhiri pada {$labelHari} dan masuk ke {$labelRiwayat}. Seluruh kalender dan log perawatannya tetap tersimpan.",
                'crop' => $crop->fresh(),
            ]);
        }

        return redirect("{$base}?tab=riwayat")->with('success', "Tanaman {$crop->nama_tanaman} telah diakhiri pada {$labelHari} dan masuk ke {$labelRiwayat}. Seluruh kalender dan log perawatannya tetap tersimpan.");
    }

    public function pindahTanam(Request $request, Crop $crop): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'tanggal_tanam' => 'required|date',
            'populasi' => 'nullable|string|max:255',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $plantDate = Carbon::parse($crop->tanggal_tanam)->startOfDay();
        $tanamDate = Carbon::parse($validated['tanggal_tanam'])->startOfDay();
        $totalHss = max(0, (int) $plantDate->diffInDays($tanamDate));

        $crop->update([
            'status' => 'Sudah Pindah Tanam',
            'tanggal_panen' => $validated['tanggal_tanam'],
            'total_hst_panen' => $totalHss,
            'catatan' => trim(($crop->catatan ? $crop->catatan."\n" : '')."[Mulai Tanam ke Lahan HST]: Tanggal {$validated['tanggal_tanam']} (HSS {$totalHss}). ".($validated['catatan'] ?? '')),
        ]);

        $newCrop = Crop::create([
            'nama_tanaman' => $crop->nama_tanaman,
            'varietas' => $crop->varietas,
            'emoji' => $crop->attributes['emoji'] ?? null,
            'populasi' => $validated['populasi'] ?: $crop->populasi,
            'tanggal_tanam' => $validated['tanggal_tanam'],
            'status' => 'Sedang Ditanam',
            'tipe' => 'hst',
            'catatan' => "Berasal dari bibit semai {$crop->nama_tanaman} (Selesai pada HSS {$totalHss}). ".($validated['catatan'] ?? ''),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Tanaman semai {$crop->nama_tanaman} berhasil dipindahkan ke Riwayat Semai dan kini mulai ditanam di Kalender HST (0 HST)!",
                'redirect_url' => "/kalender-hst/tanaman/{$newCrop->id}",
                'new_crop' => $newCrop,
            ]);
        }

        return redirect("/kalender-hst/tanaman/{$newCrop->id}")
            ->with('success', "Tanaman semai {$crop->nama_tanaman} berhasil dipindahkan ke Riwayat Semai dan kini mulai ditanam di Kalender HST (0 HST)!");
    }

    public function showCrop(Request $request, Crop $crop): View
    {
        $crop->load([
            'activities' => function ($query) {
                $query->orderBy('target_hst')->orderBy('id');
            },
            'harvests' => function ($query) {
                $query->orderBy('panen_ke');
            },
        ]);

        $crop->activities->each(fn ($act) => $act->setRelation('crop', $crop));

        $currentHst = $crop->current_hst;
        $plantDate = Carbon::parse($crop->tanggal_tanam)->startOfDay();

        $activitiesByHst = $crop->activities->groupBy('target_hst');
        $harvestsByHst = $crop->harvests->groupBy('hst_saat_panen');
        $maxActivityHst = (int) ($crop->activities->max('target_hst') ?? 0);
        $maxHarvestHst = (int) ($crop->harvests->max('hst_saat_panen') ?? 0);

        $sessionKey = "crop_{$crop->id}_limit_hst";
        $cookieKey = "crop_{$crop->id}_limit_hst";

        $isHss = $crop->is_hss;
        $isActive = in_array($crop->status, ['Sedang Ditanam', 'Sedang Disemai']);

        // Tentukan batas atas HST/HSS yang ditampilkan dalam tabel
        if (! $isActive) {
            $harvestHst = (int) ($crop->total_hst_panen ?? 0);
            $maxRowHst = max($harvestHst, $maxActivityHst, $maxHarvestHst);
        } else {
            if ($request->has('limit_hst')) {
                $requestedLimit = $request->input('limit_hst');
                if ($requestedLimit === 'reset' || $requestedLimit === 'besok') {
                    $maxRowHst = $currentHst + 1;
                    session()->forget($sessionKey);
                    Cookie::queue(Cookie::forget($cookieKey));
                } elseif (is_numeric($requestedLimit)) {
                    $maxRowHst = max(0, (int) $requestedLimit);
                    session([$sessionKey => $maxRowHst]);
                    Cookie::queue($cookieKey, (string) $maxRowHst, 60 * 24 * 30);
                } else {
                    $maxRowHst = $currentHst + 1;
                }
            } else {
                $savedLimit = session($sessionKey, $request->cookie($cookieKey));
                if ($savedLimit !== null && is_numeric($savedLimit)) {
                    $maxRowHst = max((int) $savedLimit, $currentHst + 1);
                } else {
                    $maxRowHst = $currentHst + 1;
                }
            }

            // Pastikan baris kegiatan & panen terjadwal tetap terlihat dalam rentang tabel
            if ($maxActivityHst > $maxRowHst) {
                $maxRowHst = $maxActivityHst;
            }
            if ($maxHarvestHst > $maxRowHst) {
                $maxRowHst = $maxHarvestHst;
            }
        }

        $tableRows = [];
        for ($hst = 0; $hst <= $maxRowHst; $hst++) {
            $dayDate = $plantDate->copy()->addDays($hst);
            $isToday = $isActive && $dayDate->isToday();
            $isTomorrow = $isActive && $dayDate->isTomorrow();
            $isHarvestDay = (! $isActive && $hst === (int) $crop->total_hst_panen);
            $isPast = $isActive ? ($dayDate->lt(now()->startOfDay())) : true;

            $tableRows[] = [
                'hst' => $hst,
                'date' => $dayDate,
                'is_today' => $isToday,
                'is_tomorrow' => $isTomorrow,
                'is_past' => $isPast,
                'is_harvest' => $isHarvestDay,
                'is_planting_day' => ($hst === 0),
                'activities' => $activitiesByHst->get($hst, collect()),
                'harvests' => $harvestsByHst->get($hst, collect()),
            ];
        }

        $totalActivities = $crop->activities->count();
        $completedActivities = $crop->activities->where('status', 'Selesai')->count();
        $pendingActivities = $totalActivities - $completedActivities;
        $completionRate = $totalActivities > 0 ? (int) round(($completedActivities / $totalActivities) * 100) : 0;

        $otherActiveCrops = Crop::active()
            ->where(function ($q) use ($crop) {
                if ($crop->is_hss) {
                    $q->where('tipe', 'hss');
                } else {
                    $q->where(fn ($sub) => $sub->where('tipe', 'hst')->orWhereNull('tipe'));
                }
            })
            ->where('id', '!=', $crop->id)
            ->orderBy('nama_tanaman')
            ->get();

        $medicineSummary = $crop->medicine_summary;

        return view('kalender-hst.show', compact(
            'crop',
            'currentHst',
            'maxRowHst',
            'tableRows',
            'medicineSummary',
            'otherActiveCrops',
            'totalActivities',
            'completedActivities',
            'pendingActivities',
            'completionRate',
            'isHss'
        ));
    }

    public function storeActivity(Request $request, Crop $crop): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'metode_aplikasi' => 'nullable|string|in:Semprot,Kocor,Tabur',
            'wadah_kocor' => 'nullable|integer|in:15,60,150',
            'takaran_tabur' => 'nullable|string|in:1_sdm_rata,1_sdm_munjung,1_sdt_rata,1_sdt_munjung',
            'populasi_target' => 'nullable|numeric|min:0|max:9999999',
            'dosis_per_tanaman' => 'nullable|numeric|min:0|max:99999',
            'aplikasi_obat' => 'nullable|string|max:2000',
            'jumlah_tank' => 'nullable|numeric|min:0|max:999',
            'total_biaya_obat' => 'nullable|numeric|min:0',
            'sasaran' => 'nullable|string|max:500',
            'keterangan' => 'nullable|string|max:1000',
            'target_hst' => 'nullable|integer|min:0',
            'status' => 'nullable|string|in:Belum,Selesai',
            'tanggal_kegiatan' => 'nullable|date',
            'catatan' => 'nullable|string|max:1000',
            'foto_kegiatan' => 'nullable',
            'foto_kegiatan.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'other_crop_ids' => 'nullable|array',
            'other_crop_ids.*' => 'integer|exists:crops,id',
            'apply_mode' => 'nullable|string|in:each,split',
        ], [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'populasi_target.numeric' => 'Populasi target harus berupa angka.',
            'populasi_target.min' => 'Populasi target tidak boleh kurang dari :min.',
            'dosis_per_tanaman.numeric' => 'Dosis per tanaman harus berupa angka.',
            'dosis_per_tanaman.min' => 'Dosis per tanaman tidak boleh kurang dari :min.',
            'jumlah_tank.numeric' => 'Jumlah tangki harus berupa angka.',
            'jumlah_tank.min' => 'Jumlah tangki tidak boleh kurang dari :min.',
            'total_biaya_obat.numeric' => 'Total biaya obat harus berupa angka.',
            'total_biaya_obat.min' => 'Total biaya obat tidak boleh kurang dari :min.',
            'target_hst.integer' => 'Target HST harus berupa angka bulat.',
            'target_hst.min' => 'Target HST tidak boleh kurang dari :min.',
        ]);

        $plantDate = Carbon::parse($crop->tanggal_tanam)->startOfDay();

        // Hitung target_hst otomatis jika tanggal_kegiatan yang diisi, atau gunakan target_hst
        if ($request->filled('target_hst')) {
            $targetHst = (int) $request->input('target_hst');
        } elseif ($request->filled('tanggal_kegiatan')) {
            $activityDate = Carbon::parse($request->input('tanggal_kegiatan'))->startOfDay();
            $targetHst = max(0, (int) $plantDate->diffInDays($activityDate, false));
        } else {
            $targetHst = $crop->current_hst;
        }

        $metodeAplikasi = $request->input('metode_aplikasi', 'Semprot');
        $rawPopulasi = $request->filled('populasi_target') ? (float) $request->input('populasi_target') : null;
        $populasiTarget = ($rawPopulasi !== null && $rawPopulasi > 0)
            ? $rawPopulasi
            : ($crop->numeric_populasi ?: null);
        $rawDosis = $request->filled('dosis_per_tanaman') ? (float) $request->input('dosis_per_tanaman') : null;
        $dosisPerTanaman = ($rawDosis !== null && $rawDosis > 0) ? $rawDosis : null;
        $keteranganFinal = $validated['keterangan'] ?? $validated['catatan'] ?? null;
        $rawTank = $request->filled('jumlah_tank') ? (float) $request->input('jumlah_tank') : null;
        $jumlahTank = ($rawTank !== null && $rawTank > 0) ? $rawTank : 1.0;
        $totalBiayaObat = $request->filled('total_biaya_obat') ? (float) $request->input('total_biaya_obat') : null;

        // Ambil dan validasi jumlah file foto (maksimal 5 foto)
        $fotoFiles = [];
        if ($request->hasFile('foto_kegiatan')) {
            $rawFiles = $request->file('foto_kegiatan');
            $fotoFiles = is_array($rawFiles) ? $rawFiles : [$rawFiles];
        }

        if (count($fotoFiles) > 5) {
            $photoErr = 'Maksimal 5 foto per kegiatan. Anda memilih '.count($fotoFiles).' foto.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => $photoErr,
                    'errors' => ['foto_kegiatan' => [$photoErr]],
                ], 422);
            }

            return redirect()->back()
                ->withErrors(['foto_kegiatan' => $photoErr])
                ->withInput();
        }

        // Kompresi setiap foto dan upload ke Cloudinary (atau storage lokal sebagai fallback)
        $uploadedPhotos = [];
        foreach ($fotoFiles as $file) {
            if ($file && $file->isValid()) {
                $compressed = $this->compressionService->compress($file);
                $uploaded = $this->cloudinaryService->upload($compressed['path']);

                // Bersihkan file sementara hasil kompresi
                if (file_exists($compressed['path'])) {
                    @unlink($compressed['path']);
                }

                $uploadedPhotos[] = [
                    'url' => $uploaded['url'],
                    'public_id' => $uploaded['public_id'],
                    'storage_type' => $uploaded['storage_type'],
                ];
            }
        }

        if ($request->filled('status') && in_array($request->input('status'), ['Belum', 'Selesai'], true)) {
            $status = $request->input('status');
        } else {
            $status = (! empty($validated['aplikasi_obat']) || ($totalBiayaObat !== null && $totalBiayaObat > 0)) ? 'Selesai' : 'Belum';
        }

        $wadahKocor = $metodeAplikasi === 'Kocor' && ! empty($validated['wadah_kocor']) ? (int) $validated['wadah_kocor'] : null;
        $takaranTabur = $metodeAplikasi === 'Tabur' && ! empty($validated['takaran_tabur']) ? $validated['takaran_tabur'] : null;
        if ($metodeAplikasi === 'Semprot') {
            $dosisPerTanaman = null;
        }

        $applyMode = $request->input('apply_mode', 'each');
        $otherCropIds = array_values(array_unique(array_filter(
            (array) $request->input('other_crop_ids', []),
            fn ($id) => (int) $id !== (int) $crop->id
        )));
        $otherCrops = ! empty($otherCropIds)
            ? Crop::active()->whereIn('id', $otherCropIds)->get()
            : collect();

        $totalTargets = 1 + $otherCrops->count();
        $isSplit = ($applyMode === 'split' && $totalTargets > 1);
        $usesTank = in_array($metodeAplikasi, ['Semprot', 'Kocor'], true);

        $primaryTank = $usesTank
            ? ($isSplit ? max(0.01, round($jumlahTank / $totalTargets, 2)) : $jumlahTank)
            : 1.0;
        $otherTank = $primaryTank;

        $primaryBiaya = $totalBiayaObat;
        $otherBiaya = $totalBiayaObat;
        if ($isSplit && $totalBiayaObat !== null && $totalBiayaObat > 0) {
            if ($totalBiayaObat == floor($totalBiayaObat)) {
                $otherBiaya = (float) floor($totalBiayaObat / $totalTargets);
                $remainder = (float) ($totalBiayaObat - ($otherBiaya * $totalTargets));
                $primaryBiaya = $otherBiaya + $remainder;
            } else {
                $otherBiaya = round($totalBiayaObat / $totalTargets, 2);
                $primaryBiaya = round($totalBiayaObat - ($otherBiaya * $otherCrops->count()), 2);
            }
        }

        $createdActivity = $crop->activities()->create([
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'metode_aplikasi' => $metodeAplikasi,
            'wadah_kocor' => $wadahKocor,
            'takaran_tabur' => $takaranTabur,
            'populasi_target' => $populasiTarget,
            'dosis_per_tanaman' => $dosisPerTanaman,
            'aplikasi_obat' => $validated['aplikasi_obat'] ?? null,
            'jumlah_tank' => $primaryTank,
            'total_biaya_obat' => $primaryBiaya,
            'sasaran' => $validated['sasaran'] ?? null,
            'target_hst' => $targetHst,
            'status' => $status,
            'tanggal_selesai' => $status === 'Selesai' ? now() : null,
            'keterangan' => $keteranganFinal,
            'catatan' => $keteranganFinal,
            'foto_kegiatan' => ! empty($uploadedPhotos) ? $uploadedPhotos : null,
        ]);

        // Terapkan kegiatan ke tanaman lain yang dipilih
        $appliedOtherCrops = [];
        if ($otherCrops->isNotEmpty()) {
            $activityDate = $request->filled('tanggal_kegiatan')
                ? Carbon::parse($request->input('tanggal_kegiatan'))->startOfDay()
                : ($request->filled('target_hst')
                    ? $plantDate->copy()->addDays((int) $request->input('target_hst'))
                    : now()->startOfDay());

            foreach ($otherCrops as $otherCrop) {
                $otherPlantDate = Carbon::parse($otherCrop->tanggal_tanam)->startOfDay();
                $otherHst = max(0, (int) $otherPlantDate->diffInDays($activityDate, false));
                $otherPopulasiTarget = $otherCrop->numeric_populasi ?: $populasiTarget;

                $otherCrop->activities()->create([
                    'nama_kegiatan' => $validated['nama_kegiatan'],
                    'metode_aplikasi' => $metodeAplikasi,
                    'wadah_kocor' => $wadahKocor,
                    'takaran_tabur' => $takaranTabur,
                    'populasi_target' => $otherPopulasiTarget,
                    'dosis_per_tanaman' => $dosisPerTanaman,
                    'aplikasi_obat' => $validated['aplikasi_obat'] ?? null,
                    'jumlah_tank' => $otherTank,
                    'total_biaya_obat' => $otherBiaya,
                    'sasaran' => $validated['sasaran'] ?? null,
                    'target_hst' => $otherHst,
                    'status' => $status,
                    'tanggal_selesai' => $status === 'Selesai' ? now() : null,
                    'keterangan' => $keteranganFinal,
                    'catatan' => $keteranganFinal,
                    'foto_kegiatan' => ! empty($uploadedPhotos) ? $uploadedPhotos : null,
                ]);

                $appliedOtherCrops[] = $otherCrop->nama_tanaman;
            }
        }

        $labelCode = $crop->is_hss ? 'HSS' : 'HST';
        if (! empty($appliedOtherCrops)) {
            $otherNames = implode(', ', $appliedOtherCrops);
            if ($isSplit) {
                $msg = "Kegiatan '{$validated['nama_kegiatan']}' berhasil dicatat dan dibagi rata ke {$crop->nama_tanaman} dan {$otherNames}.";
            } else {
                $msg = "Kegiatan '{$validated['nama_kegiatan']}' berhasil dicatat untuk {$crop->nama_tanaman} dan diterapkan juga ke: {$otherNames}.";
            }
        } else {
            $msg = "Kegiatan '{$validated['nama_kegiatan']}' berhasil dicatat pada {$labelCode} {$targetHst}.";
        }

        if ($request->expectsJson() || $request->ajax()) {
            $freshActivity = $createdActivity->fresh();
            $freshActivity->setRelation('crop', $crop)->makeHidden('crop')->append([
                'foto_urls',
                'formatted_total_biaya_obat',
                'formatted_jumlah_tank',
                'formatted_kocor',
                'formatted_tabur',
                'formatted_biaya_per_populasi',
            ]);

            return response()->json([
                'success' => true,
                'message' => $msg,
                'activity' => $freshActivity,
                'medicine_summary' => $crop->fresh('activities')->medicine_summary,
            ], 201);
        }

        if ($request->input('redirect_to') === 'show') {
            $basePath = $crop->is_hss ? '/kalender-hss/tanaman/' : '/kalender-hst/tanaman/';

            return redirect($basePath.$crop->id)->with('success', $msg);
        }

        $fallback = $crop->is_hss ? '/kalender-hss?tab=aktif' : '/kalender-hst?tab=aktif';

        return redirect()->back(fallback: $fallback)->with('success', $msg);
    }

    public function updateActivity(Request $request, CropActivity $activity): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'metode_aplikasi' => 'nullable|string|in:Semprot,Kocor,Tabur',
            'wadah_kocor' => 'nullable|integer|in:15,60,150',
            'takaran_tabur' => 'nullable|string|in:1_sdm_rata,1_sdm_munjung,1_sdt_rata,1_sdt_munjung',
            'populasi_target' => 'nullable|numeric|min:0|max:9999999',
            'dosis_per_tanaman' => 'nullable|numeric|min:0|max:99999',
            'aplikasi_obat' => 'nullable|string|max:2000',
            'jumlah_tank' => 'nullable|numeric|min:0|max:999',
            'total_biaya_obat' => 'nullable|numeric|min:0',
            'sasaran' => 'nullable|string|max:500',
            'keterangan' => 'nullable|string|max:1000',
            'target_hst' => 'required|integer|min:0',
            'catatan' => 'nullable|string|max:1000',
            'foto_kegiatan' => 'nullable',
            'foto_kegiatan.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'deleted_photos' => 'nullable|array',
            'deleted_photos.*' => 'string',
        ], [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'populasi_target.numeric' => 'Populasi target harus berupa angka.',
            'populasi_target.min' => 'Populasi target tidak boleh kurang dari :min.',
            'dosis_per_tanaman.numeric' => 'Dosis per tanaman harus berupa angka.',
            'dosis_per_tanaman.min' => 'Dosis per tanaman tidak boleh kurang dari :min.',
            'jumlah_tank.numeric' => 'Jumlah tangki harus berupa angka.',
            'jumlah_tank.min' => 'Jumlah tangki tidak boleh kurang dari :min.',
            'total_biaya_obat.numeric' => 'Total biaya obat harus berupa angka.',
            'total_biaya_obat.min' => 'Total biaya obat tidak boleh kurang dari :min.',
            'target_hst.required' => 'Target HST wajib diisi.',
            'target_hst.integer' => 'Target HST harus berupa angka bulat.',
            'target_hst.min' => 'Target HST tidak boleh kurang dari :min.',
        ]);

        $metodeAplikasi = $request->input('metode_aplikasi', $activity->metode_aplikasi ?? 'Semprot');
        $rawPopulasi = $request->filled('populasi_target') ? (float) $request->input('populasi_target') : null;
        $populasiTarget = ($rawPopulasi !== null && $rawPopulasi > 0)
            ? $rawPopulasi
            : ($activity->populasi_target ?? ($activity->crop?->numeric_populasi ?: null));
        $rawDosis = $request->filled('dosis_per_tanaman') ? (float) $request->input('dosis_per_tanaman') : null;
        $dosisPerTanaman = ($rawDosis !== null && $rawDosis > 0)
            ? $rawDosis
            : $activity->dosis_per_tanaman;
        $keteranganFinal = $validated['keterangan'] ?? $validated['catatan'] ?? null;
        $rawTank = $request->filled('jumlah_tank') ? (float) $request->input('jumlah_tank') : null;
        $jumlahTank = ($rawTank !== null && $rawTank > 0) ? $rawTank : ($activity->jumlah_tank ?? 1.0);
        $totalBiayaObat = $request->has('total_biaya_obat')
            ? ($request->filled('total_biaya_obat') ? (float) $request->input('total_biaya_obat') : null)
            : $activity->total_biaya_obat;

        // Tangani foto yang ditandai untuk dihapus dan hapus file fisiknya
        $existingPhotos = is_array($activity->foto_kegiatan) ? $activity->foto_kegiatan : [];
        $deletedTargets = $request->input('deleted_photos', []);
        if (! is_array($deletedTargets)) {
            $deletedTargets = [];
        }

        $remainingPhotos = [];
        foreach ($existingPhotos as $photoItem) {
            $photoUrl = is_array($photoItem) ? ($photoItem['url'] ?? $photoItem['public_id'] ?? '') : (string) $photoItem;
            $photoId = is_array($photoItem) ? ($photoItem['public_id'] ?? '') : '';

            $isDeleted = false;
            foreach ($deletedTargets as $target) {
                if ($target && ($target === $photoUrl || $target === $photoId || str_contains($photoUrl, $target))) {
                    $isDeleted = true;
                    break;
                }
            }

            if ($isDeleted) {
                // Hapus file fisik (baik Cloudinary maupun disk lokal)
                $this->cloudinaryService->deleteImage($photoUrl);
            } else {
                $remainingPhotos[] = $photoItem;
            }
        }

        // Tangani file foto baru yang diunggah
        $fotoFiles = [];
        if ($request->hasFile('foto_kegiatan')) {
            $rawFiles = $request->file('foto_kegiatan');
            $fotoFiles = is_array($rawFiles) ? $rawFiles : [$rawFiles];
        }

        // Validasi total foto (tersisa + baru <= 5)
        if (count($remainingPhotos) + count($fotoFiles) > 5) {
            $photoErr = 'Total foto tidak boleh lebih dari 5. Foto tersisa: '.count($remainingPhotos).', foto baru: '.count($fotoFiles).'.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => $photoErr,
                    'errors' => ['foto_kegiatan' => [$photoErr]],
                ], 422);
            }

            return redirect()->back()
                ->withErrors(['foto_kegiatan' => $photoErr])
                ->withInput();
        }

        foreach ($fotoFiles as $file) {
            if ($file && $file->isValid()) {
                $compressed = $this->compressionService->compress($file);
                $uploaded = $this->cloudinaryService->upload($compressed['path']);

                if (file_exists($compressed['path'])) {
                    @unlink($compressed['path']);
                }

                $remainingPhotos[] = [
                    'url' => $uploaded['url'],
                    'public_id' => $uploaded['public_id'],
                    'storage_type' => $uploaded['storage_type'],
                ];
            }
        }

        $wadahKocor = $metodeAplikasi === 'Kocor'
            ? (! empty($validated['wadah_kocor']) ? (int) $validated['wadah_kocor'] : ($activity->metode_aplikasi === 'Kocor' ? $activity->wadah_kocor : null))
            : null;
        $takaranTabur = $metodeAplikasi === 'Tabur'
            ? (! empty($validated['takaran_tabur']) ? $validated['takaran_tabur'] : ($activity->metode_aplikasi === 'Tabur' ? $activity->takaran_tabur : null))
            : null;
        if ($metodeAplikasi === 'Semprot') {
            $dosisPerTanaman = null;
        }

        $activity->update([
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'metode_aplikasi' => $metodeAplikasi,
            'wadah_kocor' => $wadahKocor,
            'takaran_tabur' => $takaranTabur,
            'populasi_target' => $populasiTarget,
            'dosis_per_tanaman' => $dosisPerTanaman,
            'aplikasi_obat' => $validated['aplikasi_obat'] ?? null,
            'jumlah_tank' => in_array($metodeAplikasi, ['Semprot', 'Kocor'], true) ? $jumlahTank : 1.0,
            'total_biaya_obat' => $totalBiayaObat,
            'sasaran' => $validated['sasaran'] ?? null,
            'target_hst' => (int) $validated['target_hst'],
            'keterangan' => $keteranganFinal,
            'catatan' => $keteranganFinal,
            'foto_kegiatan' => ! empty($remainingPhotos) ? array_values($remainingPhotos) : null,
        ]);

        $msg = 'Data kegiatan perawatan berhasil diperbarui.';

        if ($request->expectsJson() || $request->ajax()) {
            $freshActivity = $activity->fresh('crop');
            $cropModel = $freshActivity?->crop;
            if ($freshActivity) {
                $freshActivity->makeHidden('crop')->append([
                    'foto_urls',
                    'formatted_total_biaya_obat',
                    'formatted_jumlah_tank',
                    'formatted_kocor',
                    'formatted_tabur',
                    'formatted_biaya_per_populasi',
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => $msg,
                'activity' => $freshActivity,
                'medicine_summary' => $cropModel?->fresh('activities')?->medicine_summary,
            ]);
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Hapus 1 file foto spesifik dari kegiatan (file fisik dan database).
     */
    public function destroyPhoto(Request $request, CropActivity $activity): JsonResponse
    {
        $target = $request->input('target') ?? $request->input('url') ?? $request->input('path');
        if (! $target) {
            return response()->json(['success' => false, 'message' => 'Foto target tidak ditentukan.'], 400);
        }

        $existingPhotos = is_array($activity->foto_kegiatan) ? $activity->foto_kegiatan : [];
        $remaining = [];
        $found = false;

        foreach ($existingPhotos as $item) {
            $url = is_array($item) ? ($item['url'] ?? $item['public_id'] ?? '') : (string) $item;
            $publicId = is_array($item) ? ($item['public_id'] ?? '') : '';

            if (! $found && ($url === $target || $publicId === $target || str_contains($url, $target))) {
                // Hapus file fisik dari Cloudinary / lokal
                $this->cloudinaryService->deleteImage($url);
                $found = true;
            } else {
                $remaining[] = $item;
            }
        }

        $activity->update([
            'foto_kegiatan' => ! empty($remaining) ? array_values($remaining) : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Foto fisik dan data berhasil dihapus.',
            'remaining_count' => count($remaining),
            'foto_urls' => $activity->fresh()->foto_urls,
        ]);
    }

    public function toggleActivityStatus(Request $request, CropActivity $activity)
    {
        $newStatus = $activity->status === 'Selesai' ? 'Belum' : 'Selesai';
        $statusMsg = $newStatus === 'Selesai'
            ? 'Kegiatan berhasil ditandai selesai.'
            : 'Status kegiatan dikembalikan ke Belum.';

        $activity->update([
            'status' => $newStatus,
            'tanggal_selesai' => $newStatus === 'Selesai' ? now() : null,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $newStatus,
                'stok_dipotong' => (bool) $activity->stok_dipotong,
                'message' => $statusMsg,
            ]);
        }

        return redirect()->back()->with('success', $newStatus === 'Selesai'
            ? 'Kegiatan ditandai selesai!'
            : 'Status kegiatan diubah ke Belum!');
    }

    public function destroyActivity(Request $request, CropActivity $activity): RedirectResponse|JsonResponse
    {
        $id = $activity->id;
        $crop = $activity->crop;

        // Bersihkan seluruh file fisik foto dari Cloudinary / lokal
        foreach ($activity->foto_urls as $url) {
            $this->cloudinaryService->deleteImage($url);
        }

        $activity->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Kegiatan perawatan berhasil dihapus.',
                'id' => $id,
                'medicine_summary' => $crop?->fresh('activities')?->medicine_summary,
            ]);
        }

        return redirect()->back()->with('success', 'Kegiatan perawatan berhasil dihapus.');
    }
}
