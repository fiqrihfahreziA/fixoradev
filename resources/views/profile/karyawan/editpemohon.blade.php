@extends('layouts.pengadaan.pemohon')

@section('content')

@php
    $namaTampil = old('nama', $authUser->name ?? ($authUser->karyawan->nama ?? ''));
    $nipTampil = old('nip', $authUser->karyawan->nip ?? '');
    $ruanganTampil = old('ruangan', $authUser->karyawan->ruangan ?? '');
    $punyaTtd = $authUser->karyawan && $authUser->karyawan->ttd;
    $inisial = collect(explode(' ', trim($namaTampil)))
        ->filter()
        ->take(2)
        ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('') ?: '?';
@endphp

<style>
    .pf { --pf-ink:#1e2a3a; --pf-muted:#6b7686; --pf-line:#e3e8ef; --pf-bg:#f5f7fa;
          --pf-brand:#1d4e89; --pf-brand-soft:#e8f0fa; --pf-ok:#177245; --pf-err:#b42318; }
    .pf-card { background:#fff; border:1px solid var(--pf-line); border-radius:14px; }
    .pf-head { display:flex; align-items:center; gap:1rem; margin-bottom:1.5rem; }
    .pf-head h1 { font-size:1.4rem; font-weight:700; color:var(--pf-ink); margin:0; }
    .pf-head p { margin:0; color:var(--pf-muted); font-size:.9rem; }

    /* Ringkasan */
    .pf-avatar { width:84px; height:84px; border-radius:50%; background:var(--pf-brand); color:#fff;
                 display:flex; align-items:center; justify-content:center;
                 font-size:1.9rem; font-weight:700; letter-spacing:.02em; margin:0 auto; }
    .pf-summary dt { font-size:.8rem; font-weight:500; color:var(--pf-muted); margin-bottom:.1rem; }
    .pf-summary dd { font-weight:600; color:var(--pf-ink); margin-bottom:1rem; word-break:break-word; }
    .pf-badge { display:inline-flex; align-items:center; gap:.35rem; font-size:.8rem; font-weight:600;
                padding:.25rem .65rem; border-radius:999px; }
    .pf-badge.ok { background:#e6f4ec; color:var(--pf-ok); }
    .pf-badge.no { background:#fdeceb; color:var(--pf-err); }

    /* Form */
    .pf-section-title { font-size:1rem; font-weight:700; color:var(--pf-ink); margin-bottom:.15rem; }
    .pf-section-sub { font-size:.85rem; color:var(--pf-muted); margin-bottom:1.1rem; }
    .pf .form-label { font-weight:600; font-size:.875rem; color:var(--pf-ink); }
    .pf .input-group-text { background:var(--pf-bg); border-color:var(--pf-line); color:var(--pf-muted); }
    .pf .form-control { border-color:var(--pf-line); padding:.6rem .8rem; }
    .pf .form-control:focus { border-color:var(--pf-brand); box-shadow:0 0 0 .2rem rgba(29,78,137,.15); }
    .pf hr { border-color:var(--pf-line); opacity:1; margin:1.75rem 0; }

    /* Tanda tangan: kertas dengan garis dasar */
    .pf-paper { position:relative; height:170px; border:1px solid var(--pf-line); border-radius:12px;
                background:#fff; display:flex; align-items:center; justify-content:center; overflow:hidden; }
    .pf-paper::after { content:""; position:absolute; left:8%; right:8%; bottom:32px;
                       border-bottom:1.5px solid #c5cdd8; }
    .pf-paper img { max-height:120px; max-width:80%; object-fit:contain; position:relative; z-index:1;
                    margin-bottom:22px; }
    .pf-paper .pf-empty { color:var(--pf-muted); font-size:.9rem; text-align:center; position:relative; z-index:1;
                          margin-bottom:22px; }
    .pf-paper .pf-empty i { font-size:1.6rem; display:block; margin-bottom:.2rem; }
    .pf-paper-tag { position:absolute; top:10px; left:12px; font-size:.75rem; font-weight:600;
                    background:var(--pf-brand-soft); color:var(--pf-brand); padding:.15rem .55rem; border-radius:999px; z-index:2; }
    .pf-drop { margin-top:.75rem; border:1.5px dashed #b8c4d4; border-radius:12px; padding:1rem;
               text-align:center; cursor:pointer; background:var(--pf-bg); transition:border-color .15s, background .15s; }
    .pf-drop:hover, .pf-drop.drag, .pf-drop:focus-within { border-color:var(--pf-brand); background:var(--pf-brand-soft); }
    .pf-drop input[type=file] { position:absolute; width:1px; height:1px; opacity:0; }
    .pf-drop .pf-drop-title { font-weight:600; color:var(--pf-ink); }
    .pf-drop .pf-drop-hint { font-size:.8rem; color:var(--pf-muted); }
    .pf-file-error { color:var(--pf-err); font-size:.85rem; margin-top:.5rem; display:none; }

    .pf-actions { display:flex; gap:.6rem; flex-wrap:wrap; justify-content:flex-end; }
    .pf .btn-primary { background:var(--pf-brand); border-color:var(--pf-brand); font-weight:600; padding:.6rem 1.25rem; }
    .pf .btn-primary:hover { background:#173f70; border-color:#173f70; }
    .pf .btn-light { border:1px solid var(--pf-line); font-weight:500; padding:.6rem 1.1rem; }

    @media (max-width: 991.98px) { .pf-actions { justify-content:stretch; } .pf-actions .btn { flex:1; } }
    @media (prefers-reduced-motion: reduce) { .pf * { transition:none !important; } }
</style>

<div class="container py-4 pf">
    <div class="row justify-content-center">
        <div class="col-xl-10">

            {{-- Judul halaman --}}
            <div class="pf-head">
                <div>
                    <h1>Profil saya</h1>
                    <p>Data ini dipakai pada dokumen pengajuan yang Anda buat.</p>
                </div>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <div class="d-flex align-items-center gap-2 fw-semibold mb-1">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        Perubahan belum tersimpan. Periksa isian berikut:
                    </div>
                    <ul class="mb-0 ps-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="form-profil" action="{{ route('pemohon.profile.karyawan.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- Kolom kiri: ringkasan --}}
                    <div class="col-lg-4">
                        <div class="pf-card p-4 text-center h-100">
                            <div class="pf-avatar" id="pf-avatar" aria-hidden="true">{{ $inisial }}</div>

                            <dl class="pf-summary text-start mt-4 mb-0">
                                <dt>Nama</dt>
                                <dd id="sum-nama">{{ $namaTampil ?: '-' }}</dd>

                                <dt>NIP</dt>
                                <dd id="sum-nip">{{ $nipTampil ?: '-' }}</dd>

                                <dt>Ruangan</dt>
                                <dd id="sum-ruangan">{{ $ruanganTampil ?: '-' }}</dd>

                                <dt>Tanda tangan</dt>
                                <dd class="mb-0">
                                    <span id="sum-ttd" class="pf-badge {{ $punyaTtd ? 'ok' : 'no' }}">
                                        <i class="bi {{ $punyaTtd ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill' }}"></i>
                                        <span>{{ $punyaTtd ? 'Sudah diunggah' : 'Belum diunggah' }}</span>
                                    </span>
                                </dd>
                            </dl>
                        </div>
                    </div>

                    {{-- Kolom kanan: form --}}
                    <div class="col-lg-8">
                        <div class="pf-card p-4">

                            <div class="pf-section-title">Data diri</div>
                            <div class="pf-section-sub">Pastikan nama dan NIP sesuai data kepegawaian.</div>

                            <div class="row g-3">
                                {{-- Nama --}}
                                <div class="col-md-6">
                                    <label for="nama" class="form-label">Nama</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                                        <input type="text" id="nama" name="nama"
                                               class="form-control @error('nama') is-invalid @enderror"
                                               value="{{ $namaTampil }}" autocomplete="name" required>
                                    </div>
                                    @error('nama') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>

                                {{-- NIP --}}
                                <div class="col-md-6">
                                    <label for="nip" class="form-label">NIP</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                        <input type="text" id="nip" name="nip"
                                               class="form-control @error('nip') is-invalid @enderror"
                                               value="{{ $nipTampil }}" inputmode="numeric" required>
                                    </div>
                                    @error('nip') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>

                                {{-- Jabatan (di-comment sesuai kode asli) --}}
                                {{-- <div class="col-md-6">
                                    <label class="form-label">Jabatan</label>
                                    <select name="jabatan" class="form-select" required>
                                        <option value="">-- Pilih Jabatan --</option>
                                        @foreach($daftarJabatan as $j)
                                            <option value="{{ $j }}"
                                                {{ old('jabatan', $authUser->karyawan->jabatan ?? '') == $j ? 'selected' : '' }}>
                                                {{ $j }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div> --}}

                                {{-- Ruangan (datalist, bisa diketik untuk mencari) --}}
                                <div class="col-12">
                                    <label for="ruangan" class="form-label">Ruangan</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-building"></i></span>
                                        <input list="list-ruangan" id="ruangan" name="ruangan"
                                               class="form-control @error('ruangan') is-invalid @enderror"
                                               placeholder="Ketik untuk mencari ruangan"
                                               value="{{ $ruanganTampil }}" required>
                                    </div>
                                    <datalist id="list-ruangan">
                                        @foreach($daftarRuangan as $r)
                                            <option value="{{ $r }}"></option>
                                        @endforeach
                                    </datalist>
                                    @error('ruangan') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <hr>

                            {{-- Tanda tangan --}}
                            <div class="pf-section-title">Tanda tangan</div>
                            <div class="pf-section-sub">Tanda tangan ini tercetak otomatis pada dokumen pengajuan.</div>

                            <div class="pf-paper" id="pf-paper">
                                <span class="pf-paper-tag" id="pf-paper-tag">
                                    {{ $punyaTtd ? 'Tersimpan' : 'Belum ada' }}
                                </span>

                                @if($punyaTtd)
                                    <img id="pf-ttd-img"
                                         src="{{ asset('storage/ttd/' . $authUser->karyawan->ttd) }}"
                                         alt="Tanda tangan Anda">
                                @else
                                    <div class="pf-empty" id="pf-ttd-empty">
                                        <i class="bi bi-pen"></i>
                                        Belum ada tanda tangan
                                    </div>
                                @endif
                            </div>

                            <label class="pf-drop d-block position-relative" id="pf-drop" for="ttd">
                                <input type="file" id="ttd" name="ttd" accept="image/png,image/jpeg,image/jpg">
                                <div class="pf-drop-title">
                                    <i class="bi bi-cloud-arrow-up me-1"></i>
                                    <span id="pf-drop-label">{{ $punyaTtd ? 'Ganti tanda tangan' : 'Pilih file tanda tangan' }}</span>
                                </div>
                                <div class="pf-drop-hint" id="pf-drop-hint">
                                    Klik atau seret file ke sini. JPG atau PNG, maksimal 2 MB.
                                    @if($punyaTtd) Biarkan kosong jika tidak ingin mengganti. @endif
                                </div>
                            </label>
                            <div class="pf-file-error" id="pf-file-error" role="alert"></div>

                            <hr>

                            <div class="pf-actions">
                                <a href="{{ url()->previous() }}" class="btn btn-light">Batal</a>
                                <button type="submit" class="btn btn-primary" id="pf-submit">
                                    <i class="bi bi-check2-circle me-1"></i> Simpan perubahan
                                </button>
                            </div>

                        </div>
                    </div>

                </div>
            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var MAX_BYTES = 2 * 1024 * 1024;
    var TIPE = ['image/png', 'image/jpeg', 'image/jpg'];

    var $ = function (id) { return document.getElementById(id); };
    var nama = $('nama'), nip = $('nip'), ruangan = $('ruangan');
    var file = $('ttd'), paper = $('pf-paper'), tag = $('pf-paper-tag');
    var err = $('pf-file-error'), drop = $('pf-drop');
    var originalPaper = paper.innerHTML; // untuk mengembalikan tampilan jika pilihan dibatalkan

    /* Ringkasan ikut berubah saat mengetik */
    function inisial(teks) {
        var h = teks.trim().split(/\s+/).filter(Boolean).slice(0, 2)
            .map(function (w) { return w.charAt(0).toUpperCase(); }).join('');
        return h || '?';
    }
    function sinkron() {
        $('sum-nama').textContent = nama.value.trim() || '-';
        $('sum-nip').textContent = nip.value.trim() || '-';
        $('sum-ruangan').textContent = ruangan.value.trim() || '-';
        $('pf-avatar').textContent = inisial(nama.value);
    }
    [nama, nip, ruangan].forEach(function (el) { el.addEventListener('input', sinkron); });

    /* Pratinjau tanda tangan */
    function tampilkanError(pesan) {
        err.textContent = pesan;
        err.style.display = pesan ? 'block' : 'none';
    }
    function kembalikan() {
        paper.innerHTML = originalPaper;
        tag = $('pf-paper-tag');
    }
    function proses(f) {
        tampilkanError('');
        if (!f) { kembalikan(); return; }

        if (TIPE.indexOf(f.type) === -1) {
            file.value = '';
            tampilkanError('Format file tidak didukung. Gunakan JPG atau PNG.');
            kembalikan();
            return;
        }
        if (f.size > MAX_BYTES) {
            file.value = '';
            tampilkanError('Ukuran file ' + (f.size / 1024 / 1024).toFixed(1) + ' MB. Maksimal 2 MB.');
            kembalikan();
            return;
        }

        var reader = new FileReader();
        reader.onload = function (e) {
            paper.innerHTML =
                '<span class="pf-paper-tag" id="pf-paper-tag">Pratinjau baru</span>' +
                '<img src="' + e.target.result + '" alt="Pratinjau tanda tangan">';
            $('pf-drop-label').textContent = f.name;
            $('pf-drop-hint').textContent = (f.size / 1024).toFixed(0) + ' KB. Klik Simpan perubahan untuk menerapkan.';

            var badge = $('sum-ttd');
            badge.className = 'pf-badge ok';
            badge.innerHTML = '<i class="bi bi-check-circle-fill"></i><span>Siap disimpan</span>';
        };
        reader.readAsDataURL(f);
    }

    file.addEventListener('change', function () { proses(file.files[0]); });

    /* Seret dan lepas */
    ['dragenter', 'dragover'].forEach(function (ev) {
        drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('drag'); });
    });
    ['dragleave', 'drop'].forEach(function (ev) {
        drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('drag'); });
    });
    drop.addEventListener('drop', function (e) {
        if (e.dataTransfer && e.dataTransfer.files.length) {
            file.files = e.dataTransfer.files;
            proses(file.files[0]);
        }
    });

    /* Cegah klik ganda saat menyimpan */
    $('form-profil').addEventListener('submit', function () {
        var btn = $('pf-submit');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Menyimpan';
    });
});
</script>

@endsection