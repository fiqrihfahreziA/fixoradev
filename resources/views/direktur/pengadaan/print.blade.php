<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Formulir Perencanaan Pengadaan</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 10mm;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10pt;
            line-height: 1.35;
            color: #1a1a1a;
            background: #fff;
        }

        .main-frame {
            width: 190mm;
            max-width: 190mm;
            margin: 0 auto;
            padding: 0;
            background: #fff;
            position: relative;
        }

        @media screen {
            body { background: #e9e9ec; padding: 24px 0 90px; }
            .main-frame {
                padding: 10mm;
                width: 210mm;
                max-width: 210mm;
                box-shadow: 0 4px 24px rgba(0,0,0,.15);
            }
        }

        /* === HEADER === */
        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4px;
        }
        .header-logo { width: 64px; flex-shrink: 0; }
        .header-logo img { width: 60px; height: auto; display: block; }
        .header-center { flex: 1; text-align: center; padding: 0 6px; }
        .header-title { font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.3px; }
        .header-sub { font-size: 11.5pt; font-weight: bold; letter-spacing: 0.2px; }
        .header-address { font-size: 8.5pt; letter-spacing: 0.1px; }
        .header-doc-title {
            margin-top: 6px;
            font-size: 12pt;
            font-weight: bold;
            text-decoration: underline;
            letter-spacing: 0.3px;
        }

        .doc-number {
            text-align: center;
            font-size: 10.5pt;
            font-weight: bold;
            margin: 8px 0 10px 0;
            letter-spacing: 0.3px;
        }

        .section-title {
            font-weight: bold;
            font-size: 10pt;
            margin-top: 10px;
            margin-bottom: 4px;
            text-decoration: underline;
            letter-spacing: 0.2px;
            break-after: avoid;
            page-break-after: avoid;
        }

        /* === TABEL IDENTITAS === */
        .table-no-border { width: 100%; border-collapse: collapse; }
        .table-no-border td {
            border: none;
            padding: 1px 4px;
            vertical-align: top;
            font-size: 10pt;
        }
        .table-no-border .label { font-weight: bold; width: 150px; }
        .table-no-border .colon { width: 10px; text-align: center; }

        /* === TABEL URAIAN KEBUTUHAN === */
        .table-bordered { width: 100%; border-collapse: collapse; margin: 4px 0; }
        .table-bordered th,
        .table-bordered td {
            border: 1px solid #000;
            padding: 4px 5px;
            vertical-align: middle;
            word-wrap: break-word;
            overflow-wrap: anywhere;
        }
        .table-bordered th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
            font-size: 9pt;
        }
        .table-bordered td { font-size: 9.5pt; }
        .table-bordered input {
            border: none;
            background: transparent;
            width: 100%;
            text-align: center;
            font-family: 'Times New Roman', Times, serif;
            font-size: 9.5pt;
        }
        .table-bordered input:focus { outline: none; background: #f8f9fa; }
        .table-bordered .input-harga { text-align: right; }
        .table-bordered .input-jumlah { text-align: center; }

        /* === TABEL VERIFIKASI BERJENJANG === */
        .table-verification {
            width: 100%;
            border-collapse: collapse;
            margin: 4px 0;
            table-layout: fixed;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .table-verification th,
        .table-verification td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
            vertical-align: top;
            font-size: 8.5pt;
        }
        .table-verification th {
            background-color: #f0f0f0;
            font-weight: bold;
            font-size: 9pt;
            vertical-align: middle;
        }
        .table-verification .divider { border-right: 2px solid #000; }

        .table-verification .verif-options {
            text-align: left;
            padding: 5px 6px;
            font-size: 8pt;
            line-height: 1.4;
        }
        .table-verification .verif-options div {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 3px;
        }
        .table-verification .verif-options div:last-child { margin-bottom: 0; }

        .table-verification .note-cell {
            font-size: 8pt;
            text-align: left;
            padding: 3px 5px;
            height: 40px;
            overflow-wrap: anywhere;
        }

        .table-verification .sign-cell { padding: 4px 3px; height: 112px; }
        .sign-box {
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        .sign-title { font-size: 7.5pt; font-weight: bold; color: #333; height: 12px; }
        .sign-qr {
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 2px 0;
        }
        .sign-qr img { width: 42px; height: 42px; display: block; }
        .sign-qr .no-ttd { font-size: 8pt; font-style: italic; color: #999; }
        .sign-name {
            font-weight: bold;
            font-size: 8.5pt;
            text-decoration: underline;
            line-height: 1.2;
            min-height: 20px;
            overflow-wrap: anywhere;
        }
        .sign-nip { font-size: 7.5pt; color: #333; min-height: 10px; overflow-wrap: anywhere; }
        .sign-date { font-size: 7pt; color: #333; margin-top: auto; min-height: 9px; }

        /* === CHECKLIST === */
        .checklist {
            display: inline-block;
            margin-right: 10px;
            margin-bottom: 2px;
            font-size: 9.5pt;
        }
        .checklist-box {
            display: inline-block;
            flex-shrink: 0;
            width: 12px;
            height: 12px;
            border: 1.5px solid #000;
            margin-right: 2px;
            text-align: center;
            line-height: 11px;
            font-size: 8pt;
            font-weight: bold;
        }
        .checklist-box.checked { background-color: transparent; color: #000; }

        /* === BOX KEPUTUSAN === */
        .border-box { border: 1px solid #000; padding: 10px 12px; background-color: #fff; }
        .border-dashed {
            border: 1px dashed #aaa;
            padding: 6px 8px;
            min-height: 35px;
            background: #fdfdfd;
        }
        .blok-keputusan { break-inside: avoid; page-break-inside: avoid; }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .text-bold { font-weight: bold; }

        .lampiran-list { padding-left: 18px; line-height: 1.5; }
        .footer-print {
            margin-top: 15px;
            text-align: center;
            font-size: 8.5pt;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 6px;
        }

        /* === PRINT === */
        @media print {
            .no-print { display: none !important; }
            html, body {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                background: #fff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            .main-frame {
                border: none;
                padding: 0;
                box-shadow: none;
                width: 190mm !important;
                max-width: 190mm !important;
                margin-left: auto !important;
                margin-right: auto !important;
            }
            tr { page-break-inside: avoid; }
        }

        /* === TOMBOL CETAK === */
        .no-print {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 999;
            display: flex;
            gap: 8px;
        }
        .btn-print {
            padding: 8px 20px;
            background: #1a3c6e;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .btn-print:hover { background: #0f2a4f; }
        .btn-close {
            padding: 8px 16px;
            background: #a02828;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .btn-close:hover { background: #7a1e1e; }
    </style>
</head>
<body>

<div class="main-frame">

    <!-- ===== HEADER ===== -->
    <div class="header">
        <div class="header-top">
            <div class="header-logo">
                <img src="{{ asset('gambar/trunojoyoo.png') }}" alt="Logo Kabupaten">
            </div>
            <div class="header-center">
                <div class="header-title">PEMERINTAH KABUPATEN SAMPANG</div>
                <div class="header-sub">RSUD dr. MOHAMMAD ZYN</div>
                <div class="header-sub">KABUPATEN SAMPANG</div>
                <div class="header-address">Jalan Rajawali No. 10, Sampang (69214) Telp. (0323) 323956</div>
                <div class="header-address">Email : rsud.dr.mohammad.zyn@sampangkab.go.id &nbsp;|&nbsp; website : rsud.sampangkab.go.id</div>
            </div>
            <div class="header-logo">
                <img src="{{ asset('gambar/rsmz.png') }}" alt="Logo RSUD">
            </div>
        </div>
        <div class="header-doc-title">
            FORMULIR PERENCANAAN PENGADAAN / PEMELIHARAAN BARANG
        </div>
    </div>

    <!-- ===== NOMOR SURAT ===== -->
    <div class="doc-number">
        NO. SURAT : {{ $pengajuan->no_surat ?? '..... / ..... / .....' }}
    </div>

    <!-- ===== A. IDENTITAS PENGUSUL ===== -->
    <div class="section-title">A. IDENTITAS PENGUSUL</div>
    <table class="table-no-border">
        <tr>
            <td class="label">Ruangan / Instalasi</td>
            <td class="colon">:</td>
            <td class="value">{{ $pengajuan->karyawan->ruangan ?? '________________________' }}</td>
        </tr>
        <tr>
            <td class="label">Nama Pengusul</td>
            <td class="colon">:</td>
            <td class="value">{{ $pengajuan->karyawan->nama ?? '________________________' }}</td>
        </tr>
        <tr>
            <td class="label">Jabatan</td>
            <td class="colon">:</td>
            <td class="value">{{ $pengajuan->karyawan->jabatan ?? '________________________' }}</td>
        </tr>
        <tr>
            <td class="label">NIP / NIK</td>
            <td class="colon">:</td>
            <td class="value">{{ $pengajuan->karyawan->nip ?? '________________________' }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Pengajuan</td>
            <td class="colon">:</td>
            <td class="value">{{ $pengajuan->tanggal_pengajuan ? date('d F Y', strtotime($pengajuan->tanggal_pengajuan)) : '________________________' }}</td>
        </tr>
        <tr>
            <td class="label">Tahun Anggaran</td>
            <td class="colon">:</td>
            <td class="value">{{ $pengajuan->tahun_anggaran ?? date('Y') }}</td>
        </tr>
    </table>

    <!-- ===== B. DASAR USULAN ===== -->
    <div class="section-title">B. DASAR USULAN</div>
    <div style="margin: 2px 0 4px 0;">
        @php
            $dasar = explode(',', $pengajuan->dasar_usulan ?? '');
            $dasar = array_map('trim', $dasar);
        @endphp
        <span class="checklist">
            <span class="checklist-box {{ in_array('Program Kerja', $dasar) ? 'checked' : '' }}">{{ in_array('Program Kerja', $dasar) ? '✓' : '' }}</span> Program Kerja
        </span>
        <span class="checklist">
            <span class="checklist-box {{ in_array('Kebutuhan Operasional', $dasar) ? 'checked' : '' }}">{{ in_array('Kebutuhan Operasional', $dasar) ? '✓' : '' }}</span> Kebutuhan Operasional
        </span>
        <span class="checklist">
            <span class="checklist-box {{ in_array('Penggantian Barang Rusak', $dasar) ? 'checked' : '' }}">{{ in_array('Penggantian Barang Rusak', $dasar) ? '✓' : '' }}</span> Penggantian Barang Rusak
        </span>
        <span class="checklist">
            <span class="checklist-box {{ in_array('Penambahan Kapasitas Pelayanan', $dasar) ? 'checked' : '' }}">{{ in_array('Penambahan Kapasitas Pelayanan', $dasar) ? '✓' : '' }}</span> Penambahan Kapasitas Pelayanan
        </span><br>
        <span class="checklist">
            <span class="checklist-box {{ in_array('Pemenuhan Standar Akreditasi', $dasar) ? 'checked' : '' }}">{{ in_array('Pemenuhan Standar Akreditasi', $dasar) ? '✓' : '' }}</span> Pemenuhan Standar Akreditasi
        </span>
        <span class="checklist">
            <span class="checklist-box {{ in_array('Keselamatan Pasien', $dasar) ? 'checked' : '' }}">{{ in_array('Keselamatan Pasien', $dasar) ? '✓' : '' }}</span> Keselamatan Pasien
        </span>
        <span class="checklist">
            <span class="checklist-box {{ in_array('Lainnya', $dasar) ? 'checked' : '' }}">{{ in_array('Lainnya', $dasar) ? '✓' : '' }}</span> Lainnya : {{ $pengajuan->dasar_lainnya ?? '' }}
        </span>
    </div>

    <!-- ===== C. URAIAN KEBUTUHAN ===== -->
    <div class="section-title">C. URAIAN KEBUTUHAN</div>
    <table class="table-bordered" id="table-kebutuhan">
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th style="width: 125px;">Nama Barang / Pemeliharaan</th>
                <th style="width: 115px;">Spesifikasi Teknis</th>
                <th style="width: 48px;">Satuan</th>
                <th style="width: 48px;">Jumlah</th>
                <th style="width: 100px;">Perkiraan Harga Satuan (Rp)</th>
                <th style="width: 100px;">Total (Rp)</th>
            </tr>
        </thead>
        <tbody id="tbody-kebutuhan">
            @if(isset($pengajuan->items) && count($pengajuan->items) > 0)
                @foreach($pengajuan->items as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->spesifikasi }}</td>
                    <td class="text-center">{{ $item->satuan }}</td>
                    <td class="text-center">
                        <input type="number" class="input-jumlah" value="{{ $item->jumlah }}"
                               data-index="{{ $index }}" onchange="hitungTotalBaris(this)">
                    </td>
                    <td>
                        <input type="text" class="input-harga" value="{{ number_format($item->harga_satuan, 0, ',', '.') }}"
                               data-index="{{ $index }}" onchange="hitungTotalBaris(this)">
                    </td>
                    <td class="text-right total-barang">{{ number_format($item->total, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            @else
                @for($i = 0; $i < 5; $i++)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td class="text-center">
                        <input type="number" class="input-jumlah" value="" data-index="{{ $i }}" onchange="hitungTotalBaris(this)">
                    </td>
                    <td>
                        <input type="text" class="input-harga" value="" data-index="{{ $i }}" onchange="hitungTotalBaris(this)">
                    </td>
                    <td class="text-right total-barang">0</td>
                </tr>
                @endfor
            @endif
            <tr>
                <td colspan="6" class="text-right text-bold" style="padding-right: 8px;">TOTAL</td>
                <td class="text-right text-bold" id="grand-total">
                    {{ isset($pengajuan->total) ? number_format($pengajuan->total, 0, ',', '.') : '0' }}
                </td>
            </tr>
        </tbody>
    </table>

    <!-- ===== D. ALASAN DAN JUSTIFIKASI ===== -->
    <div class="section-title">D. ALASAN DAN JUSTIFIKASI PENGADAAN</div>
    <div class="border-dashed">
        {{ $pengajuan->alasan_justifikasi ?? '..............................................................................................................' }}
    </div>

    <!-- ===== E. MANFAAT ===== -->
    <div class="section-title">E. MANFAAT YANG DIHARAPKAN</div>
    <div class="border-dashed">
        {{ $pengajuan->manfaat ?? '1. .............................................................................' }}
    </div>

    <!-- ===== F. KONDISI BARANG YANG ADA ===== -->
    @if(isset($pengajuan->is_penggantian) && $pengajuan->is_penggantian)
    <div class="section-title">F. KONDISI BARANG YANG ADA (Jika Penggantian)</div>
    <table class="table-bordered">
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th style="width: 70px;">Jumlah</th>
                <th style="width: 110px;">Tahun Perolehan</th>
                <th>Kondisi</th>
            </tr>
        </thead>
        <tbody>
            @if(isset($pengajuan->barang_lama) && count($pengajuan->barang_lama) > 0)
                @foreach($pengajuan->barang_lama as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                    <td class="text-center">{{ $item->jumlah }}</td>
                    <td class="text-center">{{ $item->tahun }}</td>
                    <td>{{ $item->kondisi }}</td>
                </tr>
                @endforeach
            @else
                <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
            @endif
        </tbody>
    </table>
    @endif

    <!-- ===== G. DAMPAK ===== -->
    <div class="section-title">G. DAMPAK APABILA TIDAK DILAKSANAKAN</div>
    <div class="border-dashed">
        {{ $pengajuan->dampak ?? '..............................................................................................................' }}
    </div>

    <!-- ===== H. DOKUMEN PENDUKUNG ===== -->
    <div class="section-title">H. DOKUMEN PENDUKUNG</div>
    <div style="margin: 2px 0 4px 0;">
        @php
            $dataKerusakan = $pengajuan->data_kerusakan ?? '';
            $isAda = !empty($dataKerusakan) && $dataKerusakan != '' && $dataKerusakan != 'null';
        @endphp
        <span class="checklist">
            <span class="checklist-box {{ $isAda ? 'checked' : '' }}">{{ $isAda ? '✓' : '' }}</span> Ada
        </span>
        <span class="checklist">
            <span class="checklist-box {{ !$isAda ? 'checked' : '' }}">{{ !$isAda ? '✓' : '' }}</span> Tidak ada
        </span>
    </div>

    <!-- ===== I. VERIFIKASI BERJENJANG ===== -->
    @php
        // Tambah/kurangi kolom cukup lewat array ini.
        // 'opsi' => [[nilai_status (string / array nilai yg diterima), label], ...]
        $verifikasi = [
            [
                'jabatan' => 'Penerima',
                'status'  => $pengajuan->log_status_penerima ?? '',
                'opsi'    => [['disetujui_koordinator', 'Layak'], ['revisi', 'Survei'], ['ditolak_penerima', 'Tolak']],
                'catatan' => $pengajuan->catatan_unit ?? '',
                'user'    => $pengajuan->penerima ?? null,
                'tgl'     => $pengajuan->diterima_at ?? null,
                'fmt'     => 'l, d F Y',
                'divider' => false,
            ],
            [
                'jabatan' => 'Kabid',
                'status'  => $pengajuan->log_status_atasan ?? '',
                'opsi'    => [['disetujui_kabid', 'Setuju'], ['dipertimbangkan', 'Pertimbang'], ['ditolak_kabid', 'Tolak']],
                'catatan' => $pengajuan->catatan_bidang ?? '',
                'user'    => $pengajuan->atasan ?? null,
                'tgl'     => $pengajuan->disetujui_kabid_at ?? null,
                'fmt'     => 'l, d F Y',
                'divider' => true,
            ],
            [
                'jabatan' => 'Keuangan',
                'status'  => $pengajuan->log_status_keuangan ?? '',
                'opsi'    => [['disetujui_keuangan', 'Tersedia'], ['sebagian', 'Sebagian'], ['tidak_tersedia', 'Kosong']],
                'catatan' => $pengajuan->catatan_keuangan ?? '',
                'user'    => $pengajuan->keuangan ?? null,
                'tgl'     => $pengajuan->disetujui_keuangan_at ?? $pengajuan->verified_at ?? null,
                'fmt'     => 'l, d F Y',
                'divider' => false,
            ],
            [
                'jabatan' => 'KPA',
                'status'  => $pengajuan->log_kpa ?? '',
                'opsi'    => [[['disetujui_kpa', 'Disetujui oleh KPA'], 'Setuju'], ['dipertimbangkan_kpa', 'Pertimbang'], ['ditolak_kpa', 'Tolak']],
                'catatan' => $pengajuan->catatan_kpa ?? '',
                'user'    => $pengajuan->kpaa ?? null,
                'tgl'     => $pengajuan->disetujui_kpa_at ?? $pengajuan->kpa ?? null,
                'fmt'     => 'l, d F Y',
                'divider' => false,
            ],
            [
                'jabatan' => 'Direktur',
                'status'  => $pengajuan->log_status_direktur ?? '',
                'opsi'    => [['disetujui', 'Setuju'], ['disetujui sebagian', 'Sebagian'], ['ditolak_direktur', 'Tolak']],
                'catatan' => $pengajuan->catatan_direktur ?? '',
                'user'    => $pengajuan->direktur ?? null,
                'tgl'     => $pengajuan->disetujui_direktur_at ?? null,
                'fmt'     => 'l, d F Y',
                'divider' => false,
            ],
        ];
    @endphp

    <div class="section-title">I. VERIFIKASI BERJENJANG</div>
    <table class="table-verification">
        <colgroup>
            <col style="width:20%"><col style="width:20%">
            <col style="width:20%"><col style="width:20%"><col style="width:20%">
        </colgroup>
        <thead>
            <tr>
                <th colspan="2" class="divider">Telaah Unit Terkait</th>
                <th colspan="3">Verifikasi Berjenjang</th>
            </tr>
            <tr>
                @foreach($verifikasi as $v)
                    <th class="{{ $v['divider'] ? 'divider' : '' }}">{{ $v['jabatan'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            <!-- Baris 1: Checklist -->
            <tr>
                @foreach($verifikasi as $v)
                    <td class="verif-options {{ $v['divider'] ? 'divider' : '' }}">
                        @foreach($v['opsi'] as [$nilai, $label])
                            @php $dipilih = in_array($v['status'], (array) $nilai, true); @endphp
                            <div>
                                <span class="checklist-box {{ $dipilih ? 'checked' : '' }}">{{ $dipilih ? '✓' : '' }}</span>
                                {{ $label }}
                            </div>
                        @endforeach
                    </td>
                @endforeach
            </tr>

            <!-- Baris 2: Catatan -->
            <tr>
                @foreach($verifikasi as $v)
                    <td class="note-cell {{ $v['divider'] ? 'divider' : '' }}">
                        <strong>Note :</strong><br>{{ $v['catatan'] }}
                    </td>
                @endforeach
            </tr>

            <!-- Baris 3: Nama & Paraf -->
            <tr>
                @foreach($verifikasi as $v)
                    @php
                        $user = $v['user'];
                        $tgl  = $v['tgl'] ? \Carbon\Carbon::parse($v['tgl']) : null;
                        $qrUrl = ($user && $user->ttd)
                            ? "https://api.qrserver.com/v1/create-qr-code/?size=100x100&data="
                              . urlencode("Ditandatangani oleh: " . $user->nama . "\nTanggal: " . ($tgl ?? now())->format('d-m-Y'))
                            : null;
                    @endphp
                    <td class="sign-cell {{ $v['divider'] ? 'divider' : '' }}">
                        <div class="sign-box">
                            <div class="sign-title">Nama &amp; Paraf:</div>
                            <div class="sign-qr">
                                @if($qrUrl)
                                    <img src="{{ $qrUrl }}" alt="QR Code">
                                @else
                                    <span class="no-ttd">(TTD)</span>
                                @endif
                            </div>
                            <div class="sign-name">{{ $user->nama ?? '' }}</div>
                            <div class="sign-nip">{{ $user && $user->nip ? 'NIP. '.$user->nip : '' }}</div>
                            <div class="sign-date">{{ $tgl ? $tgl->translatedFormat($v['fmt']) : '' }}</div>
                        </div>
                    </td>
                @endforeach
            </tr>
        </tbody>
    </table>

    <!-- ===== J. KEPUTUSAN DIREKTUR & TTD ===== -->
    <div class="blok-keputusan" style="margin-top: 10px; display: flex; justify-content: space-between; gap: 16px;">

        <!-- KIRI -->
        <div style="width: 63%;">
            <div class="section-title" style="margin-top: 0;">J. KEPUTUSAN DIREKTUR</div>
            <div class="border-box" style="padding: 8px 10px;">
                <p style="margin-bottom: 6px; font-size: 9.5pt;"><strong>Direksi memutuskan:</strong></p>
                <div style="margin-bottom: 8px; line-height: 1.5; font-size: 9pt;">
                    @php $keputusan = $pengajuan->log_status_direktur ?? ''; @endphp
                    <span class="checklist" style="margin-right: 8px;">
                        <span class="checklist-box {{ $keputusan == 'disetujui' ? 'checked' : '' }}">{{ $keputusan == 'disetujui' ? '✓' : '' }}</span> Disetujui
                    </span>
                    <span class="checklist" style="margin-right: 8px;">
                        <span class="checklist-box {{ $keputusan == 'disetujui sebagian' ? 'checked' : '' }}">{{ $keputusan == 'disetujui sebagian' ? '✓' : '' }}</span> Disetujui Sebagian
                    </span>
                    <span class="checklist" style="margin-right: 8px;">
                        <span class="checklist-box {{ $keputusan == 'ditunda' ? 'checked' : '' }}">{{ $keputusan == 'ditunda' ? '✓' : '' }}</span> Ditunda
                    </span>
                    <span class="checklist">
                        <span class="checklist-box {{ $keputusan == 'ditolak' ? 'checked' : '' }}">{{ $keputusan == 'ditolak' ? '✓' : '' }}</span> Ditolak
                    </span>
                </div>
                <div style="margin-bottom: 6px; font-size: 9pt;">
                    <strong>Nominal yang Disetujui :</strong> Rp {{ isset($pengajuan->total_disetujui_direktur) ? number_format($pengajuan->total_disetujui_direktur, 0, ',', '.') : '____________________________' }}
                </div>
                <div>
                    <strong style="font-size: 9pt;">Catatan Manajemen:</strong><br>
                    <div class="border-dashed" style="min-height: 30px; margin-top: 2px; font-size: 8.5pt;">
                        {{ $pengajuan->catatan_direktur ?? '' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- KANAN -->
        <div style="width: 37%; text-align: center; padding-top: 20px;">
            <div style="font-size: 9.5pt; margin-bottom: 2px;">
                Sampang,
                @if($pengajuan->disetujui_direktur_at)
                    {{ \Carbon\Carbon::parse($pengajuan->disetujui_direktur_at)->translatedFormat('d F Y') }}
                @else
                    ......................... {{ date('Y') }}
                @endif
            </div>

            <div style="font-size: 9.5pt; font-weight: bold; margin-bottom: 2px;">Direktur RSUD dr. Mohammad Zyn</div>
            <div style="font-size: 9.5pt; font-weight: bold; margin-bottom: 10px;">Kabupaten Sampang</div>

            <div style="margin-top: 10px;">
                @if($pengajuan->direktur && $pengajuan->direktur->ttd)
                    @php
                        $tglDir = $pengajuan->disetujui_direktur_at ? \Carbon\Carbon::parse($pengajuan->disetujui_direktur_at) : now();
                        $qrDir = "https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=" . urlencode("Ditandatangani oleh: " . $pengajuan->direktur->nama . "\nTanggal: " . $tglDir->format('d-m-Y'));
                    @endphp
                    <img src="{{ $qrDir }}" alt="QR Code" style="width: 55px; height: 55px;" />
                @endif
            </div>

            <div style="font-size: 10pt; font-weight: bold; text-decoration: underline;">
                {{ $pengajuan->direktur->nama ?? '............................................' }}
            </div>
            <div style="font-size: 9pt; margin-top: 2px;">
                NIP. {{ $pengajuan->direktur->nip ?? '............................................' }}
            </div>
        </div>

    </div>

    <!-- ===== LAMPIRAN ===== -->
    <div style="margin-top: 14px;">
        <div class="section-title">LAMPIRAN</div>
        <div class="lampiran-list">
            <div>1. Analisis kebutuhan.</div>
        </div>
    </div>

    {{-- <div class="footer-print">
        Dicetak pada : {{ date('d F Y H:i:s') }} &nbsp;|&nbsp; Dokumen ini adalah cetakan resmi dari sistem FixoraV2
    </div> --}}

</div>

<!-- ===== TOMBOL CETAK ===== -->
<div class="no-print">
    <button class="btn-print" onclick="window.print()">🖨️ Cetak</button>
    <button class="btn-close" onclick="window.close()">✕ Tutup</button>
</div>

<!-- ===== JAVASCRIPT TOTAL OTOMATIS ===== -->
<script>
function formatRupiah(angka) {
    if (!angka || isNaN(angka)) return '0';
    var number_string = angka.toString();
    var sisa = number_string.length % 3;
    var rupiah = number_string.substr(0, sisa);
    var ribuan = number_string.substr(sisa).match(/\d{3}/g);
    if (ribuan) {
        var separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }
    return rupiah || '0';
}

function parseAngka(str) {
    if (!str) return 0;
    var cleaned = str.toString().replace(/[^0-9]/g, '');
    return parseFloat(cleaned) || 0;
}

function hitungTotalBaris(element) {
    var row = element.closest('tr');
    var jumlahInput = row.querySelector('.input-jumlah');
    var hargaInput = row.querySelector('.input-harga');
    var totalCell = row.querySelector('.total-barang');

    if (!jumlahInput || !hargaInput || !totalCell) return;

    var jumlah = parseInt(jumlahInput.value) || 0;
    var harga = parseAngka(hargaInput.value);

    totalCell.textContent = formatRupiah(jumlah * harga);
    hitungGrandTotal();
}

function hitungGrandTotal() {
    var grandTotal = 0;
    document.querySelectorAll('.total-barang').forEach(function(cell) {
        grandTotal += parseAngka(cell.textContent);
    });
    var el = document.getElementById('grand-total');
    if (el) el.textContent = formatRupiah(grandTotal);
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.input-harga').forEach(function(input) {
        var initialValue = parseAngka(input.value);
        if (initialValue > 0) input.value = formatRupiah(initialValue);

        input.addEventListener('input', function() {
            var value = this.value.replace(/[^0-9]/g, '');
            this.value = value ? formatRupiah(parseInt(value)) : '';
            hitungTotalBaris(this);
        });
    });

    document.querySelectorAll('.input-jumlah').forEach(function(input) {
        input.addEventListener('input', function() { hitungTotalBaris(this); });
    });

    setTimeout(function() {
        document.querySelectorAll('.input-jumlah, .input-harga').forEach(function(input) {
            if (input.closest('tr').querySelector('.total-barang')) {
                hitungTotalBaris(input);
            }
        });
    }, 200);
});
</script>

</body>
</html>