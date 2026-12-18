@extends('layouts.app')

@section('title', 'Data Obat Tanaman')

@section('content')

<div class="w-full max-w-full min-w-0 overflow-x-hidden">
@php
    $categoryListForThemes = isset($categories) && $categories->isNotEmpty()
        ? $categories
        : \App\Models\MedicineCategory::orderBy('urutan')->orderBy('nama')->get();

    $categoryThemesMap = [];
    foreach ($categoryListForThemes as $cItem) {
        $categoryThemesMap[$cItem->nama] = $cItem->theme_config;
    }
@endphp

    {{-- ── TAB NAVIGASI: Data Obat vs Stok Obat ── --}}
    <div class="flex items-center gap-1.5 p-1 bg-gray-100/90 rounded-2xl w-fit mb-5 border border-gray-200/70">
        <a href="/data-obat"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-bold shadow-xs bg-white text-emerald-800 border border-gray-200/60 transition-all">
            <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
            </svg>
            <span>Data Obat</span>
        </a>
        <a href="/stok-obat"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-gray-600 hover:text-gray-900 hover:bg-gray-200/60 transition-all">
            <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
            </svg>
            <span>Stok Obat</span>
            @if(isset($stokMenipisCount) && $stokMenipisCount > 0)
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-200 text-amber-900">{{ $stokMenipisCount }}</span>
            @endif
        </a>
    </div>

    {{-- ── Header Section (Sleek, Clean, Solid Colors, No Gradient) ── --}}
    <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-gray-200">
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2.5 flex-wrap">
                <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900 tracking-tight shrink-0">Data Obat Tanaman</h1>
                <span id="medicines-total-counter" class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 shrink-0">
                    {{ $medicines->total() }} Obat
                </span>
            </div>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">Kelola fungisida, insektisida, pupuk, dan vitamin kebun.</p>
        </div>

        <div class="shrink-0 flex items-center gap-2">
            <button type="button"
                    onclick="openCategoryManagementModal()"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 text-xs sm:text-sm font-bold active:scale-95 transition-all shadow-2xs shrink-0 whitespace-nowrap cursor-pointer">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                </svg>
                <span>Kelola Kategori</span>
            </button>
            <a href="/data-obat/tambah"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-primary text-white text-xs sm:text-sm font-bold hover:bg-primary-dark active:scale-95 transition-all shadow-sm shrink-0 whitespace-nowrap">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Tambah Obat Baru
            </a>
        </div>
    </div>

    {{-- ── Flash message ── --}}
    @if (session('success'))
        <div class="mb-5 flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm font-semibold animate-slide-up shadow-sm w-full min-w-0">
            <div class="w-6 h-6 rounded-full bg-emerald-200 text-emerald-800 flex items-center justify-center shrink-0">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                </svg>
            </div>
            <span class="flex-1 min-w-0 truncate">{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 p-1 shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    {{-- ── Search & Filter Bar (Compact Pills, Clean & Space-Saving) ── --}}
    <div class="bg-surface rounded-2xl border border-gray-200 shadow-sm p-3 mb-4 space-y-2 w-full max-w-full min-w-0 overflow-hidden box-border">
        {{-- Search Bar --}}
        <form method="GET" action="/data-obat" class="flex gap-2 w-full min-w-0" id="search-medicine-form">
            <input type="hidden" name="jenis" value="{{ request('jenis') }}">
            <input type="hidden" name="cara_kerja" value="{{ request('cara_kerja') }}">
            <input type="hidden" name="formulasi" value="{{ request('formulasi') }}">
            <input type="hidden" name="fase" value="{{ request('fase') }}">
            <div class="relative flex-1 min-w-0">
                <svg id="search-static-icon" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <div id="search-spinner-icon" class="absolute left-3.5 top-1/2 -translate-y-1/2 hidden">
                    <svg class="animate-spin w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
                <input type="text"
                       id="search-input"
                       name="search"
                       value="{{ request('search') }}"
                       autocomplete="off"
                       placeholder="Cari nama obat, hama sasaran, bahan..."
                       class="w-full pl-10 pr-9 py-2 rounded-xl border border-gray-300 bg-page text-xs sm:text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:border-primary focus:bg-white transition-all box-border">
                <button type="button"
                   id="clear-search-btn"
                   class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 p-0.5 {{ request('search') ? '' : 'hidden' }}"
                   title="Hapus pencarian">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <button type="submit"
                    class="px-4 py-2 rounded-xl bg-gray-900 text-white text-xs font-bold hover:bg-gray-800 transition-all shrink-0">
                Cari
            </button>
        </form>

        {{-- Baris 1: Kategori Pills --}}
        <div class="w-full max-w-full min-w-0 overflow-hidden">
            <div id="category-pills-container" class="flex items-center gap-1.5 overflow-x-auto pb-0.5 text-xs no-scrollbar w-full max-w-full">
                @php
                    $currentJenis = request('jenis');
                    $categoryItems = $categoryListForThemes;
                @endphp

                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider shrink-0 mr-0.5">Kategori:</span>

                {{-- 'Semua' pill --}}
                @php $isAllActive = empty($currentJenis); @endphp
                <a href="{{ request()->fullUrlWithQuery(['jenis' => null, 'page' => null]) }}"
                   class="px-2.5 py-1 rounded-lg text-xs font-bold transition-all shrink-0 {{ $isAllActive ? 'bg-primary text-white shadow-xs' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Semua
                </a>

                @foreach($categoryItems as $cat)
                    @php $isActive = ($currentJenis === $cat->nama); @endphp
                    <a href="{{ request()->fullUrlWithQuery(['jenis' => $cat->nama, 'page' => null]) }}"
                       class="px-2.5 py-1 rounded-lg text-xs font-bold transition-all shrink-0 {{ $isActive ? 'bg-primary text-white shadow-xs' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        {{ $cat->nama }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Baris 2: Cara Kerja & Fase Digabung Dalam 1 Baris Ramping --}}
        <div class="w-full max-w-full min-w-0 overflow-hidden pt-1.5 border-t border-gray-100">
            <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5 text-xs no-scrollbar w-full max-w-full">
                {{-- Cara Kerja --}}
                @php
                    $currentCk = request('cara_kerja');
                    $ckList = [
                        '' => 'Semua',
                        'Sistemik' => 'Sistemik',
                        'Kontak' => 'Kontak',
                        'Sistemik + Kontak' => 'Sistemik + Kontak',
                    ];
                @endphp

                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider shrink-0 mr-0.5">Cara Kerja:</span>

                @foreach($ckList as $key => $label)
                    @php $isActive = ($currentCk === $key) || ($key === '' && empty($currentCk)); @endphp
                    <a href="{{ request()->fullUrlWithQuery(['cara_kerja' => $key ?: null, 'page' => null]) }}"
                       class="px-2.5 py-1 rounded-lg text-[11px] sm:text-xs font-semibold transition-all shrink-0 {{ $isActive ? 'bg-gray-900 text-white shadow-xs' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        {{ $label }}
                    </a>
                @endforeach

                {{-- Separator Tipis --}}
                <div class="h-3.5 w-px bg-gray-300 shrink-0 mx-1"></div>

                {{-- Fase --}}
                @php
                    $currentFase = request('fase');
                    $faseList = [
                        '' => 'Semua',
                        'Vegetatif' => 'Vegetatif',
                        'Generatif' => 'Generatif',
                    ];
                @endphp

                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider shrink-0 mr-0.5">Fase:</span>

                @foreach($faseList as $key => $label)
                    @php $isActive = ($currentFase === $key) || ($key === '' && empty($currentFase)); @endphp
                    <a href="{{ request()->fullUrlWithQuery(['fase' => $key ?: null, 'page' => null]) }}"
                       class="px-2.5 py-1 rounded-lg text-[11px] sm:text-xs font-semibold transition-all shrink-0 {{ $isActive ? 'bg-primary text-white shadow-xs' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        {{ $label }}
                    </a>
                @endforeach

                @if(request('search') || request('jenis') || request('cara_kerja') || request('formulasi') || request('fase'))
                    <a href="/data-obat" class="ml-auto text-[11px] font-bold text-rose-600 hover:underline shrink-0 pl-2">
                        Reset Filter
                    </a>
                @endif
            </div>
        </div>

        {{-- Baris 3: Formulasi Pestisida --}}
        <div class="w-full max-w-full min-w-0 overflow-hidden pt-1.5 border-t border-gray-100">
            <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5 text-xs no-scrollbar w-full max-w-full">
                @php
                    $currentFormulasi = request('formulasi');
                    $fOptions = \App\Models\Medicine::FORMULASI_OPTIONS;
                @endphp

                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider shrink-0 mr-0.5">Formulasi:</span>

                <a href="{{ request()->fullUrlWithQuery(['formulasi' => null, 'page' => null]) }}"
                   class="px-2.5 py-1 rounded-lg text-[11px] sm:text-xs font-semibold transition-all shrink-0 {{ empty($currentFormulasi) ? 'bg-amber-600 text-white shadow-xs' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Semua
                </a>

                @foreach($fOptions as $fCode => $fCiri)
                    @php $isActive = ($currentFormulasi === $fCode); @endphp
                    <a href="{{ request()->fullUrlWithQuery(['formulasi' => $fCode, 'page' => null]) }}"
                       title="{{ $fCode }} &bull; {{ $fCiri }}"
                       class="px-2.5 py-1 rounded-lg text-[11px] sm:text-xs font-semibold transition-all shrink-0 {{ $isActive ? 'bg-amber-600 text-white shadow-xs font-bold' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        {{ $fCode }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── Data Listing ── --}}
    @if ($medicines->isEmpty())
        @php
            $hasActiveFilter = request()->hasAny(['search', 'jenis', 'cara_kerja', 'formulasi', 'fase']);
        @endphp
        {{-- Empty state --}}
        <div id="medicines-empty-state" class="bg-surface rounded-2xl border border-gray-200 shadow-sm p-8 text-center w-full min-w-0">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center mx-auto mb-3">
                @if($hasActiveFilter)
                    <svg class="w-7 h-7 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                @else
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                @endif
            </div>
            <h3 class="text-base font-bold text-gray-900 mb-1">
                {{ $hasActiveFilter ? 'Tidak Ada Obat Ditemukan' : 'Tambah Obat' }}
            </h3>
            <p class="text-xs sm:text-sm text-gray-500 max-w-sm mx-auto mb-4">
                @if($hasActiveFilter)
                    Tidak ada obat yang cocok dengan filter yang Anda pilih. Silakan klik tombol di bawah untuk menampilkan seluruh data.
                @else
                    Belum ada data obat yang tersimpan. Silakan tambahkan obat baru untuk mulai mencatat stok, dosis, dan jadwal aplikasi.
                @endif
            </p>
            <div class="flex flex-wrap items-center justify-center gap-2">
                @if($hasActiveFilter)
                    <a href="/data-obat" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs sm:text-sm font-bold shadow-sm transition-all active:scale-95">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>
                        </svg>
                        <span>Tampilkan Semua Obat</span>
                    </a>
                @else
                    <a href="/data-obat/tambah" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs sm:text-sm font-bold shadow-sm transition-all active:scale-95">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        <span>Tambah Obat</span>
                    </a>
                @endif
            </div>
        </div>

        <div class="hidden lg:hidden space-y-3 w-full max-w-full min-w-0" id="mobile-cards-list"></div>
        <div id="desktop-medicines-wrapper" class="hidden bg-surface rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-6 w-full">
            <div class="overflow-x-auto w-full">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-[11px] font-bold text-gray-600 uppercase tracking-wider">
                            <th class="px-5 py-3.5 min-w-[220px]">Nama Obat</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Kategori</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Cara Kerja</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Formulasi</th>
                            <th class="px-4 py-3.5 min-w-[130px]">Sasaran</th>
                            <th class="px-5 py-3.5 min-w-[130px]">Tanaman Sasaran</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Dosis</th>
                            <th class="px-5 py-3.5 whitespace-nowrap">Harga & Toko</th>
                            <th class="px-5 py-3.5 text-right pr-6 whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-medicines-tbody" class="divide-y divide-gray-100"></tbody>
                </table>
            </div>
        </div>

    @else

        {{-- Helper function for badge colors (Solid Colors Only, No Gradient) --}}
        @php
            $getCategoryBadge = function($jenis) use ($categoryThemesMap) {
                if (isset($categoryThemesMap[$jenis])) {
                    return [
                        'bg' => $categoryThemesMap[$jenis]['badge_bg'] ?? 'bg-purple-100',
                        'text' => $categoryThemesMap[$jenis]['badge_text'] ?? 'text-purple-800',
                    ];
                }

                $themeConfig = \App\Models\MedicineCategory::getThemeConfig(null);
                return [
                    'bg' => $themeConfig['badge_bg'] ?? 'bg-gray-100',
                    'text' => $themeConfig['badge_text'] ?? 'text-gray-800',
                ];
            };

            $getCaraKerjaBadge = function($ck) {
                return match($ck) {
                    'Sistemik'          => ['bg' => 'bg-sky-100',   'text' => 'text-sky-800'],
                    'Kontak'            => ['bg' => 'bg-orange-100','text' => 'text-orange-800'],
                    'Sistemik + Kontak' => ['bg' => 'bg-indigo-100','text' => 'text-indigo-800'],
                    default             => ['bg' => 'bg-gray-100',  'text' => 'text-gray-600'],
                };
            };
        @endphp

        {{-- ══════════════════════════════════════════════════════════════════ --}}
        {{-- ── MOBILE VIEW: High-End Native Mobile Cards (Solid, Clean) ── --}}
        {{-- ══════════════════════════════════════════════════════════════════ --}}
        <div class="lg:hidden space-y-3 w-full max-w-full min-w-0" id="mobile-cards-list">
            @foreach ($medicines as $medicine)
                @php
                    $catBadge = $getCategoryBadge($medicine->jenis);
                    $ckBadge  = $getCaraKerjaBadge($medicine->cara_kerja);
                @endphp

                <div class="bg-surface rounded-2xl border border-gray-200 shadow-sm p-4 space-y-3 relative w-full max-w-full min-w-0 overflow-hidden box-border"
                     id="medicine-card-{{ $medicine->id }}">

                    {{-- Row 1: Badges Kategori + Cara Kerja & Harga Obat (Kuning Prioritas) --}}
                    <div class="flex items-center justify-between gap-2 w-full min-w-0">
                        <div class="flex items-center gap-1.5 flex-wrap min-w-0 flex-1">
                            {{-- Kategori (Kuning) --}}
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold {{ $catBadge['bg'] }} {{ $catBadge['text'] }} shrink-0">
                                {{ $medicine->jenis }}
                            </span>

                            {{-- Cara Kerja (Kuning) --}}
                            @if ($medicine->cara_kerja)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[11px] font-semibold {{ $ckBadge['bg'] }} {{ $ckBadge['text'] }} shrink-0">
                                    {{ $medicine->cara_kerja }}
                                </span>
                            @endif

                            {{-- Formulasi Pestisida --}}
                            @if ($medicine->formulasi)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[11px] font-semibold bg-amber-50 text-amber-900 border border-amber-200/80 shrink-0" title="{{ $medicine->formulasi_detail }}">
                                    <span class="font-bold">{{ $medicine->formulasi }}</span>
                                    @if ($medicine->formulasi_ciri_fisik)
                                        <span class="text-[10px] text-amber-700 hidden xs:inline">• {{ $medicine->formulasi_ciri_fisik }}</span>
                                    @endif
                                </span>
                            @endif
                        </div>

                        {{-- Harga Obat (Kuning Prioritas) --}}
                        <div class="text-right shrink-0">
                            @if ($medicine->purchases && $medicine->purchases->count() > 1)
                                <div class="space-y-1 text-right">
                                    @foreach ($medicine->purchases as $p)
                                        <div class="flex items-center justify-end gap-1">
                                            <span class="text-xs font-bold text-green-700 tabular-nums">
                                                {{ $p->formatted_harga ?: '—' }}
                                            </span>
                                            @if ($p->toko_obat)
                                                <span class="text-[10px] text-gray-600 bg-gray-100 px-1.5 py-0.5 rounded border border-gray-200/60">
                                                    {{ $p->toko_obat }}
                                                </span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @elseif ($medicine->purchases && $medicine->purchases->count() === 1)
                                @php $p = $medicine->purchases->first(); @endphp
                                <span class="text-sm font-bold text-green-600 tracking-tight tabular-nums whitespace-nowrap block">
                                    {{ $p->formatted_harga ?: ($medicine->formatted_harga ?: '—') }}
                                </span>
                                @if ($p->toko_obat ?? $medicine->toko_obat)
                                    <span class="text-[10px] text-gray-500 block">{{ $p->toko_obat ?? $medicine->toko_obat }}</span>
                                @endif
                            @elseif ($medicine->harga)
                                <span class="text-sm font-bold text-green-600 tracking-tight tabular-nums whitespace-nowrap block">
                                    {{ $medicine->formatted_harga }}
                                </span>
                                @if ($medicine->toko_obat)
                                    <span class="text-[10px] text-gray-500 block">{{ $medicine->toko_obat }}</span>
                                @endif
                            @else
                                <span class="text-gray-400 text-xs font-medium block">
                                    Harga: —
                                </span>
                            @endif


                        </div>
                    </div>

                    {{-- Row 2: Nama Obat (Kuning Prioritas) & Sasaran Obat --}}
                    <div class="w-full min-w-0 space-y-1.5">
                        <div class="flex items-center gap-3">
                            @php $mPhotos = $medicine->foto_urls; @endphp
                            @if(!empty($mPhotos))
                                <button type="button"
                                        onclick="openMedicineDetail({{ $medicine->id }})"
                                        class="shrink-0 cursor-pointer relative group focus:outline-none"
                                        title="Lihat Foto / Nota">
                                    <img src="{{ $mPhotos[0] }}" alt="{{ $medicine->nama }}" class="w-11 h-11 object-cover rounded-xl border border-gray-200 shadow-2xs group-hover:scale-105 transition-transform">
                                    <span class="absolute -bottom-1 -right-1 flex items-center justify-center min-w-[16px] h-4 px-1 rounded-full bg-emerald-600 text-white text-[9px] font-bold shadow-2xs">
                                        {{ count($mPhotos) }}
                                    </span>
                                </button>
                            @else
                                <div class="w-11 h-11 rounded-xl bg-gray-100 border border-gray-200/80 flex items-center justify-center shrink-0 text-gray-400">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                    </svg>
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <h2 class="text-base font-bold text-gray-900 leading-snug tracking-tight break-words">
                                    {{ $medicine->nama }}
                                </h2>
                                @if(!empty($mPhotos))
                                    <button type="button"
                                            onclick="openMedicineDetail({{ $medicine->id }})"
                                            class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/80 hover:bg-emerald-100 mt-1 cursor-pointer whitespace-nowrap">
                                        <svg class="w-3 h-3 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                                        </svg>
                                        <span>Foto/Nota ({{ count($mPhotos) }})</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                        @if ($medicine->sasaran_obat)
                            <div>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 border border-emerald-200/80 text-emerald-900 break-words">
                                    <span class="text-[10px] font-bold text-emerald-700 uppercase">Sasaran:</span>
                                    {{ $medicine->sasaran_obat }}
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Row 3: Grid 2 Kolom Prioritas (Tanaman Sasaran & Dosis Pemakaian) --}}
                    <div class="bg-page rounded-xl p-3 border border-gray-200/70 grid grid-cols-2 gap-2.5 w-full min-w-0 overflow-hidden box-border">
                        {{-- Rekomendasi Tanaman --}}
                        <div class="min-w-0 overflow-hidden">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Tanaman Sasaran</span>
                            <p class="text-xs font-bold text-gray-800 mt-0.5 break-words line-clamp-2" title="{{ $medicine->tanaman_sasaran }}">
                                {{ $medicine->tanaman_sasaran }}
                            </p>
                        </div>

                        {{-- Dosis Pemakaian --}}
                        <div class="min-w-0 overflow-hidden">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Dosis</span>
                            <p class="text-xs font-bold text-gray-800 mt-0.5 break-words font-mono line-clamp-2" title="{{ $medicine->dosis_anjuran ?? '—' }}">
                                {{ $medicine->dosis_anjuran ?? '—' }}
                            </p>
                        </div>
                    </div>

                    {{-- Row 4: Expandable Accordion untuk Detail Sekunder --}}
                    @php
                        $hasExtraInfo = $medicine->unsur_bahan || $medicine->fase || $medicine->toko_obat || $medicine->tanggal_beli || $medicine->keterangan || ($medicine->purchases && $medicine->purchases->count() > 0) || $medicine->foto_nota;
                    @endphp

                    <!-- @if ($hasExtraInfo)
                        <div class="w-full min-w-0">
                            <button type="button"
                                    onclick="toggleDetails({{ $medicine->id }})"
                                    class="w-full flex items-center justify-between py-1 text-xs font-semibold text-gray-500 hover:text-gray-800 transition-colors">
                                <span>Info Lengkap & Riwayat Toko</span>
                                <svg id="chevron-{{ $medicine->id }}" class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                </svg>
                            </button>

                            <div id="details-{{ $medicine->id }}" class="hidden mt-2 p-3 rounded-xl bg-gray-50 border border-gray-200 space-y-2.5 text-xs w-full min-w-0 box-border">
                                @php $mPhotoUrls = $medicine->foto_urls; @endphp
                                @if (!empty($mPhotoUrls))
                                    <div class="mb-2">
                                        <span class="font-bold text-gray-500 block mb-1">Foto / Nota ({{ count($mPhotoUrls) }}):</span>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($mPhotoUrls as $pIndex => $pUrl)
                                                <a href="{{ $pUrl }}" target="_blank" class="inline-block relative rounded-lg overflow-hidden border border-gray-200 hover:opacity-90 hover:scale-105 transition-all shadow-2xs">
                                                    <img src="{{ $pUrl }}" alt="Nota {{ $medicine->nama }} {{ $pIndex + 1 }}" class="h-20 w-20 object-cover rounded-lg">
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if ($medicine->unsur_bahan)
                                    <div>
                                        <span class="font-bold text-gray-500">Bahan:</span>
                                        <span class="text-gray-800 ml-1">{{ $medicine->unsur_bahan }}</span>
                                    </div>
                                @endif

                                @if ($medicine->fase)
                                    <div>
                                        <span class="font-bold text-gray-500">Fase Tanaman:</span>
                                        <span class="text-gray-800 ml-1">{{ $medicine->fase }}</span>
                                    </div>
                                @endif

                                {{-- Daftar Toko Pembelian --}}
                                @if ($medicine->purchases && $medicine->purchases->count() > 0)
                                    <div class="pt-2 border-t border-gray-200">
                                        <span class="font-bold text-gray-500 block mb-1.5">Riwayat Pembelian & Toko:</span>
                                        <div class="space-y-1.5">
                                            @foreach ($medicine->purchases as $p)
                                                <div class="flex items-center justify-between bg-white px-2.5 py-1.5 rounded-lg border border-gray-200/80">
                                                    <div>
                                                        <span class="font-semibold text-gray-800 block">{{ $p->toko_obat ?? 'Toko tidak dicatat' }}</span>
                                                        @if ($p->kemasan_label || ($p->jumlah && $p->jumlah > 1))
                                                            <span class="text-[10px] text-gray-500 block">
                                                                {{ $p->jumlah ? $p->jumlah . ' unit' : '' }}{{ $p->kemasan_label ? ' (' . $p->kemasan_label . ')' : '' }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="text-right">
                                                        <span class="font-bold text-green-700 block">{{ $p->formatted_harga ?: '—' }}</span>
                                                        @if ($p->tanggal_beli)
                                                            <span class="text-[10px] text-gray-400 block">{{ $p->tanggal_beli->translatedFormat('d M Y') }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @elseif ($medicine->toko_obat || $medicine->tanggal_beli)
                                    <div>
                                        <span class="font-bold text-gray-500">Beli di:</span>
                                        <span class="text-gray-800 ml-1">
                                            {{ $medicine->toko_obat ?? 'Toko tidak dicatat' }}
                                            @if($medicine->tanggal_beli)
                                                <span class="text-gray-500">({{ $medicine->tanggal_beli->translatedFormat('d M Y') }})</span>
                                            @endif
                                        </span>
                                    </div>
                                @endif

                                @if ($medicine->keterangan)
                                    <div class="pt-1.5 border-t border-gray-200">
                                        <span class="font-bold text-gray-500 block mb-0.5">Keterangan:</span>
                                        <p class="text-gray-700 break-words">{{ $medicine->keterangan }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif -->

                    {{-- Row 5: Action Buttons (Grid 3 Kolom) --}}
                    <div class="grid grid-cols-3 gap-1.5 pt-2 border-t border-gray-100 w-full min-w-0 box-border">
                        <button type="button"
                                onclick="openMedicineDetail({{ $medicine->id }})"
                                class="w-full py-2 px-1 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold text-center transition-colors flex items-center justify-center gap-1 border border-emerald-200/60 box-border">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Detail</span>
                        </button>

                        <a href="/data-obat/{{ $medicine->id }}/edit"
                           class="w-full py-2 px-1 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold text-center transition-colors flex items-center justify-center gap-1 box-border">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 015.25 6H10"/>
                            </svg>
                            <span>Edit</span>
                        </a>

                        <form method="POST" action="/data-obat/{{ $medicine->id }}" class="w-full m-0 p-0"
                              data-confirm-delete="{{ $medicine->nama }}"
                              data-confirm-title="Hapus Obat?">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full py-2 px-1 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition-colors flex items-center justify-center gap-1 border border-red-200 box-border">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                </svg>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>

                </div>
            @endforeach
        </div>

        {{-- ══════════════════════════════════════════════════════════════════ --}}
        {{-- ── DESKTOP VIEW: Clean Solid Table ── --}}
        {{-- ══════════════════════════════════════════════════════════════════ --}}
        <div class="hidden lg:block bg-surface rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-6 w-full">
            <div class="overflow-x-auto w-full">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-[11px] font-bold text-gray-600 uppercase tracking-wider">
                            <th class="px-5 py-3.5 min-w-[220px]">Nama Obat</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Kategori</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Cara Kerja</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Formulasi</th>
                            <th class="px-4 py-3.5 min-w-[130px]">Sasaran</th>
                            <th class="px-5 py-3.5 min-w-[130px]">Tanaman Sasaran</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Dosis</th>
                            <th class="px-5 py-3.5 whitespace-nowrap">Harga & Toko</th>
                            <th class="px-5 py-3.5 text-right pr-6 whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-medicines-tbody" class="divide-y divide-gray-100">
                        @foreach ($medicines as $medicine)
                            @php
                                $catBadge = $getCategoryBadge($medicine->jenis);
                                $ckBadge  = $getCaraKerjaBadge($medicine->cara_kerja);
                            @endphp
                            <tr id="medicine-row-{{ $medicine->id }}" class="hover:bg-gray-50/60 transition-colors group">
                                <td class="px-5 py-3.5">
                                    @php $mPhotos = $medicine->foto_urls; @endphp
                                    <div class="flex items-center gap-3">
                                        @if(!empty($mPhotos))
                                            <button type="button"
                                                    onclick="openMedicineDetail({{ $medicine->id }})"
                                                    class="relative group shrink-0 cursor-pointer focus:outline-none"
                                                    title="Lihat Foto / Nota Obat ({{ count($mPhotos) }})">
                                                <img src="{{ $mPhotos[0] }}" alt="{{ $medicine->nama }}" class="w-10 h-10 object-cover rounded-xl border border-gray-200 group-hover:scale-105 group-hover:border-emerald-400 group-hover:shadow-xs transition-all shadow-2xs">
                                                <span class="absolute -bottom-1 -right-1 flex items-center justify-center min-w-[16px] h-4 px-1 rounded-full bg-emerald-600 text-white text-[9px] font-bold shadow-2xs">
                                                    {{ count($mPhotos) }}
                                                </span>
                                            </button>
                                        @else
                                            <div class="w-10 h-10 rounded-xl bg-gray-100 border border-gray-200/80 flex items-center justify-center shrink-0 text-gray-400">
                                                <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="min-w-0 flex-1">
                                            <div class="font-bold text-gray-900 leading-snug truncate" title="{{ $medicine->nama }}">{{ $medicine->nama }}</div>
                                            @if(!empty($mPhotos))
                                                <div class="mt-1">
                                                    <button type="button"
                                                            onclick="openMedicineDetail({{ $medicine->id }})"
                                                            class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/80 hover:bg-emerald-100 transition-colors whitespace-nowrap cursor-pointer">
                                                        <svg class="w-3 h-3 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                                                        </svg>
                                                        <span>Foto/Nota ({{ count($mPhotos) }})</span>
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $catBadge['bg'] }} {{ $catBadge['text'] }}">
                                        {{ $medicine->jenis }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    @if ($medicine->cara_kerja)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[11px] font-semibold {{ $ckBadge['bg'] }} {{ $ckBadge['text'] }}">
                                            {{ $medicine->cara_kerja }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    @if ($medicine->formulasi)
                                        <div class="inline-flex flex-col gap-0.5">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-amber-50 text-amber-900 border border-amber-200/80 w-fit">
                                                {{ $medicine->formulasi }}
                                            </span>
                                            @if ($medicine->formulasi_ciri_fisik)
                                                <span class="text-[10px] text-gray-500 leading-tight">
                                                    {{ $medicine->formulasi_ciri_fisik }}
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 max-w-[220px]">
                                    @if ($medicine->sasaran_obat)
                                        <div class="text-xs text-gray-700 font-medium leading-relaxed" title="{{ $medicine->sasaran_obat }}">
                                            {{ Str::limit($medicine->sasaran_obat, 65) }}
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <span class="text-gray-800 font-medium">{{ $medicine->tanaman_sasaran }}</span>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="text-gray-800 font-mono text-xs">{{ $medicine->dosis_anjuran ?? '—' }}</span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if ($medicine->purchases && $medicine->purchases->count() > 1)
                                        <div class="space-y-1.5">
                                             @foreach ($medicine->purchases as $p)
                                                <div class="flex items-center gap-1.5">
                                                    <span class="text-xs font-bold text-green-700 tabular-nums">
                                                        {{ $p->formatted_harga ?: '—' }}
                                                    </span>
                                                    @if ($p->toko_obat)
                                                        <span class="text-[11px] font-medium text-gray-600 bg-gray-100 border border-gray-200/80 px-1.5 py-0.5 rounded">
                                                            {{ $p->toko_obat }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @elseif ($medicine->purchases && $medicine->purchases->count() === 1)
                                        @php $p = $medicine->purchases->first(); @endphp
                                        <div class="whitespace-nowrap space-y-0.5">
                                            <span class="text-sm font-bold text-green-600 tabular-nums block">
                                                {{ $p->formatted_harga ?: ($medicine->formatted_harga ?: '—') }}
                                            </span>
                                            @if ($p->toko_obat ?? $medicine->toko_obat)
                                                <span class="text-[11px] font-medium text-gray-400 block">
                                                    {{ $p->toko_obat ?? $medicine->toko_obat }}
                                                </span>
                                            @endif
                                        </div>
                                    @elseif ($medicine->harga)
                                        <div class="whitespace-nowrap space-y-0.5">
                                            <span class="text-sm font-bold text-green-600 tabular-nums block">
                                                {{ $medicine->formatted_harga }}
                                            </span>
                                            @if ($medicine->toko_obat)
                                                <span class="text-[11px] font-medium text-gray-400 block">
                                                    {{ $medicine->toko_obat }}
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs font-medium">—</span>
                                    @endif


                                </td>
                                <td class="px-5 py-4 pr-6 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1">
                                        {{-- Tombol Detail: Hanya gambar mata saja --}}
                                        <button type="button"
                                                onclick="openMedicineDetail({{ $medicine->id }})"
                                                title="Lihat Detail Lengkap"
                                                aria-label="Lihat Detail {{ $medicine->nama }}"
                                                class="p-2 rounded-lg text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 transition-all focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </button>

                                        {{-- Tombol Titik Tiga (Aksi) --}}
                                        <button type="button"
                                                data-action-menu-btn
                                                onclick="toggleActionMenu(event, {{ $medicine->id }})"
                                                title="Menu Aksi"
                                                aria-label="Pilihan aksi untuk {{ $medicine->nama }}"
                                                class="p-2 rounded-lg text-gray-500 hover:text-gray-800 hover:bg-gray-100 transition-all focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm0 6a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm0 6a1.5 1.5 0 110-3 1.5 1.5 0 010 3z"/>
                                            </svg>
                                        </button>

                                        {{-- Dropdown Menu: Edit dan Hapus --}}
                                        <div id="action-dropdown-{{ $medicine->id }}"
                                             class="medicine-action-dropdown hidden fixed w-36 bg-white rounded-xl shadow-xl border border-gray-100 py-1.5 z-50 text-left transition-all">
                                            <a href="/data-obat/{{ $medicine->id }}/edit"
                                               class="flex items-center gap-2.5 px-3.5 py-2 text-xs font-semibold text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">
                                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 015.25 6H10"/>
                                                </svg>
                                                <span>Edit</span>
                                            </a>
                                            <form method="POST" action="/data-obat/{{ $medicine->id }}" class="block m-0 p-0"
                                                  data-confirm-delete="{{ $medicine->nama }}"
                                                  data-confirm-title="Hapus Obat?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="w-full flex items-center gap-2.5 px-3.5 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors text-left">
                                                    <svg class="w-3.5 h-3.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                                    </svg>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if ($medicines->hasPages())
            <div class="mt-4 mb-8 w-full min-w-0">
                {{ $medicines->links() }}
            </div>
        @endif

    @endif

    {{-- ══════════════════════════════════════════════════════════════════ --}}
    {{-- ── MODAL DETAIL LENGKAP OBAT PERTANIAN ── --}}
    {{-- ══════════════════════════════════════════════════════════════════ --}}
    <div id="medicine-detail-modal"
         class="fixed inset-0 z-[99995] hidden bg-black/60 backdrop-blur-xs items-end sm:items-center justify-center p-0 sm:p-4 transition-opacity duration-200"
         onclick="if(event.target === this) closeMedicineDetail()">
        <div class="bg-surface rounded-t-[28px] sm:rounded-2xl border border-gray-200 shadow-2xl max-w-xl w-full max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up sm:animate-scale-up"
             onclick="event.stopPropagation()">
            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>
            <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/70 shrink-0">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
                    <h3 class="text-base font-bold text-gray-900">Detail Lengkap Obat Pertanian</h3>
                </div>
                <button type="button"
                        onclick="closeMedicineDetail()"
                        class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors min-h-[44px] min-w-[44px] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-5 sm:p-6 space-y-4 overflow-y-auto flex-1 overscroll-contain">
                {{-- Foto / Nota Preview Gallery --}}
                <div id="modal-foto-container" class="hidden space-y-2">
                    <div class="rounded-xl overflow-hidden border border-gray-200 bg-gray-900/5 relative group">
                        <img id="modal-foto-img" src="" alt="Foto / Nota Obat" class="w-full max-h-64 object-contain mx-auto bg-gray-900/5 transition-all">
                        <div id="modal-foto-counter" class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-lg bg-black/65 text-white text-[11px] font-semibold backdrop-blur-xs shadow-xs">
                            Foto 1
                        </div>
                        <a id="modal-foto-link" href="#" target="_blank" class="absolute bottom-2.5 right-2.5 px-3 py-1.5 rounded-xl bg-black/75 hover:bg-black text-white text-xs font-semibold backdrop-blur-xs flex items-center gap-1.5 transition-colors shadow-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                            </svg>
                            <span>Lihat Ukuran Penuh</span>
                        </a>
                    </div>
                    {{-- Strip thumbnail bila foto lebih dari 1 --}}
                    <div id="modal-foto-thumbnails" class="hidden flex items-center gap-2 overflow-x-auto pb-1"></div>
                </div>

                {{-- Header Obat --}}
                <div class="bg-page/70 rounded-xl p-4 border border-gray-200/80 space-y-2">
                    <div class="flex items-start justify-between gap-3">
                        <h2 id="modal-nama" class="text-xl font-bold text-gray-900 leading-tight"></h2>
                    </div>
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <span id="modal-jenis-badge" class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold"></span>
                        <span id="modal-cara-kerja-badge" class="inline-flex items-center px-2 py-0.5 rounded-lg text-[11px] font-semibold"></span>
                        <span id="modal-formulasi-badge" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-amber-50 text-amber-900 border border-amber-200 hidden"></span>
                        <span id="modal-fase-badge" class="inline-flex items-center px-2 py-0.5 rounded-lg text-[11px] font-semibold hidden"></span>
                    </div>
                </div>

                {{-- Sasaran Obat (Highlight Box) --}}
                <div id="modal-sasaran-container" class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200/80 space-y-1 hidden">
                    <span class="text-[10px] font-bold text-emerald-800 uppercase tracking-wider block">Sasaran / Fungsi Utama Obat</span>
                    <p id="modal-sasaran" class="text-xs font-bold text-emerald-950 break-words leading-relaxed"></p>
                </div>

                {{-- Grid Info Teknis --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="p-3 rounded-xl bg-gray-50 border border-gray-200/70 space-y-1">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Tanaman Sasaran</span>
                        <p id="modal-tanaman" class="text-xs font-bold text-gray-800 break-words"></p>
                    </div>
                    <div class="p-3 rounded-xl bg-gray-50 border border-gray-200/70 space-y-1">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Dosis Pemakaian</span>
                        <p id="modal-dosis" class="text-xs font-bold text-gray-800 font-mono break-words"></p>
                    </div>
                    <div id="modal-formulasi-container" class="p-3 rounded-xl bg-amber-50/60 border border-amber-200/70 space-y-1 hidden">
                        <span class="text-[10px] font-bold text-amber-800 uppercase tracking-wider block">Formulasi Pestisida</span>
                        <p id="modal-formulasi" class="text-xs font-bold text-amber-950 break-words"></p>
                    </div>
                    <div id="modal-fase-container" class="p-3 rounded-xl bg-gray-50 border border-gray-200/70 space-y-1 hidden">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Fase Rekomendasi</span>
                        <p id="modal-fase" class="text-xs font-semibold text-gray-800 break-words"></p>
                    </div>
                    <div id="modal-bahan-container" class="p-3 rounded-xl bg-gray-50 border border-gray-200/70 space-y-1">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Unsur Bahan</span>
                        <p id="modal-bahan" class="text-xs font-medium text-gray-800 break-words"></p>
                    </div>
                </div>

                {{-- Riwayat Toko & Harga Pembelian --}}
                <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-gray-600 uppercase tracking-wider block flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.25A2.25 2.25 0 010 18.75V8.25A2.25 2.25 0 012.25 6h19.5A2.25 2.25 0 0124 8.25v10.5A2.25 2.25 0 0121.75 21h-4.5"/>
                            </svg>
                            Riwayat Pembelian & Toko
                        </span>
                        <span id="modal-purchases-count" class="text-[11px] font-semibold text-gray-400"></span>
                    </div>

                    <div id="modal-purchases-list" class="space-y-2">
                        {{-- Diisi secara dinamis via JavaScript --}}
                    </div>
                </div>

                {{-- Keterangan & Catatan Keamanan --}}
                <div id="modal-keterangan-container" class="p-3.5 rounded-xl bg-gray-50 border border-gray-200/70 space-y-1 text-xs hidden">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Keterangan & Catatan Tambahan</span>
                    <p id="modal-keterangan" class="text-xs text-gray-700 leading-relaxed break-words"></p>
                </div>
            </div>
            <div class="px-5 sm:px-6 py-3.5 bg-gray-50/90 border-t border-gray-100 flex items-center justify-between gap-2.5 shrink-0 pb-[max(0.875rem,env(safe-area-inset-bottom))]">
                <button type="button"
                        onclick="closeMedicineDetail()"
                        class="px-4 py-2.5 rounded-xl border border-gray-300 text-xs font-semibold text-gray-700 hover:bg-gray-100 transition-colors min-h-[44px] flex items-center justify-center">
                    Tutup
                </button>
                <div class="flex items-center gap-2">
                    <a id="modal-edit-link"
                       href="#"
                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-primary text-white text-xs font-bold hover:bg-primary-dark transition-all shadow-sm min-h-[44px]">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 015.25 6H10"/>
                        </svg>
                        <span>Edit Data</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════ --}}
    {{-- ── MODAL KELOLA KATEGORI OBAT PERTANIAN ── --}}
    {{-- ══════════════════════════════════════════════════════════════════ --}}
    <div id="category-management-modal"
         class="fixed inset-0 z-[99995] hidden bg-black/60 backdrop-blur-xs items-end sm:items-center justify-center p-0 sm:p-4 transition-opacity duration-200"
         onclick="if(event.target === this) closeCategoryManagementModal()">
        <div class="bg-surface rounded-t-[28px] sm:rounded-2xl border border-gray-200 shadow-2xl max-w-xl w-full max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up sm:animate-scale-up"
             onclick="event.stopPropagation()">
            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>

            {{-- Header Modal --}}
            <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/80 shrink-0">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <h3 class="text-base font-bold text-gray-900">Kelola Kategori Obat</h3>
                </div>
                <button type="button"
                        onclick="closeCategoryManagementModal()"
                        class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors cursor-pointer min-h-[44px] min-w-[44px] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Body Modal --}}
            <div class="p-5 sm:p-6 overflow-y-auto space-y-4 flex-1 overscroll-contain min-h-0 pb-[max(1.5rem,env(safe-area-inset-bottom))]">
                
                {{-- Form Tambah / Edit Kategori --}}
                <div class="p-4 rounded-xl border border-emerald-200/90 bg-emerald-50/50 space-y-3">
                    <h4 id="cat-form-title" class="text-xs font-bold uppercase tracking-wider text-emerald-900 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        <span>Tambah Kategori Obat Baru</span>
                    </h4>

                    <form id="form-manage-category" onsubmit="handleCategoryFormSubmit(event)" class="space-y-3">
                        <input type="hidden" id="manage-cat-id" value="">
                        
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                Nama Kategori <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   id="manage-cat-nama"
                                   required
                                   placeholder="Contoh: Herbisida, Akarisida, Perekat..."
                                   class="w-full px-3.5 py-2 rounded-xl border border-gray-300 bg-white text-xs sm:text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
                        </div>

                        <div class="p-2.5 rounded-xl bg-emerald-50/80 border border-emerald-200/60 flex items-center gap-2 text-xs text-emerald-900">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z"/>
                            </svg>
                            <span>Warna tema & badge ditentukan <strong>secara otomatis</strong> agar setiap kategori berbeda dan unik.</span>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                Keterangan (Opsional)
                            </label>
                            <input type="text"
                                   id="manage-cat-deskripsi"
                                   placeholder="Contoh: Pembasmi gulma dan rumput liar"
                                   class="w-full px-3.5 py-2 rounded-xl border border-gray-300 bg-white text-xs text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <button type="button" 
                                    id="btn-cancel-edit-cat"
                                    onclick="resetCategoryForm()"
                                    class="text-xs text-gray-500 hover:text-gray-700 font-semibold hidden cursor-pointer">
                                Batal Edit
                            </button>
                            <button type="submit" 
                                    id="btn-submit-cat"
                                    class="ml-auto px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-all shadow-xs active:scale-95 cursor-pointer flex items-center gap-1.5">
                                <span>Simpan Kategori</span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Daftar Kategori Saat Ini --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500">
                            Daftar Kategori Saat Ini (<span id="cat-list-count">{{ isset($categories) ? $categories->count() : 0 }}</span>)
                        </h4>
                    </div>

                    <div id="category-items-container" class="space-y-1.5 max-h-60 overflow-y-auto pr-1">
                        {{-- Items loaded dynamically via JavaScript --}}
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
window.toggleDetails = function(id) {
    const details = document.getElementById(`details-${id}`);
    const chevron = document.getElementById(`chevron-${id}`);
    if (!details) return;

    if (details.classList.contains('hidden')) {
        details.classList.remove('hidden');
        if (chevron) chevron.style.transform = 'rotate(180deg)';
    } else {
        details.classList.add('hidden');
        if (chevron) chevron.style.transform = 'rotate(0deg)';
    }
};

// Modal Detail Obat Functions
const medicinesData = @json($medicines->items() ? collect($medicines->items())->keyBy('id') : []);
let currentDetailMedicine = null;
let currentPurchaseMedicine = null;

window.openMedicineDetail = function(id) {
    const data = medicinesData[id];
    if (!data) return;
    currentDetailMedicine = data;

    // Nama Obat
    document.getElementById('modal-nama').textContent = data.nama || '—';

    // Foto / Nota Preview Gallery
    const fotoContainer = document.getElementById('modal-foto-container');
    const fotoImg = document.getElementById('modal-foto-img');
    const fotoLink = document.getElementById('modal-foto-link');
    const fotoCounter = document.getElementById('modal-foto-counter');
    const fotoThumbnails = document.getElementById('modal-foto-thumbnails');

    const rawPhotos = Array.isArray(data.foto_urls) && data.foto_urls.length > 0
        ? data.foto_urls
        : (data.foto_url ? [data.foto_url] : []);

    const photos = rawPhotos.filter(u => typeof u === 'string' && u.trim().length > 0 && u.trim() !== '/storage' && u.trim() !== '/storage/' && !u.endsWith('/storage/'));

    if (photos.length > 0) {
        fotoContainer.classList.remove('hidden');

        fotoImg.onerror = function() {
            fotoContainer.classList.add('hidden');
            if (fotoThumbnails) {
                fotoThumbnails.classList.add('hidden');
            }
        };

        function selectModalPhoto(idx) {
            fotoImg.src = photos[idx];
            fotoLink.href = photos[idx];
            if (fotoCounter) {
                fotoCounter.textContent = photos.length > 1 ? `Foto ${idx + 1} dari ${photos.length}` : 'Foto Nota';
            }
            if (fotoThumbnails) {
                fotoThumbnails.querySelectorAll('.modal-thumb-btn').forEach((btn, bIdx) => {
                    if (bIdx === idx) {
                        btn.className = 'modal-thumb-btn shrink-0 w-14 h-14 rounded-lg overflow-hidden border-2 border-emerald-500 ring-2 ring-emerald-400/30 transition-all';
                    } else {
                        btn.className = 'modal-thumb-btn shrink-0 w-14 h-14 rounded-lg overflow-hidden border border-gray-200 opacity-60 hover:opacity-100 transition-all';
                    }
                });
            }
        }

        window.focusReceiptInGallery = function(url) {
            if (!url) return;
            fotoContainer.classList.remove('hidden');
            const idx = photos.findIndex(u => u === url || u.endsWith(url) || url.endsWith(u));
            if (idx !== -1) {
                selectModalPhoto(idx);
            } else {
                fotoImg.src = url;
                fotoLink.href = url;
                if (fotoCounter) fotoCounter.textContent = 'Foto Nota Pembelian';
            }
            fotoContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        };

        if (photos.length > 1 && fotoThumbnails) {
            fotoThumbnails.innerHTML = '';
            photos.forEach((url, pIdx) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'modal-thumb-btn shrink-0 w-14 h-14 rounded-lg overflow-hidden border border-gray-200 opacity-60 hover:opacity-100 transition-all cursor-pointer';
                btn.onclick = () => selectModalPhoto(pIdx);
                btn.innerHTML = `<img src="${url}" alt="Thumbnail ${pIdx + 1}" class="w-full h-full object-cover" onerror="this.parentElement.style.display='none'">`;
                fotoThumbnails.appendChild(btn);
            });
            fotoThumbnails.classList.remove('hidden');
        } else if (fotoThumbnails) {
            fotoThumbnails.innerHTML = '';
            fotoThumbnails.classList.add('hidden');
        }

        selectModalPhoto(0);
    } else {
        fotoImg.src = '';
        fotoContainer.classList.add('hidden');
        if (fotoThumbnails) {
            fotoThumbnails.innerHTML = '';
            fotoThumbnails.classList.add('hidden');
        }
        window.focusReceiptInGallery = function(url) {
            if (!url) return;
            fotoImg.src = url;
            fotoLink.href = url;
            if (fotoCounter) fotoCounter.textContent = 'Foto Nota Pembelian';
            fotoContainer.classList.remove('hidden');
            fotoContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        };
    }

    // Kategori Badge
    const jenisBadge = document.getElementById('modal-jenis-badge');
    jenisBadge.textContent = data.jenis || '—';
    const catColors = window.categoryColorsMap || {};
    const cat = catColors[data.jenis] || { bg: 'bg-purple-100', text: 'text-purple-800' };
    jenisBadge.className = `inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold ${cat.bg} ${cat.text}`;

    // Cara Kerja Badge
    const ckBadge = document.getElementById('modal-cara-kerja-badge');
    if (data.cara_kerja) {
        const ckColors = {
            'Sistemik': { bg: 'bg-sky-100', text: 'text-sky-800' },
            'Kontak': { bg: 'bg-orange-100', text: 'text-orange-800' },
            'Sistemik + Kontak': { bg: 'bg-indigo-100', text: 'text-indigo-800' }
        };
        const ck = ckColors[data.cara_kerja] || { bg: 'bg-gray-100', text: 'text-gray-800' };
        ckBadge.textContent = data.cara_kerja;
        ckBadge.className = `inline-flex items-center px-2 py-0.5 rounded-lg text-[11px] font-semibold ${ck.bg} ${ck.text}`;
        ckBadge.classList.remove('hidden');
    } else {
        ckBadge.classList.add('hidden');
    }

    // Formulasi Pestisida
    const formulasiBadge = document.getElementById('modal-formulasi-badge');
    const formulasiContainer = document.getElementById('modal-formulasi-container');
    const formulasiText = document.getElementById('modal-formulasi');
    if (data.formulasi) {
        const detailText = data.formulasi_detail || (data.formulasi + (data.formulasi_ciri_fisik ? ' • ' + data.formulasi_ciri_fisik : ''));
        if (formulasiBadge) {
            formulasiBadge.textContent = detailText;
            formulasiBadge.classList.remove('hidden');
        }
        if (formulasiContainer && formulasiText) {
            formulasiText.textContent = detailText;
            formulasiContainer.classList.remove('hidden');
        }
    } else {
        if (formulasiBadge) formulasiBadge.classList.add('hidden');
        if (formulasiContainer) formulasiContainer.classList.add('hidden');
    }

    // Sasaran / Fungsi Utama
    const sasaranContainer = document.getElementById('modal-sasaran-container');
    if (data.sasaran_obat) {
        document.getElementById('modal-sasaran').textContent = data.sasaran_obat;
        sasaranContainer.classList.remove('hidden');
    } else {
        sasaranContainer.classList.add('hidden');
    }

    // Tanaman Sasaran & Dosis
    document.getElementById('modal-tanaman').textContent = data.tanaman_sasaran || '—';
    document.getElementById('modal-dosis').textContent = data.dosis_anjuran || '—';
    const modalStokEl = document.getElementById('modal-stok');
    if (modalStokEl) {
        const stokVal = (data.stok !== undefined && data.stok !== null) ? Number(data.stok) : 0;
        if (data.stok_label) {
            modalStokEl.textContent = data.kemasan_label && !data.stok_label.includes(data.kemasan_label)
                ? `${data.stok_label} (${data.kemasan_label})`
                : data.stok_label;
        } else {
            const kemasanSuffix = data.kemasan_label ? ` (${data.kemasan_label})` : ' Unit';
            modalStokEl.textContent = `${stokVal} unit${kemasanSuffix}`;
        }
    }

    // Fase Tanaman
    const faseBadge = document.getElementById('modal-fase-badge');
    const faseContainer = document.getElementById('modal-fase-container');
    if (data.fase) {
        const faseColors = {
            'Vegetatif': { bg: 'bg-emerald-100', text: 'text-emerald-800' },
            'Generatif': { bg: 'bg-amber-100', text: 'text-amber-800' },
            'Semua Fase': { bg: 'bg-sky-100', text: 'text-sky-800' }
        };
        const fCol = faseColors[data.fase] || { bg: 'bg-gray-100', text: 'text-gray-800' };
        faseBadge.textContent = 'Fase: ' + data.fase;
        faseBadge.className = `inline-flex items-center px-2 py-0.5 rounded-lg text-[11px] font-semibold ${fCol.bg} ${fCol.text}`;
        faseBadge.classList.remove('hidden');

        document.getElementById('modal-fase').textContent = data.fase;
        faseContainer.classList.remove('hidden');
    } else {
        faseBadge.classList.add('hidden');
        faseContainer.classList.add('hidden');
    }

    // Unsur Bahan
    const bahanContainer = document.getElementById('modal-bahan-container');
    document.getElementById('modal-bahan').textContent = data.unsur_bahan || '—';

    // Riwayat Toko & Harga Pembelian (Multi-store support)
    const purchasesList = document.getElementById('modal-purchases-list');
    const purchasesCount = document.getElementById('modal-purchases-count');
    purchasesList.innerHTML = '';

    const purchases = Array.isArray(data.purchases) && data.purchases.length > 0 ? data.purchases : [];

    if (purchases.length > 0) {
        purchasesCount.textContent = `${purchases.length} Riwayat`;
        purchases.forEach((p, idx) => {
            let pDate = '—';
            if (p.tanggal_beli) {
                try {
                    const d = new Date(p.tanggal_beli);
                    if (!isNaN(d.getTime())) {
                        pDate = d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
                    }
                } catch(e) {
                    pDate = p.tanggal_beli;
                }
            }

            const itemDiv = document.createElement('div');
            itemDiv.className = 'bg-white p-3 rounded-xl border border-gray-200/90 shadow-xs flex items-center justify-between gap-3 text-xs';
            itemDiv.innerHTML = `
                <div class="space-y-0.5 min-w-0 flex-1">
                    <div class="font-bold text-gray-900 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                        <span class="truncate">${p.toko_obat || 'Toko tidak dicatat'}</span>
                    </div>
                    <div class="text-[11px] text-gray-500">
                        Tanggal: <span class="font-medium text-gray-700">${pDate}</span>
                        ${p.catatan ? `<span class="block text-gray-500 italic mt-0.5">"${p.catatan}"</span>` : ''}
                    </div>
                    ${p.foto_url ? `
                        <div class="pt-1.5 flex items-center gap-2">
                            <button type="button" 
                                    onclick="focusReceiptInGallery('${p.foto_url}')" 
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-800 text-[10px] font-bold transition-colors cursor-pointer">
                                <svg class="w-3 h-3 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                                </svg>
                                <span>Buka Nota di Foto</span>
                            </button>
                            <a href="${p.foto_url}" target="_blank" class="text-[10px] text-gray-400 hover:text-gray-600 underline">Tab Baru</a>
                        </div>
                    ` : ''}
                </div>
                <div class="text-right shrink-0">
                    <span class="text-sm font-bold text-green-700 tabular-nums block">
                        ${p.formatted_harga || (p.harga ? 'Rp ' + Number(p.harga).toLocaleString('id-ID') : '—')}
                    </span>
                    ${p.foto_url ? `
                        <div class="mt-1 flex justify-end">
                            <img src="${p.foto_url}" 
                                 alt="Nota" 
                                 class="w-10 h-10 object-cover rounded-lg border border-gray-200 shadow-2xs hover:scale-105 hover:border-emerald-400 transition-all cursor-pointer" 
                                 onclick="focusReceiptInGallery('${p.foto_url}')" 
                                 title="Klik untuk lihat foto nota">
                        </div>
                    ` : ''}
                </div>
            `;
            purchasesList.appendChild(itemDiv);
        });
    } else if (data.toko_obat || data.harga || data.tanggal_beli) {
        purchasesCount.textContent = '1 Riwayat';
        let pDate = '—';
        if (data.tanggal_beli) {
            try {
                const d = new Date(data.tanggal_beli);
                if (!isNaN(d.getTime())) {
                    pDate = d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
                }
            } catch(e) {
                pDate = data.tanggal_beli;
            }
        }
        let formattedPrice = data.formatted_harga || (data.harga ? 'Rp ' + Number(data.harga).toLocaleString('id-ID') : '—');
        const fallbackPhoto = data.foto_url || (Array.isArray(data.foto_urls) && data.foto_urls.length > 0 ? data.foto_urls[0] : null);

        const itemDiv = document.createElement('div');
        itemDiv.className = 'bg-white p-3 rounded-xl border border-gray-200/90 shadow-xs flex items-center justify-between gap-3 text-xs';
        itemDiv.innerHTML = `
            <div class="space-y-0.5 min-w-0 flex-1">
                <div class="font-bold text-gray-900 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="truncate">${data.toko_obat || 'Toko tidak dicatat'}</span>
                </div>
                <div class="text-[11px] text-gray-500">
                    Tanggal: <span class="font-medium text-gray-700">${pDate}</span>
                </div>
                ${fallbackPhoto ? `
                    <div class="pt-1.5 flex items-center gap-2">
                        <button type="button" 
                                onclick="focusReceiptInGallery('${fallbackPhoto}')" 
                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-800 text-[10px] font-bold transition-colors cursor-pointer">
                            <svg class="w-3 h-3 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                            </svg>
                            <span>Buka Nota di Foto</span>
                        </button>
                    </div>
                ` : ''}
            </div>
            <div class="text-right shrink-0">
                <span class="text-sm font-bold text-green-700 tabular-nums block">
                    ${formattedPrice}
                </span>
                ${fallbackPhoto ? `
                    <div class="mt-1 flex justify-end">
                        <img src="${fallbackPhoto}" 
                             alt="Nota" 
                             class="w-10 h-10 object-cover rounded-lg border border-gray-200 shadow-2xs hover:scale-105 hover:border-emerald-400 transition-all cursor-pointer" 
                             onclick="focusReceiptInGallery('${fallbackPhoto}')" 
                             title="Klik untuk lihat foto nota">
                    </div>
                ` : ''}
            </div>
        `;
        purchasesList.appendChild(itemDiv);
    } else {
        purchasesCount.textContent = 'Belum ada data';
        purchasesList.innerHTML = '<p class="text-xs text-gray-400 italic py-1">Belum ada riwayat pembelian toko yang dicatat.</p>';
    }

    // Keterangan & Catatan
    const ketContainer = document.getElementById('modal-keterangan-container');
    if (data.keterangan) {
        document.getElementById('modal-keterangan').textContent = data.keterangan;
        ketContainer.classList.remove('hidden');
    } else {
        ketContainer.classList.add('hidden');
    }

    // Link Edit
    document.getElementById('modal-edit-link').href = `/data-obat/${data.id}/edit`;

    // Tampilkan Modal
    const modal = document.getElementById('medicine-detail-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
};

window.closeMedicineDetail = function() {
    const modal = document.getElementById('medicine-detail-modal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    const fotoContainer = document.getElementById('modal-foto-container');
    const fotoImg = document.getElementById('modal-foto-img');
    if (fotoImg) fotoImg.src = '';
    if (fotoContainer) fotoContainer.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
};

window.closeQuickPurchaseModal = function() {};

window.toggleActionMenu = function(event, id) {
    event.stopPropagation();
    const menu = document.getElementById(`action-dropdown-${id}`);
    const btn = event.currentTarget;
    if (!menu) return;

    const isHidden = menu.classList.contains('hidden');
    
    // Tutup semua menu aksi lainnya terlebih dahulu
    document.querySelectorAll('.medicine-action-dropdown').forEach(el => el.classList.add('hidden'));

    if (isHidden) {
        const rect = btn.getBoundingClientRect();
        const menuWidth = 144; // w-36 = 144px
        const menuHeight = 84;
        
        let top = rect.bottom + 4;
        if (top + menuHeight > window.innerHeight) {
            top = Math.max(10, rect.top - menuHeight - 4);
        }
        
        let left = rect.right - menuWidth;
        if (left < 10) left = 10;

        menu.style.top = `${top}px`;
        menu.style.left = `${left}px`;
        menu.classList.remove('hidden');
    }
};

// Tutup menu dropdown saat klik di luar
document.addEventListener('click', (e) => {
    if (!e.target.closest('.medicine-action-dropdown') && !e.target.closest('[data-action-menu-btn]')) {
        document.querySelectorAll('.medicine-action-dropdown').forEach(el => el.classList.add('hidden'));
    }
});

// Tutup menu dropdown saat halaman discroll
window.addEventListener('scroll', () => {
    document.querySelectorAll('.medicine-action-dropdown').forEach(el => el.classList.add('hidden'));
}, { passive: true });

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.medicine-action-dropdown').forEach(el => el.classList.add('hidden'));
        closeMedicineDetail();
        closeQuickPurchaseModal();
    }
});

document.addEventListener('DOMContentLoaded', async () => {
    if (!window.AgriOfflineStore) return;
    @if(isset($medicines) && $medicines->count() > 0)
        try {
            const currentServerData = @json($medicines->items());
            await window.AgriOfflineStore.cacheServerMedicines(currentServerData);
        } catch (e) {
            console.warn('Cache server data error:', e);
        }
    @endif
    try {
        const escapeMedHtml = (s) => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
        const allLocal = await window.AgriOfflineStore.getAllMedicines();

        // Terapkan hapus/ubah offline pada item server yang sudah ada di DOM
        const queueTx = await window.AgriOfflineStore.getTransaction(['sync_queue'], 'readonly');
        const queueItems = await new Promise((resolve) => {
            const req = queueTx.objectStore('sync_queue').getAll();
            req.onsuccess = () => resolve(req.result || []);
            req.onerror = () => resolve([]);
        });
        queueItems.filter(q => q.type === 'medicine').forEach((q) => {
            const targetId = q.data?.id;
            if (!targetId) return;
            if (q.action === 'delete') {
                document.getElementById(`medicine-card-${targetId}`)?.remove();
                document.getElementById(`medicine-row-${targetId}`)?.remove();
            } else if (q.action === 'update' && q.data?.nama) {
                const cardTitle = document.querySelector(`#medicine-card-${targetId} h2`);
                if (cardTitle) cardTitle.textContent = q.data.nama;
                const rowTitle = document.querySelector(`#medicine-row-${targetId} .font-bold.text-gray-900`);
                if (rowTitle) rowTitle.textContent = q.data.nama;
            }
        });

        const unsynced = allLocal.filter(m => m.is_synced === false && !m.id && m.client_id);
        if (unsynced.length > 0) {
            const emptyState = document.getElementById('medicines-empty-state');
            if (emptyState) emptyState.classList.add('hidden');
            const mobileContainer = document.getElementById('mobile-cards-list');
            if (mobileContainer) mobileContainer.classList.remove('hidden');
            const desktopWrapper = document.getElementById('desktop-medicines-wrapper');
            if (desktopWrapper) {
                desktopWrapper.classList.remove('hidden');
                desktopWrapper.classList.add('lg:block');
            }
            const desktopTbody = document.getElementById('desktop-medicines-tbody');
            unsynced.forEach(item => {
                if (document.querySelector(`[data-client-id="${item.client_id}"]`)) return;
                const safeNama = escapeMedHtml(item.nama);
                const safeJenis = escapeMedHtml(item.jenis || '-');
                const safeSasaran = escapeMedHtml(item.sasaran_obat || '-');
                const safeTanaman = escapeMedHtml(item.tanaman_sasaran || '-');
                const safeDosis = escapeMedHtml(item.dosis_anjuran || '-');
                const safeHarga = item.harga ? ('Rp ' + Number(item.harga).toLocaleString('id-ID')) : '-';
                const safeToko = escapeMedHtml(item.toko_obat || '');

                if (mobileContainer) {
                    const card = document.createElement('div');
                    card.className = 'bg-amber-50/50 rounded-2xl border-2 border-amber-300 p-4 space-y-3 w-full min-w-0 box-border';
                    card.setAttribute('data-client-id', item.client_id);
                    card.innerHTML = `
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-xs font-bold bg-amber-200 text-amber-900">
                                ⚡ Draft Offline
                            </span>
                            <span class="text-xs font-bold px-2 py-0.5 rounded bg-gray-100 text-gray-700">${safeJenis}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            ${(item.photos_base64 && item.photos_base64.length > 0) ? `<img src="${item.photos_base64[0]}" class="w-10 h-10 object-cover rounded-lg border border-amber-300 shrink-0" alt="Foto">` : ''}
                            <h2 class="text-base font-bold text-gray-900 truncate">${safeNama}</h2>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="bg-white p-2 rounded-lg border border-amber-200">
                                <span class="text-[10px] text-gray-400 font-bold uppercase">Sasaran</span>
                                <p class="font-semibold text-gray-800">${safeTanaman}</p>
                            </div>
                            <div class="bg-white p-2 rounded-lg border border-amber-200">
                                <span class="text-[10px] text-gray-400 font-bold uppercase">Dosis</span>
                                <p class="font-semibold text-gray-800">${safeDosis}</p>
                            </div>
                        </div>
                        <div class="pt-1 flex justify-end">
                            <button type="button" data-delete-med-draft="${escapeMedHtml(item.client_id)}" data-delete-med-name="${safeNama}"
                                    class="px-3 py-1.5 rounded-xl border border-red-200 text-xs font-bold text-red-600 bg-white hover:bg-red-50">
                                Hapus Draft
                            </button>
                        </div>
                    `;
                    card.querySelector('[data-delete-med-draft]')?.addEventListener('click', () => {
                        window.deleteOfflineItem(item.client_id, item.nama);
                    });
                    mobileContainer.prepend(card);
                }

                if (desktopTbody) {
                    const tr = document.createElement('tr');
                    tr.className = 'bg-amber-50/50 hover:bg-amber-50 transition-colors';
                    tr.setAttribute('data-client-id', item.client_id);
                    tr.innerHTML = `
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                ${(item.photos_base64 && item.photos_base64.length > 0)
                                    ? `<img src="${item.photos_base64[0]}" class="w-10 h-10 object-cover rounded-xl border border-amber-300 shrink-0" alt="Foto">`
                                    : `<div class="w-10 h-10 rounded-xl bg-amber-100 border border-amber-200 flex items-center justify-center shrink-0 text-amber-700 font-bold text-xs">⚡</div>`}
                                <div class="min-w-0 flex-1">
                                    <div class="font-bold text-amber-950 leading-snug truncate">${safeNama}</div>
                                    <span class="inline-flex items-center gap-1 mt-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-200 text-amber-900">Draft Offline</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5"><span class="px-2 py-0.5 rounded-lg text-xs font-bold bg-amber-100 text-amber-900">${safeJenis}</span></td>
                        <td class="px-4 py-3.5 text-xs text-gray-700">${escapeMedHtml(item.cara_kerja || '-')}</td>
                        <td class="px-4 py-3.5 text-xs text-gray-700">${escapeMedHtml(item.formulasi || '-')}</td>
                        <td class="px-4 py-3.5 text-xs text-gray-700">${safeSasaran}</td>
                        <td class="px-5 py-3.5 text-xs text-gray-700">${safeTanaman}</td>
                        <td class="px-4 py-3.5 text-xs text-gray-700">${safeDosis}</td>
                        <td class="px-5 py-3.5 text-xs text-gray-700">${safeHarga}${safeToko ? ' • ' + safeToko : ''}</td>
                        <td class="px-5 py-3.5 text-right pr-6">
                            <button type="button" data-delete-med-draft="${escapeMedHtml(item.client_id)}" data-delete-med-name="${safeNama}"
                                    class="px-2.5 py-1 rounded-lg border border-red-200 text-xs font-bold text-red-600 bg-white hover:bg-red-50">
                                Hapus Draft
                            </button>
                        </td>
                    `;
                    tr.querySelector('[data-delete-med-draft]')?.addEventListener('click', () => {
                        window.deleteOfflineItem(item.client_id, item.nama);
                    });
                    desktopTbody.prepend(tr);
                }
            });
        }
    } catch (e) {
        console.warn('Render offline error:', e);
    }
});

window.deleteOfflineItem = function(clientId, name) {
    if (!window.AgriSwal) return;
    AgriSwal.confirmDelete('Hapus Draft Offline?', name, async () => {
        await window.AgriOfflineStore.deleteMedicineOffline(null, clientId);
        document.querySelectorAll(`[data-client-id="${clientId}"]`).forEach(el => el.remove());
        if (typeof updateMedicinesCounter === 'function') updateMedicinesCounter();
        const p = window.getCombinedPendingCount
            ? await window.getCombinedPendingCount()
            : await window.AgriOfflineStore.getPendingCount();
        if (window.updateConnectionBadges) window.updateConnectionBadges(navigator.onLine ? 'online' : 'offline', p);
        AgriSwal.toastSuccess(`Draft "${name}" dihapus.`);
    });
};

// ── Pencarian: submit hanya saat Enter atau klik tombol × ──
(function() {
    const searchForm = document.getElementById('search-medicine-form');
    const searchInput = document.getElementById('search-input');
    const clearBtn = document.getElementById('clear-search-btn');
    const staticIcon = document.getElementById('search-static-icon');
    const spinnerIcon = document.getElementById('search-spinner-icon');

    if (!searchForm || !searchInput) return;

    // Tampilkan / sembunyikan tombol × saat mengetik
    searchInput.addEventListener('input', function() {
        if (clearBtn) {
            clearBtn.classList.toggle('hidden', this.value.length === 0);
        }
    });

    // Spinner saat form disubmit (Enter)
    searchForm.addEventListener('submit', function() {
        if (staticIcon && spinnerIcon) {
            staticIcon.classList.add('hidden');
            spinnerIcon.classList.remove('hidden');
        }
    });

    // Tombol × diklik: kosongkan dan langsung submit
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            clearBtn.classList.add('hidden');
            searchForm.submit();
        });
    }
})();

// ══════════════════════════════════════════════════════════════════════
// ── Category Management Logic
// ══════════════════════════════════════════════════════════════════════
window.categoryColorsMap = @json(
    $categoryListForThemes->mapWithKeys(fn($c) => [$c->nama => ['bg' => $c->theme_config['badge_bg'] ?? 'bg-purple-100', 'text' => $c->theme_config['badge_text'] ?? 'text-purple-800']])
);

let cachedCategories = @json($categoryListForThemes);

function openCategoryManagementModal() {
    const modal = document.getElementById('category-management-modal');
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
    loadCategoriesList();
}

function closeCategoryManagementModal() {
    const modal = document.getElementById('category-management-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    const openModals = document.querySelectorAll('#medicine-detail-modal.flex, #category-management-modal.flex');
    if (openModals.length === 0) {
        document.body.classList.remove('overflow-hidden');
    }
    resetCategoryForm();
}

async function loadCategoriesList() {
    const container = document.getElementById('category-items-container');
    const countSpan = document.getElementById('cat-list-count');
    if (!container) return;

    try {
        const res = await fetch('/data-obat/kategori', {
            headers: { 'Accept': 'application/json' }
        });
        const json = await res.json();
        if (json.success && json.data) {
            cachedCategories = json.data;
            if (countSpan) countSpan.textContent = cachedCategories.length;
            renderCategoriesList(cachedCategories);
        }
    } catch (err) {
        console.error('Gagal memuat kategori:', err);
    }
}

function renderCategoriesList(items) {
    const container = document.getElementById('category-items-container');
    if (!container) return;

    if (!items || items.length === 0) {
        container.innerHTML = '<p class="text-xs text-gray-400 text-center py-4">Belum ada kategori obat.</p>';
        return;
    }

    container.innerHTML = items.map(cat => {
        const cfg = cat.theme_config || {};
        const bg = cfg.badge_bg || 'bg-gray-100';
        const text = cfg.badge_text || 'text-gray-800';
        const medCount = cat.medicines_count || 0;
        const encodedCat = encodeURIComponent(JSON.stringify(cat));

        return `
            <div class="flex items-center justify-between p-2.5 rounded-xl border border-gray-200/90 bg-white hover:bg-gray-50/80 transition-colors gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-bold ${bg} ${text} shrink-0">
                        ${cat.nama}
                    </span>
                    ${cat.deskripsi ? `<span class="text-[11px] text-gray-500 truncate max-w-[180px] sm:max-w-xs">${cat.deskripsi}</span>` : ''}
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <span class="text-[11px] font-semibold text-gray-400 mr-1">${medCount} obat</span>
                    <button type="button" 
                            onclick="handleEditCategoryClick('${encodedCat}')" 
                            title="Edit Kategori"
                            class="p-1 rounded-lg text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                        </svg>
                    </button>
                    <button type="button" 
                            onclick="handleDeleteCategoryClick(${cat.id}, '${cat.nama.replace(/'/g, "\\'")}', ${medCount})" 
                            title="${medCount > 0 ? 'Kategori tidak dapat dihapus karena masih digunakan obat' : 'Hapus Kategori'}"
                            class="p-1 rounded-lg ${medCount > 0 ? 'text-gray-300 cursor-not-allowed' : 'text-gray-400 hover:text-red-600 hover:bg-red-50 cursor-pointer'} transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                        </svg>
                    </button>
                </div>
            </div>
        `;
    }).join('');
}

function handleEditCategoryClick(encodedCat) {
    try {
        const cat = JSON.parse(decodeURIComponent(encodedCat));
        document.getElementById('manage-cat-id').value = cat.id;
        document.getElementById('manage-cat-nama').value = cat.nama;
        document.getElementById('manage-cat-deskripsi').value = cat.deskripsi || '';
        document.getElementById('cat-form-title').innerHTML = `
            <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
            </svg>
            <span>Edit Kategori: ${cat.nama}</span>
        `;
        document.getElementById('btn-cancel-edit-cat').classList.remove('hidden');
        document.getElementById('btn-submit-cat').querySelector('span').textContent = 'Perbarui Kategori';
        document.getElementById('manage-cat-nama').focus();
    } catch (e) {
        console.error(e);
    }
}

function resetCategoryForm() {
    document.getElementById('manage-cat-id').value = '';
    document.getElementById('manage-cat-nama').value = '';
    document.getElementById('manage-cat-deskripsi').value = '';
    document.getElementById('cat-form-title').innerHTML = `
        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        <span>Tambah Kategori Obat Baru</span>
    `;
    document.getElementById('btn-cancel-edit-cat').classList.add('hidden');
    document.getElementById('btn-submit-cat').querySelector('span').textContent = 'Simpan Kategori';
}

async function handleCategoryFormSubmit(event) {
    event.preventDefault();
    const id = document.getElementById('manage-cat-id').value;
    const nama = document.getElementById('manage-cat-nama').value.trim();
    const deskripsi = document.getElementById('manage-cat-deskripsi').value.trim();

    if (!nama) {
        if (window.AgriSwal) window.AgriSwal.toastError('Nama kategori wajib diisi.');
        return;
    }

    const btnSubmit = document.getElementById('btn-submit-cat');
    const originalText = btnSubmit.querySelector('span').textContent;
    btnSubmit.disabled = true;
    btnSubmit.querySelector('span').textContent = 'Menyimpan...';

    const isEdit = Boolean(id);
    const url = isEdit ? `/data-obat/kategori/${id}` : '/data-obat/kategori';

    const payload = {
        nama,
        deskripsi: deskripsi || null
    };

    if (isEdit) {
        payload._method = 'PUT';
    }

    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-HTTP-Method-Override': isEdit ? 'PUT' : 'POST',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
            },
            body: JSON.stringify(payload)
        });

        let json = {};
        try {
            json = await res.json();
        } catch (parseErr) {
            json = { success: false, message: 'Respon server tidak valid (Status ' + res.status + ')' };
        }

        if (res.ok && json.success) {
            if (window.AgriSwal) {
                window.AgriSwal.toastSuccess(json.message);
            }
            resetCategoryForm();
            await loadCategoriesList();
            renderCategoryPills(cachedCategories);
        } else {
            const errMsg = json.message || (json.errors ? Object.values(json.errors).flat().join(', ') : 'Gagal menyimpan kategori.');
            if (window.AgriSwal) {
                window.AgriSwal.toastError(errMsg);
            }
        }
    } catch (err) {
        console.error(err);
        if (window.AgriSwal) window.AgriSwal.toastError('Terjadi kesalahan jaringan.');
    } finally {
        btnSubmit.disabled = false;
        btnSubmit.querySelector('span').textContent = originalText;
    }
}

function renderCategoryPills(items) {
    const pillsContainer = document.getElementById('category-pills-container');
    if (!pillsContainer) return;
    const urlParams = new URLSearchParams(window.location.search);
    const currentJenis = urlParams.get('jenis');

    const pillsHtml = [
        `<span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider shrink-0 mr-0.5">Kategori:</span>`,
        `<a href="?${(() => { const p = new URLSearchParams(window.location.search); p.delete('jenis'); p.delete('page'); return p.toString(); })()}" class="px-2.5 py-1 rounded-lg text-xs font-bold transition-all shrink-0 ${!currentJenis ? 'bg-primary text-white shadow-xs' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'}">Semua</a>`
    ];

    (items || []).forEach(cat => {
        const isActive = currentJenis === cat.nama;
        const p = new URLSearchParams(window.location.search);
        p.set('jenis', cat.nama);
        p.delete('page');
        pillsHtml.push(`
            <a href="?${p.toString()}" class="px-2.5 py-1 rounded-lg text-xs font-bold transition-all shrink-0 ${isActive ? 'bg-primary text-white shadow-xs' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'}">
                ${cat.nama}
            </a>
        `);
    });

    pillsContainer.innerHTML = pillsHtml.join('');
}

function handleDeleteCategoryClick(id, nama, medCount) {
    if (medCount > 0) {
        if (window.AgriSwal) {
            window.AgriSwal.toastError(`Kategori "${nama}" tidak dapat dihapus karena masih digunakan oleh ${medCount} data obat.`);
        }
        return;
    }

    const doDelete = async () => {
        try {
            const res = await fetch(`/data-obat/kategori/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-HTTP-Method-Override': 'DELETE',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                },
                body: JSON.stringify({ _method: 'DELETE' })
            });

            let json = {};
            try {
                json = await res.json();
            } catch (parseErr) {
                json = { success: false, message: 'Respon server tidak valid (Status ' + res.status + ')' };
            }

            if (res.ok && json.success) {
                if (window.AgriSwal) window.AgriSwal.toastSuccess(json.message);
                await loadCategoriesList();
                renderCategoryPills(cachedCategories);
            } else {
                if (window.AgriSwal) window.AgriSwal.toastError(json.message || 'Gagal menghapus kategori.');
            }
        } catch (e) {
            console.error(e);
            if (window.AgriSwal) window.AgriSwal.toastError('Gagal menghubungi server.');
        }
    };

    if (window.AgriSwal && typeof window.AgriSwal.confirmDelete === 'function') {
        window.AgriSwal.confirmDelete('Hapus Kategori Obat?', nama, doDelete);
    } else {
        doDelete();
    }
}

// Intercept form delete obat untuk zero-reload DOM update
document.addEventListener('submit', function(e) {
    const form = e.target.closest('form[action^="/data-obat/"]');
    if (!form) return;
    const methodInp = form.querySelector('input[name="_method"]');
    if (!methodInp || methodInp.value.toUpperCase() !== 'DELETE') return;

    if (form.dataset.confirmed !== 'true') return;

    e.preventDefault();
    e.stopImmediatePropagation();

    const actionUrl = form.getAttribute('action');
    const parts = actionUrl.split('/');
    const medicineId = parts[parts.length - 1];

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    fetch(actionUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ _method: 'DELETE' })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const card = document.getElementById(`medicine-card-${medicineId}`);
            const row = document.getElementById(`medicine-row-${medicineId}`);
            if (card) {
                card.style.transition = 'all 0.3s ease';
                card.style.opacity = '0';
                card.style.transform = 'scale(0.9)';
                setTimeout(() => {
                    card.remove();
                    updateMedicinesCounter();
                }, 300);
            }
            if (row) {
                row.style.transition = 'all 0.3s ease';
                row.style.opacity = '0';
                setTimeout(() => {
                    row.remove();
                    updateMedicinesCounter();
                }, 300);
            }
            if (window.AgriSwal) {
                window.AgriSwal.toastSuccess(data.message || 'Obat berhasil dihapus.');
            }
        } else {
            if (window.AgriSwal) {
                window.AgriSwal.toastError(data.message || 'Gagal menghapus obat.');
            }
        }
    })
    .catch(err => {
        console.error('Gagal menghapus obat:', err);
        delete form.dataset.confirmed;
        form.submit();
    });
}, true);

function updateMedicinesCounter() {
    const counter = document.getElementById('medicines-total-counter');
    if (!counter) return;
    const cards = document.querySelectorAll('[id^="medicine-card-"]');
    if (cards.length > 0) {
        counter.textContent = cards.length + ' Obat';
    } else {
        const rows = document.querySelectorAll('[id^="medicine-row-"]');
        counter.textContent = rows.length + ' Obat';
    }
}

</script>
@endpush
