@extends('layouts.app')

@php
    $labelCode = $crop->label_hst_or_hss;
    $labelHari = $crop->label_hari;
    $labelTanggal = $crop->label_tanggal;
    $baseRoute = $crop->is_hss ? '/kalender-hss' : '/kalender-hst';
    $cropRoute = $baseRoute . '/tanaman/' . $crop->id;
    $isActiveCrop = in_array($crop->status, ['Sedang Ditanam', 'Sedang Disemai']);
@endphp

@section('title', 'Menu ' . $labelCode . ' - ' . $crop->nama_tanaman . ' | AgriTrack')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 pb-24 lg:pb-12">

    {{-- ── Breadcrumbs & Action Header ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-2 text-xs sm:text-sm text-text-muted">
            <a href="{{ $baseRoute }}?tab={{ !$isActiveCrop ? 'riwayat' : 'aktif' }}"
               class="inline-flex items-center gap-1 text-text-secondary hover:text-primary transition-colors font-medium">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                Kembali ke Kalender {{ $labelCode }}
            </a>
            <span class="text-gray-300">/</span>
            <span class="text-text font-semibold truncate">{{ $crop->nama_tanaman }}</span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($crop->is_hss && $crop->status === 'Sedang Disemai')
                <button type="button"
                        onclick="openPindahTanamModal()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-primary hover:bg-primary-dark active:scale-95 text-white text-xs font-semibold transition-all shadow-xs cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                    Mulai Tanam (Ke HST)
                </button>
            @endif

            @if ($isActiveCrop)
                @if (!$crop->is_hss)
                    <button type="button"
                            onclick="openHarvestModal({{ $crop->id }}, '{{ addslashes($crop->nama_tanaman) }}', '{{ $crop->tanggal_tanam->toDateString() }}', {{ $crop->next_harvest_number }})"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs font-semibold transition-all shadow-xs">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Panen ke-{{ $crop->next_harvest_number }}
                    </button>
                @endif

                <button type="button"
                        onclick="openEndCropModal({{ $crop->id }}, '{{ addslashes($crop->nama_tanaman) }}', '{{ $crop->tanggal_tanam->toDateString() }}')"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-gray-200 bg-white hover:bg-amber-50 hover:border-amber-300 text-text-secondary hover:text-amber-800 text-xs font-semibold transition-all shadow-xs">
                    <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                    </svg>
                    {{ $crop->is_hss ? 'Akhiri Semai' : 'Akhiri Tanaman' }}
                </button>
            @endif


            <!-- <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-gray-200 bg-white text-text-secondary hover:text-text hover:bg-gray-50 text-xs font-medium transition-all shadow-xs print:hidden"
                    title="Cetak Jadwal">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m11.318-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.656"/>
                </svg>
                <span>Cetak</span>
            </button> -->

            <form method="POST"
                  action="{{ $cropRoute }}"
                  data-confirm-delete="{{ $crop->nama_tanaman }}"
                  data-confirm-title="Hapus Tanaman?"
                  class="inline">
                @csrf
                @method('DELETE')
                <input type="hidden" name="redirect_tab" value="{{ in_array($crop->status, ['Sudah Dipanen', 'Diakhiri', 'Sudah Pindah Tanam']) ? 'riwayat' : 'aktif' }}">
                <button type="submit"
                        class="p-2 rounded-xl border border-gray-200 bg-white text-text-muted hover:text-red-500 hover:bg-red-50 transition-all shadow-xs"
                        title="Hapus Tanaman">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    {{-- ── Flash Message ── --}}
    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium shadow-xs">
            <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('warning'))
        <div class="mb-6 flex items-center gap-3 px-4 py-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-sm font-medium shadow-xs">
            <div class="w-6 h-6 rounded-full bg-amber-100 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <span>{{ session('warning') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-6 flex items-center gap-3 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-900 text-sm font-medium shadow-xs">
            <div class="w-6 h-6 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- ══════════════════════════════════════════════════════════════════════════ --}}
    {{-- ══════════════════════════════════════════════════════════════════════════ --}}
    {{-- ── HEADER INFORMASI TANAMAN                                             ── --}}
    {{-- ══════════════════════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-6">
        <div class="p-4 sm:p-5">
            {{-- Top Row: Identity, Status, and Edit Action --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-50/90 border border-emerald-100/80 text-2xl flex items-center justify-center shadow-xs shrink-0 select-none">
                        <span class="leading-none">{{ $crop->emoji }}</span>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h2 class="text-base sm:text-lg font-bold text-gray-900 leading-tight truncate">
                                {{ $crop->nama_tanaman }}
                            </h2>
                            @if($crop->varietas)
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-gray-100 text-gray-700">
                                    {{ $crop->varietas }}
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-text-muted mt-0.5">Detail penanaman & log jadwal harian</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-start sm:self-auto shrink-0 flex-wrap">
                    @if (!$crop->is_hss && $crop->harvest_count > 0)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                            <svg class="w-3.5 h-3.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18c-2 2-3 5-3 9 0 3.5 1 6.5 3 9m0-18c2 2 3 5 3 9 0 3.5-1 6.5-3 9M6.5 7.5c2 1 4.5 1.5 5.5 1.5m-5.5 5c2 1 4.5 1.5 5.5 1.5m11-6.5c-2 1-4.5 1.5-5.5 1.5m5.5 5c-2 1-4.5 1.5-5.5 1.5"/>
                            </svg>
                            <span>{{ $crop->harvest_count }}x Panen</span>
                        </span>
                        @if ($crop->total_pendapatan_kotor > 0)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-extrabold bg-emerald-600 text-white shadow-xs">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Total Kotor: {{ $crop->formatted_total_pendapatan_kotor }}</span>
                                @if ($crop->total_biaya_panen > 0)
                                    <span class="opacity-90 font-bold text-[11px] bg-emerald-700/80 px-1.5 py-0.5 rounded ml-0.5">
                                        Bersih: {{ $crop->formatted_total_pendapatan_bersih }}
                                    </span>
                                @endif
                            </span>
                        @endif
                    @endif
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold {{ $isActiveCrop ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($crop->status === 'Diakhiri' ? 'bg-amber-50 text-amber-800 border border-amber-200' : ($crop->status === 'Sudah Pindah Tanam' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-blue-50 text-blue-700 border border-blue-200')) }}">
                        @if ($isActiveCrop)
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            {{ $labelCode }} {{ $currentHst }} • {{ $crop->status }}
                        @elseif ($crop->status === 'Sudah Pindah Tanam')
                            Sudah Pindah Tanam ({{ $labelCode }} {{ $crop->total_hst_panen ?? 0 }})
                        @elseif ($crop->status === 'Diakhiri')
                            Tanaman Diakhiri ({{ $labelCode }} {{ $crop->total_hst_panen ?? 0 }})
                        @else
                            Sudah Dipanen ({{ $labelCode }} {{ $crop->total_hst_panen ?? 0 }})
                        @endif
                    </span>
                    <button type="button"
                            onclick="openEditCropModal({{ $crop->id }}, '{{ addslashes($crop->nama_tanaman) }}', '{{ addslashes($crop->varietas ?? '') }}', '{{ addslashes($crop->populasi ?? '') }}', '{{ $crop->tanggal_tanam->toDateString() }}', `{{ addslashes($crop->catatan ?? '') }}`, '{{ addslashes($crop->emoji) }}')"
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-text-secondary hover:text-text transition-all shadow-xs">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                        </svg>
                        <span>Ubah</span>
                    </button>
                </div>
            </div>

            {{-- Bottom Row: Key Information Cards / Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-3.5">
                <div class="p-3 rounded-xl bg-gray-50/80 border border-gray-100">
                    <span class="text-[11px] font-semibold text-text-muted uppercase tracking-wider block">Benih yang {{ $crop->is_hss ? 'Disemai' : 'Ditanam' }}</span>
                    <span class="text-xs sm:text-sm font-bold text-gray-900 mt-0.5 block truncate" title="{{ $crop->varietas ?: ($crop->nama_tanaman ?? '-') }}">
                        {{ $crop->varietas ? $crop->varietas : ($crop->nama_tanaman ?? '-') }}
                    </span>
                </div>

                <div class="p-3 rounded-xl bg-gray-50/80 border border-gray-100">
                    <span class="text-[11px] font-semibold text-text-muted uppercase tracking-wider block">Populasi</span>
                    <span class="text-xs sm:text-sm font-bold text-gray-900 mt-0.5 block">
                        {{ $crop->populasi ? $crop->populasi : '-' }}
                    </span>
                </div>

                <div class="p-3 rounded-xl bg-gray-50/80 border border-gray-100">
                    <span class="text-[11px] font-semibold text-text-muted uppercase tracking-wider block">{{ $labelTanggal }}</span>
                    <span class="text-xs sm:text-sm font-bold text-gray-900 mt-0.5 block">
                        {{ \Carbon\Carbon::parse($crop->tanggal_tanam)->locale('id')->isoFormat('dddd') }}, {{ \Carbon\Carbon::parse($crop->tanggal_tanam)->format('d-m-Y') }}
                    </span>
                </div>

                <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/80 flex flex-col justify-between">
                    <span class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider block">Biaya Obat</span>
                    <div class="flex items-center justify-between gap-1 mt-0.5">
                        <span class="text-xs sm:text-sm font-black text-emerald-950 truncate">
                            {{ $medicineSummary['formatted_total_biaya'] }}
                        </span>
                        <button type="button"
                                onclick="switchDetailTab('obat')"
                                class="text-[10px] text-emerald-800 bg-emerald-200/60 hover:bg-emerald-200 px-2 py-0.5 rounded-md font-extrabold transition-colors shrink-0 cursor-pointer">
                            {{ $medicineSummary['total_jenis_obat'] }} Obat
                        </button>
                    </div>
                </div>
            </div>

            @if ($crop->catatan)
                <div class="mt-3 p-3 rounded-xl bg-amber-50/60 border border-amber-200/60 text-xs text-amber-900 flex items-start gap-2">
                    <span class="font-bold shrink-0">Catatan:</span>
                    <span class="leading-relaxed">{{ $crop->catatan }}</span>
                </div>
            @endif
        </div>

        {{-- ── Action Bar ── --}}
        <div class="p-3 sm:p-4 bg-gray-50/90 border-t border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
            <div class="flex items-center justify-between sm:justify-start gap-2 flex-wrap">
                <span class="font-bold text-gray-700 uppercase tracking-wider text-[11px] whitespace-nowrap">Log Kegiatan Per {{ $labelCode }}</span>
                @if ($medicineSummary['total_aplikasi_count'] > 0)
                    <button type="button"
                            onclick="switchDetailTab('obat')"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 hover:bg-emerald-200 transition-colors cursor-pointer shrink-0 whitespace-nowrap">
                        <svg class="w-3 h-3 text-emerald-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="6" width="18" height="15" rx="3"/>
                            <path d="M8 2h8v4H8z"/>
                            <path d="M12 10v7m-3.5-3.5h7"/>
                        </svg>
                        <span>{{ $medicineSummary['total_jenis_obat'] }} Obat ({{ $medicineSummary['formatted_total_tank'] }})</span>
                    </button>
                @endif
            </div>
            @if ($isActiveCrop)
                <button type="button"
                        onclick="openAddActivityModal({{ $currentHst }})"
                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 sm:py-1.5 rounded-xl sm:rounded-lg bg-primary hover:bg-primary-dark text-white font-semibold transition-all shadow-xs shrink-0 cursor-pointer w-full sm:w-auto text-xs sm:text-sm">
                    <svg class="w-3.5 h-3.5 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    <span>Catat Kegiatan</span>
                </button>
            @else
                <span class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg bg-gray-100 border border-gray-200 text-text-secondary font-medium text-[11px] w-full sm:w-auto">
                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>
                    <span>Arsip Log {{ $labelCode }} (Riwayat)</span>
                </span>
            @endif
        </div>
    </div>

    {{-- ── Sub-Tab Navigation Bar (Log Kalender HST vs Rangkuman Obat) ── --}}
    @php
        $detailTab = request('tab', 'kalender');
    @endphp
    <div class="flex items-center gap-2 mb-6 border-b border-gray-200/80 pb-2.5 overflow-x-auto no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0">
        <button type="button"
                onclick="switchDetailTab('kalender')"
                id="btn-detail-tab-kalender"
                class="detail-tab-button inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all shrink-0 whitespace-nowrap {{ $detailTab === 'kalender' ? 'bg-white text-primary-dark shadow-sm border border-gray-200' : 'text-text-secondary hover:text-text hover:bg-gray-100/60' }}">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
            </svg>
            <span>Log Kalender {{ $labelCode }}</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-semibold bg-gray-100 text-gray-700 shrink-0">
                {{ count($tableRows) }} Hari
            </span>
        </button>

        <button type="button"
                onclick="switchDetailTab('obat')"
                id="btn-detail-tab-obat"
                class="detail-tab-button inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all shrink-0 whitespace-nowrap {{ $detailTab === 'obat' ? 'bg-white text-primary-dark shadow-sm border border-gray-200' : 'text-text-secondary hover:text-text hover:bg-gray-100/60' }}">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="6" width="18" height="15" rx="3"/>
                <path d="M8 2h8v4H8z"/>
                <path d="M12 10v7m-3.5-3.5h7"/>
            </svg>
            <span>Rangkuman Obat</span>
            @if ($medicineSummary['total_aplikasi_count'] > 0)
                <span class="px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-semibold bg-emerald-100 text-emerald-800 shrink-0">
                    <span class="hidden sm:inline">{{ $medicineSummary['total_jenis_obat'] }} Obat • </span>{{ $medicineSummary['formatted_total_biaya'] }}
                </span>
            @endif
        </button>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════════ --}}
    {{-- ── TAB PANE: RANGKUMAN OBAT                                            ── --}}
    {{-- ══════════════════════════════════════════════════════════════════════════ --}}
    <div id="detail-pane-obat" class="detail-pane {{ $detailTab === 'obat' ? '' : 'hidden' }}">
        <div id="section-rangkuman-obat" class="bg-white rounded-2xl border border-emerald-100 shadow-sm overflow-hidden mb-6 transition-all scroll-mt-6">
            <div class="p-4 sm:p-5">
                {{-- Top Row: Identity & Action --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3.5 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0 shadow-2xs">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="6" width="18" height="15" rx="3"/>
                                <path d="M8 2h8v4H8z"/>
                                <path d="M12 10v7m-3.5-3.5h7"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="text-base sm:text-lg font-bold text-gray-900 leading-tight">
                                    Rangkuman Pemakaian Obat
                                </h3>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    {{ $crop->emoji }} {{ $crop->nama_tanaman }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Akumulasi total dosis, frekuensi aplikasi, tangki semprot, dan estimasi biaya obat untuk tanaman ini.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" 
                                onclick="toggleMedicineSummarySection()" 
                                id="btn-toggle-med-summary"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-gray-200 hover:border-emerald-300 bg-gray-50 hover:bg-emerald-50 text-xs font-semibold text-gray-700 hover:text-emerald-800 transition-all cursor-pointer shadow-2xs">
                            <span id="label-toggle-med-summary">Ciutkan</span>
                            <svg id="icon-toggle-med-summary" class="w-3.5 h-3.5 transform transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"/></svg>
                        </button>
                    </div>
                </div>

            <div id="body-rangkuman-obat" class="space-y-4 pt-3.5">
                {{-- 3 Key Summary Metric Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    {{-- 1. Total Biaya Obat --}}
                    <div class="p-3.5 rounded-2xl bg-gradient-to-br from-emerald-50/80 to-emerald-100/40 border border-emerald-200/80 flex items-center justify-between shadow-2xs">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800/90 block">Total Biaya Obat</span>
                            <span class="text-lg sm:text-xl font-black text-emerald-950 mt-0.5 block">
                                {{ $medicineSummary['formatted_total_biaya'] }}
                            </span>
                            @if (!empty($medicineSummary['formatted_biaya_per_populasi']) && $medicineSummary['formatted_biaya_per_populasi'] !== '—')
                                <div class="inline-flex items-center gap-1 text-[11px] font-bold text-teal-800 bg-teal-100/80 px-2 py-0.5 rounded-md border border-teal-200 mt-1" title="Total biaya obat dibagi populasi tanaman">
                                    <span>≈ {{ $medicineSummary['formatted_biaya_per_populasi'] }}</span>
                                    <span class="text-[10px] text-teal-700 font-normal">({{ $crop->formatted_populasi_label }})</span>
                                </div>
                            @else
                                <span class="text-[10px] text-emerald-700 font-medium">Estimasi pengeluaran obat</span>
                            @endif
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-xs">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- 2. Total Tangki & Aplikasi --}}
                    <div class="p-3.5 rounded-2xl bg-gradient-to-br from-amber-50/80 to-amber-100/40 border border-amber-200/80 flex items-center justify-between shadow-2xs">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-800/90 block">Tangki & Frekuensi</span>
                            <span class="text-lg sm:text-xl font-black text-amber-950 mt-0.5 block">
                                {{ $medicineSummary['formatted_total_tank'] }}
                            </span>
                            <span class="text-[10px] text-amber-700 font-medium">{{ $medicineSummary['total_aplikasi_count'] }}x Penyemprotan / Aplikasi</span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-xs">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- 3. Jenis Obat Digunakan --}}
                    <div class="p-3.5 rounded-2xl bg-gradient-to-br from-sky-50/80 to-sky-100/40 border border-sky-200/80 flex items-center justify-between shadow-2xs">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-sky-800/90 block">Jenis Obat Terpakai</span>
                            <span class="text-lg sm:text-xl font-black text-sky-950 mt-0.5 block">
                                {{ $medicineSummary['total_jenis_obat'] }} Obat
                            </span>
                            <span class="text-[10px] text-sky-700 font-medium">Bahan & formulasi terdaftar</span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-sky-600 text-white flex items-center justify-center shrink-0 shadow-xs">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="6" width="18" height="15" rx="3"/>
                                <path d="M8 2h8v4H8z"/>
                                <path d="M12 10v7m-3.5-3.5h7"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Table of Medicines Breakdown --}}
                @if (empty($medicineSummary['items']))
                    <div class="p-6 rounded-2xl border border-dashed border-gray-200 text-center bg-gray-50/50">
                        <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 mx-auto flex items-center justify-center mb-2">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V12m0 0C12 7.58 8.42 4 4 4c0 4.42 3.58 8 8 8zm0 0c0-4.42 3.58-8 8-8 0 4.42-3.58 8-8 8z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-gray-700">Belum ada pemakaian obat yang dicatat untuk {{ $crop->nama_tanaman }}</p>
                        <p class="text-[11px] text-gray-500 mt-0.5">Obat, dosis, dan jumlah tangki yang Anda masukkan saat mencatat kegiatan perawatan akan otomatis terakumulasi di sini.</p>
                    </div>
                @else
                    <div class="rounded-2xl border border-gray-200 overflow-hidden shadow-2xs">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-gray-50/90 border-b border-gray-200 text-gray-600 font-bold uppercase text-[10px] tracking-wider">
                                        <th class="py-2.5 px-3.5">Nama Obat</th>
                                        <th class="py-2.5 px-3.5">Kategori</th>
                                        <th class="py-2.5 px-3.5 text-center">Frekuensi & Tangki</th>
                                        <th class="py-2.5 px-3.5 text-center">Total Dosis</th>
                                        <th class="py-2.5 px-3.5 text-right">Total Estimasi Biaya</th>
                                        <th class="py-2.5 px-3.5 text-center">Riwayat {{ $labelCode }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($medicineSummary['items'] as $idx => $item)
                                        <tr class="hover:bg-emerald-50/30 transition-colors">
                                            <td class="py-3 px-3.5 font-bold text-gray-900">
                                                <div class="flex items-center gap-2">
                                                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                                    <span>{{ $item['nama'] }}</span>
                                                </div>
                                            </td>
                                            <td class="py-3 px-3.5">
                                                @if ($item['jenis'])
                                                    <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold {{ str_contains(strtolower($item['jenis']), 'insek') ? 'bg-amber-100 text-amber-800' : (str_contains(strtolower($item['jenis']), 'fungi') ? 'bg-blue-100 text-blue-800' : (str_contains(strtolower($item['jenis']), 'herbi') ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800')) }}">
                                                        {{ $item['jenis'] }}
                                                    </span>
                                                @else
                                                    <span class="text-gray-400 text-[11px]">—</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-3.5 text-center">
                                                <span class="font-bold text-gray-900">{{ $item['frekuensi'] }}x</span>
                                                <span class="text-gray-400 mx-1">•</span>
                                                <span class="text-emerald-700 font-semibold">{{ $item['formatted_total_tank'] }}</span>
                                            </td>
                                            <td class="py-3 px-3.5 text-center font-bold text-gray-900">
                                                <span class="px-2 py-0.5 rounded-lg bg-gray-100 font-mono text-[11px] text-gray-800">{{ $item['total_dosis_text'] }}</span>
                                            </td>
                                            <td class="py-3 px-3.5 text-right font-black text-emerald-800">
                                                <span>{{ $item['formatted_total_biaya'] }}</span>
                                                @if (!empty($item['formatted_biaya_per_populasi']) && $item['formatted_biaya_per_populasi'] !== '—')
                                                    <div class="mt-0.5">
                                                        <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-bold bg-teal-50 text-teal-800 border border-teal-200 whitespace-nowrap" title="Biaya per {{ $crop->populasi_unit_label }}">
                                                            {{ $item['formatted_biaya_per_populasi'] }}
                                                        </span>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="py-3 px-3.5 text-center">
                                                <div class="flex items-center justify-center gap-1 flex-wrap max-w-xs mx-auto">
                                                    @foreach ($item['riwayat'] as $r)
                                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-50 border border-emerald-200 text-emerald-800" 
                                                              title="{{ $r['nama_kegiatan'] }} ({{ $r['tanggal'] ?? $labelCode.' '.$r['hst'] }}): {{ $r['dosis_per_tank_text'] }} ({{ $r['jumlah_tank'] }} Tank = {{ $r['total_dosis_text'] }}, {{ $r['formatted_biaya'] }})">
                                                            {{ $labelCode }} {{ $r['hst'] }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-50/80 border-t border-gray-200">
                                    <tr class="text-xs">
                                        <td colspan="2" class="py-2.5 px-3.5 font-bold text-gray-700">
                                            Subtotal
                                        </td>
                                        <td class="py-2.5 px-3.5 text-center text-gray-400 font-normal">
                                            —
                                        </td>
                                        <td class="py-2.5 px-3.5 text-center text-gray-400 font-normal">
                                            —
                                        </td>
                                        <td class="py-2.5 px-3.5 text-right">
                                            <span class="font-bold text-gray-900 text-xs block leading-tight">{{ $medicineSummary['formatted_total_biaya'] }}</span>
                                            @if (!empty($medicineSummary['formatted_biaya_per_populasi']) && $medicineSummary['formatted_biaya_per_populasi'] !== '—')
                                                <div class="mt-0.5">
                                                    <span class="inline-block px-1.5 py-0.2 rounded text-[10px] font-semibold bg-teal-50 text-teal-800 border border-teal-200 whitespace-nowrap" title="Total akumulasi biaya obat dibagi populasi ({{ $crop->formatted_populasi_label }})">
                                                        ≈ {{ $medicineSummary['formatted_biaya_per_populasi'] }}
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="py-2.5 px-3.5 text-center text-gray-400 font-normal">
                                            —
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

    {{-- ══════════════════════════════════════════════════════════════════════════ --}}
    {{-- ── TAB PANE: LOG KALENDER HST                                          ── --}}
    {{-- ══════════════════════════════════════════════════════════════════════════ --}}
    <div id="detail-pane-kalender" class="detail-pane {{ $detailTab === 'kalender' ? '' : 'hidden' }}">
        {{-- ── TABEL LOG HST PER TANAMAN ── --}}
        <div id="section-kalender-table" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-0 font-sans text-xs sm:text-sm">
                    {{-- Table Header --}}
                    <thead>
                        <tr class="bg-gray-100 text-gray-900 font-bold uppercase tracking-wider text-center">
                            <th class="py-3 px-2 w-[76px] min-w-[76px] max-w-[76px] border-b-2 border-r border-gray-300 font-extrabold sticky left-0 z-30 bg-gray-100 shadow-[3px_0_6px_-2px_rgba(0,0,0,0.14)]">{{ $labelCode }}</th>
                            <th class="py-3 px-4 w-44 sm:w-56 border-b-2 border-r border-gray-300 font-extrabold text-left bg-gray-100">KALENDER</th>
                            <th class="py-3 px-4 w-40 sm:w-48 border-b-2 border-r border-gray-300 font-extrabold text-left bg-gray-100">KEGIATAN</th>
                            <th class="py-3 px-4 min-w-[220px] max-w-[320px] border-b-2 border-r border-gray-300 font-extrabold text-left bg-gray-100">APLIKASI OBAT</th>
                            <th class="py-3 px-4 w-36 sm:w-44 border-b-2 border-r border-gray-300 font-extrabold text-left bg-gray-100">SASARAN</th>
                            <th class="py-3 px-4 min-w-[180px] max-w-[260px] border-b-2 border-gray-300 font-extrabold text-left bg-gray-100">KETERANGAN</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($tableRows as $row)
                            @php
                                $hasAct = $row['activities']->isNotEmpty();
                                $hasPending = $row['activities']->where('status', 'Belum')->isNotEmpty();
                                $isToday = $row['is_today'];
                                $isTomorrow = $row['is_tomorrow'];
                                $isPlantingDay = $row['is_planting_day'];
                            @endphp
                            <tr id="hst-row-{{ $row['hst'] }}"
                                data-hst="{{ $row['hst'] }}"
                                data-has-activity="{{ $hasAct ? '1' : '0' }}"
                                data-is-today="{{ $isToday ? '1' : '0' }}"
                                data-is-tomorrow="{{ $isTomorrow ? '1' : '0' }}"
                                data-has-pending="{{ $hasPending ? '1' : '0' }}"
                                class="hst-table-row transition-colors group">

                                {{-- 1. Kolom HST / HSS (Sticky di Mobile saat Scroll ke Samping, Solid 100% Opaque) --}}
                                <td class="py-3 px-2 text-center align-top font-mono font-bold whitespace-nowrap sticky left-0 z-20 w-[76px] min-w-[76px] max-w-[76px] border-b border-r shadow-[3px_0_6px_-2px_rgba(0,0,0,0.14)] {{ $isToday ? 'bg-[#dcfce7] border-b-[#86efac] border-r-emerald-500 text-emerald-950' : ($isTomorrow ? 'bg-[#fef3c7] border-b-[#fde68a] border-r-amber-400 text-gray-900' : ($isPlantingDay ? 'bg-[#ecfdf5] border-b-[#a7f3d0] border-r-emerald-400 text-gray-900' : 'bg-white group-hover:bg-gray-50 border-b-gray-200 border-r-gray-300 text-gray-900')) }}">
                                    <div class="flex flex-col items-center justify-center">
                                        <span class="text-sm sm:text-base font-black {{ $isToday ? 'text-emerald-900' : 'text-gray-900' }}">
                                            {{ $row['hst'] }}{{ $labelCode }}
                                        </span>
                                        @if ($isToday)
                                            <span class="mt-0.5 px-2 py-0.5 rounded text-[9px] font-black bg-[#16a34a] text-white tracking-wider shadow-xs">
                                                HARI INI
                                            </span>
                                        @elseif ($isTomorrow)
                                            <span class="mt-0.5 px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-500 text-white tracking-wider">
                                                BESOK
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- 2. Kolom KALENDER --}}
                                <td class="py-3 px-4 align-top whitespace-nowrap border-b border-r border-gray-300 {{ $isToday ? 'bg-[#dcfce7] border-b-[#86efac] border-r-emerald-300 text-emerald-950 font-bold' : ($isTomorrow ? 'bg-[#fffbeb] border-b-[#fde68a]' : ($isPlantingDay ? 'bg-[#f0fdf4] border-b-[#a7f3d0]' : 'bg-white group-hover:bg-gray-50/50 border-b-gray-200')) }}">
                                <div class="{{ $isToday ? 'font-bold text-emerald-950 text-sm' : 'font-medium text-gray-800' }}">
                                    {{ $row['date']->locale('id')->isoFormat('dddd') }}, {{ $row['date']->format('d-m-Y') }}
                                </div>
                                @if ($isPlantingDay)
                                    <div class="text-[11px] text-emerald-700 font-semibold mt-0.5 inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V12m0 0C12 7.58 8.42 4 4 4c0 4.42 3.58 8 8 8zm0 0c0-4.42 3.58-8 8-8 0 4.42-3.58 8-8 8z"/>
                                        </svg>
                                        <span>{{ $crop->is_hss ? 'Hari Pertama Semai' : 'Hari Pertama Tanam' }}</span>
                                    </div>
                                @endif
                                @if (!empty($row['harvests']) && $row['harvests']->isNotEmpty())
                                    <div class="mt-1 space-y-1">
                                        @foreach ($row['harvests'] as $hrv)
                                            <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-100 text-amber-900 border border-amber-300 text-[11px] font-bold">
                                                <svg class="w-3 h-3 text-amber-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18c-2 2-3 5-3 9 0 3.5 1 6.5 3 9m0-18c2 2 3 5 3 9 0 3.5-1 6.5-3 9M6.5 7.5c2 1 4.5 1.5 5.5 1.5m-5.5 5c2 1 4.5 1.5 5.5 1.5m11-6.5c-2 1-4.5 1.5-5.5 1.5m5.5 5c-2 1-4.5 1.5-5.5 1.5"/>
                                                </svg>
                                                <span>Panen ke-{{ $hrv->panen_ke }}</span>
                                                @if ($hrv->total_panen)
                                                    <span class="text-amber-800 font-medium">({{ $hrv->total_panen }})</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>

                            {{-- 3. Kolom KEGIATAN --}}
                            <td class="py-3 px-4 align-top border-b border-r border-gray-300 {{ $isToday ? 'bg-[#dcfce7] border-b-[#86efac] border-r-emerald-300 text-emerald-950' : ($isTomorrow ? 'bg-[#fffbeb] border-b-[#fde68a]' : ($isPlantingDay ? 'bg-[#f0fdf4] border-b-[#a7f3d0]' : 'bg-white group-hover:bg-gray-50/50 border-b-gray-200')) }}">
                                @if ($hasAct)
                                    <div class="space-y-2">
                                        @if ($isPlantingDay)
                                            <div class="text-emerald-800 font-bold flex items-center gap-1.5 pb-1 border-b border-gray-100">
                                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V12m0 0C12 7.58 8.42 4 4 4c0 4.42 3.58 8 8 8zm0 0c0-4.42 3.58-8 8-8 0 4.42-3.58 8-8 8z"/>
                                                </svg>
                                                <span>{{ $crop->is_hss ? 'Menyemai Bibit' : 'Menanam Bibit' }}</span>
                                            </div>
                                        @endif
                                        @foreach ($row['activities'] as $act)
                                            @php
                                                $isDone = $act->status === 'Selesai';
                                            @endphp
                                            <div id="activity-item-{{ $act->id }}" class="flex items-start justify-between gap-2 p-1.5 rounded-lg {{ $isToday ? 'bg-white/90 border border-emerald-300 shadow-xs' : ($isDone ? 'bg-gray-100/80 text-text-muted' : 'bg-white border border-gray-200') }}">
                                                <div class="min-w-0 flex-1 flex items-start gap-2">
                                                    {{-- Tombol Toggle Status Selesai / Belum --}}
                                                    <button type="button"
                                                            onclick="toggleActivityStatus({{ $act->id }})"
                                                            title="{{ $isDone ? 'Status: Selesai. Klik untuk batalkan (stok obat/perlengkapan akan dikembalikan).' : 'Status: Belum. Klik untuk tandai Selesai (stok obat/perlengkapan akan otomatis dipotong).' }}"
                                                            class="w-5 h-5 mt-0.5 rounded-md flex items-center justify-center transition-all cursor-pointer shrink-0 {{ $isDone ? 'bg-emerald-600 border-2 border-emerald-600 text-white shadow-2xs hover:bg-emerald-700' : 'border-2 border-gray-300 hover:border-emerald-500 hover:bg-emerald-50 text-transparent hover:text-emerald-600' }}">
                                                        <svg class="w-3.5 h-3.5 {{ $isDone ? 'block' : 'opacity-0 hover:opacity-100' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                                        </svg>
                                                    </button>

                                                    <div class="min-w-0 flex-1">
                                                        <span class="font-semibold text-xs sm:text-sm {{ $isDone ? 'line-through text-gray-400' : 'text-gray-900' }} break-words">
                                                            {{ $act->nama_kegiatan }}
                                                        </span>
                                                    </div>
                                                </div>

                                                {{-- Tombol Edit / Hapus Kegiatan --}}
                                                <div class="flex items-center gap-1 shrink-0 opacity-80 group-hover:opacity-100">
                                                    <button type="button"
                                                            onclick="openEditActivityModal({{ $act->id }}, '{{ addslashes($act->nama_kegiatan) }}', {{ $act->target_hst }}, '{{ $row['date']->toDateString() }}', `{{ addslashes($act->aplikasi_obat ?? '') }}`, `{{ addslashes($act->sasaran ?? '') }}`, `{{ addslashes($act->keterangan ?? $act->catatan ?? '') }}`, {{ json_encode($act->foto_urls) }}, {{ (float) ($act->jumlah_tank ?? 1) }}, {{ (float) ($act->total_biaya_obat ?? 0) }}, '{{ $act->metode_aplikasi ?? 'Semprot' }}', {{ (float) ($act->populasi_target ?? ($crop->numeric_populasi ?? 0)) }}, {{ $act->dosis_per_tanaman !== null ? (float) $act->dosis_per_tanaman : 'null' }})"
                                                            title="Edit kegiatan"
                                                            class="p-1 rounded hover:bg-gray-200 text-text-secondary">
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                                        </svg>
                                                    </button>
                                                    <form method="POST"
                                                          action="/kalender-hst/kegiatan/{{ $act->id }}"
                                                          data-confirm-delete="{{ $act->nama_kegiatan }}"
                                                          data-confirm-title="Hapus Kegiatan?">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" title="Hapus kegiatan dan file foto fisiknya" class="p-1 rounded hover:bg-red-100 text-red-500">
                                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                        @if ($isActiveCrop)
                                            <button type="button"
                                                    onclick="openAddActivityModal({{ $row['hst'] }}, '{{ $row['date']->toDateString() }}')"
                                                    class="mt-1 text-[11px] font-semibold text-primary hover:underline inline-flex items-center gap-0.5 opacity-80 hover:opacity-100 cursor-pointer">
                                                <span>Catat lagi</span>
                                            </button>
                                        @endif
                                    </div>
                                @elseif ($isPlantingDay)
                                    <div class="space-y-1.5">
                                        <div class="text-emerald-800 font-bold flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V12m0 0C12 7.58 8.42 4 4 4c0 4.42 3.58 8 8 8zm0 0c0-4.42 3.58-8 8-8 0 4.42-3.58 8-8 8z"/>
                                            </svg>
                                            <span>{{ $crop->is_hss ? 'Menyemai Bibit' : 'Menanam Bibit' }}</span>
                                        </div>
                                        @if ($isActiveCrop)
                                            <button type="button"
                                                    onclick="openAddActivityModal({{ $row['hst'] }}, '{{ $row['date']->toDateString() }}')"
                                                    class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-md text-emerald-800 bg-emerald-50/70 hover:bg-emerald-100 border border-emerald-200 shadow-2xs transition-colors cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                                <span>Catat</span>
                                            </button>
                                        @endif
                                    </div>
                                @endif

                                @if (!empty($row['harvests']) && $row['harvests']->isNotEmpty())
                                    <div class="space-y-1.5 {{ $hasAct || $isPlantingDay ? 'mt-2 pt-2 border-t border-gray-200' : '' }}">
                                        @foreach ($row['harvests'] as $hrv)
                                            <div class="p-2 rounded-lg bg-amber-50/90 border border-amber-200 text-xs text-amber-950">
                                                <div class="font-bold flex items-center justify-between gap-2 flex-wrap">
                                                    <span class="flex items-center gap-1.5">
                                                        <svg class="w-3.5 h-3.5 text-amber-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18c-2 2-3 5-3 9 0 3.5 1 6.5 3 9m0-18c2 2 3 5 3 9 0 3.5-1 6.5-3 9M6.5 7.5c2 1 4.5 1.5 5.5 1.5m-5.5 5c2 1 4.5 1.5 5.5 1.5m11-6.5c-2 1-4.5 1.5-5.5 1.5m5.5 5c-2 1-4.5 1.5-5.5 1.5"/>
                                                        </svg>
                                                        <span>Panen ke-{{ $hrv->panen_ke }}</span>
                                                        @if ($hrv->total_panen)
                                                             <span class="text-amber-800 font-semibold">: {{ $hrv->total_panen }}</span>
                                                        @endif
                                                    </span>
                                                    <div class="flex items-center gap-1.5 text-[11px]">
                                                        @if ($hrv->numeric_harga_kotor > 0)
                                                            <span class="text-emerald-800 font-extrabold bg-emerald-100/70 px-1.5 py-0.5 rounded border border-emerald-300">
                                                                Kotor: {{ $hrv->formatted_harga_kotor }}
                                                            </span>
                                                        @elseif ($hrv->harga_panen)
                                                            <span class="text-emerald-700 font-semibold">{{ str_starts_with($hrv->harga_panen, 'Rp') ? $hrv->harga_panen : 'Rp ' . $hrv->harga_panen }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                @if ($hrv->numeric_total_biaya > 0 || $hrv->numeric_pendapatan_bersih != 0)
                                                    <div class="mt-1.5 pt-1.5 border-t border-amber-200/60 flex items-center gap-1.5 flex-wrap text-[10px]">
                                                        @if ($hrv->numeric_ongkos_panen > 0)
                                                            <span class="px-1.5 py-0.5 rounded bg-white text-gray-700 border border-gray-200">Ongkos: {{ $hrv->formatted_ongkos_panen }}</span>
                                                        @endif
                                                        @if ($hrv->numeric_modal_benih > 0)
                                                            <span class="px-1.5 py-0.5 rounded bg-white text-gray-700 border border-gray-200">Benih: {{ $hrv->formatted_modal_benih }}</span>
                                                        @endif
                                                        @if ($hrv->numeric_biaya_obat > 0)
                                                            <span class="px-1.5 py-0.5 rounded bg-white text-gray-700 border border-gray-200">Obat: {{ $hrv->formatted_biaya_obat }}</span>
                                                        @endif
                                                        @if ($hrv->numeric_pendapatan_bersih != 0)
                                                            <span class="px-1.5 py-0.5 rounded border {{ $hrv->numeric_pendapatan_bersih >= 0 ? 'bg-emerald-100/80 text-emerald-900 border-emerald-300 font-extrabold' : 'bg-rose-100/80 text-rose-900 border-rose-300 font-extrabold' }}">
                                                                Bersih: {{ $hrv->formatted_pendapatan_bersih }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                @endif
                                                @if ($hrv->catatan)
                                                    <p class="text-[11px] text-amber-800 mt-0.5 italic">{{ $hrv->catatan }}</p>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                @if ($isActiveCrop && ! $hasAct && ! $isPlantingDay)
                                    <button type="button"
                                            onclick="openAddActivityModal({{ $row['hst'] }}, '{{ $row['date']->toDateString() }}')"
                                            class="{{ $isToday ? 'inline-flex font-bold text-emerald-800 bg-white px-2.5 py-1 rounded-md border border-emerald-300 shadow-xs' : 'inline-flex items-center gap-1 text-xs font-semibold px-2 py-1 rounded-md text-emerald-800 bg-emerald-50/70 hover:bg-emerald-100 border border-emerald-200 shadow-2xs transition-colors' }} cursor-pointer {{ !empty($row['harvests']) && $row['harvests']->isNotEmpty() ? 'mt-2' : '' }}">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                        <span>Catat</span>
                                    </button>
                                @endif
                            </td>

                            {{-- 4. Kolom APLIKASI OBAT (Berstruktur & Rapi) --}}
                            <td class="py-3 px-4 align-top leading-relaxed border-b border-r border-gray-300 {{ $isToday ? 'bg-[#dcfce7] border-b-[#86efac] border-r-emerald-300 text-emerald-950 font-medium' : ($isTomorrow ? 'bg-[#fffbeb] border-b-[#fde68a] text-gray-800' : ($isPlantingDay ? 'bg-[#f0fdf4] border-b-[#a7f3d0] text-gray-800' : 'bg-white group-hover:bg-gray-50/50 border-b-gray-200 text-gray-800')) }}">
                                @if ($hasAct)
                                    <div class="space-y-2.5">
                                        @foreach ($row['activities'] as $act)
                                            <div>
                                                @if ($act->aplikasi_obat)
                                                    @php
                                                        $rawObat = $act->aplikasi_obat;
                                                        // Pecah berdasarkan koma jika ada multi-obat
                                                        $obatItems = array_filter(array_map('trim', explode(',', $rawObat)));
                                                    @endphp
                                                    @if (count($obatItems) > 1)
                                                        <div class="space-y-1.5 obat-group-container">
                                                            @foreach ($obatItems as $oIdx => $oItem)
                                                                @php
                                                                    $itemText = $oItem;
                                                                    $itemPrice = null;
                                                                    if (preg_match('/^(.*?)\s*\((Rp\s*[\d.,]+)\)$/i', $oItem, $mPrice)) {
                                                                        $itemText = trim($mPrice[1]);
                                                                        $itemPrice = trim($mPrice[2]);
                                                                    }
                                                                @endphp
                                                                <div class="text-xs leading-snug flex items-start gap-1.5 {{ $oIdx >= 2 ? 'obat-extra-item hidden' : '' }}">
                                                                    <span class="text-emerald-600 font-bold shrink-0 mt-0.5">•</span>
                                                                    <div class="min-w-0 flex flex-wrap items-center gap-1">
                                                                        <span class="font-medium {{ $isToday ? 'text-emerald-950 font-semibold' : 'text-gray-900' }} break-words">{{ $itemText }}</span>
                                                                        @if ($itemPrice)
                                                                            <span class="inline-block px-1.5 py-0.2 rounded text-[10px] font-bold bg-emerald-100/90 text-emerald-800 border border-emerald-300 whitespace-nowrap">{{ $itemPrice }}</span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                            @if (count($obatItems) > 2)
                                                                <button type="button"
                                                                        onclick="toggleObatItems(this)"
                                                                        class="text-[10px] text-emerald-700 hover:text-emerald-900 font-bold underline cursor-pointer mt-0.5 block">
                                                                    + Lihat {{ count($obatItems) - 2 }} obat lainnya...
                                                                </button>
                                                            @endif
                                                        </div>
                                                    @else
                                                        @php
                                                            $singleText = $rawObat;
                                                            $singlePrice = null;
                                                            if (preg_match('/^(.*?)\s*\((Rp\s*[\d.,]+)\)$/i', $rawObat, $mPrice)) {
                                                                $singleText = trim($mPrice[1]);
                                                                $singlePrice = trim($mPrice[2]);
                                                            }
                                                        @endphp
                                                        <div class="text-xs font-medium leading-relaxed {{ $isToday ? 'text-emerald-950 font-semibold' : 'text-gray-900' }} break-words flex flex-wrap items-center gap-1">
                                                            <span>{{ $singleText }}</span>
                                                            @if ($singlePrice)
                                                                <span class="inline-block px-1.5 py-0.2 rounded text-[10px] font-bold bg-emerald-100/90 text-emerald-800 border border-emerald-300 whitespace-nowrap">{{ $singlePrice }}</span>
                                                            @endif
                                                        </div>
                                                    @endif

                                                    @if ($act->metode_aplikasi === 'Kocor' || $act->metode_aplikasi === 'Tabur' || ($act->jumlah_tank && $act->jumlah_tank > 1) || $act->total_biaya_obat)
                                                        <div class="flex items-center gap-1.5 flex-wrap mt-1.5 pt-1 border-t border-emerald-100/60">
                                                            @if ($act->metode_aplikasi === 'Kocor')
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200" title="Metode Kocor">
                                                                    <span>🪣 Kocor @if ($act->dosis_per_tanaman) ({{ (float) $act->dosis_per_tanaman }} ml/{{ $crop->populasi_unit_label }}) @endif</span>
                                                                </span>
                                                            @elseif ($act->metode_aplikasi === 'Tabur')
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-orange-50 text-orange-800 border border-orange-200" title="Metode Tabur">
                                                                    <span>🌾 Tabur @if ($act->dosis_per_tanaman) ({{ (float) $act->dosis_per_tanaman }} g/{{ $crop->populasi_unit_label }}) @endif</span>
                                                                </span>
                                                            @elseif ($act->jumlah_tank)
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-800 border border-blue-200" title="Jumlah tank semprot">
                                                                    <svg class="w-3 h-3 text-blue-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                                                    </svg>
                                                                    <span>{{ $act->formatted_jumlah_tank }}</span>
                                                                </span>
                                                            @endif
                                                            @if ($act->total_biaya_obat)
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-100/90 text-emerald-900 border border-emerald-300" title="Total biaya obat kegiatan ini">
                                                                    <svg class="w-3 h-3 text-emerald-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                                    </svg>
                                                                    <span>Total: {{ $act->formatted_total_biaya_obat }}</span>
                                                                </span>
                                                                @if ($act->formatted_biaya_per_populasi)
                                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-teal-50 text-teal-800 border border-teal-200" title="Biaya per {{ $crop->populasi_unit_label }}: {{ $act->formatted_total_biaya_obat }} ÷ {{ $crop->formatted_populasi_label }}">
                                                                        <span>{{ $act->formatted_biaya_per_populasi }}</span>
                                                                    </span>
                                                                @endif
                                                            @endif
                                                        </div>
                                                    @endif
                                                @else
                                                    <span class="{{ $isToday ? 'text-emerald-500' : 'text-gray-300' }}">-</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    @if ($isActiveCrop)
                                        <button type="button"
                                                onclick="openAddActivityModal({{ $row['hst'] }}, '{{ $row['date']->toDateString() }}')"
                                                class="text-xs text-emerald-700 hover:text-emerald-900 font-semibold hover:underline inline-flex items-center gap-1 cursor-pointer"
                                                title="Catat aplikasi obat pada {{ $labelCode }} ini">
                                            <span>+ Tambah Obat</span>
                                        </button>
                                    @else
                                        <span class="{{ $isToday ? 'text-emerald-500' : 'text-gray-300' }}">-</span>
                                    @endif
                                @endif
                            </td>

                            {{-- 5. Kolom SASARAN --}}
                            <td class="py-3 px-4 align-top border-b border-r border-gray-300 {{ $isToday ? 'bg-[#dcfce7] border-b-[#86efac] border-r-emerald-300 text-emerald-950' : ($isTomorrow ? 'bg-[#fffbeb] border-b-[#fde68a] text-gray-800' : ($isPlantingDay ? 'bg-[#f0fdf4] border-b-[#a7f3d0] text-gray-800' : 'bg-white group-hover:bg-gray-50/50 border-b-gray-200 text-gray-800')) }}">
                                @if ($hasAct)
                                    <div class="space-y-2">
                                        @foreach ($row['activities'] as $act)
                                            <div>
                                                @if ($act->sasaran)
                                                    <span class="inline-block px-2 py-0.5 rounded {{ $isToday ? 'bg-white/90 text-emerald-900 font-semibold border border-emerald-300' : 'bg-gray-100 text-gray-800 text-xs font-medium' }} break-words max-w-[200px]">
                                                        {{ $act->sasaran }}
                                                    </span>
                                                @else
                                                    <span class="{{ $isToday ? 'text-emerald-500' : 'text-gray-300' }}">-</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="{{ $isToday ? 'text-emerald-500' : 'text-gray-300' }}">-</span>
                                @endif
                            </td>

                            {{-- 6. Kolom KETERANGAN (Expandable jika Panjang) --}}
                            <td class="py-3 px-4 align-top border-b border-gray-300 {{ $isToday ? 'bg-[#dcfce7] border-b-[#86efac] text-emerald-950 font-medium' : ($isTomorrow ? 'bg-[#fffbeb] border-b-[#fde68a] text-gray-800' : ($isPlantingDay ? 'bg-[#f0fdf4] border-b-[#a7f3d0] text-gray-800' : 'bg-white group-hover:bg-gray-50/50 border-b-gray-200 text-gray-800')) }}">
                                @if ($isPlantingDay)
                                    <div class="font-bold text-emerald-800 flex items-center gap-1.5">
                                        <span class="px-2 py-0.5 rounded-md bg-emerald-100 border border-emerald-300 text-emerald-900">
                                            {{ $crop->is_hss ? 'Hari Semai' : 'Hari Menanam' }}
                                        </span>
                                    </div>
                                    @if ($crop->catatan)
                                        <p class="text-xs text-text-muted mt-1 italic break-words">{{ $crop->catatan }}</p>
                                    @endif
                                @elseif ($hasAct)
                                    <div class="space-y-2">
                                        @foreach ($row['activities'] as $act)
                                            @php
                                                $ket = $act->keterangan ?? $act->catatan;
                                            @endphp
                                            @if ($ket)
                                                <div class="text-xs leading-relaxed {{ $isToday ? 'text-emerald-950 font-medium' : 'text-gray-700' }}">
                                                    <div class="{{ strlen($ket) > 80 ? 'line-clamp-2' : '' }} break-words transition-all">
                                                        {{ $ket }}
                                                    </div>
                                                    @if (strlen($ket) > 80)
                                                        <button type="button"
                                                                onclick="toggleLineClamp(this)"
                                                                class="text-[10px] text-emerald-700 hover:text-emerald-900 font-bold underline mt-0.5 block cursor-pointer">
                                                            Selengkapnya...
                                                        </button>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="{{ $isToday ? 'text-emerald-500' : 'text-gray-300' }}">-</span>
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <span class="{{ $isToday ? 'text-emerald-500' : 'text-gray-300' }}">-</span>
                                @endif
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- ── Footer Bar / Load More {{ $labelCode }} ── --}}
        <div class="p-4 bg-gray-50 border-t border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="text-text-muted">
                @if ($isActiveCrop && $maxRowHst > $currentHst + 1)
                    Menampilkan baris {{ $labelCode }} 0 sampai {{ $labelCode }} {{ $maxRowHst }} <span class="text-gray-400 font-normal">(Hari ini: {{ $labelCode }} {{ $currentHst }}, Besok: {{ $labelCode }} {{ $currentHst + 1 }})</span>.
                @elseif ($isActiveCrop)
                    Menampilkan baris {{ $labelCode }} 0 sampai besok ({{ $labelCode }} {{ $maxRowHst }}).
                @else
                    Menampilkan baris {{ $labelCode }} 0 sampai selesai ({{ $labelCode }} {{ $maxRowHst }}).
                @endif
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                @if ($isActiveCrop)
                    @if ($maxRowHst > $currentHst + 1)
                        <a href="{{ $cropRoute }}?limit_hst=reset"
                           class="px-3.5 py-1.5 rounded-lg border border-amber-300 bg-amber-50 hover:bg-amber-100 font-semibold text-amber-800 transition-colors shadow-xs"
                           title="Kembalikan batas tampilan kalender ke besok ({{ $labelCode }} {{ $currentHst + 1 }})">
                            ↺ Reset ke Besok ({{ $labelCode }} {{ $currentHst + 1 }})
                        </a>
                    @endif
                    <a href="{{ $cropRoute }}?limit_hst={{ $maxRowHst + 15 }}#hst-row-{{ $maxRowHst }}"
                       class="px-3.5 py-1.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 font-semibold text-gray-800 transition-colors shadow-xs">
                        + Tambah 15 Baris {{ $labelCode }}
                    </a>
                    <a href="{{ $cropRoute }}?limit_hst=120#hst-row-{{ $maxRowHst }}"
                       class="px-3.5 py-1.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 font-semibold text-gray-800 transition-colors shadow-xs">
                        Tampilkan 120 {{ $labelCode }} (1 Musim Penuh)
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL: TAMBAH KEGIATAN (KEGIATAN, OBAT, SASARAN, KETERANGAN) --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-add-activity"
     onclick="if(event.target === this) closeModal('modal-add-activity')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-xl w-full shadow-2xl border border-gray-200 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up">
        {{-- Drag Pill for Mobile --}}
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>

        {{-- Header Modal (Fixed / Diam tidak ikut ter-scroll) --}}
        <div class="flex items-center justify-between px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-100 bg-white shrink-0">
            <div>
                <h3 class="text-base font-bold text-gray-900">Catat Log Kegiatan Perawatan</h3>
                <p class="text-xs text-text-muted mt-0.5">Komoditas: {{ $crop->nama_tanaman }} ({{ $crop->varietas ?? 'Tanpa Varietas' }})</p>
            </div>
            <button type="button" onclick="closeModal('modal-add-activity')" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors cursor-pointer" title="Tutup">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Form & Scrollable Body --}}
        <form id="form-add-activity" method="POST" action="{{ $cropRoute }}/kegiatan" enctype="multipart/form-data" class="flex-1 flex flex-col min-h-0">
            @csrf
            <input type="hidden" name="redirect_to" value="show">

            {{-- Area Scrollable Konten Form --}}
            <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-4">

            {{-- Synchronized HST and Date --}}
            <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200 space-y-2">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="add-target-hst" class="block text-xs font-semibold text-emerald-950 mb-1">
                            Target {{ $labelCode }} ({{ $labelHari }})
                        </label>
                        <div class="relative flex items-center">
                            <input type="number"
                                   id="add-target-hst"
                                   name="target_hst"
                                   min="0"
                                   value="{{ $currentHst }}"
                                   oninput="syncFromHst('add')"
                                   class="field-input w-full px-3 py-2 rounded-xl border border-emerald-300 text-sm font-mono font-bold text-emerald-950 bg-white focus:border-primary">
                            <span class="absolute right-3 text-xs font-mono font-semibold text-emerald-700">{{ $labelCode }}</span>
                        </div>
                    </div>

                    <div>
                        <label for="add-tanggal-kegiatan" class="block text-xs font-semibold text-emerald-950 mb-1">
                            Tanggal Kalender
                        </label>
                        <input type="date"
                               id="add-tanggal-kegiatan"
                               name="tanggal_kegiatan"
                               value="{{ now()->toDateString() }}"
                               oninput="syncFromDate('add')"
                               class="field-input w-full px-3 py-2 rounded-xl border border-emerald-300 text-sm bg-white focus:border-primary">
                    </div>
                </div>
                <p class="text-[11px] text-emerald-800">
                    {{ $labelCode }} 0 = {{ $labelTanggal }} ({{ $crop->tanggal_tanam->format('d-m-Y') }}). Mengubah tanggal atau {{ $labelCode }} akan sinkron otomatis.
                </p>
            </div>

            {{-- Nama Kegiatan --}}
            <div>
                <label for="add-nama-kegiatan" class="block text-xs font-semibold text-gray-900 mb-1">
                    Nama Kegiatan <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="text"
                           id="add-nama-kegiatan"
                           name="nama_kegiatan"
                           placeholder="Contoh: Nyemprot, Pemupukan Susulan, Kocor, Penyiangan"
                           required
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                </div>
            </div>

            {{-- Aplikasi Obat & Dosis Terintegrasi --}}
            <div class="rounded-2xl border border-emerald-200/90 bg-emerald-50/40 p-3 sm:p-4 space-y-3" id="add-obat-section">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                        <div>
                            <label class="block text-xs font-bold text-emerald-950 uppercase tracking-wider">
                                Aplikasi Obat & Dosis (Terintegrasi)
                            </label>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button"
                                onclick="addObatRow('add')"
                                id="add-btn-add-mix"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-2xs transition-all cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            <span>Tambah Obat</span>
                        </button>
                    </div>
                </div>

                {{-- Pilihan 3 Metode Aplikasi Sebelum Dosis Obat: Semprot, Kocor, Tabur --}}
                <div class="p-2.5 rounded-xl bg-white border border-emerald-200/90 shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-800 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
                            </svg>
                            <span>Metode Aplikasi</span>
                        </span>
                        <span id="add-metode-badge" class="text-[10px] font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-full">Semprot</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-1">
                        <label class="cursor-pointer">
                            <input type="radio" name="metode_aplikasi" value="Semprot" checked onchange="setMetodeAplikasi('add', 'Semprot')" class="sr-only peer">
                            <div class="py-2 px-2 text-center rounded-xl border border-gray-200 bg-gray-50/70 peer-checked:bg-emerald-600 peer-checked:border-emerald-600 peer-checked:text-white font-bold text-xs text-gray-700 transition-all shadow-2xs flex flex-col sm:flex-row items-center justify-center gap-1">
                                <span>🌧️</span>
                                <span>Semprot</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="metode_aplikasi" value="Kocor" onchange="setMetodeAplikasi('add', 'Kocor')" class="sr-only peer">
                            <div class="py-2 px-2 text-center rounded-xl border border-gray-200 bg-gray-50/70 peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-xs text-gray-700 transition-all shadow-2xs flex flex-col sm:flex-row items-center justify-center gap-1">
                                <span>🪣</span>
                                <span>Kocor</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="metode_aplikasi" value="Tabur" onchange="setMetodeAplikasi('add', 'Tabur')" class="sr-only peer">
                            <div class="py-2 px-2 text-center rounded-xl border border-gray-200 bg-gray-50/70 peer-checked:bg-orange-600 peer-checked:border-orange-600 peer-checked:text-white font-bold text-xs text-gray-700 transition-all shadow-2xs flex flex-col sm:flex-row items-center justify-center gap-1">
                                <span>🌾</span>
                                <span>Tabur</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Interactive Rows Container --}}
                <div id="add-obat-rows-container" class="space-y-2.5"></div>

                {{-- Kontrol Multiplier: Jumlah Tank (Semprot) vs Populasi Target (Kocor / Tabur) --}}
                <div class="rounded-xl border border-emerald-200 bg-white p-3 space-y-2.5 shadow-2xs">
                    {{-- 1. Blok Kontrol Tank (Semprot) --}}
                    <div id="add-tank-control-wrapper" class="flex items-center justify-between gap-2">
                        <div class="space-y-0.5 min-w-0">
                            <label for="add-jumlah-tank" class="text-xs font-bold text-gray-900 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                </svg>
                                <span>Jumlah Tank Semprot</span>
                            </label>
                            <p id="add-tank-hint-text" class="text-[11px] text-gray-500">
                                Takaran dosis dihitung untuk 1 tangki semprot (±16L).
                            </p>
                        </div>
                        <div class="shrink-0">
                            <div class="inline-flex items-center rounded-xl border border-gray-300 bg-gray-50 p-0.5 shadow-2xs">
                                <button type="button"
                                        onclick="stepTank('add', -1)"
                                        class="w-7 h-7 flex items-center justify-center rounded-lg bg-white hover:bg-gray-200 text-gray-700 font-bold border border-gray-200 text-sm cursor-pointer transition-colors shadow-2xs"
                                        title="Kurangi 1 tank">
                                    −
                                </button>
                                <input type="number"
                                       id="add-jumlah-tank"
                                       name="jumlah_tank"
                                       value="1"
                                       min="0.1"
                                       step="any"
                                       class="w-12 text-center font-black text-sm text-gray-900 bg-transparent border-0 focus:ring-0 focus:outline-none p-0"
                                       oninput="updateObatSummary('add')">
                                <span class="text-xs font-bold text-gray-500 pr-1.5">Tank</span>
                                <button type="button"
                                        onclick="stepTank('add', 1)"
                                        class="w-7 h-7 flex items-center justify-center rounded-lg bg-white hover:bg-gray-200 text-gray-700 font-bold border border-gray-200 text-sm cursor-pointer transition-colors shadow-2xs"
                                        title="Tambah 1 tank">
                                    +
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Blok Dosis Campuran per Tanaman (Kocor & Tabur) - Mengambil Populasi Otomatis dari Data Tanaman --}}
                    <div id="add-populasi-control-wrapper" class="hidden flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 p-3 rounded-xl bg-amber-50/90 border border-amber-200 shadow-2xs">
                        <div class="space-y-0.5 min-w-0">
                            <label for="add-dosis-per-tanaman" id="add-dosis-per-tanaman-label" class="text-xs font-bold text-amber-950 flex items-center gap-1.5 cursor-pointer">
                                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                </svg>
                                <span id="add-dosis-per-tanaman-title">Dosis Air Kocor per {{ $crop->populasi_unit_label }}</span>
                            </label>
                            <p id="add-populasi-hint-text" class="text-[11px] text-amber-800">
                                Takaran air kocor per {{ $crop->populasi_unit_label }} untuk seluruh populasi ({{ $crop->numeric_populasi }} {{ $crop->populasi_unit_label }}). Dosis obat adalah total campuran.
                            </p>
                        </div>
                        <div class="shrink-0 flex flex-wrap items-center gap-2">
                            {{-- Input Tersembunyi: Otomatis Mengambil Populasi Tanaman --}}
                            <input type="hidden"
                                   id="add-populasi-target"
                                   name="populasi_target"
                                   value="{{ (float) ($crop->numeric_populasi ?: 1) }}">

                            {{-- Badge Info Populasi Tanaman --}}
                            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-amber-300 bg-white shadow-2xs font-bold text-xs text-amber-950" title="Populasi tanaman otomatis dari data komoditas">
                                <span class="text-[10px] text-gray-500 font-medium">Populasi:</span>
                                <span class="font-extrabold text-amber-950">{{ $crop->populasi ?: ($crop->numeric_populasi . ' ' . $crop->populasi_unit_label) }}</span>
                            </div>

                            {{-- Volume Air Kocor (Khusus Metode Kocor) --}}
                            <div id="add-dosis-air-kocor-wrapper" class="inline-flex items-center rounded-xl border border-amber-300 bg-white p-0.5 shadow-2xs" title="Volume larutan siraman air per tanaman">
                                <span class="text-[10px] font-semibold text-gray-500 pl-2 pr-1">Air:</span>
                                <input type="number"
                                       id="add-dosis-per-tanaman"
                                       name="dosis_per_tanaman"
                                       value="200"
                                       min="0.1"
                                       step="any"
                                       placeholder="200"
                                       class="w-14 text-center font-black text-sm text-gray-900 bg-transparent border-0 focus:ring-0 focus:outline-none p-0"
                                       oninput="updateObatSummary('add', true)">
                                <span id="add-dosis-per-tanaman-unit" class="text-xs font-bold text-amber-900 pr-2 pl-1 select-none">
                                    ml / {{ $crop->populasi_unit_label }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Total Summary Bar --}}
                    <div id="add-obat-total-bar" class="p-3 sm:p-3.5 rounded-xl bg-gradient-to-br from-emerald-50/90 to-teal-50/90 border border-emerald-200/90 shadow-2xs space-y-2 text-xs">
                        {{-- Baris 1: Item Count Header --}}
                        <div class="flex items-center justify-between pb-1.5 border-b border-emerald-200/70">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-950">Rincian Estimasi Biaya</span>
                            <span id="add-obat-count-badge" class="text-[10px] bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full font-bold">0 Item</span>
                        </div>

                        {{-- Baris 2: Subtotal --}}
                        <div class="flex items-baseline justify-between gap-2">
                            <span id="add-obat-subtotal-label" class="text-gray-600 font-medium text-[11px] truncate">Subtotal Dosis</span>
                            <div class="text-right shrink-0">
                                <span id="add-obat-subtotal-display" class="font-bold text-gray-900 text-xs">Rp 0</span>
                                <span id="add-obat-tank-display" class="text-[10px] font-semibold text-emerald-800 ml-1">× 1 Tank</span>
                            </div>
                        </div>

                        {{-- Baris 3: Biaya per Batang / Populasi --}}
                        <div id="add-obat-populasi-wrapper" class="flex items-baseline justify-between gap-2 pt-1 border-t border-emerald-100/70">
                            <span class="text-teal-800 font-medium text-[11px] truncate">
                                Biaya per Populasi:
                            </span>
                            <div class="text-right shrink-0">
                                <span id="add-obat-per-populasi-display" class="font-extrabold text-teal-900 text-xs">Rp 0 / {{ $crop->populasi_unit_label }}</span>
                            </div>
                        </div>

                        {{-- Baris 4: Total Biaya (Highlighted) --}}
                        <div class="pt-2 border-t border-emerald-200/80 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <span class="text-xs font-bold uppercase tracking-wider text-emerald-950 block">Total Biaya</span>
                                <span class="text-[10px] text-gray-500 font-medium block">Masuk ke pengeluaran</span>
                            </div>
                            <div class="text-right shrink-0 whitespace-nowrap">
                                <span id="add-obat-total-display" class="font-black text-emerald-700 text-base sm:text-lg whitespace-nowrap block leading-tight">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Alert Peringatan Melebihi Stok Gudang --}}
                <div id="add-stok-summary-alert" class="hidden"></div>

                {{-- Input tersembunyi untuk menyimpan rincian aplikasi_obat dan total_biaya_obat saat submit --}}
                <input type="hidden" id="add-aplikasi-obat" name="aplikasi_obat" value="">
                <input type="hidden" id="add-total-biaya-obat" name="total_biaya_obat" value="0">
            </div>

            {{-- Sasaran --}}
            <div>
                <label for="add-sasaran" class="block text-xs font-semibold text-gray-900 mb-1">
                    Sasaran (Hama / Penyakit / Tujuan)
                </label>
                <input type="text"
                       id="add-sasaran"
                       name="sasaran"
                       placeholder="Contoh: Ulat Grayak, Patek / Antraknosa, Pencegahan Jamur"
                       class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
            </div>

            {{-- Keterangan --}}
            <div>
                <label for="add-keterangan" class="block text-xs font-semibold text-gray-900 mb-1">
                    Keterangan (Opsional)
                </label>
                <textarea id="add-keterangan"
                          name="keterangan"
                          rows="2"
                          placeholder="Catatan teknis, takaran air, kondisi tanaman, dsb."
                          class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary"></textarea>
            </div>

            {{-- Status: Tandai Langsung Selesai --}}
            <div class="p-3 rounded-xl border border-emerald-200 bg-emerald-50/60 flex items-center justify-between gap-3">
                <label for="add-status-selesai" class="flex items-center gap-2.5 cursor-pointer text-xs font-bold text-emerald-950 select-none">
                    <input type="hidden" name="status" value="Belum">
                    <input type="checkbox"
                           id="add-status-selesai"
                           name="status"
                           value="Selesai"
                           checked
                           class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-gray-300">
                    <span>Tandai Langsung Selesai</span>
                </label>
                <span class="text-[10px] text-emerald-700 font-medium text-right">Stok otomatis langsung dipotong</span>
            </div>

            </div>

            {{-- Footer Modal (Fixed / Pinned di bawah) --}}
            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button"
                        onclick="closeModal('modal-add-activity')"
                        class="flex-1 sm:flex-none px-4 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-gray-200 text-text-secondary hover:bg-gray-100 text-xs font-semibold transition-colors cursor-pointer flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-xs hover:shadow-sm transition-all cursor-pointer flex items-center justify-center gap-1.5">
                    Simpan Kegiatan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL: EDIT KEGIATAN                                         --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-edit-activity"
     onclick="if(event.target === this) closeModal('modal-edit-activity')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-xl w-full shadow-2xl border border-gray-200 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up">
        {{-- Drag Pill for Mobile --}}
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>

        {{-- Header Modal (Fixed / Diam tidak ikut ter-scroll) --}}
        <div class="flex items-center justify-between px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-100 bg-white shrink-0">
            <div>
                <h3 class="text-base font-bold text-gray-900">Edit Kegiatan Perawatan</h3>
                <p class="text-xs text-text-muted mt-0.5">Perbarui jadwal atau rincian aplikasi obat</p>
            </div>
            <button type="button" onclick="closeModal('modal-edit-activity')" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors cursor-pointer" title="Tutup">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Form & Scrollable Body --}}
        <form id="form-edit-activity" method="POST" action="" enctype="multipart/form-data" class="flex-1 flex flex-col min-h-0">
            @csrf
            @method('PUT')

            {{-- Area Scrollable Konten Form --}}
            <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-4">

            {{-- Synchronized HST and Date --}}
            <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200 space-y-2">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="edit-target-hst" class="block text-xs font-semibold text-emerald-950 mb-1">
                            Target {{ $labelCode }}
                        </label>
                        <div class="relative flex items-center">
                            <input type="number"
                                   id="edit-target-hst"
                                   name="target_hst"
                                   min="0"
                                   required
                                   oninput="syncFromHst('edit')"
                                   class="field-input w-full px-3 py-2 rounded-xl border border-emerald-300 text-sm font-mono font-bold text-emerald-950 bg-white focus:border-primary">
                            <span class="absolute right-3 text-xs font-mono font-semibold text-emerald-700">{{ $labelCode }}</span>
                        </div>
                    </div>

                    <div>
                        <label for="edit-tanggal-kegiatan" class="block text-xs font-semibold text-emerald-950 mb-1">
                            Tanggal Kalender
                        </label>
                        <input type="date"
                               id="edit-tanggal-kegiatan"
                               oninput="syncFromDate('edit')"
                               class="field-input w-full px-3 py-2 rounded-xl border border-emerald-300 text-sm bg-white focus:border-primary">
                    </div>
                </div>
            </div>

            <div>
                <label for="edit-nama-kegiatan" class="block text-xs font-semibold text-gray-900 mb-1">
                    Nama Kegiatan <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="edit-nama-kegiatan"
                       name="nama_kegiatan"
                       required
                       class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
            </div>

            {{-- Aplikasi Obat & Dosis Terintegrasi (Edit Mode) --}}
            <div class="rounded-2xl border border-emerald-200/90 bg-emerald-50/40 p-3 sm:p-4 space-y-3" id="edit-obat-section">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                        <div>
                            <label class="block text-xs font-bold text-emerald-950 uppercase tracking-wider">
                                Aplikasi Obat & Dosis (Terintegrasi)
                            </label>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button"
                                onclick="addObatRow('edit')"
                                id="edit-btn-add-mix"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-2xs transition-all cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            <span>Tambah Obat</span>
                        </button>
                    </div>
                </div>

                {{-- Pilihan 3 Metode Aplikasi Sebelum Dosis Obat: Semprot, Kocor, Tabur --}}
                <div class="p-2.5 rounded-xl bg-white border border-emerald-200/90 shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-800 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
                            </svg>
                            <span>Metode Aplikasi</span>
                        </span>
                        <span id="edit-metode-badge" class="text-[10px] font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-full">Semprot</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-1">
                        <label class="cursor-pointer">
                            <input type="radio" name="metode_aplikasi" value="Semprot" checked onchange="setMetodeAplikasi('edit', 'Semprot')" class="sr-only peer">
                            <div class="py-2 px-2 text-center rounded-xl border border-gray-200 bg-gray-50/70 peer-checked:bg-emerald-600 peer-checked:border-emerald-600 peer-checked:text-white font-bold text-xs text-gray-700 transition-all shadow-2xs flex flex-col sm:flex-row items-center justify-center gap-1">
                                <span>🌧️</span>
                                <span>Semprot</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="metode_aplikasi" value="Kocor" onchange="setMetodeAplikasi('edit', 'Kocor')" class="sr-only peer">
                            <div class="py-2 px-2 text-center rounded-xl border border-gray-200 bg-gray-50/70 peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-xs text-gray-700 transition-all shadow-2xs flex flex-col sm:flex-row items-center justify-center gap-1">
                                <span>🪣</span>
                                <span>Kocor</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="metode_aplikasi" value="Tabur" onchange="setMetodeAplikasi('edit', 'Tabur')" class="sr-only peer">
                            <div class="py-2 px-2 text-center rounded-xl border border-gray-200 bg-gray-50/70 peer-checked:bg-orange-600 peer-checked:border-orange-600 peer-checked:text-white font-bold text-xs text-gray-700 transition-all shadow-2xs flex flex-col sm:flex-row items-center justify-center gap-1">
                                <span>🌾</span>
                                <span>Tabur</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Interactive Rows Container --}}
                <div id="edit-obat-rows-container" class="space-y-2.5"></div>

                {{-- Kontrol Multiplier: Jumlah Tank (Semprot) vs Populasi Target (Kocor / Tabur) --}}
                <div class="rounded-xl border border-emerald-200 bg-white p-3 space-y-2.5 shadow-2xs">
                    {{-- 1. Blok Kontrol Tank (Semprot) --}}
                    <div id="edit-tank-control-wrapper" class="flex items-center justify-between gap-2">
                        <div class="space-y-0.5 min-w-0">
                            <label for="edit-jumlah-tank" class="text-xs font-bold text-gray-900 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                </svg>
                                <span>Jumlah Tank Semprot</span>
                            </label>
                            <p id="edit-tank-hint-text" class="text-[11px] text-gray-500">
                                Takaran dosis dihitung untuk 1 tangki semprot (±16L).
                            </p>
                        </div>
                        <div class="shrink-0">
                            <div class="inline-flex items-center rounded-xl border border-gray-300 bg-gray-50 p-0.5 shadow-2xs">
                                <button type="button"
                                        onclick="stepTank('edit', -1)"
                                        class="w-7 h-7 flex items-center justify-center rounded-lg bg-white hover:bg-gray-200 text-gray-700 font-bold border border-gray-200 text-sm cursor-pointer transition-colors shadow-2xs"
                                        title="Kurangi 1 tank">
                                    −
                                </button>
                                <input type="number"
                                       id="edit-jumlah-tank"
                                       name="jumlah_tank"
                                       value="1"
                                       min="0.1"
                                       step="any"
                                       class="w-12 text-center font-black text-sm text-gray-900 bg-transparent border-0 focus:ring-0 focus:outline-none p-0"
                                       oninput="updateObatSummary('edit')">
                                <span class="text-xs font-bold text-gray-500 pr-1.5">Tank</span>
                                <button type="button"
                                        onclick="stepTank('edit', 1)"
                                        class="w-7 h-7 flex items-center justify-center rounded-lg bg-white hover:bg-gray-200 text-gray-700 font-bold border border-gray-200 text-sm cursor-pointer transition-colors shadow-2xs"
                                        title="Tambah 1 tank">
                                    +
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Blok Dosis Campuran per Tanaman (Kocor & Tabur) - Mengambil Populasi Otomatis dari Data Tanaman --}}
                    <div id="edit-populasi-control-wrapper" class="hidden flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 p-3 rounded-xl bg-amber-50/90 border border-amber-200 shadow-2xs">
                        <div class="space-y-0.5 min-w-0">
                            <label for="edit-dosis-per-tanaman" id="edit-dosis-per-tanaman-label" class="text-xs font-bold text-amber-950 flex items-center gap-1.5 cursor-pointer">
                                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                </svg>
                                <span id="edit-dosis-per-tanaman-title">Dosis Air Kocor per {{ $crop->populasi_unit_label }}</span>
                            </label>
                            <p id="edit-populasi-hint-text" class="text-[11px] text-amber-800">
                                Takaran air kocor per {{ $crop->populasi_unit_label }} untuk seluruh populasi ({{ $crop->numeric_populasi }} {{ $crop->populasi_unit_label }}). Dosis obat adalah total campuran.
                            </p>
                        </div>
                        <div class="shrink-0 flex flex-wrap items-center gap-2">
                            {{-- Input Tersembunyi: Otomatis Mengambil Populasi Tanaman --}}
                            <input type="hidden"
                                   id="edit-populasi-target"
                                   name="populasi_target"
                                   value="{{ (float) ($crop->numeric_populasi ?: 1) }}">

                            {{-- Badge Info Populasi Tanaman --}}
                            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-amber-300 bg-white shadow-2xs font-bold text-xs text-amber-950" title="Populasi tanaman otomatis dari data komoditas">
                                <span class="text-[10px] text-gray-500 font-medium">Populasi:</span>
                                <span class="font-extrabold text-amber-950">{{ $crop->populasi ?: ($crop->numeric_populasi . ' ' . $crop->populasi_unit_label) }}</span>
                            </div>

                            {{-- Volume Air Kocor (Khusus Metode Kocor) --}}
                            <div id="edit-dosis-air-kocor-wrapper" class="inline-flex items-center rounded-xl border border-amber-300 bg-white p-0.5 shadow-2xs" title="Volume larutan siraman air per tanaman">
                                <span class="text-[10px] font-semibold text-gray-500 pl-2 pr-1">Air:</span>
                                <input type="number"
                                       id="edit-dosis-per-tanaman"
                                       name="dosis_per_tanaman"
                                       value="200"
                                       min="0.1"
                                       step="any"
                                       placeholder="200"
                                       class="w-14 text-center font-black text-sm text-gray-900 bg-transparent border-0 focus:ring-0 focus:outline-none p-0"
                                       oninput="updateObatSummary('edit', true)">
                                <span id="edit-dosis-per-tanaman-unit" class="text-xs font-bold text-amber-900 pr-2 pl-1 select-none">
                                    ml / {{ $crop->populasi_unit_label }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Total Summary Bar --}}
                    <div id="edit-obat-total-bar" class="p-3 sm:p-3.5 rounded-xl bg-gradient-to-br from-emerald-50/90 to-teal-50/90 border border-emerald-200/90 shadow-2xs space-y-2 text-xs">
                        {{-- Baris 1: Item Count Header --}}
                        <div class="flex items-center justify-between pb-1.5 border-b border-emerald-200/70">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-950">Rincian Estimasi Biaya</span>
                            <span id="edit-obat-count-badge" class="text-[10px] bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full font-bold">0 Item</span>
                        </div>

                        {{-- Baris 2: Subtotal --}}
                        <div class="flex items-baseline justify-between gap-2">
                            <span id="edit-obat-subtotal-label" class="text-gray-600 font-medium text-[11px] truncate">Subtotal Dosis</span>
                            <div class="text-right shrink-0">
                                <span id="edit-obat-subtotal-display" class="font-bold text-gray-900 text-xs">Rp 0</span>
                                <span id="edit-obat-tank-display" class="text-[10px] font-semibold text-emerald-800 ml-1">× 1 Tank</span>
                            </div>
                        </div>

                        {{-- Baris 3: Biaya per Batang / Populasi --}}
                        <div id="edit-obat-populasi-wrapper" class="flex items-baseline justify-between gap-2 pt-1 border-t border-emerald-100/70">
                            <span class="text-teal-800 font-medium text-[11px] truncate">
                                Biaya per Populasi:
                            </span>
                            <div class="text-right shrink-0">
                                <span id="edit-obat-per-populasi-display" class="font-extrabold text-teal-900 text-xs">Rp 0 / {{ $crop->populasi_unit_label }}</span>
                            </div>
                        </div>

                        {{-- Baris 4: Total Biaya (Highlighted) --}}
                        <div class="pt-2 border-t border-emerald-200/80 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <span class="text-xs font-bold uppercase tracking-wider text-emerald-950 block">Total Biaya</span>
                                <span class="text-[10px] text-gray-500 font-medium block">Masuk ke pengeluaran</span>
                            </div>
                            <div class="text-right shrink-0 whitespace-nowrap">
                                <span id="edit-obat-total-display" class="font-black text-emerald-700 text-base sm:text-lg whitespace-nowrap block leading-tight">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Alert Peringatan Melebihi Stok Gudang --}}
                <div id="edit-stok-summary-alert" class="hidden"></div>

                {{-- Input tersembunyi untuk menyimpan rincian aplikasi_obat dan total_biaya_obat saat submit --}}
                <input type="hidden" id="edit-aplikasi-obat" name="aplikasi_obat" value="">
                <input type="hidden" id="edit-total-biaya-obat" name="total_biaya_obat" value="0">
            </div>

            <div>
                <label for="edit-sasaran" class="block text-xs font-semibold text-gray-900 mb-1">
                    Sasaran (Hama / Penyakit / Tujuan)
                </label>
                <input type="text"
                       id="edit-sasaran"
                       name="sasaran"
                       class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
            </div>

            <div>
                <label for="edit-keterangan" class="block text-xs font-semibold text-gray-900 mb-1">
                    Keterangan (Catatan)
                </label>
                <textarea id="edit-keterangan"
                          name="keterangan"
                          rows="2"
                          class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary"></textarea>
            </div>

            </div>

            {{-- Footer Modal (Fixed / Pinned di bawah) --}}
            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button"
                        onclick="closeModal('modal-edit-activity')"
                        class="flex-1 sm:flex-none px-4 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-gray-200 text-text-secondary hover:bg-gray-100 text-xs font-semibold transition-colors cursor-pointer flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-xs hover:shadow-sm transition-all cursor-pointer flex items-center justify-center gap-1.5">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL: LIGHTBOX PRATINJAU FOTO RESOLUSI PENUH                 --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-image-lightbox"
     onclick="if(event.target === this) closeImageLightbox()"
     class="fixed inset-0 z-[99995] hidden items-center justify-center p-2 sm:p-4 bg-slate-950/85 backdrop-blur-md select-none transition-all">
    <div class="relative max-w-4xl w-full flex flex-col items-center">
        <!-- Header Lightbox: Judul, Counter, Tombol Buka/Tutup -->
        <div class="w-full flex items-center justify-between text-white pb-2.5 px-2">
            <div>
                <h4 id="lightbox-title" class="text-sm sm:text-base font-bold text-white drop-shadow"></h4>
                <p id="lightbox-counter" class="text-xs text-gray-300 font-mono"></p>
            </div>
            <div class="flex items-center gap-2">
                <a id="lightbox-download-link"
                   href="#"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-colors text-xs flex items-center gap-1.5"
                   title="Buka Foto Asli Resolusi Penuh">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span class="hidden sm:inline">Buka Asli</span>
                </a>
                <button type="button"
                        id="lightbox-btn-delete"
                        onclick="deleteCurrentLightboxPhoto()"
                        class="px-2.5 py-2 rounded-xl bg-red-600/85 hover:bg-red-600 active:scale-95 text-white transition-all text-xs font-semibold flex items-center gap-1.5 shadow-sm"
                        title="Hapus foto ini (file fisik di Cloudinary/server langsung dihapus permanen)">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                    </svg>
                    <span>Hapus Foto</span>
                </button>
                <button type="button"
                        onclick="closeImageLightbox()"
                        class="p-2 rounded-xl bg-white/10 hover:bg-white/25 text-white transition-colors"
                        title="Tutup (Esc)">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Wadah Gambar Utama dengan Navigasi Sebelumnya / Berikutnya -->
        <div class="relative w-full flex items-center justify-center max-h-[78vh] overflow-hidden rounded-2xl bg-black/40">
            <button type="button"
                    id="lightbox-btn-prev"
                    onclick="prevLightboxImage()"
                    class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 p-2.5 rounded-full bg-black/60 hover:bg-black/90 text-white transition-all z-10 hidden shadow-lg focus:outline-none">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <img id="lightbox-img"
                 src=""
                 alt="Dokumentasi HST"
                 class="max-h-[78vh] w-auto max-w-full object-contain rounded-xl shadow-2xl transition-all duration-200">

            <button type="button"
                    id="lightbox-btn-next"
                    onclick="nextLightboxImage()"
                    class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 p-2.5 rounded-full bg-black/60 hover:bg-black/90 text-white transition-all z-10 hidden shadow-lg focus:outline-none">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL: EDIT DATA TANAMAN (TERMASUK POPULASI & VARIETAS)      --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-edit-crop"
     onclick="if(event.target === this) closeModal('modal-edit-crop')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-lg w-full shadow-2xl border border-gray-100 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up">
        {{-- Drag Pill for Mobile --}}
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>

        <div class="flex items-center justify-between px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-100 shrink-0 bg-white">
            <div>
                <h3 class="text-base font-bold text-gray-900">Edit Profil {{ $crop->is_hss ? 'Tanaman Semai' : 'Tanaman' }}</h3>
                <p class="text-xs text-text-muted mt-0.5">Perbarui icon, benih, populasi, dan {{ strtolower($labelTanggal) }}</p>
            </div>
            <button type="button" onclick="closeModal('modal-edit-crop')" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors cursor-pointer" title="Tutup">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="form-edit-crop" method="POST" action="{{ $cropRoute }}" class="flex-1 flex flex-col min-h-0 overflow-hidden">
            @csrf
            @method('PUT')
            <input type="hidden" name="tipe" value="{{ $crop->tipe ?? 'hst' }}">

            <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-4">
                {{-- Icon / Emoji Tanaman Picker --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-900 mb-1.5">Icon / Emoji Tanaman</label>
                    <div class="flex items-center gap-3">
                        <div id="edit-crop-emoji-preview" class="w-12 h-12 rounded-2xl bg-emerald-100 border border-emerald-200 text-emerald-800 flex items-center justify-center font-bold text-2xl shadow-inner shrink-0 select-none">
                            {{ $crop->emoji }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <input type="text" id="edit-crop-emoji" name="emoji" value="{{ $crop->emoji }}"
                                   oninput="updateEmojiPreview('edit-crop-emoji', 'edit-crop-emoji-preview')"
                                   placeholder="e.g. 🍅, 🌶️, 🥒, 🌱"
                                   class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                            <p class="text-[11px] text-text-muted mt-1">Pilih dari tombol di bawah atau ketik emoji pilihan Anda.</p>
                        </div>
                    </div>

                    {{-- Quick Emoji Palettes --}}
                    <div class="mt-2.5 flex flex-wrap gap-1.5 p-2 bg-gray-50 rounded-xl border border-gray-200 max-h-24 overflow-y-auto">
                        @foreach(['🌱', '🌿', '🌾', '🌽', '🌶️', '🍅', '🥒', '🍆', '🍉', '🍈', '🥕', '🥔', '🧅', '🥬', '🫑', '🥦', '🍓', '🍇', '🥜', '🪴', '🌻', '🫘', '🌴', '☕'] as $emo)
                            <button type="button"
                                    onclick="selectEmojiForInput('{{ $emo }}', 'edit-crop-emoji', 'edit-crop-emoji-preview')"
                                    class="w-8 h-8 rounded-lg bg-white hover:bg-emerald-100 hover:scale-110 active:scale-95 border border-gray-200 text-lg flex items-center justify-center transition-all cursor-pointer shadow-2xs">
                                {{ $emo }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="edit-crop-nama" class="block text-xs font-semibold text-gray-900 mb-1">
                        Nama Tanaman / Komoditas <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="edit-crop-nama"
                           name="nama_tanaman"
                           value="{{ $crop->nama_tanaman }}"
                           required
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="edit-crop-varietas" class="block text-xs font-semibold text-gray-900 mb-1">
                            Benih yang {{ $crop->is_hss ? 'Disemai' : 'Ditanam' }} / Varietas
                        </label>
                        <input type="text"
                               id="edit-crop-varietas"
                               name="varietas"
                               value="{{ $crop->varietas }}"
                               placeholder="Contoh: Talenta F1, Ori 212"
                               class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                    </div>

                    <div>
                        <label for="edit-crop-populasi" class="block text-xs font-semibold text-gray-900 mb-1">
                            Populasi
                        </label>
                        <input type="text"
                               id="edit-crop-populasi"
                               name="populasi"
                               value="{{ $crop->populasi }}"
                               placeholder="Contoh: 2.000 Pohon / 1 Ha"
                               class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                    </div>
                </div>

                <div>
                    <label for="edit-crop-tanggal" class="block text-xs font-semibold text-gray-900 mb-1">
                        {{ $labelTanggal }} (0 {{ $labelCode }}) <span class="text-red-500">*</span>
                    </label>
                    <input type="date"
                           id="edit-crop-tanggal"
                           name="tanggal_tanam"
                           value="{{ $crop->tanggal_tanam->toDateString() }}"
                           required
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                </div>

                <div>
                    <label for="edit-crop-catatan" class="block text-xs font-semibold text-gray-900 mb-1">
                        Catatan Tambahan (Opsional)
                    </label>
                    <textarea id="edit-crop-catatan"
                              name="catatan"
                              rows="2"
                              class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">{{ $crop->catatan }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button"
                        onclick="closeModal('modal-edit-crop')"
                        class="flex-1 sm:flex-none px-4 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-gray-200 text-text-secondary hover:bg-gray-100 text-xs font-semibold transition-colors cursor-pointer flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-xs hover:shadow-sm transition-all cursor-pointer flex items-center justify-center gap-1.5">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@if (!$crop->is_hss)
{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL: TANDAI SUDAH DIPANEN                                  --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-harvest"
     onclick="if(event.target === this) closeModal('modal-harvest')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-lg w-full max-h-[90dvh] sm:max-h-[90vh] flex flex-col shadow-2xl animate-slide-up border border-gray-100 overflow-hidden">
        {{-- Drag Pill for Mobile --}}
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>

        {{-- Header --}}
        <div class="flex items-center justify-between px-4 sm:px-5 py-3 sm:py-3.5 border-b border-gray-100 shrink-0 bg-white">
            <div class="min-w-0">
                <h3 id="harvest-modal-heading" class="text-base font-bold text-gray-900 truncate">Catat Panen ke-{{ $crop->next_harvest_number }}</h3>
                <p class="text-xs text-text-muted mt-0.5 truncate">{{ $crop->nama_tanaman }}</p>
            </div>
            <button type="button" onclick="closeModal('modal-harvest')" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 shrink-0 transition-colors cursor-pointer" title="Tutup">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Form with scrollable body & fixed footer --}}
        <form id="form-harvest" method="POST" action="{{ $cropRoute }}/panen" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <div class="p-4 sm:p-5 overflow-y-auto overscroll-contain space-y-3 flex-1">
                {{-- Tanggal & Total Panen --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label for="harvest-date" class="block text-xs font-semibold text-gray-900 mb-1">
                            Tanggal Panen <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               id="harvest-date"
                               name="tanggal_panen"
                               value="{{ now()->toDateString() }}"
                               required
                               class="field-input w-full px-3 py-1.5 rounded-xl border border-gray-300 text-sm focus:border-primary">
                    </div>
                    <div>
                        <label for="harvest-total" class="block text-xs font-semibold text-gray-900 mb-1">
                            Total Panen <span class="text-text-muted font-normal">(opsional)</span>
                        </label>
                        <input type="text"
                               id="harvest-total"
                               name="total_panen"
                               placeholder="Contoh: 100 kg"
                               class="field-input w-full px-3 py-1.5 rounded-xl border border-gray-300 text-sm focus:border-primary">
                    </div>
                </div>

                {{-- Harga Satuan & Total Kotor --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label for="harvest-price" class="block text-xs font-semibold text-gray-900 mb-1">
                            Harga Satuan <span class="text-text-muted font-normal">(opsional)</span>
                        </label>
                        <div class="flex items-center rounded-xl border border-gray-300 bg-white overflow-hidden focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                            <span class="px-2.5 py-1.5 text-xs font-bold text-gray-500 bg-gray-50 border-r border-gray-200 select-none shrink-0">
                                Rp
                            </span>
                            <input type="text"
                                   id="harvest-price"
                                   name="harga_panen"
                                   placeholder="3.000"
                                   inputmode="numeric"
                                   class="w-full px-2.5 py-1.5 text-sm border-0 focus:outline-none focus:ring-0 text-gray-900 font-semibold bg-transparent">
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="harvest-total-kotor" class="block text-xs font-semibold text-gray-900 truncate">
                                Total Kotor
                            </label>
                            <span class="text-[10px] text-emerald-700 font-medium bg-emerald-50 px-1.5 py-0.2 rounded">Otomatis</span>
                        </div>
                        <div class="flex items-center rounded-xl border border-emerald-300 bg-emerald-50/30 overflow-hidden focus-within:border-emerald-600 focus-within:ring-1 focus-within:ring-emerald-600 transition-all">
                            <span class="px-2.5 py-1.5 text-xs font-bold text-emerald-800 bg-emerald-100/70 border-r border-emerald-200 select-none shrink-0">
                                Rp
                            </span>
                            <input type="text"
                                   id="harvest-total-kotor"
                                   name="total_harga_kotor"
                                   placeholder="0"
                                   inputmode="numeric"
                                   class="w-full px-2.5 py-1.5 text-sm border-0 focus:outline-none focus:ring-0 text-emerald-950 font-bold bg-transparent">
                        </div>
                    </div>
                </div>

                {{-- Rincian Biaya & Modal Panen --}}
                <div class="pt-2 border-t border-gray-100 space-y-2.5">
                    <div class="flex items-center gap-1.5 text-xs font-bold text-gray-800">
                        <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>Biaya & Modal Panen</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label for="harvest-ongkos" class="block text-xs font-semibold text-gray-900 mb-1">
                                Ongkos Panen <span class="text-text-muted font-normal">(opsional)</span>
                            </label>
                            <div class="flex items-center rounded-xl border border-gray-300 bg-white overflow-hidden focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                                <span class="px-2.5 py-1.5 text-xs font-bold text-gray-500 bg-gray-50 border-r border-gray-200 select-none shrink-0">
                                    Rp
                                </span>
                                <input type="text"
                                       id="harvest-ongkos"
                                       name="ongkos_panen"
                                       placeholder="0"
                                       inputmode="numeric"
                                       class="w-full px-2.5 py-1.5 text-sm border-0 focus:outline-none focus:ring-0 text-gray-900 font-semibold bg-transparent">
                            </div>
                        </div>
                        <div>
                            <label for="harvest-modal-benih" class="block text-xs font-semibold text-gray-900 mb-1">
                                Modal Benih <span class="text-text-muted font-normal">(opsional)</span>
                            </label>
                            <div class="flex items-center rounded-xl border border-gray-300 bg-white overflow-hidden focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                                <span class="px-2.5 py-1.5 text-xs font-bold text-gray-500 bg-gray-50 border-r border-gray-200 select-none shrink-0">
                                    Rp
                                </span>
                                <input type="text"
                                       id="harvest-modal-benih"
                                       name="modal_benih"
                                       placeholder="0"
                                       inputmode="numeric"
                                       class="w-full px-2.5 py-1.5 text-sm border-0 focus:outline-none focus:ring-0 text-gray-900 font-semibold bg-transparent">
                            </div>
                            <p id="harvest-benih-hint" class="text-[10px] text-text-muted mt-0.5 truncate">Biaya benih / bibit awal.</p>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="harvest-biaya-obat" class="block text-xs font-semibold text-gray-900">
                                Biaya Obat s/d Panen
                            </label>
                            <span id="harvest-obat-auto-badge" class="text-[10px] text-emerald-800 font-medium bg-emerald-50 px-1.5 py-0.2 rounded flex items-center gap-1">
                                <svg class="w-2.5 h-2.5 text-emerald-600 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                <span>Dari kegiatan</span>
                            </span>
                        </div>
                        <div class="flex items-center rounded-xl border border-gray-300 bg-white overflow-hidden focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                            <span class="px-2.5 py-1.5 text-xs font-bold text-gray-500 bg-gray-50 border-r border-gray-200 select-none shrink-0">
                                Rp
                            </span>
                            <input type="text"
                                   id="harvest-biaya-obat"
                                   name="biaya_obat"
                                   placeholder="0"
                                   inputmode="numeric"
                                   class="w-full px-2.5 py-1.5 text-sm border-0 focus:outline-none focus:ring-0 text-gray-900 font-semibold bg-transparent">
                        </div>
                        <div id="harvest-obat-status-wrap" class="mt-1 flex items-center justify-between text-[10.5px] text-text-muted">
                            <span id="harvest-obat-status-text" class="truncate pr-1">Memuat kalkulasi obat dari kegiatan...</span>
                            <button type="button" id="btn-recalc-biaya-obat-detail" class="text-[10.5px] text-primary font-bold hover:underline cursor-pointer shrink-0">
                                Hitung Ulang
                            </button>
                        </div>
                    </div>

                    {{-- Live Summary Strip (Horizontal 3-column) --}}
                    <div class="p-2 rounded-xl bg-slate-50 border border-slate-200/90 grid grid-cols-3 gap-1 text-center">
                        <div class="min-w-0">
                            <span class="text-[10px] text-gray-500 font-medium block">Total Kotor</span>
                            <span id="summary-harvest-kotor" class="text-xs font-bold text-gray-900 truncate block">Rp 0</span>
                        </div>
                        <div class="min-w-0 border-x border-gray-200 px-1">
                            <span class="text-[10px] text-gray-500 font-medium block">Total Biaya</span>
                            <span id="summary-harvest-biaya" class="text-xs font-bold text-rose-600 truncate block">Rp 0</span>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] text-gray-500 font-medium block">Est. Bersih</span>
                            <span id="summary-harvest-bersih" class="text-xs font-black text-emerald-700 truncate block">Rp 0</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="harvest-notes" class="block text-xs font-semibold text-gray-900 mb-1">
                        Catatan Panen <span class="text-text-muted font-normal">(opsional)</span>
                    </label>
                    <textarea id="harvest-notes"
                              name="catatan"
                              rows="1"
                              placeholder="Misal: Kualitas buah grade A, dijual langsung ke pedagang..."
                              class="field-input w-full px-3 py-1.5 rounded-xl border border-gray-300 text-xs sm:text-sm focus:border-primary resize-none"></textarea>
                </div>
            </div>

            {{-- Sticky Footer --}}
            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-5 py-3 border-t border-gray-100 shrink-0 bg-gray-50/95 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button"
                        onclick="closeModal('modal-harvest')"
                        class="flex-1 sm:flex-none px-4 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-gray-200 text-text-secondary hover:bg-white text-xs font-semibold transition-all cursor-pointer flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                        id="harvest-modal-submit-btn"
                        class="flex-1 sm:flex-none px-5 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition-all cursor-pointer flex items-center justify-center">
                    Simpan Panen ke-{{ $crop->next_harvest_number }}
                </button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL: AKHIRI TANAMAN INI                                      --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-end-crop"
     onclick="if(event.target === this) closeModal('modal-end-crop')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-md w-full shadow-2xl border border-gray-100 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up">
        {{-- Drag Pill for Mobile --}}
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>

        <div class="flex items-center justify-between px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-100 shrink-0 bg-white">
            <div>
                <h3 class="text-base font-bold text-gray-900">{{ $crop->is_hss ? 'Akhiri Semai Ini' : 'Akhiri Tanaman Ini' }}</h3>
                <p class="text-xs text-amber-700 font-semibold mt-0.5">{{ $crop->nama_tanaman }}</p>
            </div>
            <button type="button" onclick="closeModal('modal-end-crop')" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors cursor-pointer" title="Tutup">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="form-end-crop" method="POST" action="{{ $cropRoute }}/akhiri" class="flex-1 flex flex-col min-h-0 overflow-hidden">
            @csrf
            <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-4">
                <div>
                    <label for="end-date" class="block text-xs font-semibold text-gray-900 mb-1">
                        Tanggal Diakhiri <span class="text-red-500">*</span>
                    </label>
                    <input type="date"
                           id="end-date"
                           name="tanggal_akhir"
                           value="{{ now()->toDateString() }}"
                           required
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                    <p class="text-[11px] text-text-muted mt-1">
                        {{ $labelCode }} akan dikunci pada tanggal ini dan tanaman dipindahkan ke {{ $crop->is_hss ? 'Riwayat Semai' : 'Riwayat Tanam' }}.
                    </p>
                </div>

                <div>
                    <label for="end-reason" class="block text-xs font-semibold text-gray-900 mb-1">
                        Alasan Diakhiri <span class="text-text-muted font-normal">(opsional)</span>
                    </label>
                    <select id="end-reason" name="alasan" class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                        <option value="">-- Pilih Alasan (Opsional) --</option>
                        <option value="Gagal Panen (Hama / Penyakit)">Gagal Panen (Hama / Penyakit)</option>
                        <option value="Gagal Panen (Cuaca / Bencana)">Gagal Panen (Cuaca / Bencana)</option>
                        <option value="Dibongkar / Ganti Tanaman">Dibongkar / Ganti Tanaman</option>
                        <option value="Masa Produktif Selesai">Masa Produktif Selesai</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div>
                    <label for="end-notes" class="block text-xs font-semibold text-gray-900 mb-1">
                        Keterangan Tambahan <span class="text-text-muted font-normal">(opsional)</span>
                    </label>
                    <textarea id="end-notes"
                              name="catatan"
                              rows="2"
                              placeholder="Tuliskan catatan kondisi akhir tanaman..."
                              class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary resize-none"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button"
                        onclick="closeModal('modal-end-crop')"
                        class="flex-1 sm:flex-none px-4 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-gray-200 text-text-secondary hover:bg-gray-100 text-xs font-semibold transition-colors cursor-pointer flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-xs hover:shadow-sm transition-all cursor-pointer flex items-center justify-center">
                    Ya, {{ $crop->is_hss ? 'Akhiri Semai' : 'Akhiri Tanaman' }}
                </button>
            </div>
        </form>
    </div>
</div>

@if ($crop->is_hss && $crop->status === 'Sedang Disemai')
{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL: PINDAH TANAM KE LAHAN (HST)                           --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-pindah-tanam"
     onclick="if(event.target === this) closeModal('modal-pindah-tanam')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-lg w-full shadow-2xl border border-gray-100 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up">
        {{-- Drag Pill for Mobile --}}
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>

        <div class="flex items-center justify-between px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-100 shrink-0 bg-white">
            <div>
                <h3 class="text-base font-bold text-gray-900">Pindah Tanam ke Lahan (HST)</h3>
                <p class="text-xs text-text-muted mt-0.5">Bibit semai siap dipindahkan ke tahap Kalender HST</p>
            </div>
            <button type="button" onclick="closeModal('modal-pindah-tanam')" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors cursor-pointer" title="Tutup">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="form-pindah-tanam" method="POST" action="/kalender-hss/tanaman/{{ $crop->id }}/pindah-tanam" class="flex-1 flex flex-col min-h-0 overflow-hidden">
            @csrf
            <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-4">
                <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200 text-xs text-emerald-800">
                    Bibit semai <strong>{{ $crop->nama_tanaman }}</strong> akan ditandai <em>Sudah Pindah Tanam</em> pada Kalender HSS, dan otomatis dibuatkan data tanaman baru di <strong>Kalender HST</strong> mulai dari tanggal tanam yang dipilih di bawah.
                </div>

                <div>
                    <label for="pindah-tanggal" class="block text-xs font-semibold text-gray-900 mb-1">
                        Tanggal Pindah Tanam ke Lahan (0 HST) <span class="text-red-500">*</span>
                    </label>
                    <input type="date"
                           id="pindah-tanggal"
                           name="tanggal_tanam"
                           value="{{ now()->toDateString() }}"
                           required
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                </div>

                <div>
                    <label for="pindah-populasi" class="block text-xs font-semibold text-gray-900 mb-1">
                        Populasi di Lahan <span class="text-text-muted font-normal">(opsional)</span>
                    </label>
                    <input type="text"
                           id="pindah-populasi"
                           name="populasi"
                           value="{{ $crop->populasi }}"
                           placeholder="Contoh: 2.000 Pohon / 1 Ha"
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                </div>

                <div>
                    <label for="pindah-catatan" class="block text-xs font-semibold text-gray-900 mb-1">
                        Catatan Pindah Tanam <span class="text-text-muted font-normal">(opsional)</span>
                    </label>
                    <textarea id="pindah-catatan"
                              name="catatan"
                              rows="2"
                              placeholder="Kondisi bibit saat pindah tanam, bedengan, dll..."
                              class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary resize-none"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button"
                        onclick="closeModal('modal-pindah-tanam')"
                        class="flex-1 sm:flex-none px-4 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-gray-200 text-text-secondary hover:bg-gray-100 text-xs font-semibold transition-colors cursor-pointer flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-xs hover:shadow-sm transition-all cursor-pointer flex items-center justify-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                    Mulai Tanam Sekarang (0 HST)
                </button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
    const LABEL_CODE = '{{ $labelCode }}';
    const PLANT_DATE_STRING = '{{ $crop->tanggal_tanam->toDateString() }}';
    const PLANT_DATE = new Date(PLANT_DATE_STRING + 'T00:00:00');
    const CROP_NUMERIC_POPULASI = {{ (float) ($crop->numeric_populasi ?? 0) }};
    const CROP_POPULASI_UNIT = '{{ addslashes($crop->populasi_unit_label ?? "tanaman") }}';
    const CROP_POPULASI_RAW = '{{ addslashes($crop->populasi ?? "") }}';

    function openPindahTanamModal() {
        openModal('modal-pindah-tanam');
    }

    function formatRupiahPerPopulasi(amount, unit = 'tanaman') {
        if (isNaN(amount) || amount <= 0) return `Rp 0 / ${unit}`;
        let formattedVal;
        if (Math.abs(amount - Math.round(amount)) < 0.001) {
            formattedVal = Math.round(amount).toLocaleString('id-ID');
        } else if (amount >= 100) {
            formattedVal = amount.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
        } else {
            formattedVal = amount.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
        return `Rp ${formattedVal} / ${unit}`;
    }

    function formatDateToString(d) {
        const year = d.getFullYear();
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    function openModal(id) {
        const m = document.getElementById(id);
        if (m) {
            m.classList.remove('hidden');
            m.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            const scrollBody = m.querySelector('.overflow-y-auto');
            if (scrollBody) {
                scrollBody.scrollTop = 0;
            }
        }
    }

    function closeModal(id) {
        const m = document.getElementById(id);
        if (m) {
            m.classList.add('hidden');
            m.classList.remove('flex');
            const openModals = document.querySelectorAll('[id^="modal-"]:not(.hidden)');
            if (openModals.length === 0) {
                document.body.classList.remove('overflow-hidden');
            }
        }
    }

    // Dual Sync: HST <-> Date (HST 0 = Tanggal Tanam)
    function syncFromHst(prefix) {
        const hstInput = document.getElementById(`${prefix}-target-hst`);
        const dateInput = document.getElementById(`${prefix}-tanggal-kegiatan`);
        if (!hstInput || !dateInput) return;

        const hstVal = parseInt(hstInput.value, 10);
        if (isNaN(hstVal) || hstVal < 0) return;

        const targetDate = new Date(PLANT_DATE.getTime());
        targetDate.setDate(targetDate.getDate() + hstVal);
        dateInput.value = formatDateToString(targetDate);
    }

    function syncFromDate(prefix) {
        const hstInput = document.getElementById(`${prefix}-target-hst`);
        const dateInput = document.getElementById(`${prefix}-tanggal-kegiatan`);
        if (!hstInput || !dateInput || !dateInput.value) return;

        const pickedDate = new Date(dateInput.value + 'T00:00:00');
        const diffTime = pickedDate.getTime() - PLANT_DATE.getTime();
        const diffDays = Math.max(0, Math.round(diffTime / (1000 * 60 * 60 * 24)));
        hstInput.value = diffDays;
    }

    function setQuickKegiatan(prefix, nama) {
        const input = document.getElementById(`${prefix}-nama-kegiatan`);
        if (input) input.value = nama;
    }

    const ALL_MEDICINES = @json($medicines);
    const OTHER_ACTIVE_CROPS = @json($otherActiveCrops ?? []);
    let isAddActivityConfirmed = false;

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function highlightMatch(text, query) {
        if (!text) return '';
        if (!query) return escapeHtml(text);
        const escapedQuery = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        const regex = new RegExp(`(${escapedQuery})`, 'gi');
        const safeText = escapeHtml(text);
        return safeText.replace(regex, '<span class="text-emerald-700 bg-emerald-100 font-extrabold px-0.5 rounded-xs">$1</span>');
    }

    function addObatRow(prefix, medId = '', initialDose = '', customName = '') {
        const container = document.getElementById(`${prefix}-obat-rows-container`);
        if (!container) return;

        let selectedMed = null;
        if (medId) {
            selectedMed = ALL_MEDICINES.find(m => String(m.id) === String(medId));
        }
        if (!selectedMed && customName) {
            selectedMed = ALL_MEDICINES.find(m => m.nama.toLowerCase() === customName.trim().toLowerCase());
        }

        const medName = selectedMed ? selectedMed.nama : (customName || '');
        const medUnit = selectedMed ? (selectedMed.base_unit_label || 'gram') : 'gram';
        const medRate = selectedMed ? (selectedMed.harga_per_base_unit || 0) : 0;
        const medDosis = selectedMed ? (selectedMed.dosis_anjuran || '') : '';
        const medSasaran = selectedMed ? (selectedMed.sasaran_obat || '') : '';
        const medJenis = selectedMed ? (selectedMed.jenis || '') : '';

        const currentMetode = getMetodeAplikasi(prefix);
        const isCurrentEq = isEquipment(medUnit, medJenis, medName);
        const activeUnit = medUnit;
        const activePlaceholder = isCurrentEq ? 'Misal: 1' : (medDosis ? 'Misal: ' + medDosis : (medUnit === 'ml' ? 'Misal: 50' : 'Misal: 250'));
        const activeLabel = isCurrentEq 
            ? 'Jumlah Dipakai (Langsung)' 
            : (currentMetode === 'Semprot' ? 'Dosis Obat (per Tank)' : (currentMetode === 'Kocor' ? 'Dosis Obat (Campuran Kocor)' : 'Total Dosis Obat (Tabur)'));
        const activeCostLabel = isCurrentEq
            ? 'Biaya Perlengkapan (Langsung)'
            : (currentMetode === 'Semprot' ? 'Perkiraan Biaya Dosis' : 'Total Biaya Obat');
        const activeHint = isCurrentEq
            ? 'Langsung (tidak dikali tangki)'
            : (medDosis ? 'Anjuran: ' + escapeHtml(medDosis) : '');

        const row = document.createElement('div');
        row.className = 'obat-row bg-white rounded-xl p-3 border border-emerald-100 shadow-2xs space-y-2 transition-all';
        
        row.innerHTML = `
            <div class="flex items-start justify-between gap-2">
                <div class="flex-1 min-w-0 relative obat-combobox-wrapper">
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider">
                            Nama Obat (Ketik untuk mencari)
                        </label>
                    </div>
                    <div class="relative flex items-center">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 flex items-center pointer-events-none text-gray-400 z-10">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text"
                               class="obat-search-input field-input w-full rounded-xl border border-gray-300 text-xs font-bold text-gray-900 bg-white placeholder:text-gray-400 focus:border-primary focus:ring-1 focus:ring-emerald-500"
                               style="padding-left: 2.75rem !important; padding-right: 2.25rem !important; padding-top: 0.6rem; padding-bottom: 0.6rem;"
                               placeholder="Ketik nama obat (misal: Decis, Dithane, NPK...)"
                               value="${escapeHtml(medName)}"
                               autocomplete="off">
                        <button type="button" 
                                class="btn-clear-obat absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 p-1 rounded-full hover:bg-gray-100 cursor-pointer z-10 ${medName ? '' : 'hidden'}"
                                title="Hapus / Cari Ulang">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    {{-- Hidden attributes --}}
                    <input type="hidden" class="obat-id-val" value="${selectedMed ? selectedMed.id : ''}">
                    <input type="hidden" class="obat-name-val" value="${escapeHtml(medName)}">
                    <input type="hidden" class="obat-unit-val" value="${escapeHtml(medUnit)}">
                    <input type="hidden" class="obat-rate-val" value="${medRate}">
                    <input type="hidden" class="obat-dosis-val" value="${escapeHtml(medDosis)}">
                    <input type="hidden" class="obat-sasaran-val" value="${escapeHtml(medSasaran)}">

                    {{-- Dropdown Container for search suggestions --}}
                    <div class="obat-dropdown-results absolute left-0 right-0 top-full mt-1.5 max-h-56 overflow-y-auto bg-white rounded-xl shadow-xl border border-gray-200 z-50 hidden divide-y divide-gray-100" style="box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);"></div>
                </div>

                <button type="button" 
                        onclick="removeObatRow(this, '${prefix}')" 
                        class="btn-remove-obat-row p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-colors cursor-pointer shrink-0" 
                        style="margin-top: 1.15rem;"
                        title="Hapus baris obat">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-end pt-1.5 border-t border-gray-100">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="dosis-label-title block text-[10px] font-bold text-gray-500 uppercase tracking-wider">
                            ${escapeHtml(activeLabel)}
                        </label>
                        <span class="dosis-hint text-[10px] text-emerald-800 font-medium truncate max-w-[150px]">
                            ${escapeHtml(activeHint)}
                        </span>
                    </div>
                    <div class="relative flex items-center">
                        <input type="number" 
                               step="any" 
                               min="0" 
                               value="${initialDose}" 
                               placeholder="${escapeHtml(activePlaceholder)}" 
                               class="dosis-input field-input w-full rounded-xl border border-gray-300 text-xs font-bold text-gray-900 focus:border-primary"
                               style="padding-left: 0.875rem !important; padding-right: 4.5rem !important; padding-top: 0.6rem; padding-bottom: 0.6rem;">
                        <span class="dosis-unit-badge absolute right-2.5 top-1/2 -translate-y-1/2 px-2 py-0.5 rounded text-[10px] font-black tracking-wider bg-emerald-100 text-emerald-900 border border-emerald-200 select-none z-10">
                            ${escapeHtml(activeUnit)}
                        </span>
                    </div>
                </div>

                <div>
                    <label class="cost-label-title block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">
                        ${escapeHtml(activeCostLabel)}
                    </label>
                    <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-950 font-bold text-xs" style="min-height: 38px;">
                        <span class="cost-calc-detail text-[11px] text-emerald-800 font-medium truncate max-w-[150px]">0 ${escapeHtml(activeUnit)} × Rp 0</span>
                        <span class="cost-amount font-black text-emerald-900 text-sm whitespace-nowrap ml-2">Rp 0</span>
                    </div>
                </div>
            </div>

            {{-- Dedicated Slot for Stock Alert --}}
            <div class="stok-alert-slot"></div>
        `;

        container.appendChild(row);

        const searchInput = row.querySelector('.obat-search-input');
        const clearBtn = row.querySelector('.btn-clear-obat');
        const doseInput = row.querySelector('.dosis-input');

        // Typing in search input: filter medicines and show dropdown
        searchInput.addEventListener('focus', () => {
            renderObatSuggestions(row, searchInput.value, prefix);
        });

        searchInput.addEventListener('input', () => {
            const val = searchInput.value;
            const nameInput = row.querySelector('.obat-name-val');
            if (nameInput) nameInput.value = val;

            if (val.trim()) {
                clearBtn.classList.remove('hidden');
            } else {
                clearBtn.classList.add('hidden');
            }

            // Check if exact match against in-stock medicines
            const exactMatch = ALL_MEDICINES.find(m => {
                const vol = parseFloat(m.stok_volume !== undefined && m.stok_volume !== null ? m.stok_volume : 0);
                const qty = parseInt(m.stok !== undefined && m.stok !== null ? m.stok : 0);
                return (vol > 0 || qty > 0) && m.nama.toLowerCase() === val.trim().toLowerCase();
            });
            if (exactMatch) {
                bindObatDataToRow(row, exactMatch, prefix, false);
            } else {
                const idInput = row.querySelector('.obat-id-val');
                const rateInput = row.querySelector('.obat-rate-val');
                const badge = row.querySelector('.selected-med-badge');
                if (idInput) idInput.value = '';
                if (rateInput) rateInput.value = 0;
                if (badge) badge.classList.add('hidden');
            }

            renderObatSuggestions(row, val, prefix);
            calculateObatRowCost(row);
            updateObatSummary(prefix);
        });

        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const dropdown = row.querySelector('.obat-dropdown-results');
                if (dropdown) dropdown.classList.add('hidden');
            }
        });

        // Clear button
        clearBtn.addEventListener('click', () => {
            searchInput.value = '';
            clearBtn.classList.add('hidden');
            const idInput = row.querySelector('.obat-id-val');
            const nameInput = row.querySelector('.obat-name-val');
            const unitInput = row.querySelector('.obat-unit-val');
            const rateInput = row.querySelector('.obat-rate-val');
            const dosisInputVal = row.querySelector('.obat-dosis-val');
            const sasaranInputVal = row.querySelector('.obat-sasaran-val');
            const badge = row.querySelector('.selected-med-badge');
            const unitBadge = row.querySelector('.dosis-unit-badge');
            const dosisHint = row.querySelector('.dosis-hint');

            if (idInput) idInput.value = '';
            if (nameInput) nameInput.value = '';
            if (unitInput) unitInput.value = 'gram';
            if (rateInput) rateInput.value = 0;
            if (dosisInputVal) dosisInputVal.value = '';
            if (sasaranInputVal) sasaranInputVal.value = '';
            if (badge) badge.classList.add('hidden');
            if (unitBadge) unitBadge.textContent = 'gram';
            if (dosisHint) dosisHint.textContent = '';

            calculateObatRowCost(row);
            updateObatSummary(prefix);
            renderObatSuggestions(row, '', prefix);
            searchInput.focus();
        });

        // Dosage input
        doseInput.addEventListener('input', () => {
            calculateObatRowCost(row, prefix);
            updateObatSummary(prefix, true);
        });

        calculateObatRowCost(row, prefix);
        updateObatSummary(prefix, false);
    }

    function renderObatSuggestions(row, query, prefix) {
        const dropdown = row.querySelector('.obat-dropdown-results');
        if (!dropdown) return;

        const q = (query || '').trim().toLowerCase();

        // Filter: Hanya obat yang memiliki persediaan stok yang muncul di daftar pilihan
        const inStockMeds = ALL_MEDICINES.filter(m => {
            const vol = parseFloat(m.stok_volume !== undefined && m.stok_volume !== null ? m.stok_volume : 0);
            const qty = parseInt(m.stok !== undefined && m.stok !== null ? m.stok : 0);
            return vol > 0 || qty > 0;
        });

        if (inStockMeds.length === 0) {
            dropdown.innerHTML = `
                <div class="p-3 text-center text-xs text-gray-500">
                    <p class="font-bold text-gray-700">Tidak ada stok obat yang tersedia</p>
                    <p class="text-[11px] text-gray-400 mt-1">Semua obat saat ini berstatus habis (stok 0). Silakan catat pembelian atau tambah stok di menu Stok Obat.</p>
                </div>
            `;
            dropdown.classList.remove('hidden');
            return;
        }

        let filtered = [];

        if (!q) {
            filtered = inStockMeds;
        } else {
            filtered = inStockMeds.filter(m => {
                const name = (m.nama || '').toLowerCase();
                const jenis = (m.jenis || '').toLowerCase();
                const sasaran = (m.sasaran_obat || '').toLowerCase();
                const bahan = (m.bahan_aktif || '').toLowerCase();
                return name.includes(q) || jenis.includes(q) || sasaran.includes(q) || bahan.includes(q);
            });
        }

        if (filtered.length === 0) {
            dropdown.innerHTML = `
                <div class="p-3 text-center text-xs text-gray-500">
                    <p class="font-medium text-gray-700">Tidak ada obat berstok dengan nama "<b>${escapeHtml(query)}</b>"</p>
                    <p class="text-[10px] text-gray-400 mt-0.5">Hanya obat yang memiliki sisa stok yang muncul di daftar pilihan.</p>
                </div>
            `;
            dropdown.classList.remove('hidden');
            return;
        }

        let itemsHtml = '';
        filtered.forEach(m => {
            const rateStr = m.formatted_harga_per_base_unit 
                ? `<span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-black bg-emerald-100 text-emerald-900 border border-emerald-200">${escapeHtml(m.formatted_harga_per_base_unit)}</span>` 
                : '';
            const kemasanStr = m.kemasan_label ? `<span class="text-[10px] text-gray-500">Kemasan: ${escapeHtml(m.kemasan_label)}</span>` : '';
            const jenisStr = m.jenis ? `<span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-semibold bg-gray-100 text-gray-700">${escapeHtml(m.jenis)}</span>` : '';
            const stokText = m.stok_volume_label || m.stok_label || '';
            const stokStr = stokText 
                ? `<span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Stok: ${escapeHtml(stokText)}</span>` 
                : '';
            const highlightedName = highlightMatch(m.nama, q);

            itemsHtml += `
                <div class="obat-suggestion-item px-3 py-2 hover:bg-emerald-50 cursor-pointer transition-colors flex items-center justify-between gap-2"
                     data-id="${m.id}"
                     data-nama="${escapeHtml(m.nama)}"
                     data-jenis="${escapeHtml(m.jenis || '')}"
                     data-unit="${escapeHtml(m.base_unit_label || 'gram')}"
                     data-rate="${m.harga_per_base_unit || 0}"
                     data-rate-formatted="${escapeHtml(m.formatted_harga_per_base_unit || '')}"
                     data-dosis="${escapeHtml(m.dosis_anjuran || '')}"
                     data-stok="${escapeHtml(stokText)}"
                     data-sasaran="${escapeHtml(m.sasaran_obat || '')}">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="text-xs font-bold text-gray-900 truncate">${highlightedName}</span>
                            ${jenisStr}
                            ${stokStr}
                        </div>
                        <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                            ${kemasanStr}
                            ${m.sasaran_obat ? `<span class="text-[10px] text-gray-500 truncate max-w-[180px]">Sasaran: ${escapeHtml(m.sasaran_obat)}</span>` : ''}
                        </div>
                    </div>
                    <div class="shrink-0 text-right">
                        ${rateStr}
                    </div>
                </div>
            `;
        });

        dropdown.innerHTML = itemsHtml;
        dropdown.classList.remove('hidden');

        dropdown.querySelectorAll('.obat-suggestion-item').forEach(item => {
            item.addEventListener('click', (e) => {
                e.stopPropagation();
                bindObatDataToRow(row, item.dataset, prefix, true);
            });
        });
    }

    const EQUIPMENT_UNITS = [
        'pcs', 'buah', 'lembar', 'rol', 'roll', 'gulung', 'ikat', 'batang', 'set', 'karung', 'unit', 'biji', 'pack', 'pak', 'meter', 'm', 'tali', 'kresek', 'sak', 'kantong'
    ];

    function isEquipment(unit, jenis, name) {
        unit = (unit || '').toLowerCase().trim();
        jenis = (jenis || '').toLowerCase().trim();
        name = (name || '').toLowerCase().trim();
        if (EQUIPMENT_UNITS.includes(unit)) return true;
        if (jenis.includes('perlengkapan') || jenis.includes('peralatan') || jenis.includes('alat')) return true;
        if (/(karung|kresek|tali|rapia|mulsa|ajir|bambu|polybag|polibag|tray|selang|terpal|kardus|plastik|kantong)/i.test(name)) return true;
        return false;
    }

    function bindObatDataToRow(row, data, prefix, autoFocusDose = false) {
        const searchInput = row.querySelector('.obat-search-input');
        const clearBtn = row.querySelector('.btn-clear-obat');
        const dropdown = row.querySelector('.obat-dropdown-results');
        const badge = row.querySelector('.selected-med-badge');
        const unitBadge = row.querySelector('.dosis-unit-badge');
        const dosisHint = row.querySelector('.dosis-hint');
        const doseInput = row.querySelector('.dosis-input');

        const idInput = row.querySelector('.obat-id-val');
        const nameInput = row.querySelector('.obat-name-val');
        const unitInput = row.querySelector('.obat-unit-val');
        const rateInput = row.querySelector('.obat-rate-val');
        const dosisInputVal = row.querySelector('.obat-dosis-val');
        const sasaranInputVal = row.querySelector('.obat-sasaran-val');

        const nama = data.nama || '';
        const unit = data.base_unit_label || data.unit || 'gram';
        const rate = data.harga_per_base_unit || data.rate || 0;
        const dosis = data.dosis_anjuran || data.dosis || '';
        const sasaran = data.sasaran_obat || data.sasaran || '';
        const jenis = data.jenis || '';

        const isEq = isEquipment(unit, jenis, nama);

        if (searchInput) searchInput.value = nama;
        if (idInput) idInput.value = data.id || '';
        if (nameInput) nameInput.value = nama;
        if (unitInput) unitInput.value = unit;
        if (rateInput) rateInput.value = rate;
        if (dosisInputVal) dosisInputVal.value = dosis;
        if (sasaranInputVal) sasaranInputVal.value = sasaran;

        const doseLabel = row.querySelector('.dosis-label-title');
        const costLabel = row.querySelector('.cost-label-title');
        const metode = getMetodeAplikasi(prefix);
        const isPerPlant = (metode === 'Kocor' || metode === 'Tabur');
        const activeUnit = unit;

        if (doseLabel) {
            doseLabel.textContent = isEq 
                ? 'Jumlah Dipakai (Langsung)' 
                : (metode === 'Semprot' ? 'Dosis Obat (per Tank)' : (metode === 'Kocor' ? 'Dosis Obat (Campuran Kocor)' : 'Total Dosis Obat (Tabur)'));
        }
        if (costLabel) {
            costLabel.textContent = isEq ? 'Biaya Perlengkapan (Langsung)' : (isPerPlant ? 'Total Biaya Obat' : 'Perkiraan Biaya Dosis');
        }

        if (unitBadge) unitBadge.textContent = activeUnit;
        if (doseInput) {
            doseInput.placeholder = isEq ? 'Misal: 1' : (dosis ? 'Misal: ' + dosis : (unit === 'ml' ? 'Misal: 50' : 'Misal: 250'));
        }
        if (dosisHint) {
            if (isEq) {
                dosisHint.textContent = 'Langsung (tidak dikali tangki)';
            } else {
                dosisHint.textContent = dosis ? `Anjuran: ${dosis}` : '';
            }
        }
        if (clearBtn) clearBtn.classList.remove('hidden');

        if (badge) {
            const stokInfo = data.stok || data.stok_volume_label || data.stok_label || '';
            const typeLabel = isEq ? (jenis || 'Perlengkapan') : (jenis || 'Obat');
            const suffix = isEq ? ' • Non-Tank' : '';
            badge.textContent = stokInfo ? `${typeLabel}${suffix} • Sisa ${stokInfo}` : `${typeLabel}${suffix}`;
            badge.classList.remove('hidden');
        }

        if (dropdown) dropdown.classList.add('hidden');

        calculateObatRowCost(row, prefix);
        updateObatSummary(prefix);

        if (autoFocusDose && doseInput) {
            doseInput.focus();
            if (!doseInput.value) doseInput.select();
        }
    }

    function getMetodeAplikasi(prefix) {
        const modal = document.getElementById(`modal-${prefix}-activity`);
        if (!modal) return 'Semprot';
        const checked = modal.querySelector('input[name="metode_aplikasi"]:checked');
        return checked ? checked.value : 'Semprot';
    }

    function setMetodeAplikasi(prefix, newMetode = 'Semprot') {
        const modal = document.getElementById(`modal-${prefix}-activity`);
        if (!modal) return;

        const radios = modal.querySelectorAll('input[name="metode_aplikasi"]');
        radios.forEach(r => {
            r.checked = (r.value === newMetode);
        });

        const badge = document.getElementById(`${prefix}-metode-badge`);
        if (badge) {
            badge.textContent = newMetode;
            if (newMetode === 'Kocor') {
                badge.className = 'text-[10px] font-bold text-amber-800 bg-amber-100 px-2 py-0.5 rounded-full';
            } else if (newMetode === 'Tabur') {
                badge.className = 'text-[10px] font-bold text-orange-800 bg-orange-100 px-2 py-0.5 rounded-full';
            } else {
                badge.className = 'text-[10px] font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-full';
            }
        }

        const isPerPlant = (newMetode === 'Kocor' || newMetode === 'Tabur');
        const tankWrapper = document.getElementById(`${prefix}-tank-control-wrapper`);
        const popWrapper = document.getElementById(`${prefix}-populasi-control-wrapper`);

        if (tankWrapper) {
            tankWrapper.classList.toggle('hidden', isPerPlant);
        }
        if (popWrapper) {
            popWrapper.classList.toggle('hidden', !isPerPlant);
        }

        const titleEl = document.getElementById(`${prefix}-dosis-per-tanaman-title`);
        const hintEl = document.getElementById(`${prefix}-populasi-hint-text`);
        const unitEl = document.getElementById(`${prefix}-dosis-per-tanaman-unit`);
        const dosePlantInput = document.getElementById(`${prefix}-dosis-per-tanaman`);
        const airWrapper = document.getElementById(`${prefix}-dosis-air-kocor-wrapper`);

        if (airWrapper) {
            airWrapper.classList.toggle('hidden', newMetode !== 'Kocor');
        }

        if (newMetode === 'Tabur') {
            if (titleEl) titleEl.textContent = `Aplikasi Tabur`;
            if (hintEl) hintEl.textContent = `Dosis obat di bawah adalah total takaran obat yang ditaburkan untuk seluruh populasi (${CROP_NUMERIC_POPULASI} ${CROP_POPULASI_UNIT}).`;
            if (unitEl) unitEl.textContent = `gram / ${CROP_POPULASI_UNIT}`;
            if (dosePlantInput && (!dosePlantInput.value || dosePlantInput.value === '200')) {
                dosePlantInput.value = '10';
            }
        } else if (newMetode === 'Kocor') {
            if (titleEl) titleEl.textContent = `Dosis Air Kocor per ${CROP_POPULASI_UNIT}`;
            if (hintEl) hintEl.textContent = `Takaran air kocor per tanaman. Dosis obat di bawah adalah total obat yang dicampurkan.`;
            if (unitEl) unitEl.textContent = `ml / ${CROP_POPULASI_UNIT}`;
            if (dosePlantInput && (!dosePlantInput.value || dosePlantInput.value === '10')) {
                dosePlantInput.value = '200';
            }
        }

        const container = document.getElementById(`${prefix}-obat-rows-container`);
        if (container) {
            container.querySelectorAll('.obat-row').forEach(row => {
                const unitInput = row.querySelector('.obat-unit-val');
                const nameInput = row.querySelector('.obat-name-val');
                const searchInput = row.querySelector('.obat-search-input');
                const idInput = row.querySelector('.obat-id-val');
                const medName = (nameInput?.value || searchInput?.value || '').trim();
                const medObj = ALL_MEDICINES.find(m => String(m.id) === String(idInput?.value || ''))
                    || ALL_MEDICINES.find(m => m.nama.toLowerCase() === medName.toLowerCase());
                const medUnit = unitInput?.value || 'gram';
                const isEq = isEquipment(medUnit, medObj?.jenis || '', medName);

                const unitBadge = row.querySelector('.dosis-unit-badge');
                const doseInput = row.querySelector('.dosis-input');
                const dosisHint = row.querySelector('.dosis-hint');
                const doseLabel = row.querySelector('.dosis-label-title');
                const costLabel = row.querySelector('.cost-label-title');
                const dosisAnjuran = row.querySelector('.obat-dosis-val')?.value;

                if (unitBadge) {
                    unitBadge.textContent = medUnit;
                }
                if (doseInput) {
                    doseInput.placeholder = isEq ? 'Misal: 1' : (dosisAnjuran ? 'Misal: ' + dosisAnjuran : (medUnit === 'ml' ? 'Misal: 50' : 'Misal: 250'));
                }
                if (doseLabel) {
                    doseLabel.textContent = isEq 
                        ? 'Jumlah Dipakai (Langsung)' 
                        : (newMetode === 'Semprot' ? 'Dosis Obat (per Tank)' : (newMetode === 'Kocor' ? 'Dosis Obat (Campuran Kocor)' : 'Total Dosis Obat (Tabur)'));
                }
                if (costLabel) {
                    costLabel.textContent = isEq 
                        ? 'Biaya Perlengkapan (Langsung)' 
                        : (isPerPlant ? 'Total Biaya Obat' : 'Perkiraan Biaya Dosis');
                }
                if (dosisHint) {
                    if (isEq) {
                        dosisHint.textContent = 'Langsung (tidak dikali tangki)';
                    } else {
                        dosisHint.textContent = dosisAnjuran ? `Anjuran: ${dosisAnjuran}` : '';
                    }
                }

                calculateObatRowCost(row, prefix);
            });
        }

        updateObatSummary(prefix);
    }

    function calculateObatRowCost(row, prefix = null) {
        if (!prefix) {
            prefix = row.closest('#modal-edit-activity') ? 'edit' : 'add';
        }
        const metode = getMetodeAplikasi(prefix);
        const isKocor = (metode === 'Kocor');
        const isTabur = (metode === 'Tabur');
        const isPerPlant = (isKocor || isTabur);

        const doseInput = row.querySelector('.dosis-input');
        const costCalc = row.querySelector('.cost-calc-detail');
        const costAmount = row.querySelector('.cost-amount');
        const rateInput = row.querySelector('.obat-rate-val');
        const unitInput = row.querySelector('.obat-unit-val');
        const nameInput = row.querySelector('.obat-name-val');
        const searchInput = row.querySelector('.obat-search-input');
        const idInput = row.querySelector('.obat-id-val');
        const unitBadge = row.querySelector('.dosis-unit-badge');
        const doseLabel = row.querySelector('.dosis-label-title');
        const costLabel = row.querySelector('.cost-label-title');

        const medName = (nameInput?.value || searchInput?.value || '').trim();
        if (!medName) {
            if (costCalc) costCalc.textContent = 'Ketik & pilih obat / perlengkapan';
            if (costAmount) costAmount.textContent = 'Rp 0';
            return 0;
        }

        const rate = parseFloat(rateInput?.value || '0');
        const unit = unitInput?.value || 'gram';
        const dose = parseFloat(doseInput?.value || '0');

        const medObj = ALL_MEDICINES.find(m => String(m.id) === String(idInput?.value || ''))
            || ALL_MEDICINES.find(m => m.nama.toLowerCase() === medName.toLowerCase());
        const isEq = isEquipment(unit, medObj?.jenis || '', medName);

        const activeUnit = unit;
        if (unitBadge) unitBadge.textContent = activeUnit;

        if (doseLabel) {
            doseLabel.textContent = isEq 
                ? 'Jumlah Dipakai (Langsung)' 
                : (metode === 'Semprot' ? 'Dosis Obat (per Tank)' : (metode === 'Kocor' ? 'Dosis Obat (Campuran Kocor)' : 'Total Dosis Obat (Tabur)'));
        }
        if (costLabel) {
            costLabel.textContent = isEq 
                ? 'Biaya Perlengkapan (Langsung)' 
                : (isPerPlant ? 'Total Biaya Obat' : 'Perkiraan Biaya Dosis');
        }

        const eqTag = isEq ? ' (Langsung)' : (metode === 'Semprot' ? ' (per Tank)' : ' (Campuran)');

        if (dose > 0 && rate > 0) {
            const cost = Math.round(dose * rate);
            const formattedRate = 'Rp ' + (rate < 10 && rate % 1 !== 0 ? rate.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : Math.round(rate).toLocaleString('id-ID'));

            if (costCalc) costCalc.textContent = `${dose} ${unit} × ${formattedRate}/${unit}${eqTag}`;
            const formattedCost = 'Rp ' + Number(cost).toLocaleString('id-ID');
            if (costAmount) costAmount.textContent = formattedCost;
            return cost;
        } else if (dose > 0) {
            if (costCalc) costCalc.textContent = `${dose} ${activeUnit} (Harga belum diset)${eqTag}`;
            if (costAmount) costAmount.textContent = 'Rp —';
            return 0;
        } else {
            const formattedRate = rate > 0 ? `Rp ${Math.round(rate).toLocaleString('id-ID')}/${unit}` : 'Rp 0';
            if (costCalc) costCalc.textContent = `0 ${activeUnit} × ${formattedRate}${eqTag}`;
            if (costAmount) costAmount.textContent = 'Rp 0';
            return 0;
        }
    }

    function stepTank(prefix, step) {
        const input = document.getElementById(`${prefix}-jumlah-tank`);
        if (!input) return;
        let val = parseFloat(input.value) || 1;
        val = Math.max(0.1, Math.round((val + step) * 10) / 10);
        input.value = val;
        updateObatSummary(prefix, true);
    }

    function setTank(prefix, val) {
        const input = document.getElementById(`${prefix}-jumlah-tank`);
        if (!input) return;
        input.value = val;
        updateObatSummary(prefix, true);
    }

    function removeObatRow(btn, prefix) {
        const row = btn.closest('.obat-row');
        if (row) {
            row.remove();
            updateObatSummary(prefix, false);
        }
    }

    // ── Helper Validasi & Format Stok Obat ──
    function getMedicineAvailableStock(medObj) {
        if (!medObj) return 0;
        const vol = parseFloat(medObj.stok_volume !== undefined && medObj.stok_volume !== null ? medObj.stok_volume : 0);
        const qty = parseFloat(medObj.stok !== undefined && medObj.stok !== null ? medObj.stok : 0);
        const baseTotal = parseFloat(medObj.base_total_unit !== undefined && medObj.base_total_unit !== null ? medObj.base_total_unit : 1);

        if (vol > 0) return vol;
        if (qty > 0) return qty * baseTotal;
        return 0;
    }

    function formatStockQty(qty, unit = '') {
        if (isNaN(qty) || qty === null || qty === undefined) return '0 ' + (unit || '');
        const num = Math.round(qty * 100) / 100;
        const str = num.toLocaleString('id-ID', { maximumFractionDigits: 2 });
        const u = (unit || '').toLowerCase().trim();

        if (u === 'gram' && num >= 1000) {
            const kg = Math.round((num / 1000) * 100) / 100;
            return `${str} gram (${kg.toLocaleString('id-ID', { maximumFractionDigits: 2 })} kg)`;
        }
        if (u === 'ml' && num >= 1000) {
            const ltr = Math.round((num / 1000) * 100) / 100;
            return `${str} ml (${ltr.toLocaleString('id-ID', { maximumFractionDigits: 2 })} L)`;
        }

        return unit ? `${str} ${unit}` : str;
    }

    let stockToastDebounceTimer = null;
    function triggerStockToastAlert(exceededList) {
        clearTimeout(stockToastDebounceTimer);
        stockToastDebounceTimer = setTimeout(() => {
            if (!exceededList || exceededList.length === 0) return;
            const first = exceededList[0];
            const msg = `⚠️ Stok "${first.nama}" tidak cukup! Butuh ${formatStockQty(first.needed, first.unit)}, stok tersedia hanya ${formatStockQty(first.available, first.unit)}.`;
            if (window.AgriSwal && typeof window.AgriSwal.toastError === 'function') {
                window.AgriSwal.toastError(msg);
            } else if (window.Swal) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: msg,
                    showConfirmButton: false,
                    timer: 4500
                });
            }
        }, 550);
    }

    function getExceededStockList(prefix) {
        const container = document.getElementById(`${prefix}-obat-rows-container`);
        if (!container) return [];

        const metode = getMetodeAplikasi(prefix);
        const isPerPlant = (metode === 'Kocor' || metode === 'Tabur');
        const tankInput = document.getElementById(`${prefix}-jumlah-tank`);
        const popInput = document.getElementById(`${prefix}-populasi-target`);

        let jumlahTank = parseFloat(tankInput?.value || '1');
        if (isNaN(jumlahTank) || jumlahTank <= 0) jumlahTank = 1;

        let populasiTarget = parseFloat(popInput?.value || '0');
        if (isNaN(populasiTarget) || populasiTarget < 0) {
            populasiTarget = CROP_NUMERIC_POPULASI > 0 ? CROP_NUMERIC_POPULASI : 0;
        }

        const activeMultiplier = isPerPlant ? 1 : jumlahTank;

        const rows = container.querySelectorAll('.obat-row');
        const medStockMap = {};

        rows.forEach(r => {
            const idInput = r.querySelector('.obat-id-val');
            const nameInput = r.querySelector('.obat-name-val');
            const searchInput = r.querySelector('.obat-search-input');
            const unitInput = r.querySelector('.obat-unit-val');
            const doseInput = r.querySelector('.dosis-input');

            const medName = (nameInput?.value || searchInput?.value || '').trim();
            if (!medName) return;

            const medObj = ALL_MEDICINES.find(m => String(m.id) === String(idInput?.value || ''))
                || ALL_MEDICINES.find(m => m.nama.toLowerCase() === medName.toLowerCase());

            if (!medObj) return;

            const unit = unitInput?.value || medObj.base_unit_label || 'gram';
            const isEq = isEquipment(unit, medObj.jenis || '', medName);
            const dose = parseFloat(doseInput?.value || '0');

            const mult = isEq ? 1 : (isPerPlant ? 1 : jumlahTank);
            const rowNeeded = dose > 0 ? (dose * mult) : 0;

            const medKey = String(medObj.id);
            if (!medStockMap[medKey]) {
                medStockMap[medKey] = {
                    medObj: medObj,
                    totalNeeded: 0,
                    unit: unit,
                    isEq: isEq,
                    rows: []
                };
            }
            medStockMap[medKey].totalNeeded += rowNeeded;
            medStockMap[medKey].rows.push({
                row: r,
                doseInput: doseInput,
                dose: dose,
                rowNeeded: rowNeeded
            });
        });

        const exceededList = [];
        Object.keys(medStockMap).forEach(key => {
            const item = medStockMap[key];
            const med = item.medObj;
            const available = getMedicineAvailableStock(med);
            const needed = item.totalNeeded;

            if (needed > available && needed > 0) {
                exceededList.push({
                    medObj: med,
                    nama: med.nama,
                    unit: item.unit,
                    needed: needed,
                    available: available,
                    shortage: needed - available,
                    rows: item.rows
                });
            }
        });

        return exceededList;
    }

    function showStockExceededSwal(prefix, exceededList, onConfirm) {
        const listHtml = exceededList.map(item => `
            <div class="p-2.5 rounded-xl bg-red-50 border border-red-200 text-left">
                <div class="font-bold text-red-950 text-xs flex items-center justify-between">
                    <span>${escapeHtml(item.nama)}</span>
                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-red-100 text-red-800 font-extrabold border border-red-200">
                        Kurang ${formatStockQty(item.shortage, item.unit)}
                    </span>
                </div>
                <div class="text-[11px] text-red-800 mt-1">
                    Total butuh: <b>${formatStockQty(item.needed, item.unit)}</b> • Sisa stok di gudang: <b>${formatStockQty(item.available, item.unit)}</b>
                </div>
            </div>
        `).join('');

        if (window.Swal) {
            Swal.fire({
                title: 'Stok Obat Tidak Mencukupi!',
                html: `
                    <div class="mt-1 text-left">
                        <p class="agri-swal-subtitle text-xs text-gray-600 mb-3 text-center sm:text-left leading-relaxed">
                            Total pemakaian obat berikut melebihi sisa persediaan di gudang:
                        </p>
                        <div class="space-y-2 max-h-48 overflow-y-auto mb-3 font-sans">
                            ${listHtml}
                        </div>
                        <p class="text-[11px] text-gray-500 text-center sm:text-left">
                            Apakah Anda ingin tetap menyimpan kegiatan ini? (Stok di gudang akan habis/0).
                        </p>
                    </div>
                `,
                icon: 'warning',
                iconColor: '#E4574C',
                showCancelButton: true,
                confirmButtonText: 'Tetap Simpan',
                cancelButtonText: 'Periksa & Ubah Dosis',
                reverseButtons: true,
                focusCancel: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'agri-swal-popup agri-swal-popup-wide',
                    title: 'agri-swal-title',
                    htmlContainer: 'agri-swal-html',
                    confirmButton: 'agri-swal-btn-danger',
                    cancelButton: 'agri-swal-btn-cancel',
                    actions: 'agri-swal-actions'
                }
            }).then((result) => {
                if (result.isConfirmed && typeof onConfirm === 'function') {
                    onConfirm();
                } else {
                    const firstRow = exceededList[0]?.rows[0]?.doseInput;
                    if (firstRow) {
                        firstRow.focus();
                        firstRow.select();
                    }
                }
            });
        } else if (typeof onConfirm === 'function') {
            onConfirm();
        }
    }

    function updateObatSummary(prefix, triggerToast = false) {
        const container = document.getElementById(`${prefix}-obat-rows-container`);
        const subtotalDisplay = document.getElementById(`${prefix}-obat-subtotal-display`);
        const tankDisplay = document.getElementById(`${prefix}-obat-tank-display`);
        const totalDisplay = document.getElementById(`${prefix}-obat-total-display`);
        const countBadge = document.getElementById(`${prefix}-obat-count-badge`);
        const hiddenAplikasiObat = document.getElementById(`${prefix}-aplikasi-obat`);
        const hiddenTotalBiaya = document.getElementById(`${prefix}-total-biaya-obat`);
        const tankInput = document.getElementById(`${prefix}-jumlah-tank`);
        const popInput = document.getElementById(`${prefix}-populasi-target`);

        if (!container) return;

        const metode = getMetodeAplikasi(prefix);
        const isKocor = (metode === 'Kocor');
        const isTabur = (metode === 'Tabur');
        const isPerPlant = (isKocor || isTabur);

        let jumlahTank = parseFloat(tankInput?.value || '1');
        if (isNaN(jumlahTank) || jumlahTank <= 0) {
            jumlahTank = 1;
        }

        let populasiTarget = parseFloat(popInput?.value || '0');
        if (isNaN(populasiTarget) || populasiTarget < 0) {
            populasiTarget = CROP_NUMERIC_POPULASI > 0 ? CROP_NUMERIC_POPULASI : 0;
        }

        const dosisPerTanamanInput = document.getElementById(`${prefix}-dosis-per-tanaman`);
        let dosisPerTanaman = parseFloat(dosisPerTanamanInput?.value || '0');
        if (isNaN(dosisPerTanaman) || dosisPerTanaman < 0) {
            dosisPerTanaman = 0;
        }

        const rows = container.querySelectorAll('.obat-row');
        let subtotalObatPerUnit = 0;
        let totalEquipmentDirect = 0;
        let obatCount = 0;
        let equipCount = 0;
        const summaryItems = [];

        rows.forEach(r => {
            const searchInput = r.querySelector('.obat-search-input');
            const nameInput = r.querySelector('.obat-name-val');
            const unitInput = r.querySelector('.obat-unit-val');
            const rateInput = r.querySelector('.obat-rate-val');
            const doseInput = r.querySelector('.dosis-input');
            const idInput = r.querySelector('.obat-id-val');

            const medName = (nameInput?.value || searchInput?.value || '').trim();
            if (medName) {
                const unit = unitInput?.value || 'gram';
                const dose = parseFloat(doseInput?.value || '0');
                const rate = parseFloat(rateInput?.value || '0');

                const medObj = ALL_MEDICINES.find(m => String(m.id) === String(idInput?.value || ''))
                    || ALL_MEDICINES.find(m => m.nama.toLowerCase() === medName.toLowerCase());
                const isEq = isEquipment(unit, medObj?.jenis || '', medName);

                let itemCost = 0;
                let itemGrandTotal = 0;

                const multiplier = isEq ? 1 : (isPerPlant ? 1 : jumlahTank);

                if (isEq) {
                    equipCount++;
                    if (dose > 0 && rate > 0) itemCost = Math.round(dose * rate);
                    itemGrandTotal = itemCost;
                    totalEquipmentDirect += itemCost;
                } else if (isPerPlant) {
                    obatCount++;
                    if (dose > 0 && rate > 0) itemCost = Math.round(dose * rate);
                    itemGrandTotal = itemCost;
                    subtotalObatPerUnit += itemCost;
                } else {
                    obatCount++;
                    if (dose > 0 && rate > 0) itemCost = Math.round(dose * rate);
                    itemGrandTotal = Math.round(itemCost * jumlahTank);
                    subtotalObatPerUnit += itemCost;
                }

                if (dose > 0) {
                    if (itemGrandTotal > 0) {
                        summaryItems.push(`${medName}: ${dose} ${unit} (Rp ${itemGrandTotal.toLocaleString('id-ID')})`);
                    } else {
                        summaryItems.push(`${medName}: ${dose} ${unit}`);
                    }
                } else {
                    summaryItems.push(`${medName}`);
                }
            }
        });

        const activeMultiplier = isPerPlant
            ? 1
            : jumlahTank;
        const totalObat = isPerPlant
            ? Math.round(subtotalObatPerUnit)
            : Math.round(subtotalObatPerUnit * jumlahTank);
        const grandTotal = totalObat + totalEquipmentDirect;
        const fmtTank = (Math.round(jumlahTank * 100) / 100).toString().replace('.', ',');

        const subtotalLabel = document.getElementById(`${prefix}-obat-subtotal-label`);
        if (subtotalLabel) {
            if (isPerPlant) {
                if (obatCount > 0 && equipCount > 0) {
                    subtotalLabel.textContent = 'Total Obat Dicampur';
                } else if (obatCount === 0 && equipCount > 0) {
                    subtotalLabel.textContent = 'Total Perlengkapan';
                } else {
                    subtotalLabel.textContent = 'Total Obat Dicampur';
                }
            } else {
                if (obatCount > 0 && equipCount > 0) {
                    subtotalLabel.textContent = 'Dosis Obat / Tank';
                } else if (obatCount === 0 && equipCount > 0) {
                    subtotalLabel.textContent = 'Total Perlengkapan';
                } else {
                    subtotalLabel.textContent = 'Subtotal Dosis';
                }
            }
        }

        if (subtotalDisplay) {
            if (obatCount > 0) {
                subtotalDisplay.textContent = 'Rp ' + subtotalObatPerUnit.toLocaleString('id-ID');
            } else if (equipCount > 0) {
                subtotalDisplay.textContent = 'Rp ' + totalEquipmentDirect.toLocaleString('id-ID');
            } else {
                subtotalDisplay.textContent = 'Rp 0';
            }
        }

        if (tankDisplay) {
            if (isPerPlant) {
                const popNum = (populasiTarget > 0 ? populasiTarget : CROP_NUMERIC_POPULASI);
                const popFormatted = popNum.toLocaleString('id-ID');
                let extraAir = '';
                if (isKocor && dosisPerTanaman > 0) {
                    const totalAirL = Math.round((dosisPerTanaman * popNum) / 1000 * 10) / 10;
                    extraAir = ` • Total Air: ${totalAirL.toLocaleString('id-ID')} L`;
                }
                tankDisplay.textContent = `(${popFormatted} ${CROP_POPULASI_UNIT}${extraAir})`;
            } else {
                if (obatCount > 0 && equipCount > 0) {
                    tankDisplay.textContent = `× ${fmtTank} Tank (+ Alat Rp ${totalEquipmentDirect.toLocaleString('id-ID')})`;
                } else if (obatCount === 0 && equipCount > 0) {
                    tankDisplay.textContent = '(Non-Tank)';
                } else {
                    tankDisplay.textContent = `× ${fmtTank} Tank`;
                }
            }
        }

        if (totalDisplay) totalDisplay.textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');

        if (countBadge) {
            if (obatCount > 0 && equipCount > 0) {
                countBadge.textContent = `${obatCount} Obat + ${equipCount} Alat`;
            } else if (equipCount > 0) {
                countBadge.textContent = `${equipCount} Perlengkapan`;
            } else if (obatCount > 0) {
                countBadge.textContent = `${obatCount} Obat`;
            } else {
                countBadge.textContent = '0 Item';
            }
        }

        const tankHint = document.getElementById(`${prefix}-tank-hint-text`);
        if (tankHint) {
            if (obatCount === 0 && equipCount > 0) {
                tankHint.textContent = 'Perlengkapan tidak dipengaruhi jumlah tangki semprot.';
                tankHint.className = 'text-[11px] text-amber-700 font-semibold';
            } else {
                tankHint.textContent = 'Takaran dosis dihitung untuk 1 tangki semprot (±16L).';
                tankHint.className = 'text-[11px] text-gray-500';
            }
        }

        // Hitung biaya per populasi: Total Biaya Obat ÷ Populasi
        const perPopDisplay = document.getElementById(`${prefix}-obat-per-populasi-display`);
        const perPopBadge = document.getElementById(`${prefix}-obat-total-per-pop-badge`);

        if (CROP_NUMERIC_POPULASI > 0) {
            const perPopVal = grandTotal > 0 ? (grandTotal / CROP_NUMERIC_POPULASI) : 0;
            const formattedPerPop = formatRupiahPerPopulasi(perPopVal, CROP_POPULASI_UNIT);
            if (perPopDisplay) perPopDisplay.textContent = formattedPerPop;
            if (perPopBadge) {
                perPopBadge.textContent = `≈ ${formattedPerPop}`;
                perPopBadge.classList.remove('hidden');
            }
        } else {
            if (perPopDisplay) perPopDisplay.textContent = '—';
            if (perPopBadge) perPopBadge.classList.add('hidden');
        }

        if (hiddenTotalBiaya) {
            hiddenTotalBiaya.value = grandTotal;
        }

        if (hiddenAplikasiObat) {
            hiddenAplikasiObat.value = summaryItems.join(', ');
        }

        // ── Evaluasi Stok Obat Melebihi Persediaan ──
        const medStockMap = {};

        rows.forEach(r => {
            const idInput = r.querySelector('.obat-id-val');
            const nameInput = r.querySelector('.obat-name-val');
            const searchInput = r.querySelector('.obat-search-input');
            const unitInput = r.querySelector('.obat-unit-val');
            const doseInput = r.querySelector('.dosis-input');

            const medName = (nameInput?.value || searchInput?.value || '').trim();
            if (!medName) return;

            const medObj = ALL_MEDICINES.find(m => String(m.id) === String(idInput?.value || ''))
                || ALL_MEDICINES.find(m => m.nama.toLowerCase() === medName.toLowerCase());

            if (!medObj) return;

            const unit = unitInput?.value || medObj.base_unit_label || 'gram';
            const isEq = isEquipment(unit, medObj.jenis || '', medName);
            const dose = parseFloat(doseInput?.value || '0');

            const mult = isEq ? 1 : (isPerPlant ? 1 : jumlahTank);
            const rowNeeded = dose > 0 ? (dose * mult) : 0;

            const medKey = String(medObj.id);
            if (!medStockMap[medKey]) {
                medStockMap[medKey] = {
                    medObj: medObj,
                    totalNeeded: 0,
                    unit: unit,
                    isEq: isEq,
                    rows: []
                };
            }
            medStockMap[medKey].totalNeeded += rowNeeded;
            medStockMap[medKey].rows.push({
                row: r,
                doseInput: doseInput,
                dose: dose,
                rowNeeded: rowNeeded
            });
        });

        const exceededList = [];
        const exceededRowMap = new Map();

        Object.keys(medStockMap).forEach(key => {
            const item = medStockMap[key];
            const med = item.medObj;
            const available = getMedicineAvailableStock(med);
            const needed = item.totalNeeded;

            if (needed > available && needed > 0) {
                const shortage = needed - available;
                const exceededData = {
                    medObj: med,
                    nama: med.nama,
                    unit: item.unit,
                    needed: needed,
                    available: available,
                    shortage: shortage,
                    rows: item.rows
                };
                exceededList.push(exceededData);

                item.rows.forEach(rObj => {
                    if (rObj.dose > 0) {
                        exceededRowMap.set(rObj.row, exceededData);
                    }
                });
            }
        });

        // Update UI tiap baris (slot alert dan border merah pada input dosis)
        rows.forEach(r => {
            const doseInput = r.querySelector('.dosis-input');
            const alertSlot = r.querySelector('.stok-alert-slot');
            const exceededData = exceededRowMap.get(r);

            if (exceededData) {
                if (doseInput) {
                    doseInput.classList.add('border-red-500', 'bg-red-50/50', 'text-red-900', 'ring-1', 'ring-red-400');
                    doseInput.classList.remove('border-gray-300');
                }
                if (alertSlot) {
                    alertSlot.innerHTML = `
                        <div class="stok-warning-alert mt-2 p-2.5 rounded-xl bg-red-50 border border-red-200 text-red-900 text-xs flex items-start gap-2 shadow-2xs">
                            <svg class="w-4 h-4 text-red-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-red-900 flex items-center justify-between gap-1 flex-wrap">
                                    <span>⚠️ Dosis Melebihi Stok Gudang!</span>
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-red-100 text-red-800 font-black border border-red-200">
                                        Kurang ${formatStockQty(exceededData.shortage, exceededData.unit)}
                                    </span>
                                </div>
                                <p class="text-[11px] text-red-700 mt-0.5 leading-snug">
                                    Total butuh: <b class="font-bold text-red-900">${formatStockQty(exceededData.needed, exceededData.unit)}</b>, sisa stok di gudang: <b class="font-bold text-red-900">${formatStockQty(exceededData.available, exceededData.unit)}</b>.
                                </p>
                            </div>
                        </div>
                    `;
                }
            } else {
                if (doseInput) {
                    doseInput.classList.remove('border-red-500', 'bg-red-50/50', 'text-red-900', 'ring-1', 'ring-red-400');
                    doseInput.classList.add('border-gray-300');
                }
                if (alertSlot) {
                    alertSlot.innerHTML = '';
                }
            }
        });

        // Update Global Summary Banner di bawah total biaya
        const summaryAlertEl = document.getElementById(`${prefix}-stok-summary-alert`);
        if (summaryAlertEl) {
            if (exceededList.length > 0) {
                summaryAlertEl.classList.remove('hidden');
                summaryAlertEl.innerHTML = `
                    <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-900 text-xs shadow-2xs space-y-1.5">
                        <div class="flex items-center gap-2 font-bold text-red-800">
                            <svg class="w-4 h-4 text-red-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span>Peringatan: Pemakaian Melebihi Stok Gudang!</span>
                        </div>
                        <ul class="list-disc list-inside text-[11px] text-red-700 space-y-0.5 pl-1 font-medium">
                            ${exceededList.map(item => `
                                <li><b>${escapeHtml(item.nama)}</b>: butuh <b>${formatStockQty(item.needed, item.unit)}</b> (stok tersedia: <b>${formatStockQty(item.available, item.unit)}</b>, kurang <b>${formatStockQty(item.shortage, item.unit)}</b>)</li>
                            `).join('')}
                        </ul>
                        <p class="text-[10px] text-red-600 font-medium italic pt-0.5 border-t border-red-200/60">
                            💡 Harap kurangi dosis/populasi atau catat pembelian stok baru di menu Stok Obat.
                        </p>
                    </div>
                `;
            } else {
                summaryAlertEl.classList.add('hidden');
                summaryAlertEl.innerHTML = '';
            }
        }

        // Trigger Toast Alert jika dari interaksi input langsung
        if (triggerToast && exceededList.length > 0) {
            triggerStockToastAlert(exceededList);
        }
    }

    function parseObatItems(rawText) {
        if (!rawText || !rawText.trim()) return [];
        const parts = rawText.split(',').map(s => s.trim()).filter(Boolean);
        const parsed = [];

        parts.forEach(part => {
            // Bersihkan format biaya (Rp ...) jika ada
            let cleanPart = part.replace(/\(Rp\s*[\d.,]+\)/i, '').trim();
            // Bersihkan suffix per tanaman jika ada
            cleanPart = cleanPart.replace(/\/\s*(?:tanaman|pohon|polybag|polibag|bedeng|titik)\b/i, '').trim();

            let matchedMed = null;
            let foundDose = '';

            for (const m of ALL_MEDICINES) {
                if (cleanPart.toLowerCase().includes(m.nama.toLowerCase())) {
                    matchedMed = m;
                    break;
                }
            }

            const doseMatch = cleanPart.match(/(\d+(?:[.,]\d+)?)\s*(?:mg|miligram|gram|gr|g|ml|liter|ltr|lt|l|kg|sachet|bungkus|sendok|sdm|pcs|buah|lembar|rol|roll|gulung|karung|unit|pack|pak|meter|m|biji|ikat|batang|sak|tali|kresek)/i);
            if (doseMatch) {
                foundDose = doseMatch[1].replace(',', '.');
            }

            if (matchedMed) {
                parsed.push({
                    medId: matchedMed.id,
                    medName: matchedMed.nama,
                    dose: foundDose
                });
            } else {
                let customName = cleanPart;
                if (cleanPart.includes(':')) {
                    customName = cleanPart.split(':')[0].trim();
                } else if (doseMatch) {
                    customName = cleanPart.substring(0, doseMatch.index).trim();
                }
                parsed.push({
                    medId: '',
                    medName: customName || cleanPart,
                    dose: foundDose
                });
            }
        });

        return parsed;
    }

    function initObatBuilder(prefix, existingText = '', initialTank = 1, initialMetode = 'Semprot', initialPopulasi = null, initialDosisPerTanaman = null) {
        const container = document.getElementById(`${prefix}-obat-rows-container`);
        const hiddenAplikasiObat = document.getElementById(`${prefix}-aplikasi-obat`);
        const tankInput = document.getElementById(`${prefix}-jumlah-tank`);
        const popInput = document.getElementById(`${prefix}-populasi-target`);
        const dosisInput = document.getElementById(`${prefix}-dosis-per-tanaman`);

        if (tankInput) tankInput.value = initialTank || 1;
        if (popInput) popInput.value = (initialPopulasi && initialPopulasi > 0) ? initialPopulasi : (CROP_NUMERIC_POPULASI > 0 ? CROP_NUMERIC_POPULASI : '');
        if (dosisInput) {
            if (initialDosisPerTanaman !== null && initialDosisPerTanaman !== undefined && initialDosisPerTanaman !== '') {
                dosisInput.value = initialDosisPerTanaman;
            } else {
                dosisInput.value = (initialMetode === 'Tabur' ? 10 : 200);
            }
        }

        setMetodeAplikasi(prefix, initialMetode || 'Semprot');

        if (!container || !hiddenAplikasiObat) return;

        container.innerHTML = '';
        hiddenAplikasiObat.value = existingText || '';

        if (existingText && existingText.trim()) {
            const parsed = parseObatItems(existingText);
            if (parsed.length > 0) {
                parsed.forEach(item => {
                    addObatRow(prefix, item.medId, item.dose, item.medName);
                });
            } else {
                addObatRow(prefix, '', '', existingText.trim());
            }
        } else {
            addObatRow(prefix, '', '', '');
        }

        updateObatSummary(prefix);
    }

    // Global listener to close suggestions on click outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.obat-combobox-wrapper')) {
            document.querySelectorAll('.obat-dropdown-results').forEach(el => el.classList.add('hidden'));
        }
    });

    // ── Manajemen Upload Foto Tambah Kegiatan ──
    let addSelectedFiles = [];

    function handleAddPhotoChange(event) {
        const files = Array.from(event.target.files);
        if (addSelectedFiles.length + files.length > 5) {
            const msg = `Maksimal 5 foto per kegiatan. Anda telah memilih ${addSelectedFiles.length} foto.`;
            if (window.AgriSwal) {
                window.AgriSwal.toastError(msg);
            } else if (window.Swal) {
                Swal.fire({ icon: 'warning', title: 'Perhatian', text: msg });
            }
            return;
        }
        for (const f of files) {
            if (addSelectedFiles.length < 5) {
                addSelectedFiles.push(f);
            }
        }
        syncAddFileInput();
        renderAddPhotoPreviews();
    }

    function removeAddPhoto(index) {
        addSelectedFiles.splice(index, 1);
        syncAddFileInput();
        renderAddPhotoPreviews();
    }

    function syncAddFileInput() {
        const dt = new DataTransfer();
        addSelectedFiles.forEach(f => dt.items.add(f));
        const input = document.getElementById('add-foto-kegiatan');
        if (input) input.files = dt.files;
    }

    function renderAddPhotoPreviews() {
        const grid = document.getElementById('add-photo-preview-grid');
        const counter = document.getElementById('add-photo-counter');
        if (counter) counter.textContent = `${addSelectedFiles.length}/5 Foto`;
        if (!grid) return;
        grid.innerHTML = '';
        if (addSelectedFiles.length === 0) {
            grid.classList.add('hidden');
            return;
        }
        grid.classList.remove('hidden');
        addSelectedFiles.forEach((file, idx) => {
            const url = URL.createObjectURL(file);
            const item = document.createElement('div');
            item.className = 'relative group aspect-square rounded-xl overflow-hidden border border-gray-200 bg-gray-100 shadow-2xs';
            item.innerHTML = `
                <img src="${url}" class="w-full h-full object-cover">
                <button type="button" onclick="removeAddPhoto(${idx})" class="absolute top-1 right-1 w-5 h-5 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center text-xs shadow transition-transform hover:scale-110" title="Batal foto ini">
                    &times;
                </button>
            `;
            grid.appendChild(item);
        });
    }

    function openAddActivityModal(targetHst = null, targetDate = null) {
        const hstInput = document.getElementById('add-target-hst');
        const dateInput = document.getElementById('add-tanggal-kegiatan');
        const namaInput = document.getElementById('add-nama-kegiatan');
        const sasaranInput = document.getElementById('add-sasaran');
        const ketInput = document.getElementById('add-keterangan');
        const tankInput = document.getElementById('add-jumlah-tank');

        isAddActivityConfirmed = false;
        const addForm = document.getElementById('form-add-activity');
        if (addForm) {
            addForm.querySelectorAll('input[name="other_crop_ids[]"]').forEach(el => el.remove());
        }

        if (namaInput) namaInput.value = '';
        if (sasaranInput) sasaranInput.value = '';
        if (ketInput) ketInput.value = '';
        if (tankInput) tankInput.value = '1';
        const popInput = document.getElementById('add-populasi-target');
        const defaultPopulasi = CROP_NUMERIC_POPULASI > 0 ? CROP_NUMERIC_POPULASI : '';
        if (popInput) popInput.value = defaultPopulasi;
        const dosisInput = document.getElementById('add-dosis-per-tanaman');
        if (dosisInput) dosisInput.value = '200';

        initObatBuilder('add', '', 1, 'Semprot', defaultPopulasi, 200);

        const statusCb = document.getElementById('add-status-selesai');
        if (statusCb) statusCb.checked = true;

        // Reset foto
        addSelectedFiles = [];
        syncAddFileInput();
        renderAddPhotoPreviews();

        if (targetHst !== null) {
            hstInput.value = targetHst;
            syncFromHst('add');
        } else if (targetDate) {
            dateInput.value = targetDate;
            syncFromDate('add');
        } else {
            hstInput.value = '{{ $currentHst }}';
            syncFromHst('add');
        }

        openModal('modal-add-activity');
    }

    // ── Toggle Status Kegiatan Selesai / Belum (dengan Potong / Kembalikan Stok) ──
    async function toggleActivityStatus(activityId) {
        const row = document.getElementById(`activity-item-${activityId}`);
        const toggleBtn = row ? row.querySelector('button[onclick*="toggleActivityStatus"]') : null;

        if (toggleBtn) {
            toggleBtn.disabled = true;
            toggleBtn.style.opacity = '0.5';
        }

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                || '{{ csrf_token() }}';

            const res = await fetch(`/kalender-hst/kegiatan/${activityId}/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            const data = await res.json();
            if (data.success) {
                const isDone = data.status === 'Selesai';

                if (toggleBtn) {
                    const svgEl = toggleBtn.querySelector('svg');
                    if (isDone) {
                        toggleBtn.className = 'w-5 h-5 mt-0.5 rounded-md flex items-center justify-center transition-all cursor-pointer shrink-0 bg-emerald-600 border-2 border-emerald-600 text-white shadow-2xs hover:bg-emerald-700';
                        if (svgEl) svgEl.className.baseVal = 'w-3.5 h-3.5 block';
                    } else {
                        toggleBtn.className = 'w-5 h-5 mt-0.5 rounded-md flex items-center justify-center transition-all cursor-pointer shrink-0 border-2 border-gray-300 hover:border-emerald-500 hover:bg-emerald-50 text-transparent hover:text-emerald-600';
                        if (svgEl) svgEl.className.baseVal = 'w-3.5 h-3.5 opacity-0 hover:opacity-100';
                    }
                    toggleBtn.title = isDone
                        ? 'Status: Selesai. Klik untuk batalkan (stok obat/perlengkapan akan dikembalikan).'
                        : 'Status: Belum. Klik untuk tandai Selesai (stok obat/perlengkapan akan otomatis dipotong).';
                }

                if (row) {
                    const nameSpan = row.querySelector('.min-w-0.flex-1 span');
                    if (nameSpan) {
                        if (isDone) {
                            nameSpan.classList.add('line-through', 'text-gray-400');
                            nameSpan.classList.remove('text-gray-900');
                        } else {
                            nameSpan.classList.remove('line-through', 'text-gray-400');
                            nameSpan.classList.add('text-gray-900');
                        }
                    }
                }

                if (window.AgriSwal) {
                    AgriSwal.toastSuccess(data.message || (isDone ? 'Kegiatan selesai!' : 'Status dikembalikan.'));
                }
            } else {
                if (window.AgriSwal) {
                    AgriSwal.toastError(data.message || 'Gagal mengubah status kegiatan.');
                }
            }
        } catch (err) {
            console.error('Error toggling activity status:', err);
            if (window.AgriSwal) {
                AgriSwal.toastError('Gagal mengubah status. Periksa koneksi Anda.');
            }
        } finally {
            if (toggleBtn) {
                toggleBtn.disabled = false;
                toggleBtn.style.opacity = '';
            }
        }
    }

    // ── Manajemen Foto Modal Edit Kegiatan ──
    let currentEditActivityId = null;
    let editExistingPhotos = [];
    let editNewFiles = [];

    function openEditActivityModal(id, nama, targetHst, targetDate, obat, sasaran, ket, existingPhotos = [], jumlahTank = 1, totalBiaya = 0, metodeAplikasi = 'Semprot', populasiTarget = null, dosisPerTanaman = null) {
        currentEditActivityId = id;
        editExistingPhotos = Array.isArray(existingPhotos) ? [...existingPhotos] : [];
        editNewFiles = [];

        const form = document.getElementById('form-edit-activity');
        form.action = `/kalender-hst/kegiatan/${id}`;

        document.getElementById('edit-nama-kegiatan').value = nama;
        document.getElementById('edit-target-hst').value = targetHst;
        document.getElementById('edit-tanggal-kegiatan').value = targetDate;
        document.getElementById('edit-sasaran').value = sasaran || '';
        document.getElementById('edit-keterangan').value = ket || '';

        const tankInput = document.getElementById('edit-jumlah-tank');
        if (tankInput) tankInput.value = jumlahTank || 1;

        const popInput = document.getElementById('edit-populasi-target');
        const resolvedPop = (populasiTarget && populasiTarget > 0) ? populasiTarget : (CROP_NUMERIC_POPULASI > 0 ? CROP_NUMERIC_POPULASI : '');
        if (popInput) popInput.value = resolvedPop;

        const dosisInput = document.getElementById('edit-dosis-per-tanaman');
        if (dosisInput) {
            dosisInput.value = (dosisPerTanaman !== null && dosisPerTanaman !== undefined) ? dosisPerTanaman : (metodeAplikasi === 'Tabur' ? 10 : 200);
        }

        initObatBuilder('edit', obat || '', jumlahTank || 1, metodeAplikasi || 'Semprot', resolvedPop, dosisPerTanaman);

        const deletedContainer = document.getElementById('edit-deleted-photos-container');
        if (deletedContainer) deletedContainer.innerHTML = '';

        const fileInput = document.getElementById('edit-foto-kegiatan');
        if (fileInput) fileInput.value = '';

        renderEditPhotosState();
        openModal('modal-edit-activity');
    }

    function renderEditPhotosState() {
        const existingSection = document.getElementById('edit-existing-photos-section');
        const existingGrid = document.getElementById('edit-existing-photos-grid');
        const quotaBadge = document.getElementById('edit-photo-quota-badge');
        const uploadBox = document.getElementById('edit-upload-box');
        const uploadText = document.getElementById('edit-upload-label-text');

        const totalCurrent = editExistingPhotos.length + editNewFiles.length;
        if (quotaBadge) {
            quotaBadge.textContent = `${totalCurrent}/5 Foto`;
        }

        if (uploadText) {
            const remaining = 5 - totalCurrent;
            uploadText.textContent = remaining > 0 ? `+ Tambah Foto Baru (Sisa: ${remaining})` : 'Kuota foto penuh (Maks. 5)';
        }

        if (uploadBox) {
            if (editExistingPhotos.length + editNewFiles.length >= 5) {
                uploadBox.classList.add('opacity-50', 'pointer-events-none');
            } else {
                uploadBox.classList.remove('opacity-50', 'pointer-events-none');
            }
        }

        // Render foto yang sudah ada
        if (existingGrid && existingSection) {
            existingGrid.innerHTML = '';
            if (editExistingPhotos.length > 0) {
                existingSection.classList.remove('hidden');
                editExistingPhotos.forEach((photoUrl, idx) => {
                    const item = document.createElement('div');
                    item.className = 'relative group aspect-square rounded-xl overflow-hidden border border-gray-200 bg-gray-100 shadow-2xs';
                    item.innerHTML = `
                        <img src="${photoUrl}" class="w-full h-full object-cover">
                        <button type="button"
                                onclick="handleDeleteExistingPhoto('${encodeURIComponent(photoUrl)}', ${idx})"
                                class="absolute top-1 right-1 w-6 h-6 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center text-xs shadow-md transition-all hover:scale-110"
                                title="Hapus foto fisik ini secara permanen">
                            <svg class="w-3.5 h-3.5 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    `;
                    existingGrid.appendChild(item);
                });
            } else {
                existingSection.classList.add('hidden');
            }
        }

        renderEditNewPhotoPreviews();
    }

    function handleEditPhotoChange(event) {
        const files = Array.from(event.target.files);
        const totalAllowed = 5 - editExistingPhotos.length;
        if (editNewFiles.length + files.length > totalAllowed) {
            const msg = `Maksimal 5 foto per kegiatan. Sisa slot yang dapat ditambahkan: ${totalAllowed - editNewFiles.length} foto.`;
            if (window.AgriSwal) {
                window.AgriSwal.toastError(msg);
            } else if (window.Swal) {
                Swal.fire({ icon: 'warning', title: 'Perhatian', text: msg });
            }
            return;
        }
        for (const f of files) {
            if (editExistingPhotos.length + editNewFiles.length < 5) {
                editNewFiles.push(f);
            }
        }
        syncEditFileInput();
        renderEditPhotosState();
    }

    function removeEditNewPhoto(index) {
        editNewFiles.splice(index, 1);
        syncEditFileInput();
        renderEditPhotosState();
    }

    function syncEditFileInput() {
        const dt = new DataTransfer();
        editNewFiles.forEach(f => dt.items.add(f));
        const input = document.getElementById('edit-foto-kegiatan');
        if (input) input.files = dt.files;
    }

    function renderEditNewPhotoPreviews() {
        const grid = document.getElementById('edit-new-photo-preview-grid');
        if (!grid) return;
        grid.innerHTML = '';
        if (editNewFiles.length === 0) {
            grid.classList.add('hidden');
            return;
        }
        grid.classList.remove('hidden');
        editNewFiles.forEach((file, idx) => {
            const url = URL.createObjectURL(file);
            const item = document.createElement('div');
            item.className = 'relative group aspect-square rounded-xl overflow-hidden border border-emerald-300 bg-gray-100 shadow-2xs';
            item.innerHTML = `
                <img src="${url}" class="w-full h-full object-cover">
                <button type="button" onclick="removeEditNewPhoto(${idx})" class="absolute top-1 right-1 w-5 h-5 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center text-xs shadow transition-transform hover:scale-110" title="Batal tambah foto">
                    &times;
                </button>
            `;
            grid.appendChild(item);
        });
    }

    async function handleDeleteExistingPhoto(encodedUrl, index) {
        const photoUrl = decodeURIComponent(encodedUrl);

        const executeDelete = async () => {
            try {
                const csrfToken = document.querySelector('input[name="_token"]')?.value;
                const res = await fetch(`/kalender-hst/kegiatan/${currentEditActivityId}/foto`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ target: photoUrl })
                });
                const data = await res.json();
                if (data.success) {
                    editExistingPhotos.splice(index, 1);
                    renderEditPhotosState();
                    if (window.AgriSwal && typeof window.AgriSwal.toastSuccess === 'function') {
                        window.AgriSwal.toastSuccess('Foto berhasil dihapus.');
                    }
                } else {
                    if (window.AgriSwal) {
                        window.AgriSwal.toastError(data.message || 'Gagal menghapus file foto fisik.');
                    } else if (window.Swal) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Menghapus',
                            text: data.message || 'Gagal menghapus file foto fisik.',
                            customClass: { popup: 'agri-swal-popup' },
                            buttonsStyling: false,
                            confirmButtonText: 'Tutup'
                        });
                    }
                }
            } catch (e) {
                // Fallback: tandai di hidden input untuk dihapus saat form disubmit
                const deletedContainer = document.getElementById('edit-deleted-photos-container');
                if (deletedContainer) {
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'deleted_photos[]';
                    hidden.value = photoUrl;
                    deletedContainer.appendChild(hidden);
                }
                editExistingPhotos.splice(index, 1);
                renderEditPhotosState();
            }
        };

        if (window.AgriSwal && typeof window.AgriSwal.confirmDelete === 'function') {
            window.AgriSwal.confirmDelete('Hapus Foto Dokumentasi?', 'Foto ini', executeDelete);
        } else {
            executeDelete();
        }
    }

    // ── Fungsi Lightbox Viewer ──
    let currentLightboxImages = [];
    let currentLightboxIndex = 0;
    let currentLightboxActivityId = null;
    let hasPhotosChangedInLightbox = false;

    function openImageLightbox(urls, initialIndex = 0, title = 'Dokumentasi Kegiatan', activityId = null) {
        if (!urls || urls.length === 0) return;
        currentLightboxImages = Array.isArray(urls) ? [...urls] : [urls];
        currentLightboxIndex = initialIndex;
        currentLightboxActivityId = activityId;
        hasPhotosChangedInLightbox = false;

        const modal = document.getElementById('modal-image-lightbox');
        const titleEl = document.getElementById('lightbox-title');
        const delBtn = document.getElementById('lightbox-btn-delete');
        if (titleEl) titleEl.textContent = title;
        if (delBtn) {
            delBtn.style.display = activityId ? 'inline-flex' : 'none';
        }

        updateLightboxView();
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        document.addEventListener('keydown', handleLightboxKeydown);
    }

    function closeImageLightbox() {
        const modal = document.getElementById('modal-image-lightbox');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        document.removeEventListener('keydown', handleLightboxKeydown);
    }

    function updateLightboxView() {
        const imgEl = document.getElementById('lightbox-img');
        const counterEl = document.getElementById('lightbox-counter');
        const downloadLink = document.getElementById('lightbox-download-link');
        const prevBtn = document.getElementById('lightbox-btn-prev');
        const nextBtn = document.getElementById('lightbox-btn-next');

        const currentItem = currentLightboxImages[currentLightboxIndex];
        const currentUrl = (typeof currentItem === 'object' && currentItem !== null) ? currentItem.url : currentItem;
        const currentTitle = (typeof currentItem === 'object' && currentItem !== null && currentItem.name) ? currentItem.name : null;

        if (typeof currentItem === 'object' && currentItem !== null && currentItem.activityId) {
            currentLightboxActivityId = currentItem.activityId;
        }

        if (currentTitle) {
            const titleEl = document.getElementById('lightbox-title');
            if (titleEl) titleEl.textContent = currentTitle;
        }

        if (imgEl) imgEl.src = currentUrl;
        if (downloadLink) downloadLink.href = currentUrl;
        if (counterEl) {
            counterEl.textContent = `Foto ${currentLightboxIndex + 1} dari ${currentLightboxImages.length}`;
        }

        if (prevBtn) {
            if (currentLightboxImages.length > 1) {
                prevBtn.classList.remove('hidden');
            } else {
                prevBtn.classList.add('hidden');
            }
        }
        if (nextBtn) {
            if (currentLightboxImages.length > 1) {
                nextBtn.classList.remove('hidden');
            } else {
                nextBtn.classList.add('hidden');
            }
        }
    }

    function prevLightboxImage() {
        if (currentLightboxImages.length <= 1) return;
        currentLightboxIndex = (currentLightboxIndex - 1 + currentLightboxImages.length) % currentLightboxImages.length;
        updateLightboxView();
    }

    function nextLightboxImage() {
        if (currentLightboxImages.length <= 1) return;
        currentLightboxIndex = (currentLightboxIndex + 1) % currentLightboxImages.length;
        updateLightboxView();
    }

    async function deleteCurrentLightboxPhoto() {
        if (!currentLightboxActivityId || currentLightboxImages.length === 0) return;
        const currentItem = currentLightboxImages[currentLightboxIndex];
        const currentUrl = (typeof currentItem === 'object' && currentItem !== null) ? currentItem.url : currentItem;

        const executeDelete = async () => {
            const deleteBtn = document.getElementById('lightbox-btn-delete');
            const originalHtml = deleteBtn ? deleteBtn.innerHTML : '';
            if (deleteBtn) {
                deleteBtn.disabled = true;
                deleteBtn.innerHTML = `
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Menghapus...</span>
                `;
            }

            try {
                const csrfToken = document.querySelector('input[name="_token"]')?.value;
                const res = await fetch(`/kalender-hst/kegiatan/${currentLightboxActivityId}/foto`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ target: currentUrl })
                });

                const data = await res.json();
                if (data.success) {
                    if (window.AgriSwal && typeof window.AgriSwal.toastSuccess === 'function') {
                        window.AgriSwal.toastSuccess('Foto berhasil dihapus.');
                    }
                    hasPhotosChangedInLightbox = true;

                    // Hapus foto yang dihapus dari array preview lightbox
                    currentLightboxImages.splice(currentLightboxIndex, 1);

                    // Jika masih ada foto tersisa (awalnya lebih dari 1 foto): tetap di preview
                    if (currentLightboxImages.length > 0) {
                        if (currentLightboxIndex >= currentLightboxImages.length) {
                            currentLightboxIndex = currentLightboxImages.length - 1;
                        }
                        updateLightboxView();

                        if (deleteBtn) {
                            deleteBtn.disabled = false;
                            deleteBtn.innerHTML = originalHtml;
                        }
                    } else {
                        // Jika foto habis (tadi hanya 1 foto lalu dihapus): kembali ke tabel
                        closeImageLightbox();
                    }
                } else {
                    if (window.AgriSwal) {
                        window.AgriSwal.toastError(data.message || 'Gagal menghapus file foto fisik.');
                    } else if (window.Swal) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Menghapus',
                            text: data.message || 'Gagal menghapus file foto fisik.',
                            customClass: { popup: 'agri-swal-popup' },
                            buttonsStyling: false,
                            confirmButtonText: 'Tutup'
                        });
                    }
                    if (deleteBtn) {
                        deleteBtn.disabled = false;
                        deleteBtn.innerHTML = originalHtml;
                    }
                }
            } catch (e) {
                if (window.AgriSwal) {
                    window.AgriSwal.toastError('Terjadi kesalahan koneksi saat menghapus file foto.');
                } else if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Kesalahan',
                        text: 'Terjadi kesalahan koneksi saat menghapus file foto.',
                        customClass: { popup: 'agri-swal-popup' },
                        buttonsStyling: false,
                        confirmButtonText: 'Tutup'
                    });
                }
                if (deleteBtn) {
                    deleteBtn.disabled = false;
                    deleteBtn.innerHTML = originalHtml;
                }
            }
        };

        if (window.AgriSwal && typeof window.AgriSwal.confirmDelete === 'function') {
            window.AgriSwal.confirmDelete('Hapus Foto Dokumentasi?', 'Foto ini', executeDelete);
        } else {
            executeDelete();
        }
    }

    function handleLightboxKeydown(e) {
        if (e.key === 'Escape') closeImageLightbox();
        if (e.key === 'ArrowLeft') prevLightboxImage();
        if (e.key === 'ArrowRight') nextLightboxImage();
    }

    @if (!$crop->is_hss)
    let isFetchingObatShow = false;

    async function fetchBiayaObatShow(cropId, harvestDate) {
        if (!cropId || isFetchingObatShow) return;
        const statusText = document.getElementById('harvest-obat-status-text');
        const obatInput = document.getElementById('harvest-biaya-obat');
        const benihInput = document.getElementById('harvest-modal-benih');
        const benihHint = document.getElementById('harvest-benih-hint');

        if (statusText) statusText.innerText = 'Menghitung total biaya obat dari kegiatan...';
        isFetchingObatShow = true;

        try {
            const url = `{{ $cropRoute }}/biaya-obat?tanggal_panen=${encodeURIComponent(harvestDate || '')}`;
            const res = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await res.json();
            if (data && data.success) {
                if (obatInput) {
                    obatInput.value = data.formatted_biaya_obat || (data.total_biaya_obat ? data.total_biaya_obat.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '0');
                }
                if (statusText) {
                    statusText.innerText = `Otomatis dihitung s/d ${data.label_code || 'HST'} ${data.hst_saat_panen ?? 0} (${data.formatted_biaya_obat || 'Rp 0'}).`;
                }
                if (benihInput && !benihInput.value && data.modal_benih_saran) {
                    benihInput.value = data.modal_benih_saran.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    if (benihHint) benihHint.innerText = 'Diisi otomatis dari modal benih sebelumnya / awal.';
                }
                calcLiveHarvestSummaryShow();
            } else if (statusText) {
                statusText.innerText = 'Gagal memuat otomatis biaya obat.';
            }
        } catch (err) {
            console.warn('Error fetching biaya obat:', err);
            if (statusText) statusText.innerText = 'Offline/Gagal terhubung, Anda dapat mengisi manual.';
        } finally {
            isFetchingObatShow = false;
        }
    }

    function calcLiveHarvestSummaryShow() {
        const kotorEl = document.getElementById('harvest-total-kotor');
        const ongkosEl = document.getElementById('harvest-ongkos');
        const benihEl = document.getElementById('harvest-modal-benih');
        const obatEl = document.getElementById('harvest-biaya-obat');

        const parseDigits = (el) => {
            if (!el || !el.value) return 0;
            const digits = el.value.replace(/[^0-9]/g, '');
            return digits ? parseInt(digits, 10) : 0;
        };

        const kotor = parseDigits(kotorEl);
        const ongkos = parseDigits(ongkosEl);
        const benih = parseDigits(benihEl);
        const obat = parseDigits(obatEl);
        const totalBiaya = ongkos + benih + obat;
        const bersih = kotor - totalBiaya;

        const formatRp = (num) => {
            const isNeg = num < 0;
            const absFormatted = Math.abs(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            return (isNeg ? '-Rp ' : 'Rp ') + absFormatted;
        };

        const sumKotor = document.getElementById('summary-harvest-kotor');
        const sumBiaya = document.getElementById('summary-harvest-biaya');
        const sumBersih = document.getElementById('summary-harvest-bersih');

        if (sumKotor) sumKotor.innerText = formatRp(kotor);
        if (sumBiaya) sumBiaya.innerText = formatRp(totalBiaya);
        if (sumBersih) {
            sumBersih.innerText = formatRp(bersih);
            if (bersih < 0) {
                sumBersih.className = 'font-black text-rose-600 text-sm';
            } else if (bersih > 0) {
                sumBersih.className = 'font-black text-emerald-700 text-sm';
            } else {
                sumBersih.className = 'font-black text-gray-800 text-sm';
            }
        }
    }

    function openHarvestModal(cropId, cropName, plantDate, nextNumber) {
        const heading = document.getElementById('harvest-modal-heading');
        if (heading && nextNumber) {
            heading.textContent = `Catat Panen ke-${nextNumber}`;
        }
        const submitBtn = document.getElementById('harvest-modal-submit-btn');
        if (submitBtn && nextNumber) {
            submitBtn.textContent = `Simpan Panen ke-${nextNumber}`;
        }
        const totalInput = document.getElementById('harvest-total');
        if (totalInput) totalInput.value = '';
        const priceInput = document.getElementById('harvest-price');
        if (priceInput) priceInput.value = '';
        const kotorInput = document.getElementById('harvest-total-kotor');
        if (kotorInput) kotorInput.value = '';
        const ongkosInput = document.getElementById('harvest-ongkos');
        if (ongkosInput) ongkosInput.value = '';
        const benihInput = document.getElementById('harvest-modal-benih');
        if (benihInput) benihInput.value = '';
        const obatInput = document.getElementById('harvest-biaya-obat');
        if (obatInput) obatInput.value = '';
        const notesInput = document.getElementById('harvest-notes');
        if (notesInput) notesInput.value = '';

        const dateInput = document.getElementById('harvest-date');
        const initialDate = dateInput ? dateInput.value : '{{ now()->toDateString() }}';

        openModal('modal-harvest');
        calcLiveHarvestSummaryShow();
        fetchBiayaObatShow(cropId || {{ $crop->id }}, initialDate);
    }
    @endif

    function openEndCropModal(cropId, cropName, plantDate) {
        const reasonInput = document.getElementById('end-reason');
        if (reasonInput) reasonInput.value = '';
        const notesInput = document.getElementById('end-notes');
        if (notesInput) notesInput.value = '';
        openModal('modal-end-crop');
    }

    // Emoji helpers
    function updateEmojiPreview(inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        if (input && preview) {
            preview.innerText = input.value.trim() || '🌱';
        }
    }

    function selectEmojiForInput(emoji, inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        if (input) input.value = emoji;
        if (preview) preview.innerText = emoji;
    }

    function openEditCropModal(cropId, nama, varietas, populasi, tanggalTanam, catatan, emoji) {
        document.getElementById('edit-crop-nama').value = nama;
        document.getElementById('edit-crop-varietas').value = varietas || '';
        document.getElementById('edit-crop-populasi').value = populasi || '';
        document.getElementById('edit-crop-tanggal').value = tanggalTanam;
        document.getElementById('edit-crop-catatan').value = catatan || '';

        const emojiVal = emoji || '🌱';
        const emojiInput = document.getElementById('edit-crop-emoji');
        if (emojiInput) emojiInput.value = emojiVal;
        const previewEl = document.getElementById('edit-crop-emoji-preview');
        if (previewEl) previewEl.innerText = emojiVal;

        openModal('modal-edit-crop');
    }

    // Filter Table Rows
    function filterTable(type) {
        document.querySelectorAll('.filter-chip').forEach(btn => {
            btn.classList.remove('bg-gray-900', 'text-white');
            btn.classList.add('text-text-secondary');
        });

        const activeBtn = document.getElementById(`filter-btn-${type}`);
        if (activeBtn) {
            activeBtn.classList.remove('text-text-secondary');
            activeBtn.classList.add('bg-gray-900', 'text-white');
        }

        const rows = document.querySelectorAll('.hst-table-row');
        rows.forEach(row => {
            if (type === 'all') {
                row.classList.remove('hidden');
            } else if (type === 'today') {
                if (row.dataset.isToday === '1') {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            } else if (type === 'tomorrow') {
                if (row.dataset.isTomorrow === '1') {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            } else if (type === 'has-activity') {
                if (row.dataset.hasActivity === '1') {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            } else if (type === 'pending') {
                if (row.dataset.hasPending === '1') {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            }
        });
    }

    // Jump to HST
    function jumpToHst() {
        const input = document.getElementById('jump-hst');
        if (!input || input.value === '') return;

        const hstVal = parseInt(input.value, 10);
        const targetRow = document.getElementById(`hst-row-${hstVal}`);
        if (targetRow) {
            filterTable('all');
            targetRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
            targetRow.classList.add('bg-amber-100/80', 'ring-2', 'ring-amber-400');
            setTimeout(() => {
                targetRow.classList.remove('bg-amber-100/80', 'ring-2', 'ring-amber-400');
            }, 2500);
        } else {
            const message = `Baris ${LABEL_CODE} ${hstVal} belum masuk dalam rentang tampilan (saat ini sampai ${LABEL_CODE} {{ $maxRowHst }}). Muat tabel sampai ${LABEL_CODE} ${hstVal + 5}?`;
            if (window.AgriSwal) {
                AgriSwal.confirm(`Muat ${LABEL_CODE} ${hstVal + 5}?`, message, 'Muat Tabel', 'Batal').then((confirmed) => {
                    if (confirmed) {
                        window.location.href = `{{ $cropRoute }}?limit_hst=${hstVal + 5}#hst-row-${hstVal}`;
                    }
                });
            }
        }
    }

    function bindPriceAutoDot(inputEl) {
        if (!inputEl) return;
        const formatNumberDot = (val) => {
            if (!val) return '';
            const digits = val.toString().replace(/[^0-9]/g, '');
            if (!digits) return '';
            return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        };

        if (inputEl.value) {
            inputEl.value = formatNumberDot(inputEl.value);
        }

        inputEl.addEventListener('input', () => {
            const cursorPosition = inputEl.selectionStart;
            const prevVal = inputEl.value;
            const digitsBeforeCursor = prevVal.slice(0, cursorPosition).replace(/\D/g, '').length;

            const formatted = formatNumberDot(prevVal);
            inputEl.value = formatted;

            let newCursorPos = 0;
            let digitCount = 0;
            for (let i = 0; i < formatted.length; i++) {
                if (/\d/.test(formatted[i])) digitCount++;
                if (digitCount === digitsBeforeCursor) {
                    newCursorPos = i + 1;
                    break;
                }
            }
            if (digitCount < digitsBeforeCursor) newCursorPos = formatted.length;
            inputEl.setSelectionRange(newCursorPos, newCursorPos);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const totalInput = document.getElementById('harvest-total');
        const priceInput = document.getElementById('harvest-price');
        const kotorInput = document.getElementById('harvest-total-kotor');
        const ongkosInput = document.getElementById('harvest-ongkos');
        const benihInput = document.getElementById('harvest-modal-benih');
        const obatInput = document.getElementById('harvest-biaya-obat');
        const dateInput = document.getElementById('harvest-date');
        const recalcBtn = document.getElementById('btn-recalc-biaya-obat-detail');

        bindPriceAutoDot(priceInput);
        bindPriceAutoDot(kotorInput);
        bindPriceAutoDot(ongkosInput);
        bindPriceAutoDot(benihInput);
        bindPriceAutoDot(obatInput);

        const autoCalcGross = () => {
            if (!totalInput || !priceInput || !kotorInput) return;
            const totalVal = totalInput.value.trim().replace(',', '.');
            const match = totalVal.match(/[0-9]+(?:\.[0-9]+)?/);
            const qty = match ? parseFloat(match[0]) : 0;

            const priceDigits = priceInput.value.replace(/[^0-9]/g, '');
            const unitPrice = priceDigits ? parseFloat(priceDigits) : 0;

            if (qty > 0 && unitPrice > 0) {
                const gross = Math.round(qty * unitPrice);
                kotorInput.value = gross.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }
            if (typeof calcLiveHarvestSummaryShow === 'function') {
                calcLiveHarvestSummaryShow();
            }
        };

        if (totalInput && priceInput) {
            totalInput.addEventListener('input', autoCalcGross);
            priceInput.addEventListener('input', autoCalcGross);
        }

        [kotorInput, ongkosInput, benihInput, obatInput].forEach(inp => {
            if (inp) {
                inp.addEventListener('input', () => {
                    if (typeof calcLiveHarvestSummaryShow === 'function') {
                        calcLiveHarvestSummaryShow();
                    }
                });
            }
        });

        if (dateInput) {
            dateInput.addEventListener('change', () => {
                if (typeof fetchBiayaObatShow === 'function') {
                    fetchBiayaObatShow({{ $crop->id }}, dateInput.value);
                }
            });
        }

        if (recalcBtn) {
            recalcBtn.addEventListener('click', () => {
                if (typeof fetchBiayaObatShow === 'function') {
                    const dt = dateInput ? dateInput.value : '';
                    fetchBiayaObatShow({{ $crop->id }}, dt);
                }
            });
        }

        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('tab') === 'obat') {
            switchDetailTab('obat');
        }
    });

    // Sub-Tab detail switching (Log Kalender HST vs Rangkuman Obat)
    function switchDetailTab(tabKey) {
        const paneKalender = document.getElementById('detail-pane-kalender');
        const paneObat = document.getElementById('detail-pane-obat');
        const btnKalender = document.getElementById('btn-detail-tab-kalender');
        const btnObat = document.getElementById('btn-detail-tab-obat');

        if (tabKey === 'obat') {
            if (paneKalender) paneKalender.classList.add('hidden');
            if (paneObat) paneObat.classList.remove('hidden');
            if (btnKalender) {
                btnKalender.className = btnKalender.className
                    .replace(/bg-white text-primary-dark shadow-sm border border-gray-200/, 'text-text-secondary hover:text-text hover:bg-gray-100/60');
            }
            if (btnObat) {
                btnObat.className = btnObat.className
                    .replace('text-text-secondary hover:text-text hover:bg-gray-100/60', 'bg-white text-primary-dark shadow-sm border border-gray-200');
            }
        } else {
            if (paneObat) paneObat.classList.add('hidden');
            if (paneKalender) paneKalender.classList.remove('hidden');
            if (btnObat) {
                btnObat.className = btnObat.className
                    .replace(/bg-white text-primary-dark shadow-sm border border-gray-200/, 'text-text-secondary hover:text-text hover:bg-gray-100/60');
            }
            if (btnKalender) {
                btnKalender.className = btnKalender.className
                    .replace('text-text-secondary hover:text-text hover:bg-gray-100/60', 'bg-white text-primary-dark shadow-sm border border-gray-200');
            }
        }

        const url = new URL(window.location);
        url.searchParams.set('tab', tabKey);
        window.history.replaceState({}, '', url);
    }

    // Toggle collapse/expand section rangkuman obat
    function toggleMedicineSummarySection() {
        const body = document.getElementById('body-rangkuman-obat');
        const label = document.getElementById('label-toggle-med-summary');
        const icon = document.getElementById('icon-toggle-med-summary');
        if (!body) return;
        const isHidden = body.classList.toggle('hidden');
        if (label) label.textContent = isHidden ? 'Buka' : 'Ciutkan';
        if (icon) icon.style.transform = isHidden ? 'rotate(180deg)' : '';
    }

    // Toggle long list of obat items in table
    function toggleObatItems(btn) {
        const container = btn.previousElementSibling;
        if (!container) return;
        const isHidden = container.classList.contains('hidden');
        const count = btn.getAttribute('data-count') || '';
        if (isHidden) {
            container.classList.remove('hidden');
            btn.textContent = '▲ Sembunyikan sebagian';
        } else {
            container.classList.add('hidden');
            btn.textContent = `+ Lihat ${count} obat lainnya...`;
        }
    }

    // Toggle line-clamp for long descriptions in table
    function toggleLineClamp(btn) {
        const textEl = btn.previousElementSibling;
        if (!textEl) return;
        if (textEl.classList.contains('line-clamp-2')) {
            textEl.classList.remove('line-clamp-2');
            btn.textContent = 'Sembunyikan';
        } else {
            textEl.classList.add('line-clamp-2');
            btn.textContent = 'Selengkapnya...';
        }
    }

    // ── Dukungan Offline Kalender HST (IndexedDB & Drafts) ──
    async function fileToBase64(file) {
        return new Promise((resolve) => {
            const reader = new FileReader();
            reader.onload = (e) => resolve(e.target.result);
            reader.onerror = () => resolve(null);
            reader.readAsDataURL(file);
        });
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function renderDraftActivityInRow(act) {
        const row = document.getElementById('hst-row-' + act.target_hst);
        if (!row) return;

        // Cegah render ganda jika sudah ada
        if (document.getElementById('draft-act-' + act.client_id)) return;

        // Kolom 3: KEGIATAN
        const colKegiatan = row.children[2];
        if (colKegiatan) {
            const draftCard = document.createElement('div');
            draftCard.id = 'draft-act-' + act.client_id;
            draftCard.className = 'mt-2 p-2 rounded-xl bg-amber-50/90 border border-amber-300 text-amber-950 shadow-2xs';
            draftCard.innerHTML = `
                <div class="flex items-center justify-between gap-1 mb-1">
                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-200 text-amber-900 border border-amber-300">
                        <svg class="w-3 h-3 text-amber-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
                        Draft Offline
                    </span>
                    <button type="button"
                            onclick="deleteOfflineActivityDraft('${act.client_id}', '${escapeHtml(act.nama_kegiatan)}')"
                            class="text-amber-700 hover:text-red-600 p-0.5 text-xs font-bold leading-none cursor-pointer"
                            title="Hapus Draft Offline">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="font-bold text-xs sm:text-sm text-gray-900 break-words">${escapeHtml(act.nama_kegiatan)}</div>
            `;
            colKegiatan.appendChild(draftCard);
        }

        // Kolom 4: APLIKASI OBAT
        if (act.aplikasi_obat) {
            const colObat = row.children[3];
            if (colObat) {
                const draftObat = document.createElement('div');
                draftObat.id = 'draft-obat-' + act.client_id;
                draftObat.className = 'mt-2 p-1.5 rounded-lg bg-amber-50 border border-amber-200 text-xs font-mono text-amber-900';
                let extraBadges = '';
                if (act.jumlah_tank || act.total_biaya_obat) {
                    extraBadges = '<div class="mt-1 flex items-center gap-1 flex-wrap">';
                    if (act.jumlah_tank) extraBadges += `<span class="inline-flex items-center gap-1 px-1.5 py-0.2 rounded text-[10px] font-bold bg-blue-100 text-blue-900 border border-blue-200"><svg class="w-2.5 h-2.5 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>${act.jumlah_tank} Tank</span>`;
                    if (act.total_biaya_obat) extraBadges += `<span class="inline-flex items-center gap-1 px-1.5 py-0.2 rounded text-[10px] font-bold bg-emerald-100 text-emerald-900 border border-emerald-200"><svg class="w-2.5 h-2.5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Rp ${Number(act.total_biaya_obat).toLocaleString('id-ID')}</span>`;
                    extraBadges += '</div>';
                }
                draftObat.innerHTML = `<span class="font-bold text-[10px] uppercase text-amber-800 flex items-center gap-1"><svg class="w-2.5 h-2.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>Draft Obat:</span>${escapeHtml(act.aplikasi_obat)}${extraBadges}`;
                colObat.appendChild(draftObat);
            }
        }

        // Kolom 5: SASARAN
        if (act.sasaran) {
            const colSasaran = row.children[4];
            if (colSasaran) {
                const draftSasaran = document.createElement('div');
                draftSasaran.id = 'draft-sasaran-' + act.client_id;
                draftSasaran.className = 'mt-2 text-xs font-medium text-amber-900';
                draftSasaran.innerHTML = `<span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-amber-100 text-amber-900 border border-amber-200 text-[11px]"><svg class="w-2.5 h-2.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>${escapeHtml(act.sasaran)}</span>`;
                colSasaran.appendChild(draftSasaran);
            }
        }

        // Kolom 6: KETERANGAN
        if (act.keterangan) {
            const colKet = row.children[5];
            if (colKet) {
                const draftKet = document.createElement('div');
                draftKet.id = 'draft-ket-' + act.client_id;
                draftKet.className = 'mt-2 text-xs text-amber-900 italic bg-amber-50/70 p-1.5 rounded-lg border border-amber-200';
                draftKet.innerHTML = escapeHtml(act.keterangan);
                colKet.appendChild(draftKet);
            }
        }

        // Kolom 7: FOTO
        if (act.photos_base64 && act.photos_base64.length > 0) {
            const colFoto = row.children[6];
            if (colFoto) {
                const draftFotoContainer = document.createElement('div');
                draftFotoContainer.id = 'draft-foto-' + act.client_id;
                draftFotoContainer.className = 'mt-1.5 flex items-center justify-center';
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-100 hover:bg-amber-200 border border-amber-300 text-amber-900 text-xs font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap';
                btn.title = `Lihat ${act.photos_base64.length} foto draft offline`;
                btn.innerHTML = `
                    <svg class="w-3.5 h-3.5 text-amber-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"/>
                    </svg>
                    <span>Foto Draft (${act.photos_base64.length})</span>
                `;
                const lightboxItems = act.photos_base64.map(b => ({
                    url: b,
                    name: act.nama_kegiatan + ' (Draft Offline - HST ' + act.target_hst + ')'
                }));
                btn.onclick = () => openImageLightbox(lightboxItems, 0, act.nama_kegiatan + ' (Draft Offline)');
                draftFotoContainer.appendChild(btn);
                colFoto.appendChild(draftFotoContainer);
            }
        }
    }

    window.deleteOfflineActivityDraft = function(clientId, name) {
        if (window.AgriSwal) {
            AgriSwal.confirmDelete('Hapus Draft Offline?', name, async () => {
                await window.AgriOfflineStore.deleteCropActivityOffline(null, clientId);
                ['draft-act-', 'draft-obat-', 'draft-sasaran-', 'draft-ket-', 'draft-foto-'].forEach(prefix => {
                    const el = document.getElementById(prefix + clientId);
                    if (el) el.remove();
                });
                AgriSwal.toastSuccess(`Draft "${name}" dihapus.`);
                const p = await window.AgriOfflineStore.getPendingCount();
                if (window.updateConnectionBadges) window.updateConnectionBadges('offline', p);
            });
        }
    };

    document.addEventListener('DOMContentLoaded', async () => {
        // Render draft offline activities for this crop
        if (window.AgriOfflineStore) {
            try {
                const drafts = await window.AgriOfflineStore.getOfflineCropActivities({{ $crop->id }});
                drafts.forEach(act => renderDraftActivityInRow(act));
            } catch (err) {
                console.warn('Gagal memuat draft offline:', err);
            }
        }

        // Intercept form tambah kegiatan: SweetAlert konfirmasi tanaman, validasi stok & offline handling
        const addForm = document.getElementById('form-add-activity');
        if (addForm) {
            addForm.addEventListener('submit', async (e) => {
                // Tahap Validasi Stok Gudang
                if (!addForm.dataset.stockApproved) {
                    const exceededList = getExceededStockList('add');
                    if (exceededList.length > 0) {
                        e.preventDefault();
                        showStockExceededSwal('add', exceededList, () => {
                            addForm.dataset.stockApproved = 'true';
                            addForm.requestSubmit();
                        });
                        return;
                    }
                }
                addForm.dataset.stockApproved = '';

                // 1. Tahap Konfirmasi Pilihan Tanaman (Sebelum Simpan)
                if (!isAddActivityConfirmed) {
                    e.preventDefault();

                    if (!addForm.checkValidity()) {
                        addForm.reportValidity();
                        return;
                    }

                    const namaKegiatan = document.getElementById('add-nama-kegiatan')?.value || 'Kegiatan';

                    // Jika tidak ada tanaman aktif lain di kebun
                    if (!OTHER_ACTIVE_CROPS || OTHER_ACTIVE_CROPS.length === 0) {
                        isAddActivityConfirmed = true;
                        addForm.requestSubmit();
                        return;
                    }

                    // Susun tampilan pilihan tanaman dengan SweetAlert
                    let cropsListHtml = `
                        <div class="mt-1 text-left">
                            <p class="agri-swal-subtitle text-xs text-gray-600 leading-relaxed mb-3 text-center sm:text-left">
                                Apakah kegiatan <strong class="text-gray-900 font-semibold">"${escapeHtml(namaKegiatan)}"</strong> ini juga ingin dicatat untuk tanaman aktif lainnya?
                            </p>

                            <!-- Tanaman Saat Ini (Terkunci) -->
                            <div class="flex items-center justify-between p-2.5 rounded-xl bg-emerald-50/80 border border-emerald-200/80 mb-3">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="text-xl leading-none shrink-0">{{ $crop->emoji }}</span>
                                    <div class="min-w-0 truncate">
                                        <div class="text-xs font-bold text-emerald-950 truncate">{{ $crop->nama_tanaman }}</div>
                                        <div class="text-[10px] text-emerald-700 font-medium">{{ $crop->varietas ? $crop->varietas . ' • ' : '' }}{{ $labelCode }} {{ $currentHst }}</div>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-800 bg-emerald-200/70 px-2 py-0.5 rounded-md shrink-0 ml-2">
                                    Tanaman Ini
                                </span>
                            </div>

                            <!-- Opsi Tanaman Lainnya -->
                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">
                                    Pilih Tanaman Tambahan:
                                </label>
                                <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                    `;

                    OTHER_ACTIVE_CROPS.forEach(c => {
                        cropsListHtml += `
                            <label class="flex items-center justify-between p-2.5 rounded-xl border border-gray-200 hover:border-emerald-300 hover:bg-emerald-50/40 has-[:checked]:border-emerald-400 has-[:checked]:bg-emerald-50/50 cursor-pointer transition-all group select-none">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <input type="checkbox" 
                                           class="swal-crop-checkbox w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-gray-300 cursor-pointer accent-emerald-600" 
                                           value="${c.id}" 
                                           id="swal-crop-${c.id}">
                                    <div class="min-w-0 truncate">
                                        <div class="text-xs font-bold text-gray-900 group-hover:text-emerald-950 truncate">${c.emoji || '🌱'} ${escapeHtml(c.nama_tanaman)}</div>
                                        <div class="text-[10px] text-gray-500 font-medium">${c.varietas ? escapeHtml(c.varietas) + ' • ' : ''}${LABEL_CODE} ${c.current_hst}</div>
                                    </div>
                                </div>
                                <span class="text-[10px] text-gray-400 font-medium group-hover:text-emerald-700 shrink-0 ml-2">Terapkan</span>
                            </label>
                        `;
                    });

                    cropsListHtml += `
                                </div>
                            </div>
                        </div>
                    `;

                    if (window.Swal) {
                        Swal.fire({
                            title: 'Terapkan Kegiatan Ini?',
                            html: cropsListHtml,
                            icon: 'question',
                            iconColor: '#059669',
                            showCancelButton: true,
                            showDenyButton: true,
                            confirmButtonText: 'Terapkan ke Pilihan',
                            denyButtonText: 'Hanya Ini',
                            cancelButtonText: 'Batal',
                            reverseButtons: true,
                            focusConfirm: false,
                            buttonsStyling: false,
                            customClass: {
                                popup: 'agri-swal-popup agri-swal-popup-wide',
                                title: 'agri-swal-title',
                                htmlContainer: 'agri-swal-html',
                                actions: 'agri-swal-actions',
                                confirmButton: 'agri-swal-btn-primary',
                                denyButton: 'agri-swal-btn-secondary',
                                cancelButton: 'agri-swal-btn-cancel',
                                icon: 'agri-swal-icon-question'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Terapkan ke pilihan: kumpulkan ID tanaman lain yang dicentang
                                const checkedBoxes = document.querySelectorAll('.swal-crop-checkbox:checked');
                                const selectedIds = Array.from(checkedBoxes).map(cb => cb.value);
                                
                                addForm.querySelectorAll('input[name="other_crop_ids[]"]').forEach(el => el.remove());
                                selectedIds.forEach(id => {
                                    const inp = document.createElement('input');
                                    inp.type = 'hidden';
                                    inp.name = 'other_crop_ids[]';
                                    inp.value = id;
                                    addForm.appendChild(inp);
                                });

                                isAddActivityConfirmed = true;
                                addForm.requestSubmit();
                            } else if (result.isDenied) {
                                // Hanya Ini: simpan hanya untuk tanaman saat ini
                                addForm.querySelectorAll('input[name="other_crop_ids[]"]').forEach(el => el.remove());
                                isAddActivityConfirmed = true;
                                addForm.requestSubmit();
                            }
                        });
                    } else {
                        isAddActivityConfirmed = true;
                        addForm.requestSubmit();
                    }

                    return;
                }

                // 2. Tahap Eksekusi Simpan (Reset flag untuk aksi berikutnya)
                isAddActivityConfirmed = false;
                e.preventDefault();

                const submitBtn = addForm.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(addForm);
                AgriFormHelper.setLoading(submitBtn, true, 'Menyimpan...');

                const fd = new FormData(addForm);

                if (!navigator.onLine) {
                    try {
                        const photosBase64 = [];
                        if (addSelectedFiles && addSelectedFiles.length > 0) {
                            for (const file of addSelectedFiles) {
                                const b64 = await fileToBase64(file);
                                if (b64) photosBase64.push(b64);
                            }
                        }

                        const hstVal = parseInt(fd.get('target_hst') || '{{ $currentHst }}', 10);
                        const data = {
                            nama_kegiatan: fd.get('nama_kegiatan') || '',
                            target_hst: hstVal,
                            tanggal_kegiatan: fd.get('tanggal_kegiatan') || '',
                            aplikasi_obat: fd.get('aplikasi_obat') || null,
                            metode_aplikasi: fd.get('metode_aplikasi') || 'Semprot',
                            populasi_target: fd.get('populasi_target') ? parseFloat(fd.get('populasi_target')) : null,
                            dosis_per_tanaman: fd.get('dosis_per_tanaman') ? parseFloat(fd.get('dosis_per_tanaman')) : null,
                            jumlah_tank: fd.get('jumlah_tank') ? parseFloat(fd.get('jumlah_tank')) : 1.0,
                            total_biaya_obat: fd.get('total_biaya_obat') ? parseFloat(fd.get('total_biaya_obat')) : null,
                            sasaran: fd.get('sasaran') || null,
                            keterangan: fd.get('keterangan') || null,
                            photos_base64: photosBase64
                        };

                        const record = await window.AgriOfflineStore.addCropActivityOffline({{ $crop->id }}, data);
                        renderDraftActivityInRow(record);

                        const otherCropIds = Array.from(fd.getAll('other_crop_ids[]'));
                        if (otherCropIds.length > 0) {
                            for (const otherId of otherCropIds) {
                                await window.AgriOfflineStore.addCropActivityOffline(parseInt(otherId, 10), data);
                            }
                        }

                        addSelectedFiles = [];
                        syncAddFileInput();
                        renderAddPhotoPreviews();
                        addForm.reset();
                        addForm.querySelectorAll('input[name="other_crop_ids[]"]').forEach(el => el.remove());
                        closeModal('modal-add-activity');

                        AgriSwal.toastSuccess('Kegiatan berhasil disimpan di HP (Mode Offline). Akan otomatis diunggah saat online.');
                        const pendingCount = await window.AgriOfflineStore.getPendingCount();
                        if (window.updateConnectionBadges) window.updateConnectionBadges('offline', pendingCount);
                    } catch (err) {
                        console.error('Offline save error:', err);
                        AgriSwal.toastError('Gagal menyimpan draft offline: ' + err.message);
                    } finally {
                        AgriFormHelper.setLoading(submitBtn, false);
                    }
                    return;
                }

                // Online AJAX submit
                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                    const actionUrl = addForm.getAttribute('action');

                    const response = await fetch(actionUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: fd
                    });

                    const result = await response.json().catch(() => null);

                    if (response.status === 422 && result && result.errors) {
                        AgriFormHelper.showErrors(addForm, result.errors);
                        AgriSwal.toastError('Mohon periksa input yang ditandai merah.');
                    } else if (response.ok && result && result.success !== false) {
                        const act = result.activity || {};
                        if (act.id) {
                            renderDraftActivityInRow({
                                id: act.id,
                                nama_kegiatan: act.nama_kegiatan,
                                target_hst: act.target_hst,
                                status: act.status || 'Belum',
                                aplikasi_obat: act.aplikasi_obat,
                                keterangan: act.keterangan,
                                sync_status: 'synced'
                            });
                        }

                        addSelectedFiles = [];
                        syncAddFileInput();
                        renderAddPhotoPreviews();
                        addForm.reset();
                        addForm.querySelectorAll('input[name="other_crop_ids[]"]').forEach(el => el.remove());
                        closeModal('modal-add-activity');

                        AgriSwal.toastSuccess(result.message || 'Kegiatan berhasil disimpan!');
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal menyimpan kegiatan.');
                    }
                } catch (err) {
                    console.warn('Network error, fallback to offline:', err);
                    try {
                        const photosBase64 = [];
                        if (addSelectedFiles && addSelectedFiles.length > 0) {
                            for (const file of addSelectedFiles) {
                                const b64 = await fileToBase64(file);
                                if (b64) photosBase64.push(b64);
                            }
                        }
                        const hstVal = parseInt(fd.get('target_hst') || '{{ $currentHst }}', 10);
                        const data = {
                            nama_kegiatan: fd.get('nama_kegiatan') || '',
                            target_hst: hstVal,
                            tanggal_kegiatan: fd.get('tanggal_kegiatan') || '',
                            aplikasi_obat: fd.get('aplikasi_obat') || null,
                            metode_aplikasi: fd.get('metode_aplikasi') || 'Semprot',
                            populasi_target: fd.get('populasi_target') ? parseFloat(fd.get('populasi_target')) : null,
                            dosis_per_tanaman: fd.get('dosis_per_tanaman') ? parseFloat(fd.get('dosis_per_tanaman')) : null,
                            jumlah_tank: fd.get('jumlah_tank') ? parseFloat(fd.get('jumlah_tank')) : 1.0,
                            total_biaya_obat: fd.get('total_biaya_obat') ? parseFloat(fd.get('total_biaya_obat')) : null,
                            sasaran: fd.get('sasaran') || null,
                            keterangan: fd.get('keterangan') || null,
                            photos_base64: photosBase64
                        };
                        const record = await window.AgriOfflineStore.addCropActivityOffline({{ $crop->id }}, data);
                        renderDraftActivityInRow(record);
                        addSelectedFiles = [];
                        syncAddFileInput();
                        renderAddPhotoPreviews();
                        addForm.reset();
                        addForm.querySelectorAll('input[name="other_crop_ids[]"]').forEach(el => el.remove());
                        closeModal('modal-add-activity');
                        AgriSwal.toastInfo('Koneksi terganggu. Kegiatan disimpan di perangkat.');
                        const p = await window.AgriOfflineStore.getPendingCount();
                        if (window.updateConnectionBadges) window.updateConnectionBadges('offline', p);
                    } catch (offlineErr) {
                        AgriSwal.toastError('Gagal menyimpan: ' + offlineErr.message);
                    }
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }

        // Intercept form edit kegiatan: Validasi stok & AJAX submit
        const editForm = document.getElementById('form-edit-activity');
        if (editForm) {
            editForm.addEventListener('submit', async (e) => {
                if (!editForm.dataset.stockApproved) {
                    const exceededList = getExceededStockList('edit');
                    if (exceededList.length > 0) {
                        e.preventDefault();
                        showStockExceededSwal('edit', exceededList, () => {
                            editForm.dataset.stockApproved = 'true';
                            editForm.requestSubmit();
                        });
                        return;
                    }
                }
                editForm.dataset.stockApproved = '';

                e.preventDefault();
                const editSubmitBtn = editForm.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(editForm);
                AgriFormHelper.setLoading(editSubmitBtn, true, 'Menyimpan...');

                const editFd = new FormData(editForm);
                const editActionUrl = editForm.getAttribute('action');
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

                try {
                    const response = await fetch(editActionUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: editFd
                    });

                    const result = await response.json().catch(() => null);

                    if (response.status === 422 && result && result.errors) {
                        AgriFormHelper.showErrors(editForm, result.errors);
                        AgriSwal.toastError('Mohon periksa input yang ditandai merah.');
                    } else if (response.ok && result && result.success !== false) {
                        const act = result.activity || {};
                        if (act.id) {
                            const row = document.getElementById(`activity-item-${act.id}`);
                            if (row) {
                                const nameSpan = row.querySelector('.min-w-0.flex-1 span');
                                if (nameSpan) nameSpan.textContent = act.nama_kegiatan;
                            }
                        }

                        closeModal('modal-edit-activity');
                        AgriSwal.toastSuccess(result.message || 'Kegiatan berhasil diperbarui!');
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal memperbarui kegiatan.');
                    }
                } catch (err) {
                    console.warn('Network error on edit activity:', err);
                    AgriSwal.toastError('Gagal memperbarui. Periksa koneksi Anda.');
                } finally {
                    AgriFormHelper.setLoading(editSubmitBtn, false);
                }
            });
        }

        // Intercept form catat panen (online AJAX & offline queue)
        const harvestForm = document.getElementById('form-harvest');
        if (harvestForm) {
            harvestForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const submitBtn = harvestForm.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(harvestForm);
                AgriFormHelper.setLoading(submitBtn, true, 'Menyimpan...');

                if (!navigator.onLine) {
                    try {
                        const fd = new FormData(harvestForm);
                        const totalGrossDigits = (fd.get('total_harga_kotor') || fd.get('total_harga') || '').toString().replace(/[^0-9]/g, '');
                        const data = {
                            tanggal_panen: fd.get('tanggal_panen') || '',
                            total_panen: fd.get('total_panen') || null,
                            harga_panen: fd.get('harga_panen') || null,
                            total_harga_kotor: totalGrossDigits ? parseInt(totalGrossDigits, 10) : null,
                            total_harga: totalGrossDigits ? parseInt(totalGrossDigits, 10) : null,
                            ongkos_panen: fd.get('ongkos_panen') || null,
                            modal_benih: fd.get('modal_benih') || null,
                            biaya_obat: fd.get('biaya_obat') || null,
                            catatan: fd.get('catatan') || null
                        };

                        const tx = await window.AgriOfflineStore.getTransaction(['sync_queue'], 'readwrite');
                        tx.objectStore('sync_queue').add({
                            type: 'crop_activity',
                            action: 'record_harvest',
                            crop_id: {{ $crop->id }},
                            data: data,
                            timestamp: Date.now()
                        });
                        await new Promise(r => { tx.oncomplete = r; });

                        closeModal('modal-harvest');
                        harvestForm.reset();

                        AgriSwal.toastSuccess('Catatan panen disimpan di HP (Mode Offline). Akan otomatis diunggah saat online.');
                        const pendingCount = await window.AgriOfflineStore.getPendingCount();
                        if (window.updateConnectionBadges) window.updateConnectionBadges('offline', pendingCount);
                    } catch (err) {
                        console.error('Harvest offline error:', err);
                        AgriSwal.toastError('Gagal menyimpan panen offline: ' + err.message);
                    } finally {
                        AgriFormHelper.setLoading(submitBtn, false);
                    }
                    return;
                }

                // Online AJAX submit
                try {
                    const fd = new FormData(harvestForm);
                    const actionUrl = harvestForm.getAttribute('action');
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

                    const response = await fetch(actionUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: fd
                    });

                    const result = await response.json().catch(() => null);

                    if (response.status === 422 && result && result.errors) {
                        AgriFormHelper.showErrors(harvestForm, result.errors);
                        AgriSwal.toastError('Mohon periksa data panen.');
                    } else if (response.ok && result && result.success !== false) {
                        closeModal('modal-harvest');
                        harvestForm.reset();
                        AgriSwal.toastSuccess(result.message || 'Panen berhasil dicatat!');
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal mencatat panen.');
                    }
                } catch (err) {
                    console.warn('Network error on harvest:', err);
                    AgriSwal.toastError('Gagal mencatat panen. Periksa koneksi Anda.');
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }

        // Intercept form edit tanaman pada halaman detail
        const formEditCrop = document.getElementById('form-edit-crop');
        if (formEditCrop) {
            formEditCrop.addEventListener('submit', async (e) => {
                e.preventDefault();
                const submitBtn = formEditCrop.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(formEditCrop);
                AgriFormHelper.setLoading(submitBtn, true, 'Menyimpan...');

                const fd = new FormData(formEditCrop);
                const actionUrl = formEditCrop.getAttribute('action');
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

                try {
                    const response = await fetch(actionUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: fd
                    });

                    const result = await response.json().catch(() => null);

                    if (response.status === 422 && result && result.errors) {
                        AgriFormHelper.showErrors(formEditCrop, result.errors);
                        AgriSwal.toastError('Mohon periksa data tanaman.');
                    } else if (response.ok && result && result.success !== false) {
                        closeModal('modal-edit-crop');
                        AgriSwal.toastSuccess(result.message || 'Data tanaman berhasil diperbarui!');
                        const crop = result.crop || {};
                        if (crop.nama_tanaman) {
                            const titleEl = document.querySelector('h1');
                            if (titleEl) titleEl.childNodes[0].nodeValue = crop.nama_tanaman + ' ';
                        }
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal memperbarui tanaman.');
                    }
                } catch (err) {
                    console.warn('Network error on edit crop:', err);
                    AgriSwal.toastError('Gagal memperbarui tanaman. Periksa koneksi Anda.');
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }

        // Intercept form akhiri tanaman pada halaman detail
        const formEndCrop = document.getElementById('form-end-crop');
        if (formEndCrop) {
            formEndCrop.addEventListener('submit', async (e) => {
                e.preventDefault();
                const submitBtn = formEndCrop.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(formEndCrop);
                AgriFormHelper.setLoading(submitBtn, true, 'Mengakhiri...');

                const fd = new FormData(formEndCrop);
                const actionUrl = formEndCrop.getAttribute('action');
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

                try {
                    const response = await fetch(actionUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: fd
                    });

                    const result = await response.json().catch(() => null);

                    if (response.status === 422 && result && result.errors) {
                        AgriFormHelper.showErrors(formEndCrop, result.errors);
                        AgriSwal.toastError('Mohon periksa tanggal akhir.');
                    } else if (response.ok && result && result.success !== false) {
                        closeModal('modal-end-crop');
                        formEndCrop.reset();
                        AgriSwal.toastSuccess(result.message || 'Tanaman berhasil diakhiri.');
                        const statusBadge = document.querySelector('.bg-emerald-100.text-emerald-800');
                        if (statusBadge) {
                            statusBadge.className = 'px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700';
                            statusBadge.textContent = 'Diakhiri';
                        }
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal mengakhiri tanaman.');
                    }
                } catch (err) {
                    console.warn('Network error on end crop:', err);
                    AgriSwal.toastError('Gagal mengakhiri tanaman. Periksa koneksi Anda.');
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }

        // Intercept form pindah tanam pada halaman detail
        const formPindahTanam = document.getElementById('form-pindah-tanam');
        if (formPindahTanam) {
            formPindahTanam.addEventListener('submit', async (e) => {
                e.preventDefault();
                const submitBtn = formPindahTanam.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(formPindahTanam);
                AgriFormHelper.setLoading(submitBtn, true, 'Memproses...');

                const fd = new FormData(formPindahTanam);
                const actionUrl = formPindahTanam.getAttribute('action');
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

                try {
                    const response = await fetch(actionUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: fd
                    });

                    const result = await response.json().catch(() => null);

                    if (response.status === 422 && result && result.errors) {
                        AgriFormHelper.showErrors(formPindahTanam, result.errors);
                        AgriSwal.toastError('Mohon periksa data pindah tanam.');
                    } else if (response.ok && result && result.success !== false) {
                        closeModal('modal-pindah-tanam');
                        formPindahTanam.reset();
                        AgriSwal.toastSuccess(result.message || 'Bibit semai berhasil dipindahkan ke Kalender HST!');
                        const statusBadge = document.querySelector('.bg-emerald-100.text-emerald-800');
                        if (statusBadge) {
                            statusBadge.className = 'px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800';
                            statusBadge.textContent = 'Sudah Pindah Tanam';
                        }
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal memproses pindah tanam.');
                    }
                } catch (err) {
                    console.warn('Network error on pindah tanam:', err);
                    AgriSwal.toastError('Gagal memproses pindah tanam. Periksa koneksi Anda.');
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }

        // Pre-cache otomatis foto Cloudinary tanaman ini di latar belakang saat masih online
        @php
            $existingPhotoUrls = [];
            foreach ($tableRows as $r) {
                if ($r['activities']->isNotEmpty()) {
                    foreach ($r['activities'] as $a) {
                        if (!empty($a->foto_urls)) {
                            foreach ($a->foto_urls as $u) {
                                $existingPhotoUrls[] = $u;
                            }
                        }
                    }
                }
            }
        @endphp
        if (navigator.onLine && 'caches' in window) {
            const serverPhotos = @json($existingPhotoUrls);
            if (Array.isArray(serverPhotos) && serverPhotos.length > 0) {
                serverPhotos.forEach(url => {
                    const preloadImg = new Image();
                    preloadImg.src = url;
                });
            }
        }
    });
</script>
@endsection
