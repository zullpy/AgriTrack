<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CropHarvest extends Model
{
    protected $fillable = [
        'crop_id',
        'panen_ke',
        'tanggal_panen',
        'hst_saat_panen',
        'total_panen',
        'harga_panen',
        'total_harga_kotor',
        'ongkos_panen',
        'modal_benih',
        'biaya_obat',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_panen' => 'date',
            'panen_ke' => 'integer',
            'hst_saat_panen' => 'integer',
        ];
    }

    public function getNumericHargaKotorAttribute(): float
    {
        if (! empty($this->total_harga_kotor)) {
            $cleaned = preg_replace('/[^0-9]/', '', (string) $this->total_harga_kotor);
            if ($cleaned !== '') {
                return (float) $cleaned;
            }
        }

        // Fallback: hitung otomatis jika total_panen dan harga_panen ada nilainya
        if (! empty($this->total_panen) && ! empty($this->harga_panen)) {
            // Ambil angka dari total panen (misal: "100 kg" -> 100, "12.5 kg" -> 12.5)
            $totalStr = str_replace(',', '.', (string) $this->total_panen);
            if (preg_match('/[0-9]+(?:\.[0-9]+)?/', $totalStr, $matches)) {
                $qty = (float) $matches[0];
                $unitPrice = (float) preg_replace('/[^0-9]/', '', (string) $this->harga_panen);
                if ($qty > 0 && $unitPrice > 0) {
                    return $qty * $unitPrice;
                }
            }
        }

        return 0;
    }

    public function getFormattedHargaKotorAttribute(): string
    {
        $val = $this->numeric_harga_kotor;
        if ($val > 0) {
            return 'Rp '.number_format($val, 0, ',', '.');
        }

        if (! empty($this->total_harga_kotor)) {
            return str_starts_with($this->total_harga_kotor, 'Rp') ? $this->total_harga_kotor : 'Rp '.$this->total_harga_kotor;
        }

        return '—';
    }

    public function getNumericOngkosPanenAttribute(): float
    {
        if (! empty($this->ongkos_panen)) {
            $cleaned = preg_replace('/[^0-9]/', '', (string) $this->ongkos_panen);
            if ($cleaned !== '') {
                return (float) $cleaned;
            }
        }

        return 0.0;
    }

    public function getFormattedOngkosPanenAttribute(): string
    {
        $val = $this->numeric_ongkos_panen;

        return $val > 0 ? 'Rp '.number_format($val, 0, ',', '.') : '—';
    }

    public function getNumericModalBenihAttribute(): float
    {
        if (! empty($this->modal_benih)) {
            $cleaned = preg_replace('/[^0-9]/', '', (string) $this->modal_benih);
            if ($cleaned !== '') {
                return (float) $cleaned;
            }
        }

        return 0.0;
    }

    public function getFormattedModalBenihAttribute(): string
    {
        $val = $this->numeric_modal_benih;

        return $val > 0 ? 'Rp '.number_format($val, 0, ',', '.') : '—';
    }

    public function getNumericBiayaObatAttribute(): float
    {
        if (! empty($this->biaya_obat)) {
            $cleaned = preg_replace('/[^0-9]/', '', (string) $this->biaya_obat);
            if ($cleaned !== '') {
                return (float) $cleaned;
            }
        }

        return 0.0;
    }

    public function getFormattedBiayaObatAttribute(): string
    {
        $val = $this->numeric_biaya_obat;

        return $val > 0 ? 'Rp '.number_format($val, 0, ',', '.') : '—';
    }

    public function getNumericTotalBiayaAttribute(): float
    {
        return $this->numeric_ongkos_panen + $this->numeric_modal_benih + $this->numeric_biaya_obat;
    }

    public function getFormattedTotalBiayaAttribute(): string
    {
        $val = $this->numeric_total_biaya;

        return $val > 0 ? 'Rp '.number_format($val, 0, ',', '.') : '—';
    }

    public function getNumericPendapatanBersihAttribute(): float
    {
        return $this->numeric_harga_kotor - $this->numeric_total_biaya;
    }

    public function getFormattedPendapatanBersihAttribute(): string
    {
        $val = $this->numeric_pendapatan_bersih;
        if ($val < 0) {
            return '-Rp '.number_format(abs($val), 0, ',', '.');
        } elseif ($val > 0) {
            return 'Rp '.number_format($val, 0, ',', '.');
        }

        return ($this->numeric_harga_kotor > 0 || $this->numeric_total_biaya > 0) ? 'Rp 0' : '—';
    }

    public function crop(): BelongsTo
    {
        return $this->belongsTo(Crop::class);
    }
}
