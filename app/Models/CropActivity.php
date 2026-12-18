<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CropActivity extends Model
{
    protected $fillable = [
        'crop_id',
        'nama_kegiatan',
        'metode_aplikasi',
        'wadah_kocor',
        'takaran_tabur',
        'aplikasi_obat',
        'jumlah_tank',
        'populasi_target',
        'dosis_per_tanaman',
        'total_biaya_obat',
        'sasaran',
        'target_hst',
        'status',
        'stok_dipotong',
        'stok_deductions',
        'tanggal_selesai',
        'catatan',
        'keterangan',
        'foto_kegiatan',
    ];

    protected function casts(): array
    {
        return [
            'target_hst' => 'integer',
            'wadah_kocor' => 'integer',
            'jumlah_tank' => 'float',
            'populasi_target' => 'float',
            'dosis_per_tanaman' => 'float',
            'total_biaya_obat' => 'float',
            'stok_dipotong' => 'boolean',
            'stok_deductions' => 'array',
            'tanggal_selesai' => 'date',
            'foto_kegiatan' => 'array',
        ];
    }

    /**
     * Ambil daftar URL foto yang siap ditampilkan di view.
     *
     * @return array<int, string>
     */
    public function getFotoUrlsAttribute(): array
    {
        $raw = $this->foto_kegiatan;
        if (empty($raw)) {
            return [];
        }

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : [$raw];
        }

        if (! is_array($raw)) {
            return [];
        }

        $urls = [];
        foreach ($raw as $item) {
            $url = null;
            if (is_array($item)) {
                $url = $item['url'] ?? $item['secure_url'] ?? $item['path'] ?? null;
            } elseif (is_string($item)) {
                $url = trim($item);
            }

            if ($url) {
                // Jika merupakan path lokal tanpa http
                if (! str_starts_with($url, 'http://') && ! str_starts_with($url, 'https://') && ! str_starts_with($url, '/')) {
                    $url = '/storage/'.ltrim($url, '/');
                }
                $urls[] = $url;
            }
        }

        return array_values($urls);
    }

    /**
     * Ambil jumlah foto kegiatan saat ini.
     */
    public function getFotoCountAttribute(): int
    {
        return count($this->foto_urls);
    }

    public function crop(): BelongsTo
    {
        return $this->belongsTo(Crop::class);
    }

    /**
     * Hitung tanggal kalender saat HST target tercapai.
     */
    public function getTargetDateAttribute(): ?Carbon
    {
        if (! $this->crop || ! $this->crop->tanggal_tanam) {
            return null;
        }

        return Carbon::parse($this->crop->tanggal_tanam)->startOfDay()->addDays($this->target_hst);
    }

    /**
     * Cek apakah kegiatan jatuh tempo hari ini atau terlewati.
     */
    public function getIsDueOrPassedAttribute(): bool
    {
        if (! $this->crop) {
            return false;
        }

        return $this->crop->current_hst >= $this->target_hst;
    }

    public function getFormattedTotalBiayaObatAttribute(): ?string
    {
        if ($this->total_biaya_obat === null || $this->total_biaya_obat <= 0) {
            return null;
        }

        return 'Rp '.number_format($this->total_biaya_obat, 0, ',', '.');
    }

    public function getFormattedJumlahTankAttribute(): ?string
    {
        if ($this->jumlah_tank === null || $this->jumlah_tank <= 0) {
            return null;
        }

        $val = (float) $this->jumlah_tank;
        if (abs($val - 0.5) < 0.001) {
            return '1/2 Tank';
        }
        $valStr = (int) $val == $val ? (string) (int) $val : (string) $val;

        return $valStr.' Tank';
    }

    public function getWadahKocorLabelAttribute(): ?string
    {
        if (! $this->wadah_kocor) {
            return null;
        }

        return match ((int) $this->wadah_kocor) {
            150 => '150L (Besar)',
            60 => '60L (Sedang)',
            15 => '15L (Galon)',
            default => $this->wadah_kocor.'L',
        };
    }

    public function getFormattedKocorAttribute(): ?string
    {
        $wadahLabel = $this->wadah_kocor_label;
        if (! $wadahLabel) {
            return null;
        }

        $count = (float) ($this->jumlah_tank ?? 1.0);
        if ($count <= 0) {
            $count = 1.0;
        }
        $countStr = abs($count - 0.5) < 0.001
            ? '1/2'
            : ((int) $count == $count ? (string) (int) $count : (string) $count);

        $base = "{$countStr}× {$wadahLabel}";
        if ($this->dosis_per_tanaman && $this->dosis_per_tanaman > 0) {
            $dosisVal = (int) $this->dosis_per_tanaman == $this->dosis_per_tanaman
                ? (string) (int) $this->dosis_per_tanaman
                : (string) $this->dosis_per_tanaman;
            $unit = $this->crop?->populasi_unit_label ?? 'tanaman';

            return "{$base} • {$dosisVal} ml/{$unit}";
        }

        return $base;
    }

    public function getTakaranTaburLabelAttribute(): ?string
    {
        if (! $this->takaran_tabur) {
            return null;
        }

        return match ($this->takaran_tabur) {
            '1_sdm_rata' => '1 sdm rata',
            '1_sdm_munjung' => '1 sdm munjung',
            '1_sdt_rata' => '1 sdt rata',
            '1_sdt_munjung' => '1 sdt munjung',
            default => $this->takaran_tabur,
        };
    }

    public function getFormattedTaburAttribute(): ?string
    {
        $label = $this->takaran_tabur_label;
        $unit = $this->crop?->populasi_unit_label ?? 'tanaman';

        if ($label) {
            return "{$label}/{$unit}";
        }

        if ($this->dosis_per_tanaman && $this->dosis_per_tanaman > 0) {
            $dosisVal = (int) $this->dosis_per_tanaman == $this->dosis_per_tanaman
                ? (string) (int) $this->dosis_per_tanaman
                : (string) $this->dosis_per_tanaman;

            return "{$dosisVal} g/{$unit}";
        }

        return null;
    }

    public function getBiayaPerPopulasiAttribute(): ?float
    {
        $totalBiaya = (float) ($this->total_biaya_obat ?? 0);
        if ($totalBiaya <= 0) {
            return null;
        }

        $populasi = (float) ($this->crop?->numeric_populasi ?? 0);
        if ($populasi <= 0) {
            return null;
        }

        return round($totalBiaya / $populasi, 2);
    }

    public function getFormattedBiayaPerPopulasiAttribute(): ?string
    {
        $val = $this->biaya_per_populasi;
        if ($val === null || $val <= 0) {
            return null;
        }

        $unit = $this->crop?->populasi_unit_label ?? 'tanaman';

        return Crop::formatRupiahPerUnit($val, $unit);
    }
}
