@extends('layouts.pengadaan.atasan')

@section('content')
@php
    /* ====== PETA STATUS ====== */
    $statusColorMap = [
        'draft' => 'secondary','revisi' => 'purple','diajukan' => 'warning',
        'disetujui_koordinator' => 'info','perlu_survei' => 'orange','sesuai kebutuhan' => 'info',
        'disetujui_kabid' => 'primary','sesuai standard' => 'primary','dipertimbangkan' => 'primary',
        'keuangan' => 'teal','anggaran tidak tersedia' => 'danger','sebagian anggaran' => 'warning',
        'menunggu_keuangan' => 'teal','menunggu_kpa' => 'teal','disetujui_pembuat_komitmen' => 'primary',
        'disetujui_kuasa_pengguna' => 'primary','menunggu_direktur' => 'purple',
        'disetujui' => 'success','disetujui sebagian' => 'success','ditunda' => 'warning',
        'tersedia layak dan diutamakan' => 'success','tidak direkomendasikan' => 'danger',
        'ditolak' => 'danger','selesai' => 'success',
    ];
    $statusLabelMap = [
        'draft' => 'Draft','revisi' => 'Revisi','diajukan' => 'Diajukan',
        'disetujui_koordinator' => 'Disetujui Koordinator','perlu_survei' => 'Perlu Survei','sesuai kebutuhan' => 'Sesuai Kebutuhan',
        'disetujui_kabid' => 'Disetujui Kabid','sesuai standard' => 'Sesuai Standard','dipertimbangkan' => 'Dipertimbangkan',
        'keuangan' => 'Keuangan','anggaran tidak tersedia' => 'Anggaran Tidak Tersedia','sebagian anggaran' => 'Sebagian Anggaran',
        'menunggu_keuangan' => 'Menunggu Keuangan','menunggu_kpa' => 'Menunggu KPA','disetujui_pembuat_komitmen' => 'Disetujui Pembuat Komitmen',
        'disetujui_kuasa_pengguna' => 'Disetujui Kuasa Pengguna','menunggu_direktur' => 'Menunggu Direktur',
        'disetujui' => 'Disetujui','disetujui sebagian' => 'Disetujui Sebagian','ditunda' => 'Ditunda',
        'tersedia layak dan diutamakan' => 'Tersedia Layak & Diutamakan','tidak direkomendasikan' => 'Tidak Direkomendasikan',
        'ditolak' => 'Ditolak','selesai' => 'Selesai',
    ];

    $statCards = [
        ['label' => 'Total',           'key' => 'total',                 'icon' => 'bi-grid-3x3-gap-fill', 'tone' => 'primary'],
        ['label' => 'Menunggu kabid',  'key' => 'disetujui_koordinator', 'icon' => 'bi-pencil-square',     'tone' => 'warning'],
        ['label' => 'Proses',          'key' => 'proses',                'icon' => 'bi-clock-history',     'tone' => 'info'],
        ['label' => 'Disetujui',       'key' => 'disetujui',             'icon' => 'bi-check-circle-fill', 'tone' => 'success'],
        ['label' => 'Ditolak',         'key' => 'ditolak',               'icon' => 'bi-x-circle-fill',     'tone' => 'danger'],
        ['label' => 'Selesai',         'key' => 'selesai',               'icon' => 'bi-flag-fill',         'tone' => 'purple'],
    ];

    $activeType = $typeFilter ?? 'pengadaan';

    $tabs = [
        ['type' => 'pengadaan',    'label' => 'Pengadaan',    'icon' => 'bi-cart-plus', 'count' => $stats['pengadaan_count'] ?? 0,    'rows' => $allPengajuan, 'emptyIcon' => 'bi-cart-plus', 'empty' => 'Belum ada pengadaan',    'hint' => 'Pengajuan pengadaan barang akan muncul di sini.'],
        ['type' => 'pemeliharaan', 'label' => 'Pemeliharaan', 'icon' => 'bi-tools',     'count' => $stats['pemeliharaan_count'] ?? 0, 'rows' => $allPengajuan, 'emptyIcon' => 'bi-tools',     'empty' => 'Belum ada pemeliharaan', 'hint' => 'Pengajuan perbaikan barang akan muncul di sini.'],
    ];

    $adaFilter = request('search') || request('status') || request('bidang') || request('tahun') || request('bulan');
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div class="pengadaan-page">

<div class="container-fluid px-0">

    <!-- Header Section -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="page-icon"><i class="bi bi-box-seam"></i></div>
            <div>
                <h4 class="mb-0 fw-bold page-title">Verifikasi Pengadaan Barang</h4>
                <p class="text-muted mb-0 small">Kelola verifikasi pengadaan dan pemeliharaan barang</p>
            </div>
        </div>
        <span class="bidang-chip">
            <i class="bi bi-building"></i>{{ $authUser->karyawan->bidang->nama_bidang ?? 'Semua Bidang' }}
        </span>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-3 mb-4">
        @foreach($statCards as $card)
        <div class="col-xl-2 col-lg-4 col-md-4 col-6 stat-anim" style="--i: {{ $loop->index }}">
            <div class="stat-card">
                <div class="stat-icon t-{{ $card['tone'] }}">
                    <i class="bi {{ $card['icon'] }}"></i>
                </div>
                <div class="min-w-0">
                    <div class="stat-label">{{ $card['label'] }}</div>
                    <div class="stat-value" data-count="{{ $stats[$card['key']] ?? 0 }}">{{ $stats[$card['key']] ?? 0 }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

<div class="pg">

    <!-- ===== Filter ===== -->
    <form action="{{ route('atasan.pengadaan') }}" method="GET" class="pg-panel pg-filter">
        <input type="hidden" name="type" value="{{ $activeType }}">

        <div class="pg-field pg-field-search">
            <label for="fSearch">Cari</label>
            <div class="pg-input">
                <i class="bi bi-search"></i>
                <input id="fSearch" type="text" name="search" placeholder="Cari no pengajuan / pemohon" value="{{ request('search') }}">
            </div>
        </div>

        <div class="pg-field">
            <label for="fTahun">Tahun</label>
            <select id="fTahun" name="tahun" class="pg-select">
                <option value="">Semua tahun</option>
                @foreach($listTahun as $th)
                    <option value="{{ $th }}" {{ request('tahun') == $th ? 'selected' : '' }}>{{ $th }}</option>
                @endforeach
            </select>
        </div>

        <div class="pg-field">
            <label for="fBidang">Bidang</label>
            <select id="fBidang" name="bidang" class="pg-select">
                <option value="">Semua bidang</option>
                @foreach($bidangs as $b)
                    <option value="{{ $b->id }}" {{ request('bidang') == $b->id ? 'selected' : '' }}>{{ $b->nama_bidang }}</option>
                @endforeach
            </select>
        </div>

        <div class="pg-field">
            <label for="fBulan">Bulan</label>
            <select id="fBulan" name="bulan" class="pg-select">
                <option value="">Semua bulan</option>
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('M') }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="pg-filter-actions">
            <button type="submit" class="pg-btn pg-btn-primary"><i class="bi bi-funnel"></i>Terapkan</button>
            @if($adaFilter)
                <a href="{{ route('atasan.pengadaan', ['type' => $activeType]) }}" class="pg-btn pg-btn-ghost" title="Reset filter" aria-label="Reset filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </div>
    </form>

    <!-- ===== Tabs + Tabel ===== -->
    <section class="pg-panel pg-tabs-wrap">
        <div class="pg-seg" role="tablist" id="pgSeg">
            <span class="pg-seg-thumb" id="pgSegThumb" aria-hidden="true"></span>
            @foreach($tabs as $t)
                <a class="pg-seg-btn {{ $activeType === $t['type'] ? 'active' : '' }}"
                   href="{{ request()->fullUrlWithQuery(['type' => $t['type'], 'page' => null]) }}"
                   role="tab">
                    <i class="bi {{ $t['icon'] }}"></i>{{ $t['label'] }}
                    <span class="pg-count">{{ $t['count'] }}</span>
                </a>
            @endforeach
        </div>

        <div class="table-responsive">
            <table class="pg-table">
                <thead>
                    <tr>
                        <th width="4%">#</th>
                        <th width="14%">No pengajuan</th>
                        <th width="10%">Tanggal</th>
                        <th width="16%">Pemohon</th>
                        <th width="20%">Nama barang</th>
                        <th width="14%">Status</th>
                        <th width="12%" class="text-end">Total</th>
                        <th width="10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allPengajuan as $pengajuan)
                        @php
                            $tone  = $statusColorMap[$pengajuan->status] ?? 'secondary';
                            $label = $statusLabelMap[$pengajuan->status] ?? $pengajuan->status;
                        @endphp
                        <tr class="pg-row" data-modal="{{ $pengajuan->id }}">
                            <td class="pg-muted">{{ $allPengajuan->firstItem() + $loop->index }}</td>
                            <td>
                                <span class="pg-no">{{ $pengajuan->no_pengajuan }}</span>
                                <span class="pg-sub-line">{{ $pengajuan->bidang->nama_bidang ?? '-' }}</span>
                            </td>
                            <td class="text-nowrap">{{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->translatedFormat('d M Y') }}</td>
                            <td>
                                <div class="pg-person">
                                    <span class="pg-avatar">{{ strtoupper(mb_substr($pengajuan->karyawan->nama ?? '?', 0, 1)) }}</span>
                                    <div>
                                        <span class="pg-person-name">{{ $pengajuan->karyawan->nama ?? '-' }}</span>
                                        @if(!empty($pengajuan->karyawan?->ruangan))
                                            <span class="pg-sub-line">{{ $pengajuan->karyawan->ruangan }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                @foreach($pengajuan->items->take(2) as $item)
                                    <div class="pg-item">
                                        <span>{{ $item->nama_barang }}</span>
                                        <span class="pg-qty">×{{ $item->jumlah }}</span>
                                    </div>
                                @endforeach
                                @if($pengajuan->items->count() > 2)
                                    <span class="pg-sub-line">+ {{ $pengajuan->items->count() - 2 }} item lainnya</span>
                                @endif
                            </td>
                            <td>
                                <span class="pg-pill tone-{{ $tone }}"><i class="pg-dot"></i>{{ $label }}</span>
                            </td>
                            <td class="text-end pg-money">Rp {{ number_format($pengajuan->total_pengajuan, 0, ',', '.') }}</td>
                            <td>
                                <div class="pg-actions">
                                    <button type="button" class="pg-icon-btn" onclick="openModal({{ $pengajuan->id }})" title="Lihat detail" aria-label="Lihat detail">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @if($pengajuan->status == 'draft')
                                        <button type="button" class="pg-icon-btn pg-icon-danger" onclick="confirmDelete({{ $pengajuan->id }})" title="Hapus draft" aria-label="Hapus draft">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="pg-empty">
                                    <span class="pg-empty-icon"><i class="bi bi-inbox"></i></span>
                                    <h6>Belum ada data</h6>
                                    <p>
                                        @if($adaFilter)
                                            Tidak ada hasil untuk filter ini. Ubah atau reset filter untuk melihat data lain.
                                        @elseif($activeType === 'pemeliharaan')
                                            Pengajuan pemeliharaan untuk bidang Anda akan muncul di sini.
                                        @else
                                            Pengajuan pengadaan barang untuk bidang Anda akan muncul di sini.
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pg-foot">
            <span class="pg-muted">Menampilkan {{ $allPengajuan->firstItem() ?? 0 }}–{{ $allPengajuan->lastItem() ?? 0 }} dari {{ $allPengajuan->total() }} data</span>
            {{ $allPengajuan->appends(request()->all())->links() }}
        </div>
    </section>
</div>

</div>{{-- /.container-fluid --}}

<!-- ============================================
MODAL DETAIL
============================================ -->
@foreach($allPengajuan as $pengajuan)
@php
    $tone  = $statusColorMap[$pengajuan->status] ?? 'secondary';
    $label = $statusLabelMap[$pengajuan->status] ?? $pengajuan->status;

    $steps = [
        ['disetujui_koordinator', 'perlu_survei', 'sesuai kebutuhan'],
        ['disetujui_kabid', 'sesuai standard'],
        ['menunggu_keuangan'],
        ['keuangan', 'anggaran tidak tersedia', 'sebagian anggaran'],
        ['menunggu_kpa', 'dipertimbangkan'],
        ['menunggu_direktur','disetujui'],
        ['selesai'],
    ];

    $currentStepIndex = null;
    foreach ($steps as $idx => $group) {
        if (in_array($pengajuan->status, $group)) {
            $currentStepIndex = $idx;
            break;
        }
    }

    $isTrackable = !in_array($pengajuan->status, ['draft', 'revisi', 'ditolak', 'ditunda']);

    $trackerSteps = [
        ['label' => 'Koordinator', 'kolom' => 'diterima_at'],
        ['label' => 'Kabid',       'kolom' => 'disetujui_kabid_at'],
        ['label' => 'Keuangan',    'kolom' => 'disetujui_keuangan_at'],
        ['label' => 'KPA',         'kolom' => 'kpa'],
        ['label' => 'Direktur',    'kolom' => 'disetujui_direktur_at'],
        ['label' => 'Selesai',     'kolom' => 'selesai_at'],
    ];
    $lastTrack = count($trackerSteps) - 1;
    $trackPct  = $currentStepIndex !== null ? round((min($currentStepIndex, $lastTrack) / $lastTrack) * 100) : 0;

    /* ====== USER & HAK RESPON ====== */
    $user    = auth()->user();
    $subrole = strtolower(trim((string) ($user->subrole ?? '')));
    $role    = strtolower(trim((string) ($user->role ?? '')));

    $rawBidang = is_object($pengajuan->bidang ?? null)
        ? ($pengajuan->bidang->nama_bidang ?? ($pengajuan->bidang->nama ?? ''))
        : ($pengajuan->bidang ?? '');
    $bidang = strtolower(trim((string) $rawBidang));

    $bidangButuhDuaKabid = in_array($bidang, ['alat kesehatan', 'alkes'], true)
        || str_contains($bidang, 'alat kesehatan')
        || str_contains($bidang, 'alkes');

    if ($bidangButuhDuaKabid) {
        if ($subrole === 'kabid_pelayanan') {
            $bisaRespon = $pengajuan->status === 'disetujui_koordinator';
        } elseif ($subrole === 'kabid_penunjang') {
            $kabidPelayananSetuju   = trim(strtolower((string) $pengajuan->log_acc_kabidPelayanan)) === 'disetujui oleh kabid pelayanan';
            $belumDiresponPenunjang = empty($pengajuan->log_acc_kabidPenunjang);
            $bisaRespon = $kabidPelayananSetuju && $belumDiresponPenunjang;
        } else {
            $bisaRespon = false;
        }
    } else {
        $isAtasan = empty($subrole)
            || in_array($subrole, ['atasan', 'multirole1'], true)
            || in_array($role, ['atasan', 'multirole1'], true);

        $bisaRespon = $isAtasan
            && $pengajuan->status === 'disetujui_koordinator'
            && empty($pengajuan->log_acc_kabidPelayanan)
            && empty($pengajuan->log_acc_kabidPenunjang);
    }

    $routeRespon = url('atasan/pengadaan/' . $pengajuan->id);
@endphp
<div class="modal fade pg-modal" id="modalDetail{{ $pengajuan->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-keyboard="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <div class="pg-mhead">
                <button type="button" class="pg-mclose" data-bs-dismiss="modal" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
                <span class="pg-mbadge"><i class="bi bi-box-seam"></i></span>
                <div>
                    <span class="pg-mkicker">Detail pengajuan</span>
                    <h5 class="pg-mno">{{ $pengajuan->no_pengajuan }}</h5>
                    <span class="pg-pill pg-pill-on-dark tone-{{ $tone }}"><i class="pg-dot"></i>{{ $label }}</span>
                </div>
            </div>

            <div class="modal-body pg-mbody">
                <div class="pg-tiles">
                    <div class="pg-tile">
                        <span class="pg-tile-l"><i class="bi bi-calendar3"></i>Tanggal</span>
                        <span class="pg-tile-v">{{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->translatedFormat('d F Y') }}</span>
                    </div>
                    <div class="pg-tile">
                        <span class="pg-tile-l"><i class="bi bi-building"></i>Bidang</span>
                        <span class="pg-tile-v">{{ $pengajuan->bidang->nama_bidang ?? '-' }}</span>
                    </div>
                    <div class="pg-tile pg-tile-hl">
                        <span class="pg-tile-l"><i class="bi bi-cash-coin"></i>Total pengajuan</span>
                        <span class="pg-tile-v">Rp {{ number_format($pengajuan->total_pengajuan, 0, ',', '.') }}</span>
                    </div>
                    <div class="pg-tile pg-span-2">
                        <span class="pg-tile-l"><i class="bi bi-person"></i>Pemohon</span>
                        <span class="pg-tile-v">{{ $pengajuan->karyawan->nama ?? '-' }}</span>
                    </div>
                    <div class="pg-tile pg-span-2">
                        <span class="pg-tile-l"><i class="bi bi-briefcase"></i>Jabatan</span>
                        <span class="pg-tile-v">{{ $pengajuan->karyawan->jabatan ?? '-' }}</span>
                    </div>
                    <div class="pg-tile pg-span-2">
                        <span class="pg-tile-l"><i class="bi bi-clipboard-check"></i>Alasan justifikasi</span>
                        <span class="pg-tile-v pg-tile-text">{{ $pengajuan->alasan_justifikasi ?? '-' }}</span>
                    </div>
                    <div class="pg-tile pg-span-2">
                        <span class="pg-tile-l"><i class="bi bi-star"></i>Manfaat</span>
                        <span class="pg-tile-v pg-tile-text">{{ $pengajuan->manfaat ?? '-' }}</span>
                    </div>
                </div>

                {{-- Progress --}}
                @if($isTrackable && $currentStepIndex !== null)
                    <h6 class="pg-sec"><i class="bi bi-signpost-split"></i>Progres persetujuan</h6>
                    <div class="pg-track" style="--p: {{ $trackPct }}%">
                        <div class="pg-track-line"><span class="pg-track-fill"></span></div>
                        @foreach($trackerSteps as $i => $step)
                            @php
                                $isActive = $i <= $currentStepIndex;
                                $tanggal  = $isActive && !empty($step['kolom']) ? ($pengajuan->{$step['kolom']} ?? null) : null;
                            @endphp
                            <div class="pg-step {{ $isActive ? 'active' : '' }} {{ $i === $currentStepIndex ? 'current' : '' }}" style="--i: {{ $i }}">
                                <div class="pg-step-dot"><i class="bi bi-check-lg"></i></div>
                                <span class="pg-step-label">{{ $step['label'] }}</span>
                                @if($tanggal)
                                    <span class="pg-step-date">{{ \Carbon\Carbon::parse($tanggal)->format('d/m/y') }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @elseif($pengajuan->status == 'ditolak')
                    <div class="pg-note tone-danger"><i class="bi bi-exclamation-triangle-fill"></i>Pengajuan ini ditolak.</div>
                @elseif($pengajuan->status == 'ditunda')
                    <div class="pg-note tone-warning"><i class="bi bi-pause-circle-fill"></i>Pengajuan ini ditunda.</div>
                @endif

                {{-- Daftar barang --}}
                <h6 class="pg-sec"><i class="bi bi-basket"></i>Daftar barang</h6>
                <div class="table-responsive pg-mtable">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama barang</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Harga satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengajuan->items as $item)
                                <tr>
                                    <td>
                                        <span class="pg-person-name">{{ $item->nama_barang }}</span>
                                        @if(!empty($item->spesifikasi))
                                            <span class="pg-sub-line">{{ $item->spesifikasi }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $item->jumlah }} {{ $item->satuan ?? '' }}</td>
                                    <td class="text-end">Rp {{ number_format($item->harga_satuan ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-end pg-money">Rp {{ number_format(($item->harga_satuan ?? 0) * $item->jumlah, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total</td>
                                <td class="text-end pg-total">Rp {{ number_format($pengajuan->total_pengajuan, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if(!empty($pengajuan->dampak))
                    <h6 class="pg-sec"><i class="bi bi-exclamation-triangle"></i>Dampak jika tidak dilaksanakan</h6>
                    <div class="pg-box">{{ $pengajuan->dampak }}</div>
                @endif

                @if(!empty($pengajuan->kondisi_barang_lama) || !empty($pengajuan->ket_barang_lama))
                    <h6 class="pg-sec"><i class="bi bi-info-circle"></i>Kondisi barang lama</h6>
                    <div class="pg-box">
                        @if(!empty($pengajuan->kondisi_barang_lama))
                            <span class="fw-semibold">Kondisi:</span> {{ $pengajuan->kondisi_barang_lama }}
                        @endif
                        @if(!empty($pengajuan->ket_barang_lama))
                            <br><span class="fw-semibold">Keterangan:</span> {{ $pengajuan->ket_barang_lama }}
                        @endif
                    </div>
                @endif
            </div>

            {{-- ===== FOOTER MODAL (Modern & Bersih) ===== --}}
            <div class="pg-mfoot">
                <div class="pg-mfoot-hint">
                    @if($bisaRespon)
                        <i class="bi bi-info-circle-fill"></i>
                        <span>Pengajuan ini menunggu respon Anda.</span>
                    @else
                        <i class="bi bi-eye-fill"></i>
                        <span>Mode lihat saja — tidak ada aksi diperlukan.</span>
                    @endif
                </div>
                <div class="pg-mfoot-actions">
                    <button type="button" class="pg-btn-tutup" data-bs-dismiss="modal">
                        Tutup
                    </button>
                    @if($bisaRespon)
                        <a href="{{ $routeRespon }}" class="btn-respon-premium" target="_blank" rel="noopener">
                            <span class="btn-respon-icon"><i class="bi bi-pencil-fill"></i></span>
                            <span class="btn-respon-text">Beri respon</span>
                            <i class="bi bi-arrow-right btn-respon-arrow"></i>
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endforeach

</div>{{-- /.pengadaan-page --}}

<!-- ============================================
STYLES
============================================ -->
<style>
/* ===== Token halaman ===== */
.pengadaan-page {
    --fx-teal: #0f766e;
    --fx-teal-2: #14958a;
    --fx-teal-dark: #0b5e57;
    --fx-mint: #e6f3f1;
    --fx-line: #e4ecea;
    --fx-ink: #20373a;
    --fx-muted: #5a7370;
    --fx-wash: #f3f8f7;
    --fx-ease: cubic-bezier(.22, .8, .24, 1);
    color: var(--fx-ink);
}

/* ===== DASHBOARD ATAS ===== */
.pengadaan-page .page-icon {
    width: 48px; height: 48px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem;
    color: #fff;
    background: linear-gradient(135deg, var(--fx-teal) 0%, var(--fx-teal-2) 100%);
    box-shadow: 0 8px 20px rgba(15,118,110,.28);
    flex-shrink: 0;
}
.pengadaan-page .page-title { color: var(--fx-ink); letter-spacing: -0.02em; }
.pengadaan-page .bidang-chip {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 8px 16px;
    border-radius: 999px;
    font-size: .85rem; font-weight: 600;
    color: var(--fx-teal-dark);
    background: var(--fx-mint);
    border: 1px solid #cfe7e3;
}
.pengadaan-page .stat-card {
    display: flex; align-items: center; gap: 12px;
    height: 100%;
    padding: 14px;
    background: #fff;
    border: 1px solid var(--fx-line);
    border-radius: 16px;
    box-shadow: 0 1px 2px rgba(15,42,46,.04);
    transition: transform .2s ease, box-shadow .2s ease;
}
.pengadaan-page .stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(15,118,110,.12);
}
.pengadaan-page .stat-icon {
    width: 44px; height: 44px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}
.pengadaan-page .stat-label { font-size: .75rem; color: var(--fx-muted); font-weight: 600; line-height: 1.2; }
.pengadaan-page .stat-value { font-size: 1.35rem; font-weight: 800; letter-spacing: -0.02em; line-height: 1.2; font-variant-numeric: tabular-nums; }
.pengadaan-page .min-w-0 { min-width: 0; }

.pengadaan-page .t-primary { background: rgba(15,118,110,.12);  color: #0f766e; }
.pengadaan-page .t-warning { background: rgba(245,158,11,.15);  color: #b45309; }
.pengadaan-page .t-info    { background: rgba(8,145,178,.13);   color: #0e7490; }
.pengadaan-page .t-success { background: rgba(22,163,74,.13);   color: #15803d; }
.pengadaan-page .t-danger  { background: rgba(220,38,38,.12);   color: #b91c1c; }
.pengadaan-page .t-purple  { background: rgba(124,58,237,.12);  color: #6d28d9; }

.pengadaan-page .stat-anim { opacity: 0; animation: statIn .6s var(--fx-ease) forwards; animation-delay: calc(var(--i) * 80ms + 100ms); }
.pengadaan-page .stat-anim .stat-icon { animation: iconPop .55s cubic-bezier(.34,1.56,.64,1) backwards; animation-delay: calc(var(--i) * 80ms + 350ms); }
@keyframes statIn  { from { opacity: 0; transform: translateY(18px) scale(.97); } to { opacity: 1; transform: none; } }
@keyframes iconPop { from { transform: scale(0) rotate(-20deg); } to { transform: scale(1) rotate(0); } }

/* ===== Bagian bawah: gaya penerima ===== */
.pengadaan-page .pg {
    --ink: #12263a;
    --ink-2: #3d5266;
    --muted: #6b7f90;
    --line: #e3eaee;
    --surface: #ffffff;
    --wash: #f4f8f9;
    --brand: #0e7c86;
    --brand-d: #0a5e66;
    --brand-l: #e0f2f3;
    --r-lg: 18px;
    --r-md: 12px;
    --ease: cubic-bezier(.22, .8, .24, 1);
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
    color: var(--ink);
}
.pengadaan-page .pg * { font-family: inherit; }
.pengadaan-page .pg-modal { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; color: #12263a; }
.pengadaan-page .pg-modal * { font-family: inherit; }

/* ---------- Tone ---------- */
.pengadaan-page .tone-secondary { --t: #5b6770; --tb: #eceff1; }
.pengadaan-page .tone-purple    { --t: #6f42c1; --tb: #efe8fa; }
.pengadaan-page .tone-warning   { --t: #9a6700; --tb: #fff3d1; }
.pengadaan-page .tone-info      { --t: #0b7a9a; --tb: #dff3f8; }
.pengadaan-page .tone-orange    { --t: #c2570c; --tb: #ffe9d6; }
.pengadaan-page .tone-primary   { --t: #1d5fd1; --tb: #e3edff; }
.pengadaan-page .tone-teal      { --t: #0e7c86; --tb: #dcf2f3; }
.pengadaan-page .tone-danger    { --t: #c62f3e; --tb: #fde6e8; }
.pengadaan-page .tone-success   { --t: #1b7f4b; --tb: #def4e7; }

/* ---------- Panel ---------- */
.pengadaan-page .pg-panel { background: var(--surface); border: 1px solid var(--line); border-radius: var(--r-lg); margin-bottom: 18px; }

/* ---------- Filter ---------- */
.pengadaan-page .pg-filter { display: grid; grid-template-columns: 2.2fr 1.2fr 1.2fr 1fr auto; gap: 14px; align-items: end; padding: 16px 18px; }
.pengadaan-page .pg-field label { display: block; margin-bottom: 6px; font-size: .78rem; font-weight: 600; color: var(--muted); }
.pengadaan-page .pg-input { position: relative; }
.pengadaan-page .pg-input i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--muted); pointer-events: none; }
.pengadaan-page .pg-input input, .pengadaan-page .pg-select {
    width: 100%; height: 42px; border: 1px solid transparent; background: var(--wash); border-radius: var(--r-md);
    padding: 0 14px; font-size: .9rem; color: var(--ink); outline: none; transition: border-color .2s, background .2s, box-shadow .2s;
}
.pengadaan-page .pg-input input { padding-left: 38px; }
.pengadaan-page .pg-input input:focus, .pengadaan-page .pg-select:focus { background: #fff; border-color: var(--brand); box-shadow: 0 0 0 4px rgba(14,124,134,.12); }
.pengadaan-page .pg-filter-actions { display: flex; gap: 8px; }

/* ---------- Tombol dasar ---------- */
.pengadaan-page .pg-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 42px; padding: 0 18px; border-radius: var(--r-md); border: 1px solid transparent; font-weight: 600; font-size: .88rem; text-decoration: none; cursor: pointer; transition: transform .15s var(--ease), background .2s, box-shadow .2s, color .2s; }
.pengadaan-page .pg-btn:active { transform: scale(.97); }
.pengadaan-page .pg-btn-primary { background: var(--brand); color: #fff; }
.pengadaan-page .pg-btn-primary:hover { background: var(--brand-d); color: #fff; box-shadow: 0 6px 16px rgba(14,124,134,.28); }
.pengadaan-page .pg-btn-ghost { background: var(--wash); color: var(--ink-2); width: 42px; padding: 0; }
.pengadaan-page .pg-btn-ghost:hover { background: #e8eef1; color: var(--ink); }
.pengadaan-page .pg-btn:focus-visible, .pengadaan-page .pg-icon-btn:focus-visible, .pengadaan-page .pg-seg-btn:focus-visible, .pengadaan-page .pg-mclose:focus-visible, .pengadaan-page .btn-respon-premium:focus-visible { outline: 3px solid rgba(14,124,134,.35); outline-offset: 2px; }

/* ============================================================
   FOOTER MODAL PREMIUM
   ============================================================ */
.pengadaan-page .pg-mfoot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 16px 24px;
    background: #fafcfd;
    border-top: 1px solid #e6edf0;
    flex-wrap: wrap;
}
.pengadaan-page .pg-mfoot-hint {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: .8rem;
    color: #6b7f90;
    min-width: 0;
}
.pengadaan-page .pg-mfoot-hint i { color: #0e7c86; font-size: .95rem; }
.pengadaan-page .pg-mfoot-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-left: auto;
}

/* Tombol Tutup */
.pengadaan-page .pg-btn-tutup {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 40px;
    padding: 0 16px;
    background: transparent;
    border: 1px solid transparent;
    border-radius: 10px;
    color: #6b7f90;
    font-size: .88rem;
    font-weight: 600;
    cursor: pointer;
    transition: background .2s, color .2s;
}
.pengadaan-page .pg-btn-tutup:hover {
    background: #e8eef1;
    color: #12263a;
}

/* ============================================================
   TOMBOL BERI RESPON (PREMIUM & SOLID)
   ============================================================ */
.pengadaan-page .btn-respon-premium {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    height: 40px;
    padding: 0 6px 0 6px;
    border: 0;
    border-radius: 10px;
    background: linear-gradient(135deg, #0f766e 0%, #0e7c86 100%);
    color: #ffffff;
    font-size: .88rem;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 2px 4px rgba(14, 124, 134, 0.2), 0 4px 12px rgba(14, 124, 134, 0.15);
    transition: transform .2s var(--ease), box-shadow .2s var(--ease), background .2s var(--ease);
}
.pengadaan-page .btn-respon-premium:hover {
    color: #ffffff;
    background: linear-gradient(135deg, #0b5e66 0%, #0a5e66 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(14, 124, 134, 0.25), 0 8px 20px rgba(14, 124, 134, 0.2);
}
.pengadaan-page .btn-respon-premium:active {
    transform: translateY(0);
    box-shadow: 0 1px 2px rgba(14, 124, 134, 0.2);
}

/* Ikon Kiri */
.pengadaan-page .btn-respon-icon {
    width: 28px;
    height: 28px;
    display: grid;
    place-items: center;
    border-radius: 7px;
    background: rgba(255, 255, 255, 0.15);
    color: #ffffff;
    font-size: 0.8rem;
    transition: transform .3s var(--ease), background .2s;
}
.pengadaan-page .btn-respon-premium:hover .btn-respon-icon {
    background: rgba(255, 255, 255, 0.25);
    transform: rotate(-6deg) scale(1.05);
}

/* Teks */
.pengadaan-page .btn-respon-text {
    color: #ffffff;
    padding: 0 2px;
    letter-spacing: 0.01em;
}

/* Ikon Panah Kanan */
.pengadaan-page .btn-respon-arrow {
    font-size: 0.8rem;
    color: rgba(255, 255, 255, 0.7);
    margin-right: 6px;
    transition: transform .3s var(--ease), color .2s;
}
.pengadaan-page .btn-respon-premium:hover .btn-respon-arrow {
    color: #ffffff;
    transform: translateX(3px);
}

/* Pulse saat modal buka */
.pengadaan-page .pg-modal.show .btn-respon-premium {
    animation: responPulse 2s ease-out 1s 1;
}
@keyframes responPulse {
    0%   { box-shadow: 0 0 0 0 rgba(14, 124, 134, 0.4); }
    70%  { box-shadow: 0 0 0 10px rgba(14, 124, 134, 0); }
    100% { box-shadow: 0 0 0 0 rgba(14, 124, 134, 0); }
}

/* ---------- Segmented tabs ---------- */
.pengadaan-page .pg-tabs-wrap { padding: 14px 18px 8px; }
.pengadaan-page .pg-seg { position: relative; display: inline-flex; gap: 2px; padding: 4px; background: var(--wash); border-radius: 14px; max-width: 100%; overflow-x: auto; }
.pengadaan-page .pg-seg-thumb { position: absolute; top: 4px; bottom: 4px; left: 0; width: 0; background: #fff; border-radius: 10px; box-shadow: 0 1px 2px rgba(18,38,58,.08), 0 4px 12px rgba(18,38,58,.08); transition: transform .35s var(--ease), width .35s var(--ease); }
.pengadaan-page .pg-seg-btn { position: relative; z-index: 1; display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border: 0; background: transparent; border-radius: 10px; font-weight: 600; font-size: .88rem; color: var(--muted); white-space: nowrap; transition: color .2s; text-decoration: none; }
.pengadaan-page .pg-seg-btn:hover { color: var(--ink); }
.pengadaan-page .pg-seg-btn.active { color: var(--brand-d); }
.pengadaan-page .pg-count { min-width: 22px; padding: 1px 7px; border-radius: 99px; background: rgba(18,38,58,.07); font-size: .72rem; font-weight: 700; text-align: center; }
.pengadaan-page .pg-seg-btn.active .pg-count { background: var(--brand-l); color: var(--brand-d); }

/* ---------- Tabel ---------- */
.pengadaan-page .pg-table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 12px; }
.pengadaan-page .pg-table thead th { padding: 10px 12px; font-size: .78rem; font-weight: 600; color: var(--muted); border-bottom: 1px solid var(--line); white-space: nowrap; }
.pengadaan-page .pg-table tbody td { padding: 14px 12px; border-bottom: 1px solid var(--line); vertical-align: middle; font-size: .88rem; }
.pengadaan-page .pg-table tbody tr:last-child td { border-bottom: 0; }
.pengadaan-page .pg-row { cursor: pointer; transition: background .15s; }
.pengadaan-page .pg-row:hover { background: #f7fbfb; }
.pengadaan-page .pg-row td:first-child { border-radius: 10px 0 0 10px; }
.pengadaan-page .pg-row td:last-child { border-radius: 0 10px 10px 0; }
.pengadaan-page .pg-muted { color: var(--muted); font-size: .85rem; }
.pengadaan-page .pg-no { display: block; font-weight: 700; color: var(--brand-d); }
.pengadaan-page .pg-sub-line { display: block; font-size: .76rem; color: var(--muted); margin-top: 1px; }
.pengadaan-page .pg-money { font-weight: 700; font-variant-numeric: tabular-nums; white-space: nowrap; }
.pengadaan-page .pg-person { display: flex; align-items: center; gap: 10px; }
.pengadaan-page .pg-avatar { width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0; display: grid; place-items: center; background: var(--brand-l); color: var(--brand-d); font-weight: 700; font-size: .8rem; }
.pengadaan-page .pg-person-name { display: block; font-weight: 600; font-size: .86rem; }
.pengadaan-page .pg-item { display: flex; align-items: center; gap: 8px; margin-bottom: 3px; }
.pengadaan-page .pg-qty { font-size: .72rem; font-weight: 700; background: var(--wash); color: var(--ink-2); padding: 1px 7px; border-radius: 6px; }

/* Pill status */
.pengadaan-page .pg-pill { display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 99px; background: var(--tb); color: var(--t); font-weight: 600; font-size: .76rem; white-space: nowrap; }
.pengadaan-page .pg-dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; display: inline-block; }

/* Aksi */
.pengadaan-page .pg-actions { display: flex; gap: 6px; justify-content: center; }
.pengadaan-page .pg-icon-btn { width: 34px; height: 34px; display: inline-grid; place-items: center; border: 0; border-radius: 10px; background: var(--wash); color: var(--ink-2); text-decoration: none; transition: transform .15s var(--ease), background .2s, color .2s; }
.pengadaan-page .pg-icon-btn:hover { background: var(--brand-l); color: var(--brand-d); transform: translateY(-1px); }
.pengadaan-page .pg-icon-danger:hover { background: #fde6e8; color: #c62f3e; }
.pengadaan-page .pg-icon-warn:hover { background: #fff3d1; color: #9a6700; }

/* Empty */
.pengadaan-page .pg-empty { text-align: center; padding: 48px 12px; }
.pengadaan-page .pg-empty-icon { width: 64px; height: 64px; display: inline-grid; place-items: center; border-radius: 20px; background: var(--wash); color: var(--muted); font-size: 1.7rem; margin-bottom: 14px; }
.pengadaan-page .pg-empty h6 { font-weight: 700; margin-bottom: 4px; }
.pengadaan-page .pg-empty p { color: var(--muted); font-size: .86rem; margin: 0; }

/* Footer tabel */
.pengadaan-page .pg-foot { display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center; padding: 14px 0 8px; }
.pengadaan-page .pg-foot .pagination { margin: 0; }
.pengadaan-page .pg .pagination .page-link { border: 0; border-radius: 10px; margin: 0 2px; color: var(--ink-2); font-weight: 600; font-size: .85rem; }
.pengadaan-page .pg .pagination .page-link:hover { background: var(--wash); color: var(--brand-d); }
.pengadaan-page .pg .pagination .active .page-link { background: var(--brand); color: #fff; }

/* ---------- MODAL ---------- */
.modal-backdrop { display: none !important; }
.pengadaan-page .pg-modal { background: rgba(18,38,58,.38); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); }
.pengadaan-page .pg-modal .modal-dialog { margin: 1.75rem auto; }
.pengadaan-page .pg-modal.fade .modal-dialog { transform: translateY(24px) scale(.97); transition: transform .35s var(--ease); }
.pengadaan-page .pg-modal.show .modal-dialog { transform: none; }
.pengadaan-page .pg-modal .modal-content { border: 0; border-radius: 22px; overflow: hidden; box-shadow: 0 30px 80px rgba(18,38,58,.35); }
body.modal-open { overflow: auto !important; padding-right: 0 !important; }

.pengadaan-page .pg-mhead { position: relative; display: flex; align-items: center; gap: 16px; padding: 24px 28px; color: #fff; background: linear-gradient(135deg, #0a3f4a 0%, #0e7c86 100%); }
.pengadaan-page .pg-mbadge { width: 54px; height: 54px; border-radius: 16px; display: grid; place-items: center; background: rgba(255,255,255,.16); font-size: 1.5rem; flex-shrink: 0; }
.pengadaan-page .pg-mkicker { display: block; font-size: .78rem; opacity: .75; }
.pengadaan-page .pg-mno { font-weight: 800; letter-spacing: -.01em; margin: 2px 0 8px; }
.pengadaan-page .pg-pill-on-dark { background: #fff; }
.pengadaan-page .pg-mclose { position: absolute; top: 16px; right: 16px; width: 36px; height: 36px; border: 0; border-radius: 50%; background: rgba(255,255,255,.16); color: #fff; display: grid; place-items: center; transition: background .2s, transform .25s var(--ease); }
.pengadaan-page .pg-mclose:hover { background: rgba(255,255,255,.3); transform: rotate(90deg); }

.pengadaan-page .pg-mbody { padding: 24px 28px; background: #fff; }
.pengadaan-page .pg-tiles { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
.pengadaan-page .pg-tile { background: var(--wash); border-radius: 14px; padding: 12px 14px; display: flex; flex-direction: column; gap: 4px; }
.pengadaan-page .pg-tile-l { font-size: .74rem; font-weight: 600; color: #6b7f90; display: flex; align-items: center; gap: 6px; }
.pengadaan-page .pg-tile-v { font-size: .92rem; font-weight: 600; }
.pengadaan-page .pg-tile-text { font-weight: 500; line-height: 1.5; }
.pengadaan-page .pg-tile-hl { background: #e0f2f3; }
.pengadaan-page .pg-tile-hl .pg-tile-v { color: #0a5e66; font-weight: 800; }
.pengadaan-page .pg-span-2 { grid-column: span 2; }

.pengadaan-page .pg-sec { display: flex; align-items: center; gap: 8px; margin: 26px 0 12px; font-size: .86rem; font-weight: 700; color: #3d5266; }
.pengadaan-page .pg-sec i { color: #0e7c86; }
.pengadaan-page .pg-box { background: #f4f8f9; border-radius: 14px; padding: 14px 16px; font-size: .88rem; line-height: 1.6; }
.pengadaan-page .pg-note { display: flex; align-items: center; gap: 10px; margin-top: 22px; padding: 12px 16px; border-radius: 14px; background: var(--tb); color: var(--t); font-weight: 600; font-size: .86rem; }

.pengadaan-page .pg-mtable { border: 1px solid #e3eaee; border-radius: 14px; }
.pengadaan-page .pg-mtable table { width: 100%; margin: 0; border-collapse: collapse; font-size: .86rem; }
.pengadaan-page .pg-mtable th { padding: 10px 14px; background: #f4f8f9; font-size: .76rem; font-weight: 600; color: #6b7f90; }
.pengadaan-page .pg-mtable td { padding: 11px 14px; border-top: 1px solid #e3eaee; }
.pengadaan-page .pg-mtable tfoot td { background: #f4f8f9; }
.pengadaan-page .pg-total { font-weight: 800; color: #0a5e66; }

/* ---------- Tracker ---------- */
.pengadaan-page .pg-track { position: relative; display: flex; align-items: flex-start; padding: 4px 0 2px; }
.pengadaan-page .pg-track-line { position: absolute; top: 19px; left: calc(100% / 12); right: calc(100% / 12); height: 4px; border-radius: 4px; background: #e3eaee; }
.pengadaan-page .pg-track-fill { display: block; height: 100%; width: 0; border-radius: 4px; background: linear-gradient(90deg, #0e7c86, #20b2aa); transition: width 1s var(--ease) .25s; }
.pengadaan-page .pg-modal.show .pg-track-fill { width: var(--p); }
.pengadaan-page .pg-step { position: relative; z-index: 1; flex: 1; min-width: 0; display: flex; flex-direction: column; align-items: center; gap: 6px; }
.pengadaan-page .pg-step-dot { width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; background: #e3eaee; color: #adb9c4; font-size: .85rem; border: 3px solid #fff; transition: background .3s, color .3s, transform .4s var(--ease); }
.pengadaan-page .pg-modal.show .pg-step.active .pg-step-dot { background: #0e7c86; color: #fff; transition-delay: calc(var(--i) * 110ms + 250ms); }
.pengadaan-page .pg-modal.show .pg-step.current .pg-step-dot { animation: pgPulse 2s ease-out 1.1s 2; }
@keyframes pgPulse { 0% { box-shadow: 0 0 0 0 rgba(14,124,134,.45); } 100% { box-shadow: 0 0 0 12px rgba(14,124,134,0); } }
.pengadaan-page .pg-step-label { font-size: .7rem; font-weight: 600; color: #8a99a6; text-align: center; line-height: 1.2; }
.pengadaan-page .pg-step.active .pg-step-label { color: #0a5e66; }
.pengadaan-page .pg-step-date { font-size: .62rem; padding: 2px 6px; border-radius: 6px; background: #e0f2f3; color: #0a5e66; font-weight: 600; white-space: nowrap; }

/* ---------- Responsif ---------- */
@media (max-width: 991px) {
    .pengadaan-page .pg-filter { grid-template-columns: 1fr 1fr; }
    .pengadaan-page .pg-field-search { grid-column: span 2; }
    .pengadaan-page .pg-filter-actions { grid-column: span 2; }
    .pengadaan-page .pg-filter-actions .pg-btn-primary { flex: 1; }
    .pengadaan-page .pg-tiles { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 768px) {
    .pengadaan-page .stat-icon { width: 40px; height: 40px; font-size: 1.1rem; }
    .pengadaan-page .pg-mfoot { padding: 14px 18px; }
    .pengadaan-page .pg-mfoot-hint { display: none; }
    .pengadaan-page .pg-mfoot-actions { width: 100%; }
    .pengadaan-page .pg-mfoot-actions .btn-respon-premium { flex: 1; justify-content: center; }
}
@media (max-width: 576px) {
    .pengadaan-page .pg-track { overflow-x: auto; padding-bottom: 8px; }
    .pengadaan-page .pg-step { min-width: 62px; }
    .pengadaan-page .pg-mhead, .pengadaan-page .pg-mbody { padding-left: 18px; padding-right: 18px; }
}

/* ---------- prefers-reduced-motion ---------- */
@media (prefers-reduced-motion: reduce) {
    .pengadaan-page .stat-anim, .pengadaan-page .stat-anim .stat-icon { animation: none !important; opacity: 1; }
    .pengadaan-page .pg-seg-thumb, .pengadaan-page .pg-track-fill, .pengadaan-page .pg-step-dot, .pengadaan-page .pg-modal.fade .modal-dialog { transition: none !important; }
    .pengadaan-page .pg-track-fill { width: var(--p); }
    .pengadaan-page .pg-step.active .pg-step-dot { background: #0e7c86; color: #fff; }
    .pengadaan-page .pg-step.current .pg-step-dot { animation: none !important; }
    .pengadaan-page .btn-respon-premium,
    .pengadaan-page .btn-respon-icon,
    .pengadaan-page .btn-respon-arrow { animation: none !important; transition: none !important; }
}
</style>

<!-- ============================================
SCRIPTS
============================================ -->
<script>
function openModal(id) {
    var el = document.getElementById('modalDetail' + id);
    if (el) bootstrap.Modal.getOrCreateInstance(el, { backdrop: false, keyboard: true }).show();
}

document.addEventListener('DOMContentLoaded', function () {
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* 1. Angka statistik naik dari 0 */
    document.querySelectorAll('[data-count]').forEach(function (el) {
        var target = parseInt(el.dataset.count, 10);
        if (reduce || isNaN(target) || target === 0) return;
        var start = null, dur = 900;
        el.textContent = '0';
        function tick(ts) {
            if (!start) start = ts;
            var p = Math.min((ts - start) / dur, 1);
            el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))).toLocaleString('id-ID');
            if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    });

    /* 2. Thumb geser pada segmented tab */
    var seg = document.getElementById('pgSeg');
    var thumb = document.getElementById('pgSegThumb');
    function moveThumb() {
        if (!seg || !thumb) return;
        var active = seg.querySelector('.pg-seg-btn.active');
        if (!active) return;
        thumb.style.width = active.offsetWidth + 'px';
        thumb.style.transform = 'translateX(' + active.offsetLeft + 'px)';
    }
    moveThumb();
    window.addEventListener('resize', moveThumb);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(moveThumb);

    /* 3. Klik baris = buka detail (kecuali tombol/link) */
    document.querySelectorAll('.pg-row').forEach(function (row) {
        row.addEventListener('click', function (e) {
            if (e.target.closest('a, button')) return;
            openModal(row.dataset.modal);
        });
    });

    /* 4. Tooltip */
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (el) { return new bootstrap.Tooltip(el); });

    /* 5. Modal: klik area gelap menutup, bersihkan sisa backdrop */
    document.querySelectorAll('.pg-modal').forEach(function (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) bootstrap.Modal.getInstance(modal).hide();
        });
        modal.addEventListener('hidden.bs.modal', function () {
            document.querySelectorAll('.modal-backdrop').forEach(function (el) { el.remove(); });
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        });
    });
});
</script>
@endsection