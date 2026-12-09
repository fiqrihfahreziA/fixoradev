@extends('layouts.pengadaan.penerima')

@section('content')
@php
    /* ============================================================
       MAP STATUS  (nilai = nama "tone" warna, lihat CSS .tone-*)
       ============================================================ */
    $statusColorMap = [
        'draft' => 'secondary',
        'revisi' => 'purple',
        'diajukan' => 'warning',
        'disetujui_koordinator' => 'info',
        'perlu_survei' => 'orange',
        'perlu survei perbaikan' => 'orange',
        'sesuai kebutuhan' => 'info',
        'disetujui_kabid' => 'primary',
        'sesuai standard' => 'primary',
        'dipertimbangkan' => 'primary',
        'keuangan' => 'teal',
        'menunggu_keuangan' => 'teal',
        'anggaran tidak tersedia' => 'danger',
        'sebagian anggaran' => 'warning',
        'menunggu_kpa' => 'teal',
        'disetujui_pembuat_komitmen' => 'primary',
        'disetujui_kuasa_pengguna' => 'primary',
        'menunggu_direktur' => 'purple',
        'disetujui' => 'success',
        'disetujui sebagian' => 'success',
        'ditunda' => 'warning',
        'tersedia layak dan diutamakan' => 'success',
        'tidak direkomendasikan' => 'danger',
        'ditolak' => 'danger',
        'ditolak_bidang' => 'danger',
        'selesai' => 'success',
    ];

    $statusLabelMap = [
        'draft' => 'Draft',
        'revisi' => 'Revisi',
        'diajukan' => 'Diajukan',
        'disetujui_koordinator' => 'Disetujui Koordinator',
        'perlu_survei' => 'Perlu Survei',
        'perlu survei perbaikan' => 'Perlu Survei Perbaikan',
        'sesuai kebutuhan' => 'Sesuai Kebutuhan',
        'disetujui_kabid' => 'Disetujui Kabid',
        'sesuai standard' => 'Sesuai Standard',
        'dipertimbangkan' => 'Dipertimbangkan',
        'keuangan' => 'Keuangan',
        'menunggu_keuangan' => 'Menunggu Keuangan',
        'anggaran tidak tersedia' => 'Anggaran Tidak Tersedia',
        'sebagian anggaran' => 'Sebagian Anggaran',
        'menunggu_kpa' => 'Menunggu KPA',
        'disetujui_pembuat_komitmen' => 'Disetujui Pembuat Komitmen',
        'disetujui_kuasa_pengguna' => 'Disetujui Kuasa Pengguna',
        'menunggu_direktur' => 'Menunggu Direktur',
        'disetujui' => 'Disetujui',
        'disetujui sebagian' => 'Disetujui Sebagian',
        'ditunda' => 'Ditunda',
        'tersedia layak dan diutamakan' => 'Tersedia Layak & Diutamakan',
        'tidak direkomendasikan' => 'Tidak Direkomendasikan',
        'ditolak' => 'Ditolak',
        'ditolak_bidang' => 'Ditolak',
        'selesai' => 'Selesai',
    ];

    // Helper: kategori dari kolom database
    $kategoriPengajuan = function ($p) {
        return $p->kategori ?? 'pengadaan';
    };

    // Helper: tombol "Respon" di tabel
    $statusResponList = ['diajukan', 'perlu survei perbaikan', 'perlu_survei'];
    $userBidangId = auth()->user()->karyawan?->bidang_id;

    // Tab (satu definisi, dirender lewat loop)
    $tabs = [
        ['id' => 'semua',        'label' => 'Semua',        'icon' => 'bi-grid-3x3-gap', 'count' => $stats['total'] ?? 0,           'rows' => $allPengajuan,        'kategori' => true,  'emptyIcon' => 'bi-inbox',     'empty' => 'Belum ada pengajuan',  'hint' => 'Coba ubah filter atau kata kunci pencarian.'],
        ['id' => 'pengadaan',    'label' => 'Pengadaan',    'icon' => 'bi-cart-plus',    'count' => $stats['permintaan_count'] ?? 0, 'rows' => $permintaanPengajuan, 'kategori' => false, 'emptyIcon' => 'bi-cart-plus', 'empty' => 'Belum ada pengadaan', 'hint' => 'Pengajuan pengadaan barang akan muncul di sini.'],
        ['id' => 'pemeliharaan', 'label' => 'Pemeliharaan', 'icon' => 'bi-tools',        'count' => $stats['perbaikan_count'] ?? 0,  'rows' => $perbaikanPengajuan,  'kategori' => false, 'emptyIcon' => 'bi-tools',     'empty' => 'Belum ada pemeliharaan', 'hint' => 'Pengajuan perbaikan barang akan muncul di sini.'],
    ];

    // Semua pengajuan yang tampil di tab mana pun -> modal detail harus ada untuk semuanya
    $modalItems = collect($allPengajuan->items())
        ->merge($permintaanPengajuan->items())
        ->merge($perbaikanPengajuan->items())
        ->unique('id');
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div class="container-fluid px-0">
    <!-- Header Section -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h4 class="mb-1 fw-bold text-dark">
                        <i class="bi bi-box-seam text-primary me-2"></i>Pengadaan Barang
                    </h4>
                    <p class="text-muted mb-0">Kelola permintaan dan perbaikan barang bidang Anda</p>
                </div>
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill">
                        <i class="bi bi-building me-2"></i>{{ $authUser->karyawan->bidang->nama_bidang ?? 'Semua Bidang' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-2 col-lg-3 col-md-4 col-6 stat-anim" style="--i: 0">
            <div class="card border-0 shadow-sm hover-shadow transition-all rounded-4">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stats-icon bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-grid-3x3-gap-fill fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0 small">Total</h6>
                            <h5 class="fw-bold mb-0" data-count="{{ $stats['total'] ?? 0 }}">{{ $stats['total'] ?? 0 }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-lg-3 col-md-4 col-6 stat-anim" style="--i: 1">
            <div class="card border-0 shadow-sm hover-shadow transition-all rounded-4">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stats-icon bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-pencil-square fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0 small">Diajukan</h6>
                            <h5 class="fw-bold mb-0" data-count="{{ $stats['diajukan'] ?? 0 }}">{{ $stats['diajukan'] ?? 0 }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-lg-3 col-md-4 col-6 stat-anim" style="--i: 2">
            <div class="card border-0 shadow-sm hover-shadow transition-all rounded-4">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stats-icon bg-info bg-opacity-10 text-info rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-clock-history fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0 small">Proses</h6>
                            <h5 class="fw-bold mb-0" data-count="{{ $stats['diajukan'] ?? 0 }}">{{ $stats['diajukan'] ?? 0 }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-lg-3 col-md-4 col-6 stat-anim" style="--i: 3">
            <div class="card border-0 shadow-sm hover-shadow transition-all rounded-4">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stats-icon bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-check-circle-fill fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0 small">Disetujui</h6>
                            <h5 class="fw-bold mb-0" data-count="{{ $stats['disetujui'] ?? 0 }}">{{ $stats['disetujui'] ?? 0 }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-lg-3 col-md-4 col-6 stat-anim" style="--i: 4">
            <div class="card border-0 shadow-sm hover-shadow transition-all rounded-4">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stats-icon bg-danger bg-opacity-10 text-danger rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-x-circle-fill fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0 small">Ditolak</h6>
                            <h5 class="fw-bold mb-0" data-count="{{ $stats['ditolak'] ?? 0 }}">{{ $stats['ditolak'] ?? 0 }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-lg-3 col-md-4 col-6 stat-anim" style="--i: 5">
            <div class="card border-0 shadow-sm hover-shadow transition-all rounded-4">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stats-icon bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-flag-fill fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0 small">Selesai</h6>
                            <h5 class="fw-bold mb-0" data-count="{{ $stats['selesai'] ?? 0 }}">{{ $stats['selesai'] ?? 0 }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="pg">

    <!-- ===== Filter ===== -->
    <form action="{{ route('penerima.chartp') }}" method="GET" class="pg-panel pg-filter">
        <div class="pg-field pg-field-search">
            <label for="fSearch">Cari</label>
            <div class="pg-input">
                <i class="bi bi-search"></i>
                <input id="fSearch" type="text" name="search" placeholder="No pengajuan, nama barang, pemohon" value="{{ request('search') }}">
            </div>
        </div>

        <div class="pg-field">
            <label for="fBidang">Bidang</label>
            <select id="fBidang" name="bidang" class="pg-select">
                <option value="">Semua</option>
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
                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="pg-field">
            <label for="fTahun">Tahun</label>
            <select id="fTahun" name="tahun_anggaran" class="pg-select">
                <option value="">Semua tahun</option>
                @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                    <option value="{{ $i }}" {{ request('tahun_anggaran') == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
        </div>

        <div class="pg-filter-actions">
            <button type="submit" class="pg-btn pg-btn-primary"><i class="bi bi-funnel"></i>Terapkan</button>
            @if(request('search') || request('status') || request('bidang') || request('tahun_anggaran') || request('bulan'))
                <a href="{{ route('penerima.chartp') }}" class="pg-btn pg-btn-ghost" title="Reset filter" aria-label="Reset filter">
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
                <button class="pg-seg-btn {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#{{ $t['id'] }}" type="button" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                    <i class="bi {{ $t['icon'] }}"></i>{{ $t['label'] }}
                    <span class="pg-count">{{ $t['count'] }}</span>
                </button>
            @endforeach
        </div>

        <div class="tab-content">
            @foreach($tabs as $t)
                @php $rows = $t['rows']; @endphp
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $t['id'] }}" role="tabpanel">
                    <div class="table-responsive">
                        <table class="pg-table">
                            <thead>
                                <tr>
                                    <th width="4%">#</th>
                                    <th width="14%">No pengajuan</th>
                                    <th width="11%">Tanggal</th>
                                    <th width="15%">Pemohon</th>
                                    <th width="{{ $t['kategori'] ? '19%' : '24%' }}">Nama barang</th>
                                    @if($t['kategori'])<th width="11%">Kategori</th>@endif
                                    <th width="13%">Status</th>
                                    <th width="9%" class="text-end">Total</th>
                                    <th width="9%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rows as $pengajuan)
                                    @php
                                        $tone  = $statusColorMap[$pengajuan->status] ?? 'secondary';
                                        $label = $statusLabelMap[$pengajuan->status] ?? $pengajuan->status;
                                        $bisaRespon = in_array($pengajuan->status, $statusResponList) && $pengajuan->bidang_id == $userBidangId;
                                    @endphp
                                    <tr class="pg-row" data-modal="{{ $pengajuan->id }}">
                                        <td class="pg-muted">{{ $rows->firstItem() + $loop->index }}</td>
                                        <td>
                                            <span class="pg-no">{{ $pengajuan->no_pengajuan }}</span>
                                            <span class="pg-sub-line">{{ $pengajuan->bidang->nama_bidang ?? '-' }}</span>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->translatedFormat('d M Y') }}</td>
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
                                        @if($t['kategori'])
                                            <td>
                                                @if($kategoriPengajuan($pengajuan) === 'pemeliharaan')
                                                    <span class="pg-pill tone-orange"><i class="bi bi-tools"></i>Pemeliharaan</span>
                                                @else
                                                    <span class="pg-pill tone-teal"><i class="bi bi-cart-plus"></i>Pengadaan</span>
                                                @endif
                                            </td>
                                        @endif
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
                                                @if($bisaRespon)
                                                    <a href="{{ route('penerima.pengadaan.show', $pengajuan->id) }}" class="pg-icon-btn pg-icon-warn" title="Beri respon" aria-label="Beri respon" target="_blank">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $t['kategori'] ? 9 : 8 }}">
                                            <div class="pg-empty">
                                                <span class="pg-empty-icon"><i class="bi {{ $t['emptyIcon'] }}"></i></span>
                                                <h6>{{ $t['empty'] }}</h6>
                                                <p>{{ $t['hint'] }}</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="pg-foot">
                        <span class="pg-muted">Menampilkan {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} dari {{ $rows->total() }} data</span>
                        {{ $rows->appends(request()->all())->links() }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
</div>

<!-- ============================================
MODAL DETAIL
============================================ -->
@foreach($modalItems as $pengajuan)
@php
    $tone  = $statusColorMap[$pengajuan->status] ?? 'secondary';
    $label = $statusLabelMap[$pengajuan->status] ?? $pengajuan->status;
    $kategoriVal = $kategoriPengajuan($pengajuan);

    $steps = [
        ['diajukan'],
        ['disetujui_koordinator', 'perlu_survei', 'perlu survei perbaikan', 'sesuai kebutuhan'],
        ['disetujui_kabid', 'sesuai standard'],
        ['keuangan', 'anggaran tidak tersedia', 'sebagian anggaran'],
        ['menunggu_kpa', 'dipertimbangkan'],
        ['menunggu_direktur', 'disetujui'],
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
        ['label' => 'Diajukan',    'kolom' => 'created_at'],
        ['label' => 'Koordinator', 'kolom' => 'diterima_at'],
        ['label' => 'Kabid',       'kolom' => 'disetujui_kabid_at'],
        ['label' => 'Keuangan',    'kolom' => 'disetujui_keuangan_at'],
        ['label' => 'KPA',         'kolom' => 'kpa'],
        ['label' => 'Direktur',    'kolom' => 'disetujui_direktur_at'],
        ['label' => 'Selesai',     'kolom' => 'selesai_at'],
    ];
    $trackPct = $currentStepIndex !== null ? round(($currentStepIndex / (count($trackerSteps) - 1)) * 100) : 0;

    // Aturan respon: pengajuan Alkes hanya untuk user Alkes, lainnya semua user
    $statusBoleh      = in_array($pengajuan->status, $statusResponList);
    $isPengajuanAlkes = $pengajuan->bidang?->nama_bidang === 'alat kesehatan';
    $isUserAlkes      = auth()->user()->karyawan?->bidang?->nama_bidang === 'alat kesehatan';
    $bolehRespon      = $isPengajuanAlkes ? $isUserAlkes : true;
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
                    <div class="pg-tile">
                        <span class="pg-tile-l"><i class="bi bi-tag"></i>Kategori</span>
                        <span class="pg-tile-v">
                            @if($kategoriVal === 'pemeliharaan')
                                <span class="pg-pill tone-orange">Pemeliharaan</span>
                            @else
                                <span class="pg-pill tone-teal">Pengadaan</span>
                            @endif
                        </span>
                    </div>
                    <div class="pg-tile pg-tile-hl">
                        <span class="pg-tile-l"><i class="bi bi-cash-coin"></i>Total</span>
                        <span class="pg-tile-v">Rp {{ number_format($pengajuan->total_pengajuan, 0, ',', '.') }}</span>
                    </div>
                    <div class="pg-tile pg-span-2">
                        <span class="pg-tile-l"><i class="bi bi-person"></i>Pemohon</span>
                        <span class="pg-tile-v">{{ $pengajuan->karyawan->nama ?? '-' }}</span>
                    </div>
                    <div class="pg-tile pg-span-2">
                        <span class="pg-tile-l"><i class="bi bi-briefcase"></i>Jabatan</span>
                        <span class="pg-tile-v">{{ $pengajuan->karyawan->jabatan ?? '-' }} ({{ $pengajuan->karyawan->ruangan ?? '-' }})</span>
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

            <div class="pg-mfoot">
                <button type="button" class="pg-btn pg-btn-ghost-text" data-bs-dismiss="modal">Tutup</button>
                @if($statusBoleh && $bolehRespon)
                    <a href="{{ route('penerima.pengadaan.show', $pengajuan->id) }}" class="pg-btn pg-btn-primary" target="_blank">
                        <i class="bi bi-pencil"></i>Beri respon
                    </a>
                @endif
            </div>

        </div>
    </div>
</div>
@endforeach

<!-- ============================================
STYLES
============================================ -->
<style>
.pg {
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
    --r-sm: 8px;
    --ease: cubic-bezier(.22, .8, .24, 1);
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
    color: var(--ink);
}
.pg *, .pg-modal * { font-family: inherit; }
.pg-modal { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; color: #12263a; }

/* ---------- Tone (dipakai pill, stat, note) ---------- */
.tone-secondary { --t: #5b6770; --tb: #eceff1; }
.tone-purple    { --t: #6f42c1; --tb: #efe8fa; }
.tone-warning   { --t: #9a6700; --tb: #fff3d1; }
.tone-info      { --t: #0b7a9a; --tb: #dff3f8; }
.tone-orange    { --t: #c2570c; --tb: #ffe9d6; }
.tone-primary   { --t: #1d5fd1; --tb: #e3edff; }
.tone-teal      { --t: #0e7c86; --tb: #dcf2f3; }
.tone-danger    { --t: #c62f3e; --tb: #fde6e8; }
.tone-success   { --t: #1b7f4b; --tb: #def4e7; }

/* ---------- Panel ---------- */
.pg-panel { background: var(--surface); border: 1px solid var(--line); border-radius: var(--r-lg); margin-bottom: 18px; }

/* ---------- Dashboard atas (tampilan asli + animasi masuk) ---------- */
.hover-shadow { transition: all 0.3s ease; }
.hover-shadow:hover { transform: translateY(-4px); box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important; }
.transition-all { transition: all 0.3s ease; }
.stats-icon { width: 48px; height: 48px; flex-shrink: 0; }

.stat-anim { opacity: 0; animation: statIn .6s cubic-bezier(.22,.8,.24,1) forwards; animation-delay: calc(var(--i) * 80ms + 100ms); }
.stat-anim .stats-icon { animation: iconPop .55s cubic-bezier(.34,1.56,.64,1) backwards; animation-delay: calc(var(--i) * 80ms + 350ms); }
@keyframes statIn { from { opacity: 0; transform: translateY(18px) scale(.97); } to { opacity: 1; transform: none; } }
@keyframes iconPop { from { transform: scale(0) rotate(-20deg); } to { transform: scale(1) rotate(0); } }

@media (max-width: 768px) {
    .stats-icon { width: 40px; height: 40px; }
    .stats-icon i { font-size: 1.2rem !important; }
}

/* ---------- Filter ---------- */
.pg-filter { display: grid; grid-template-columns: 2.2fr 1.2fr 1.2fr 1fr auto; gap: 14px; align-items: end; padding: 16px 18px; }
.pg-field label { display: block; margin-bottom: 6px; font-size: .78rem; font-weight: 600; color: var(--muted); }
.pg-input { position: relative; }
.pg-input i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--muted); pointer-events: none; }
.pg-input input, .pg-select {
    width: 100%; height: 42px; border: 1px solid transparent; background: var(--wash); border-radius: var(--r-md);
    padding: 0 14px; font-size: .9rem; color: var(--ink); outline: none; transition: border-color .2s, background .2s, box-shadow .2s;
}
.pg-input input { padding-left: 38px; }
.pg-input input:focus, .pg-select:focus { background: #fff; border-color: var(--brand); box-shadow: 0 0 0 4px rgba(14,124,134,.12); }
.pg-filter-actions { display: flex; gap: 8px; }

/* ---------- Tombol ---------- */
.pg-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 42px; padding: 0 18px; border-radius: var(--r-md); border: 1px solid transparent; font-weight: 600; font-size: .88rem; text-decoration: none; cursor: pointer; transition: transform .15s var(--ease), background .2s, box-shadow .2s, color .2s; }
.pg-btn:active { transform: scale(.97); }
.pg-btn-primary { background: var(--brand); color: #fff; }
.pg-btn-primary:hover { background: var(--brand-d); color: #fff; box-shadow: 0 6px 16px rgba(14,124,134,.28); }
.pg-btn-ghost { background: var(--wash); color: var(--ink-2); width: 42px; padding: 0; }
.pg-btn-ghost:hover { background: #e8eef1; color: var(--ink); }
.pg-btn-ghost-text { background: transparent; color: var(--ink-2); }
.pg-btn-ghost-text:hover { background: var(--wash); }
.pg-btn:focus-visible, .pg-icon-btn:focus-visible, .pg-seg-btn:focus-visible, .pg-mclose:focus-visible { outline: 3px solid rgba(14,124,134,.35); outline-offset: 2px; }

/* ---------- Segmented tabs ---------- */
.pg-tabs-wrap { padding: 14px 18px 8px; }
.pg-seg { position: relative; display: inline-flex; gap: 2px; padding: 4px; background: var(--wash); border-radius: 14px; max-width: 100%; overflow-x: auto; }
.pg-seg-thumb { position: absolute; top: 4px; bottom: 4px; left: 0; width: 0; background: #fff; border-radius: 10px; box-shadow: 0 1px 2px rgba(18,38,58,.08), 0 4px 12px rgba(18,38,58,.08); transition: transform .35s var(--ease), width .35s var(--ease); }
.pg-seg-btn { position: relative; z-index: 1; display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border: 0; background: transparent; border-radius: 10px; font-weight: 600; font-size: .88rem; color: var(--muted); white-space: nowrap; transition: color .2s; }
.pg-seg-btn:hover { color: var(--ink); }
.pg-seg-btn.active { color: var(--brand-d); }
.pg-count { min-width: 22px; padding: 1px 7px; border-radius: 99px; background: rgba(18,38,58,.07); font-size: .72rem; font-weight: 700; text-align: center; }
.pg-seg-btn.active .pg-count { background: var(--brand-l); color: var(--brand-d); }

/* ---------- Tabel ---------- */
.pg-table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 12px; }
.pg-table thead th { padding: 10px 12px; font-size: .78rem; font-weight: 600; color: var(--muted); border-bottom: 1px solid var(--line); white-space: nowrap; }
.pg-table tbody td { padding: 14px 12px; border-bottom: 1px solid var(--line); vertical-align: middle; font-size: .88rem; }
.pg-table tbody tr:last-child td { border-bottom: 0; }
.pg-row { cursor: pointer; transition: background .15s; }
.pg-row:hover { background: #f7fbfb; }
.pg-row td:first-child { border-radius: 10px 0 0 10px; }
.pg-row td:last-child { border-radius: 0 10px 10px 0; }
.pg-muted { color: var(--muted); font-size: .85rem; }
.pg-no { display: block; font-weight: 700; color: var(--brand-d); }
.pg-sub-line { display: block; font-size: .76rem; color: var(--muted); margin-top: 1px; }
.pg-money { font-weight: 700; font-variant-numeric: tabular-nums; white-space: nowrap; }
.pg-person { display: flex; align-items: center; gap: 10px; }
.pg-avatar { width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0; display: grid; place-items: center; background: var(--brand-l); color: var(--brand-d); font-weight: 700; font-size: .8rem; }
.pg-person-name { display: block; font-weight: 600; font-size: .86rem; }
.pg-item { display: flex; align-items: center; gap: 8px; margin-bottom: 3px; }
.pg-qty { font-size: .72rem; font-weight: 700; background: var(--wash); color: var(--ink-2); padding: 1px 7px; border-radius: 6px; }

/* Pill status */
.pg-pill { display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 99px; background: var(--tb); color: var(--t); font-weight: 600; font-size: .76rem; white-space: nowrap; }
.pg-dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; display: inline-block; }

/* Aksi */
.pg-actions { display: flex; gap: 6px; justify-content: center; }
.pg-icon-btn { width: 34px; height: 34px; display: inline-grid; place-items: center; border: 0; border-radius: 10px; background: var(--wash); color: var(--ink-2); text-decoration: none; transition: transform .15s var(--ease), background .2s, color .2s; }
.pg-icon-btn:hover { background: var(--brand-l); color: var(--brand-d); transform: translateY(-1px); }
.pg-icon-danger:hover { background: #fde6e8; color: #c62f3e; }
.pg-icon-warn:hover { background: #fff3d1; color: #9a6700; }

/* Empty */
.pg-empty { text-align: center; padding: 48px 12px; }
.pg-empty-icon { width: 64px; height: 64px; display: inline-grid; place-items: center; border-radius: 20px; background: var(--wash); color: var(--muted); font-size: 1.7rem; margin-bottom: 14px; }
.pg-empty h6 { font-weight: 700; margin-bottom: 4px; }
.pg-empty p { color: var(--muted); font-size: .86rem; margin: 0; }

/* Footer tabel */
.pg-foot { display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center; padding: 14px 0 8px; }
.pg-foot .pagination { margin: 0; }
.pg .pagination .page-link { border: 0; border-radius: 10px; margin: 0 2px; color: var(--ink-2); font-weight: 600; font-size: .85rem; }
.pg .pagination .page-link:hover { background: var(--wash); color: var(--brand-d); }
.pg .pagination .active .page-link { background: var(--brand); color: #fff; }

/* ---------- MODAL ---------- */
.modal-backdrop { display: none !important; }
.pg-modal { background: rgba(18,38,58,.38); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); }
.pg-modal .modal-dialog { margin: 1.75rem auto; }
.pg-modal.fade .modal-dialog { transform: translateY(24px) scale(.97); transition: transform .35s var(--ease); }
.pg-modal.show .modal-dialog { transform: none; }
.pg-modal .modal-content { border: 0; border-radius: 22px; overflow: hidden; box-shadow: 0 30px 80px rgba(18,38,58,.35); }
body.modal-open { overflow: auto !important; padding-right: 0 !important; }

.pg-mhead { position: relative; display: flex; align-items: center; gap: 16px; padding: 24px 28px; color: #fff; background: linear-gradient(135deg, #0a3f4a 0%, #0e7c86 100%); }
.pg-mbadge { width: 54px; height: 54px; border-radius: 16px; display: grid; place-items: center; background: rgba(255,255,255,.16); font-size: 1.5rem; flex-shrink: 0; }
.pg-mkicker { display: block; font-size: .78rem; opacity: .75; }
.pg-mno { font-weight: 800; letter-spacing: -.01em; margin: 2px 0 8px; }
.pg-pill-on-dark { background: #fff; }
.pg-mclose { position: absolute; top: 16px; right: 16px; width: 36px; height: 36px; border: 0; border-radius: 50%; background: rgba(255,255,255,.16); color: #fff; display: grid; place-items: center; transition: background .2s, transform .25s var(--ease); }
.pg-mclose:hover { background: rgba(255,255,255,.3); transform: rotate(90deg); }

.pg-mbody { padding: 24px 28px; background: #fff; }
.pg-tiles { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
.pg-tile { background: var(--wash, #f4f8f9); border-radius: 14px; padding: 12px 14px; display: flex; flex-direction: column; gap: 4px; }
.pg-tile-l { font-size: .74rem; font-weight: 600; color: #6b7f90; display: flex; align-items: center; gap: 6px; }
.pg-tile-v { font-size: .92rem; font-weight: 600; }
.pg-tile-text { font-weight: 500; line-height: 1.5; }
.pg-tile-hl { background: #e0f2f3; }
.pg-tile-hl .pg-tile-v { color: #0a5e66; font-weight: 800; }
.pg-span-2 { grid-column: span 2; }

.pg-sec { display: flex; align-items: center; gap: 8px; margin: 26px 0 12px; font-size: .86rem; font-weight: 700; color: #3d5266; }
.pg-sec i { color: #0e7c86; }
.pg-box { background: #f4f8f9; border-radius: 14px; padding: 14px 16px; font-size: .88rem; line-height: 1.6; }
.pg-note { display: flex; align-items: center; gap: 10px; margin-top: 22px; padding: 12px 16px; border-radius: 14px; background: var(--tb); color: var(--t); font-weight: 600; font-size: .86rem; }

.pg-mtable { border: 1px solid #e3eaee; border-radius: 14px; }
.pg-mtable table { width: 100%; margin: 0; border-collapse: collapse; font-size: .86rem; }
.pg-mtable th { padding: 10px 14px; background: #f4f8f9; font-size: .76rem; font-weight: 600; color: #6b7f90; }
.pg-mtable td { padding: 11px 14px; border-top: 1px solid #e3eaee; }
.pg-mtable tfoot td { background: #f4f8f9; }
.pg-total { font-weight: 800; color: #0a5e66; }

.pg-mfoot { display: flex; justify-content: flex-end; gap: 8px; padding: 14px 28px 20px; background: #fff; border-top: 1px solid #e3eaee; }

/* ---------- Tracker ---------- */
.pg-track { position: relative; display: flex; align-items: flex-start; padding: 4px 0 2px; }
.pg-track-line { position: absolute; top: 19px; left: calc(100% / 14); right: calc(100% / 14); height: 4px; border-radius: 4px; background: #e3eaee; }
.pg-track-fill { display: block; height: 100%; width: 0; border-radius: 4px; background: linear-gradient(90deg, #0e7c86, #20b2aa); transition: width 1s var(--ease) .25s; }
.pg-modal.show .pg-track-fill { width: var(--p); }
.pg-step { position: relative; z-index: 1; flex: 1; min-width: 0; display: flex; flex-direction: column; align-items: center; gap: 6px; }
.pg-step-dot { width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; background: #e3eaee; color: #adb9c4; font-size: .85rem; border: 3px solid #fff; transition: background .3s, color .3s, transform .4s var(--ease); }
.pg-modal.show .pg-step.active .pg-step-dot { background: #0e7c86; color: #fff; transition-delay: calc(var(--i) * 110ms + 250ms); }
.pg-modal.show .pg-step.current .pg-step-dot { animation: pgPulse 2s ease-out 1.1s 2; }
@keyframes pgPulse { 0% { box-shadow: 0 0 0 0 rgba(14,124,134,.45); } 100% { box-shadow: 0 0 0 12px rgba(14,124,134,0); } }
.pg-step-label { font-size: .7rem; font-weight: 600; color: #8a99a6; text-align: center; line-height: 1.2; }
.pg-step.active .pg-step-label { color: #0a5e66; }
.pg-step-date { font-size: .62rem; padding: 2px 6px; border-radius: 6px; background: #e0f2f3; color: #0a5e66; font-weight: 600; white-space: nowrap; }

/* ---------- Responsif ---------- */
@media (max-width: 991px) {
    .pg-filter { grid-template-columns: 1fr 1fr; }
    .pg-field-search { grid-column: span 2; }
    .pg-filter-actions { grid-column: span 2; }
    .pg-filter-actions .pg-btn-primary { flex: 1; }
    .pg-tiles { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 576px) {
    .pg-track { overflow-x: auto; padding-bottom: 8px; }
    .pg-step { min-width: 62px; }
    .pg-mhead, .pg-mbody, .pg-mfoot { padding-left: 18px; padding-right: 18px; }
}

/* ---------- Hormati preferensi kurangi animasi ---------- */
@media (prefers-reduced-motion: reduce) {
    .stat-anim, .stat-anim .stats-icon { animation: none !important; opacity: 1; }
    .pg-seg-thumb, .pg-track-fill, .pg-step-dot, .pg-modal.fade .modal-dialog { transition: none !important; }
    .pg-track-fill { width: var(--p); }
    .pg-step.active .pg-step-dot { background: #0e7c86; color: #fff; }
    .pg-step.current .pg-step-dot { animation: none !important; }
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

function confirmDelete(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus pengajuan ini?')) return;

    fetch(`/penerima/pengadaan/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(function (r) { return r.text(); })
    .then(function (text) {
        try {
            var data = JSON.parse(text);
            if (data.success) {
                alert('✅ ' + data.message);
                window.location.reload();
            } else {
                alert('❌ Gagal menghapus: ' + data.message);
            }
        } catch (e) {
            console.error('Bukan JSON:', text);
            alert('⚠️ Server mengembalikan HTML, cek log error');
        }
    })
    .catch(function (error) {
        console.error('Error:', error);
        alert('❌ Terjadi kesalahan: ' + error.message);
    });
}

document.addEventListener('DOMContentLoaded', function () {
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* 1. Angka statistik naik dari 0 (satu momen animasi saat halaman dibuka) */
    document.querySelectorAll('[data-count]').forEach(function (el) {
        var target = parseInt(el.dataset.count, 10) || 0;
        if (reduce || target === 0) return;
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

    /* 2. Thumb geser pada tab */
    var seg = document.getElementById('pgSeg');
    var thumb = document.getElementById('pgSegThumb');
    function moveThumb() {
        var active = seg.querySelector('.pg-seg-btn.active');
        if (!active) return;
        thumb.style.width = active.offsetWidth + 'px';
        thumb.style.transform = 'translateX(' + active.offsetLeft + 'px)';
    }
    moveThumb();
    window.addEventListener('resize', moveThumb);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(moveThumb);

    /* 3. Ingat tab terakhir (pagination me-reload halaman) */
    var KEY = 'penerimaChartpTab';
    seg.querySelectorAll('.pg-seg-btn').forEach(function (btn) {
        btn.addEventListener('shown.bs.tab', function () {
            moveThumb();
            try { sessionStorage.setItem(KEY, btn.dataset.bsTarget); } catch (e) {}
        });
    });
    try {
        var saved = sessionStorage.getItem(KEY);
        var btn = saved && seg.querySelector('[data-bs-target="' + saved + '"]');
        if (btn && !btn.classList.contains('active')) bootstrap.Tab.getOrCreateInstance(btn).show();
    } catch (e) {}

    /* 4. Klik baris = buka detail (kecuali klik tombol/link) */
    document.querySelectorAll('.pg-row').forEach(function (row) {
        row.addEventListener('click', function (e) {
            if (e.target.closest('a, button')) return;
            openModal(row.dataset.modal);
        });
    });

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