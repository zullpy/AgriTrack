<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Crop extends Model
{
    protected $fillable = [
        'nama_tanaman',
        'varietas',
        'emoji',
        'populasi',
        'tanggal_tanam',
        'status',
        'tipe',
        'tanggal_panen',
        'total_hst_panen',
        'total_panen',
        'harga_panen',
        'total_harga_kotor',
        'ongkos_panen',
        'modal_benih',
        'biaya_obat',
        'catatan',
    ];

    protected $appends = [
        'current_hst',
        'current_hss',
        'is_hss',
        'emoji',
        'next_harvest_number',
        'harvest_count',
        'total_pendapatan_kotor',
        'formatted_total_pendapatan_kotor',
        'total_biaya_panen',
        'formatted_total_biaya_panen',
        'total_pendapatan_bersih',
        'formatted_total_pendapatan_bersih',
        'numeric_populasi',
        'populasi_unit_label',
        'formatted_populasi_label',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_tanam' => 'date',
            'tanggal_panen' => 'date',
            'total_hst_panen' => 'integer',
        ];
    }

    public function activities(): HasMany
    {
        return $this->hasMany(CropActivity::class)->orderBy('target_hst');
    }

    public function harvests(): HasMany
    {
        return $this->hasMany(CropHarvest::class)->orderBy('panen_ke');
    }

    public function getNextHarvestNumberAttribute(): int
    {
        return ($this->relationLoaded('harvests') ? $this->harvests->count() : $this->harvests()->count()) + 1;
    }

    public function getHarvestCountAttribute(): int
    {
        return $this->relationLoaded('harvests') ? $this->harvests->count() : $this->harvests()->count();
    }

    public function getTotalPendapatanKotorAttribute(): float
    {
        return (float) ($this->relationLoaded('harvests')
            ? $this->harvests->sum(fn ($h) => $h->numeric_harga_kotor)
            : $this->harvests()->get()->sum(fn ($h) => $h->numeric_harga_kotor));
    }

    public function getFormattedTotalPendapatanKotorAttribute(): string
    {
        $val = $this->total_pendapatan_kotor;

        return $val > 0 ? 'Rp '.number_format($val, 0, ',', '.') : '—';
    }

    public function getTotalOngkosPanenAttribute(): float
    {
        return (float) ($this->relationLoaded('harvests')
            ? $this->harvests->sum(fn ($h) => $h->numeric_ongkos_panen)
            : $this->harvests()->get()->sum(fn ($h) => $h->numeric_ongkos_panen));
    }

    public function getFormattedTotalOngkosPanenAttribute(): string
    {
        $val = $this->total_ongkos_panen;

        return $val > 0 ? 'Rp '.number_format($val, 0, ',', '.') : '—';
    }

    public function getTotalModalBenihAttribute(): float
    {
        return (float) ($this->relationLoaded('harvests')
            ? $this->harvests->sum(fn ($h) => $h->numeric_modal_benih)
            : $this->harvests()->get()->sum(fn ($h) => $h->numeric_modal_benih));
    }

    public function getFormattedTotalModalBenihAttribute(): string
    {
        $val = $this->total_modal_benih;

        return $val > 0 ? 'Rp '.number_format($val, 0, ',', '.') : '—';
    }

    public function getTotalBiayaObatPanenAttribute(): float
    {
        return (float) ($this->relationLoaded('harvests')
            ? $this->harvests->sum(fn ($h) => $h->numeric_biaya_obat)
            : $this->harvests()->get()->sum(fn ($h) => $h->numeric_biaya_obat));
    }

    public function getFormattedTotalBiayaObatPanenAttribute(): string
    {
        $val = $this->total_biaya_obat_panen;

        return $val > 0 ? 'Rp '.number_format($val, 0, ',', '.') : '—';
    }

    public function getTotalBiayaPanenAttribute(): float
    {
        return (float) ($this->relationLoaded('harvests')
            ? $this->harvests->sum(fn ($h) => $h->numeric_total_biaya)
            : $this->harvests()->get()->sum(fn ($h) => $h->numeric_total_biaya));
    }

    public function getFormattedTotalBiayaPanenAttribute(): string
    {
        $val = $this->total_biaya_panen;

        return $val > 0 ? 'Rp '.number_format($val, 0, ',', '.') : '—';
    }

    public function getTotalPendapatanBersihAttribute(): float
    {
        return $this->total_pendapatan_kotor - $this->total_biaya_panen;
    }

    public function getFormattedTotalPendapatanBersihAttribute(): string
    {
        $val = $this->total_pendapatan_bersih;
        if ($val < 0) {
            return '-Rp '.number_format(abs($val), 0, ',', '.');
        } elseif ($val > 0) {
            return 'Rp '.number_format($val, 0, ',', '.');
        }

        return ($this->total_pendapatan_kotor > 0 || $this->total_biaya_panen > 0) ? 'Rp 0' : '—';
    }

    public function getLatestModalBenihAttribute(): ?string
    {
        if (! empty($this->modal_benih)) {
            return $this->modal_benih;
        }

        $lastWithBenih = $this->harvests()->whereNotNull('modal_benih')->where('modal_benih', '!=', '')->latest('tanggal_panen')->first();

        return $lastWithBenih?->modal_benih;
    }

    public function getIsHssAttribute(): bool
    {
        return ($this->tipe ?? 'hst') === 'hss';
    }

    public function getCurrentHssAttribute(): int
    {
        return $this->current_hst;
    }

    public function getLabelHstOrHssAttribute(): string
    {
        return $this->is_hss ? 'HSS' : 'HST';
    }

    public function getLabelHariAttribute(): string
    {
        return $this->is_hss ? 'Hari Setelah Semai' : 'Hari Setelah Tanam';
    }

    public function getLabelTanggalAttribute(): string
    {
        return $this->is_hss ? 'Tanggal Semai' : 'Tanggal Menanam';
    }

    /**
     * Hitung HST berjalan hari ini (atau HST terkunci jika sudah dipanen / diakhiri).
     */
    public function getCurrentHstAttribute(): int
    {
        if (! in_array($this->status, ['Sedang Ditanam', 'Sedang Disemai'])) {
            return (int) ($this->total_hst_panen ?? 0);
        }

        $plantDate = Carbon::parse($this->tanggal_tanam)->startOfDay();
        $today = now()->startOfDay();

        if ($today->lt($plantDate)) {
            return 0;
        }

        return (int) $plantDate->diffInDays($today);
    }

    /**
     * Hitung HST pada tanggal tertentu untuk tampilan kalender.
     */
    public function getHstOnDate(Carbon $date): ?int
    {
        $plantDate = Carbon::parse($this->tanggal_tanam)->startOfDay();
        $targetDate = $date->copy()->startOfDay();

        // Sebelum tanggal tanam
        if ($targetDate->lt($plantDate)) {
            return null;
        }

        // Jika sudah dipanen / diakhiri dan tanggal cek melewati tanggal panen / akhir
        if (! in_array($this->status, ['Sedang Ditanam', 'Sedang Disemai']) && $this->tanggal_panen) {
            $harvestDate = Carbon::parse($this->tanggal_panen)->startOfDay();
            if ($targetDate->gt($harvestDate)) {
                return null;
            }
        }

        return (int) $plantDate->diffInDays($targetDate);
    }

    /**
     * Parsing angka populasi dari string (misal: "2.500 Pohon" -> 2500, "1250" -> 1250).
     */
    public function getNumericPopulasiAttribute(): float
    {
        if (empty($this->populasi)) {
            return 0.0;
        }

        $raw = (string) $this->populasi;

        // Ambil bagian angka pertama termasuk pemisah ribuan/desimal
        if (! preg_match('/([\d]+(?:[.,]\d+)*)/', $raw, $matches)) {
            return 0.0;
        }

        $numStr = $matches[1];

        // Format Indonesia ribuan dengan titik (misal "2.500", "10.000", "1.250.000")
        if (str_contains($numStr, '.') && ! str_contains($numStr, ',')) {
            if (preg_match('/^\d{1,3}(\.\d{3})+$/', $numStr)) {
                $numStr = str_replace('.', '', $numStr);
            }
        } elseif (str_contains($numStr, '.') && str_contains($numStr, ',')) {
            // misal 1.250,5
            $numStr = str_replace('.', '', $numStr);
            $numStr = str_replace(',', '.', $numStr);
        } elseif (str_contains($numStr, ',')) {
            // misal 1250,5 atau 2,5
            $numStr = str_replace(',', '.', $numStr);
        }

        return (float) $numStr;
    }

    /**
     * Dapatkan label satuan populasi (misal: "tanaman", "pohon", "polybag", "bibit").
     */
    public function getPopulasiUnitLabelAttribute(): string
    {
        if (empty($this->populasi)) {
            return 'tanaman';
        }

        $raw = strtolower((string) $this->populasi);
        if (preg_match('/\b(pohon|tanaman|batang|bibit|polybag|rumpun|pokok|ha|hektar)\b/i', $raw, $m)) {
            return strtolower($m[1]);
        }

        return 'tanaman';
    }

    /**
     * Label populasi rapi untuk ditampilkan.
     */
    public function getFormattedPopulasiLabelAttribute(): string
    {
        $num = $this->numeric_populasi;
        $unit = $this->populasi_unit_label;
        if ($num <= 0) {
            return ! empty($this->populasi) ? $this->populasi : 'Populasi belum diatur';
        }

        $formattedNum = number_format($num, 0, ',', '.');

        return "{$formattedNum} ".ucfirst($unit);
    }

    /**
     * Format nilai rupiah per satuan populasi secara rapi.
     */
    public static function formatRupiahPerUnit(float $amount, string $unit = 'tanaman'): string
    {
        if ($amount <= 0) {
            return 'Rp 0 / '.$unit;
        }

        $fmt = $amount == (int) $amount
            ? number_format($amount, 0, ',', '.')
            : ($amount >= 100 ? number_format($amount, 1, ',', '.') : number_format($amount, 2, ',', '.'));

        return 'Rp '.$fmt.' / '.$unit;
    }

    /**
     * Dapatkan emoji tanaman sesuai katalog atau kamus komoditas umum.
     */
    public static function getEmojiForName(string $name, ?string $varietas = null): string
    {
        $name = strtolower(trim($name));
        $varietas = $varietas ? strtolower(trim($varietas)) : '';

        // 1. Cek dari PlantCatalog aktif (pencocokan nama & keywords persis seperti di Dashboard)
        try {
            $catalogs = PlantCatalog::aktif()->get();
            $matched = $catalogs->first(function (PlantCatalog $cat) use ($name, $varietas) {
                $catName = strtolower($cat->name);
                if ($catName === $name || str_contains($name, $catName) || str_contains($catName, $name)) {
                    return true;
                }
                if ($varietas && (str_contains($varietas, $catName) || str_contains($catName, $varietas))) {
                    return true;
                }
                if ($cat->keywords) {
                    $kws = array_map('trim', explode(',', strtolower($cat->keywords)));
                    foreach ($kws as $kw) {
                        if ($kw && (str_contains($name, $kw) || ($varietas && str_contains($varietas, $kw)))) {
                            return true;
                        }
                    }
                }

                return false;
            });

            if ($matched && ! empty($matched->emoji)) {
                return $matched->emoji;
            }
        } catch (\Throwable) {
            // fallback below
        }

        // 2. Fallback kamus emoji komoditas umum
        $map = [
            'jagung' => '🌽',
            'padi' => '🌾',
            'beras' => '🌾',
            'cabai' => '🌶️',
            'cabe' => '🌶️',
            'tomat' => '🍅',
            'terong' => '🍆',
            'mentimun' => '🥒',
            'timun' => '🥒',
            'semangka' => '🍉',
            'melon' => '🍈',
            'bawang' => '🧅',
            'kentang' => '🥔',
            'wortel' => '🥕',
            'singkong' => '🌿',
            'kedelai' => '🫘',
            'kacang' => '🥜',
            'bayam' => '🥬',
            'sawi' => '🥬',
            'kangkung' => '🥬',
            'kopi' => '☕',
            'kakao' => '🍫',
            'sawit' => '🌴',
            'tebu' => '🎋',
            'tembakau' => '🍂',
        ];

        foreach ($map as $keyword => $emoji) {
            if (str_contains($name, $keyword) || ($varietas && str_contains($varietas, $keyword))) {
                return $emoji;
            }
        }

        return '🌱';
    }

    /**
     * Dapatkan emoji tanaman sesuai katalog atau nama komoditas.
     */
    public function getEmojiAttribute(): string
    {
        if (! empty($this->attributes['emoji'])) {
            return $this->attributes['emoji'];
        }

        return self::getEmojiForName($this->nama_tanaman ?? '', $this->varietas ?? null);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', ['Sedang Ditanam', 'Sedang Disemai']);
    }

    public function scopeHarvested(Builder $query): Builder
    {
        return $query->whereIn('status', ['Sudah Dipanen', 'Diakhiri', 'Sudah Pindah Tanam']);
    }

    public function scopeHst(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('tipe', 'hst')->orWhereNull('tipe');
        });
    }

    public function scopeHss(Builder $query): Builder
    {
        return $query->where('tipe', 'hss');
    }

    /**
     * Rangkuman akumulasi pemakaian obat untuk tanaman ini.
     *
     * @return array{
     *     total_biaya: float,
     *     formatted_total_biaya: string,
     *     total_aplikasi_count: int,
     *     total_tank_count: float,
     *     formatted_total_tank: string,
     *     total_jenis_obat: int,
     *     items: array<int, array<string, mixed>>
     * }
     */
    public function getMedicineSummary(?int $maxHst = null): array
    {
        $activities = $this->relationLoaded('activities')
            ? $this->activities
            : $this->activities()->orderBy('target_hst')->get();

        $aggregated = [];
        $totalAplikasiCount = 0;
        $totalTankCount = 0.0;
        $totalBiayaAkumulasi = 0.0;

        foreach ($activities as $act) {
            if ($maxHst !== null && (int) $act->target_hst > $maxHst) {
                continue;
            }

            $hasObatText = ! empty(trim((string) $act->aplikasi_obat));
            $rowExplicitBiaya = (float) ($act->total_biaya_obat ?? 0);

            if (! $hasObatText && $rowExplicitBiaya <= 0) {
                continue;
            }

            $totalAplikasiCount++;
            $metode = $act->metode_aplikasi ?: 'Semprot';
            $isPerPlant = in_array($metode, ['Kocor', 'Tabur'], true);
            $populasi = (float) ($act->populasi_target ?: ($this->numeric_populasi ?: 1.0));

            $tanks = (float) ($act->jumlah_tank ?? 1.0);
            if ($tanks <= 0) {
                $tanks = 1.0;
            }

            $hasPerPlantSuffix = (bool) preg_match('/\/\s*(?:tanaman|pohon|polybag|polibag|bedeng|titik)\b/i', (string) $act->aplikasi_obat);
            $multiplierUnits = $isPerPlant ? ($hasPerPlantSuffix ? max(1.0, $populasi) : 1.0) : $tanks;
            if (! $isPerPlant) {
                $totalTankCount += $tanks;
            }

            // Parse obat dari string aplikasi_obat secara manual (tanpa lookup database obat)
            $rawItems = array_values(array_filter(array_map('trim', explode(',', (string) $act->aplikasi_obat))));
            $rowParsedBiayaTotal = 0.0;
            $itemCountInActivity = count($rawItems);

            foreach ($rawItems as $rawItem) {
                $itemBiaya = 0.0;
                if (preg_match('/\(Rp\s*([\d.,]+)\)/i', $rawItem, $mPrice)) {
                    $itemBiaya = (float) preg_replace('/[^\d]/', '', $mPrice[1]);
                    $rawItem = trim(preg_replace('/\(Rp\s*[\d.,]+\)/i', '', $rawItem));
                }

                $medName = '';
                $doseText = '';
                $doseQty = 0.0;
                $doseUnit = '';

                if (str_contains($rawItem, ':')) {
                    [$namePart, $dPart] = explode(':', $rawItem, 2);
                    $medName = trim($namePart);
                    $doseText = trim($dPart);
                } elseif (preg_match('/^(.*?)\s*(\d+(?:[.,]\d+)?\s*(?:mg|miligram|ml|liter|ltr|lt|l|gram|gr|g|kg|sachet|bungkus|sendok|sdm|sdt|pcs|buah|lembar|rol|roll|gulung|karung|unit|pack|pak|meter|m|biji|ikat|batang|sak|tali|kresek)\b.*)$/i', $rawItem, $mDose)) {
                    $medName = trim($mDose[1]);
                    $doseText = trim($mDose[2]);
                } else {
                    $medName = $rawItem;
                }

                if ($medName === '') {
                    continue;
                }

                $gramPerSendok = 0.0;
                if (! empty($doseText) && preg_match('/\(\s*1\s*sendok\s*=\s*(\d+(?:[.,]\d+)?)\s*gr(?:am)?\s*\)/i', $doseText, $mEq)) {
                    $gramPerSendok = (float) str_replace(',', '.', $mEq[1]);
                    $doseText = trim(preg_replace('/\(\s*1\s*sendok\s*=\s*\d+(?:[.,]\d+)?\s*gr(?:am)?\s*\)/i', '', $doseText));
                }

                if (! empty($doseText) && preg_match('/^(\d+(?:[.,]\d+)?)\s*(.*)$/i', $doseText, $mUnit)) {
                    $doseQty = (float) str_replace(',', '.', $mUnit[1]);
                    $doseUnit = strtolower(trim($mUnit[2]));
                }

                // Bersihkan suffix "/ tanaman" jika masih ada pada data lama
                $doseUnit = trim(preg_replace('/\/\s*(?:tanaman|pohon|polybag|polibag|bedeng|titik)\b/i', '', $doseUnit));

                if ($itemBiaya <= 0 && $itemCountInActivity === 1 && $rowExplicitBiaya > 0) {
                    $itemBiaya = $rowExplicitBiaya;
                }

                $baseUnit = $doseUnit ?: ($isPerPlant ? ($metode === 'Tabur' ? 'gram' : 'ml') : 'satuan');

                $rowParsedBiayaTotal += $itemBiaya;
                $totalDoseInField = $doseQty > 0 ? ($doseQty * $multiplierUnits) : 0.0;
                $totalGramEquiv = ($gramPerSendok > 0 && $totalDoseInField > 0) ? ($totalDoseInField * $gramPerSendok) : 0.0;

                $normKey = strtolower($medName);
                if (! isset($aggregated[$normKey])) {
                    $aggregated[$normKey] = [
                        'nama' => $medName,
                        'jenis' => null,
                        'frekuensi' => 0,
                        'total_tank' => 0.0,
                        'total_dosis_qty' => [],
                        'total_gram_equiv' => 0.0,
                        'total_biaya' => 0.0,
                        'riwayat' => [],
                    ];
                }

                $aggregated[$normKey]['frekuensi']++;
                if (! $isPerPlant) {
                    $aggregated[$normKey]['total_tank'] += $tanks;
                }
                $aggregated[$normKey]['total_biaya'] += $itemBiaya;

                if ($totalDoseInField > 0) {
                    $aggregated[$normKey]['total_dosis_qty'][$baseUnit] = ($aggregated[$normKey]['total_dosis_qty'][$baseUnit] ?? 0.0) + $totalDoseInField;
                }
                if ($totalGramEquiv > 0) {
                    $aggregated[$normKey]['total_gram_equiv'] += $totalGramEquiv;
                }

                $fmtTotalDose = $totalDoseInField > 0
                    ? (((float) $totalDoseInField == (int) $totalDoseInField ? (string) (int) $totalDoseInField : (string) round($totalDoseInField, 1)).' '.$baseUnit.($totalGramEquiv > 0 ? ' ('.((float) $totalGramEquiv == (int) $totalGramEquiv ? (string) (int) $totalGramEquiv : (string) round($totalGramEquiv, 1)).' gr)' : ''))
                    : '—';

                $doseTextLabel = $isPerPlant
                    ? ($doseQty > 0 ? (((float) $doseQty == (int) $doseQty ? (string) (int) $doseQty : (string) $doseQty).' '.$baseUnit.($hasPerPlantSuffix ? '/tanaman' : '').($gramPerSendok > 0 ? ' @ '.((float) $gramPerSendok == (int) $gramPerSendok ? (string) (int) $gramPerSendok : (string) $gramPerSendok).' gr/sendok' : '')) : '—')
                    : ($doseQty > 0 ? (((float) $doseQty == (int) $doseQty ? (string) (int) $doseQty : (string) $doseQty).' '.$baseUnit.'/tank'.($gramPerSendok > 0 ? ' @ '.((float) $gramPerSendok == (int) $gramPerSendok ? (string) (int) $gramPerSendok : (string) $gramPerSendok).' gr/sendok' : '')) : '—');

                $aggregated[$normKey]['riwayat'][] = [
                    'hst' => $act->target_hst,
                    'tanggal' => $act->target_date ? $act->target_date->translatedFormat('d M Y') : null,
                    'nama_kegiatan' => $act->nama_kegiatan,
                    'metode' => $metode,
                    'dosis_per_tank_text' => $doseTextLabel,
                    'jumlah_tank' => $isPerPlant ? 0 : $tanks,
                    'populasi_target' => $isPerPlant ? $populasi : null,
                    'total_dosis_text' => $fmtTotalDose,
                    'biaya' => $itemBiaya,
                    'formatted_biaya' => $itemBiaya > 0 ? 'Rp '.number_format($itemBiaya, 0, ',', '.') : '—',
                ];
            }

            $totalBiayaAkumulasi += ($rowExplicitBiaya > 0 ? $rowExplicitBiaya : $rowParsedBiayaTotal);
        }

        $numPop = $this->numeric_populasi;
        $unitLabel = $this->populasi_unit_label;

        foreach ($aggregated as &$item) {
            $doseParts = [];
            foreach ($item['total_dosis_qty'] as $u => $qty) {
                $fmtQty = (float) $qty == (int) $qty ? (string) (int) $qty : (string) round($qty, 1);
                if ($u === 'sendok' && ($item['total_gram_equiv'] ?? 0) > 0) {
                    $g = $item['total_gram_equiv'];
                    $fmtG = (float) $g == (int) $g ? (string) (int) $g : (string) round($g, 1);
                    $doseParts[] = "{$fmtQty} {$u} ({$fmtG} gr)";
                } else {
                    $doseParts[] = "{$fmtQty} {$u}";
                }
            }
            $item['total_dosis_text'] = ! empty($doseParts) ? implode(', ', $doseParts) : '—';
            $item['formatted_total_biaya'] = $item['total_biaya'] > 0 ? 'Rp '.number_format($item['total_biaya'], 0, ',', '.') : '—';
            $fmtTank = (float) $item['total_tank'] == (int) $item['total_tank'] ? (string) (int) $item['total_tank'] : (string) $item['total_tank'];
            $item['formatted_total_tank'] = $fmtTank.' Tank';

            // Biaya per populasi untuk tiap jenis obat
            $itemPerPop = ($numPop > 0 && $item['total_biaya'] > 0) ? round($item['total_biaya'] / $numPop, 2) : 0.0;
            $item['biaya_per_populasi'] = $itemPerPop;
            $item['formatted_biaya_per_populasi'] = $itemPerPop > 0 ? self::formatRupiahPerUnit($itemPerPop, $unitLabel) : '—';
        }
        unset($item);

        uasort($aggregated, fn ($a, $b) => $b['total_biaya'] <=> $a['total_biaya'] ?: $b['frekuensi'] <=> $a['frekuensi']);

        $fmtOverallTank = (float) $totalTankCount == (int) $totalTankCount ? (string) (int) $totalTankCount : (string) round($totalTankCount, 1);
        $biayaPerPopulasiAkumulasi = ($numPop > 0 && $totalBiayaAkumulasi > 0) ? round($totalBiayaAkumulasi / $numPop, 2) : 0.0;

        return [
            'total_biaya' => $totalBiayaAkumulasi,
            'formatted_total_biaya' => $totalBiayaAkumulasi > 0 ? 'Rp '.number_format($totalBiayaAkumulasi, 0, ',', '.') : 'Rp 0',
            'biaya_per_populasi' => $biayaPerPopulasiAkumulasi,
            'formatted_biaya_per_populasi' => $biayaPerPopulasiAkumulasi > 0 ? self::formatRupiahPerUnit($biayaPerPopulasiAkumulasi, $unitLabel) : '—',
            'numeric_populasi' => $numPop,
            'populasi_unit' => $unitLabel,
            'total_aplikasi_count' => $totalAplikasiCount,
            'total_tank_count' => $totalTankCount,
            'formatted_total_tank' => $fmtOverallTank.' Tank',
            'total_jenis_obat' => count($aggregated),
            'items' => array_values($aggregated),
        ];
    }

    public function getMedicineSummaryAttribute(): array
    {
        return $this->getMedicineSummary(null);
    }

    public function calculateBiayaObatUntilHst(int $maxHst): array
    {
        return $this->getMedicineSummary($maxHst);
    }

    public function calculateBiayaObatUntilDate(Carbon|string $date): array
    {
        $plantDate = Carbon::parse($this->tanggal_tanam)->startOfDay();
        $targetDate = Carbon::parse($date)->startOfDay();
        $maxHst = max(0, (int) $plantDate->diffInDays($targetDate));

        $summary = $this->getMedicineSummary($maxHst);

        return [
            'max_hst' => $maxHst,
            'total_biaya' => $summary['total_biaya'],
            'formatted_total_biaya' => $summary['formatted_total_biaya'],
            'total_aplikasi_count' => $summary['total_aplikasi_count'],
            'items' => $summary['items'],
        ];
    }
}
