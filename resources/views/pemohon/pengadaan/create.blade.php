@extends('layouts.pengadaan.pemohon')

@section('content')

<div class="container-fluid px-0">

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-x-circle-fill me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <h5 class="alert-heading"><i class="bi bi-exclamation-triangle-fill me-2"></i>Ada kesalahan validasi!</h5>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Header -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h4 class="mb-1 fw-bold text-dark">
                        <i class="bi bi-plus-circle text-primary me-2"></i>Buat Pengajuan Baru
                    </h4>
                    <p class="text-muted mb-0">Isi formulir berikut untuk mengajukan permintaan atau perbaikan barang</p>
                </div>

                <div>
                    <a href="{{ route('pemohon.pengadaan') }}"
                       class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('pemohon.pengadaan.store') }}" method="POST" id="formPengajuan" enctype="multipart/form-data">
                @csrf

                <!-- Step Indicator -->
                <div class="d-flex justify-content-center mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="step-indicator active" data-step="1">
                            <span class="step-number">1</span>
                            <span class="step-label">Identitas</span>
                        </div>
                        <div class="step-line"></div>
                        <div class="step-indicator" data-step="2">
                            <span class="step-number">2</span>
                            <span class="step-label">Detail Barang</span>
                        </div>
                        <div class="step-line"></div>
                        <div class="step-indicator" data-step="3">
                            <span class="step-number">3</span>
                            <span class="step-label">Dokumen</span>
                        </div>
                    </div>
                </div>

                <!-- STEP 1 -->
                <div class="step-content" id="step1">
                    <h6 class="fw-bold text-primary mb-3">
                        <i class="bi bi-person-badge me-2"></i>Informasi Pengajuan
                    </h6>

                    <div class="row g-3">
                        <!-- Tanggal Pengajuan -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">
                                Tanggal Pengajuan <span class="text-danger">*</span>
                            </label>
                            <input type="date"
                                   name="tanggal_pengajuan"
                                   class="form-control"
                                   value="{{ date('Y-m-d') }}"
                                   required>
                        </div>

                        <!-- KATEGORI: Pemeliharaan / Pengadaan -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select name="kategori" id="kategori" class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                <option value="pemeliharaan">Pemeliharaan</option>
                                <option value="pengadaan">Pengadaan</option>
                            </select>
                        </div>

                        <!-- Pilih Barjas -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Jenis</label>
                            <select name="barjas" id="barjas" class="form-select" onchange="toggleBarjasLainnya()">
                                <option value="">Pilih Jenis</option>
                                <option value="barang">Barang</option>
                                <option value="jasa">Jasa</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <!-- Input manual kalau pilih "Lainnya" -->
                        <div class="col-md-3 d-none" id="wrapper_barjas_lainnya">
                            <label class="form-label fw-semibold small">Barjas Lainnya</label>
                            <input type="text" name="barajas_lainnya" class="form-control" placeholder="Masukkan barjas lainnya...">
                        </div>

                        <!-- Tahun Anggaran -->
                        <div class="col-md-2">
                            <label class="form-label fw-semibold small">Tahun Anggaran</label>
                            <input type="number"
                                   name="tahun_anggaran"
                                   class="form-control"
                                   value="{{ date('Y') }}"
                                   min="2000"
                                   max="{{ date('Y') + 1 }}">
                        </div>

                        <!-- Dasar Usulan -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">
                                Dasar Usulan <span class="text-danger">*</span>
                            </label>
                            <select name="dasar_usulan" id="dasar_usulan" class="form-select" required onchange="toggleDasarUsulanLainnya()">
                                <option value="">Pilih Dasar Usulan</option>
                                <option value="Program Kerja">Program Kerja</option>
                                <option value="Kebutuhan Operasional">Kebutuhan Operasional</option>
                                <option value="Penggantian Barang Rusak">Penggantian Barang Rusak</option>
                                <option value="Penambahan Kapasitas Pelayanan">Penambahan Kapasitas Pelayanan</option>
                                <option value="Pemenuhan Standar Akreditasi">Pemenuhan Standar Akreditasi</option>
                                <option value="Keselamatan Pasien">Keselamatan Pasien</option>
                                <option value="lainnya">Lainnya...</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">
                                type Usulan <span class="text-danger">*</span>
                            </label>
                            <select name="bidang_id" class="form-select" required>
                                <option value="">-- Pilih usulan --</option>
                                @foreach($bidangs as $bidang)
                                    <option value="{{ $bidang->id }}">{{ $bidang->nama_bidang }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Input manual kalau pilih "Lainnya" -->
                        <div class="col-md-4 d-none" id="wrapper_dasar_usulan_lainnya">
                            <label class="form-label fw-semibold small">
                                Dasar Usulan Lainnya <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="dasar_usulan_lainnya" class="form-control" placeholder="Masukkan dasar usulan lainnya...">
                        </div>

                        <!-- Nama Pengaju dengan Hidden ID -->
                        <div class="col-md-4">
                            <input type="hidden"
                                   name="karyawan_id"
                                   value="{{ $authUser->karyawan->id ?? '' }}">
                            <label class="form-label fw-semibold small mb-1">
                                Nama Pengaju <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control bg-light"
                                   value="{{ $authUser->karyawan->nama ?? $authUser->name ?? '' }}"
                                   readonly>
                        </div>

                        <!-- Jabatan -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small mb-1">
                                Jabatan <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control bg-light"
                                   value="{{ $authUser->karyawan->jabatan ?? $authUser->jabatan ?? '' }}"
                                   readonly>
                        </div>

                        <!-- NIP -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small mb-1">
                                NIP <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control bg-light"
                                   value="{{ $authUser->karyawan->nip ?? '' }}"
                                   readonly>
                        </div>

                        <!-- Instalasi -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Instalasi</label>
                            <input type="text"
                                   name="instalasi"
                                   class="form-control bg-light"
                                   value="{{ $authUser->karyawan->ruangan ?? '' }}"
                                   readonly>
                        </div>

                        <!-- Kondisi Barang Lama -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">
                                Kondisi Barang Lama
                            </label>
                            <select name="kondisi_barang_lama" class="form-select">
                                <option value="">Pilih Kondisi</option>
                                <option value="Rusak berat">Rusak berat</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Tidak Memadai">Tidak Memadai</option>
                                <option value="Kapasitas Kurang">Kapasitas Kurang</option>
                                <option value="Tidak Tersedia">Tidak Tersedia</option>
                            </select>
                        </div>

                        <!-- Keterangan Barang Lama -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">
                                Keterangan Barang Lama
                            </label>
                            <textarea name="ket_barang_lama"
                                      class="form-control"
                                      rows="2"
                                      placeholder="Jelaskan kondisi barang lama..."></textarea>
                        </div>
                    </div>

                    <!-- BARIS KEDUA: Alasan Justifikasi, Dampak, & Manfaat -->
                    <div class="row g-3 mt-2">
                        <!-- Alasan Justifikasi -->
                        <div class="col-md-4">
                            <div class="card bg-light border-0 p-3 h-100 reason-card">
                                <label class="form-label fw-semibold small">
                                    <i class="bi bi-clipboard-check text-success me-2"></i>
                                    Alasan Justifikasi <span class="text-danger">*</span>
                                </label>
                                <textarea name="alasan_justifikasi"
                                        class="form-control count-me"
                                        rows="4"
                                        placeholder="Jelaskan alasan dan justifikasi..."
                                        required></textarea>
                                <small class="text-muted mt-1 d-flex justify-content-between gap-2">
                                    <span><i class="bi bi-info-circle me-1"></i>Contoh: Meningkatkan efisiensi kerja, mengganti alat usang, dll.</span>
                                    <em class="char-count">0</em>
                                </small>
                            </div>
                        </div>

                        <!-- Dampak -->
                        <div class="col-md-4">
                            <div class="card bg-light border-0 p-3 h-100 reason-card">
                                <label class="form-label fw-semibold small">
                                    <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                                    Dampak Jika Tidak Dilaksanakan <span class="text-danger">*</span>
                                </label>
                                <textarea name="dampak"
                                        class="form-control count-me"
                                        rows="4"
                                        placeholder="Jelaskan dampak yang akan terjadi..."
                                        required></textarea>
                                <small class="text-muted mt-1 d-flex justify-content-between gap-2">
                                    <span><i class="bi bi-info-circle me-1"></i>Contoh: Terganggunya pelayanan, kerugian operasional, dll.</span>
                                    <em class="char-count">0</em>
                                </small>
                            </div>
                        </div>

                        <!-- Manfaat -->
                        <div class="col-md-4">
                            <div class="card bg-light border-0 p-3 h-100 reason-card">
                                <label class="form-label fw-semibold small">
                                    <i class="bi bi-star-fill text-primary me-2"></i>
                                    Manfaat yang Diharapkan <span class="text-danger">*</span>
                                </label>
                                <textarea name="manfaat"
                                        class="form-control count-me"
                                        rows="4"
                                        placeholder="Jelaskan manfaat yang akan diperoleh..."
                                        required></textarea>
                                <small class="text-muted mt-1 d-flex justify-content-between gap-2">
                                    <span><i class="bi bi-info-circle me-1"></i>Contoh: Meningkatkan kualitas pelayanan, mempercepat proses kerja, dll.</span>
                                    <em class="char-count">0</em>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 2 -->
                <div class="step-content d-none" id="step2">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-primary mb-0">
                            <i class="bi bi-list-check me-2"></i>Daftar Barang
                        </h6>

                        <button type="button"
                                class="btn btn-sm btn-outline-primary"
                                onclick="tambahItem()">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Item
                        </button>
                    </div>

                    <div id="itemsContainer">
                        <!-- Item pertama (di-generate oleh JS saat load) -->
                    </div>

                    <!-- Ringkasan Total -->
                    <div class="bg-light p-3 rounded-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-semibold">Total Item:</span>
                                    <span id="totalItem">1</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-semibold">Grand Total (Rp):</span>
                                    <span id="grandTotal" class="fw-bold text-primary">0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 3 -->
                <div class="step-content d-none" id="step3">
                    <h6 class="fw-bold text-primary mb-3">
                        <i class="bi bi-paperclip me-2"></i>Dokumen Pendukung
                    </h6>
                    <p class="text-muted small mb-3">
                        <i class="bi bi-info-circle me-1"></i>Centang dokumen yang ingin diupload. <strong>Semua opsional.</strong>
                    </p>

                    <div class="row g-3">

                        <!-- 1. Analisis Kebutuhan -->
                        <div class="col-md-6">
                            <div class="card p-3 border-0 bg-light h-100 doc-card">
                                <div class="form-check">
                                    <input class="form-check-input"
                                        type="checkbox"
                                        name="ada_analisis_kebutuhan"
                                        id="ada_analisis_kebutuhan"
                                        value="1"
                                        onchange="toggleDokumenPendukung(this, 'analisis_kebutuhan')">
                                    <label class="form-check-label fw-semibold text-primary" for="ada_analisis_kebutuhan">
                                        <i class="bi bi-clipboard-data me-1"></i>Analisis Kebutuhan
                                    </label>
                                </div>
                                <div class="mt-2 d-none" id="detail_analisis_kebutuhan">
                                    <input type="file"
                                        name="analisis_kebutuhan"
                                        class="form-control"
                                        accept=".pdf,.doc,.docx,.xlsx,.xls"
                                        disabled>
                                    <small class="text-muted">Format: PDF, Word, Excel (Max: 5MB)</small>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Spesifikasi Teknis -->
                        <div class="col-md-6">
                            <div class="card p-3 border-0 bg-light h-100 doc-card">
                                <div class="form-check">
                                    <input class="form-check-input"
                                        type="checkbox"
                                        name="ada_spesifikasi_teknis"
                                        id="ada_spesifikasi_teknis"
                                        value="1"
                                        onchange="toggleDokumenPendukung(this, 'spesifikasi_teknis')">
                                    <label class="form-check-label fw-semibold text-primary" for="ada_spesifikasi_teknis">
                                        <i class="bi bi-gear me-1"></i>Spesifikasi Teknis
                                    </label>
                                </div>
                                <div class="mt-2 d-none" id="detail_spesifikasi_teknis">
                                    <input type="file"
                                        name="spesifikasi_teknis"
                                        class="form-control"
                                        accept=".pdf,.doc,.docx,.xlsx,.xls"
                                           disabled>
                                    <small class="text-muted">Format: PDF, Word, Excel (Max: 5MB)</small>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Foto Barang -->
                        <div class="col-md-6">
                            <div class="card p-3 border-0 bg-light h-100 doc-card">
                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="ada_foto_barang"
                                           id="ada_foto_barang"
                                           value="1"
                                           onchange="toggleDokumenPendukung(this, 'foto_barang')">
                                    <label class="form-check-label fw-semibold text-primary" for="ada_foto_barang">
                                        <i class="bi bi-image me-1"></i>Foto Barang
                                    </label>
                                </div>
                                <div class="mt-2 d-none" id="detail_foto_barang">
                                    <input type="file"
                                           name="foto_barang[]"
                                           class="form-control"
                                           accept="image/*"
                                           multiple
                                           disabled>
                                    <small class="text-muted">Format: JPG, PNG (bisa pilih beberapa file)</small>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Penawaran Harga -->
                        <div class="col-md-6">
                            <div class="card p-3 border-0 bg-light h-100 doc-card">
                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="ada_penawaran_harga"
                                           id="ada_penawaran_harga"
                                           value="1"
                                           onchange="toggleDokumenPendukung(this, 'penawaran_harga')">
                                    <label class="form-check-label fw-semibold text-primary" for="ada_penawaran_harga">
                                        <i class="bi bi-cash-coin me-1"></i>Penawaran Harga
                                    </label>
                                </div>
                                <div class="mt-2 d-none" id="detail_penawaran_harga">
                                    <input type="file"
                                           name="penawaran_harga"
                                           class="form-control"
                                           accept=".pdf,.xlsx,.xls,.doc,.docx"
                                           disabled>
                                    <small class="text-muted">Format: PDF, Excel, Word (Max: 5MB)</small>
                                </div>
                            </div>
                        </div>

                        <!-- 5. Data Penggunaan / Pemakaian -->
                        <div class="col-md-6">
                            <div class="card p-3 border-0 bg-light h-100 doc-card">
                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="ada_data_pengguna"
                                           id="ada_data_penggunaan"
                                           value="1"
                                           onchange="toggleDokumenPendukung(this, 'data_penggunaan')">
                                    <label class="form-check-label fw-semibold text-primary" for="ada_data_penggunaan">
                                        <i class="bi bi-graph-up me-1"></i>Data Penggunaan / Pemakaian
                                    </label>
                                </div>
                                <div class="mt-2 d-none" id="detail_data_penggunaan">
                                    <input type="file"
                                           name="data_pengguna"
                                           class="form-control"
                                           accept=".pdf,.xlsx,.xls,.csv,.doc,.docx"
                                           disabled>
                                    <small class="text-muted">Format: PDF, Excel, CSV, Word (Max: 5MB)</small>
                                </div>
                            </div>
                        </div>

                        <!-- 6. Dokumen Pendukung Lainnya (single file) -->
                        <div class="col-md-6">
                            <div class="card p-3 border-0 bg-light h-100 doc-card">
                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="ada_dokumen_lainnya"
                                           id="ada_dokumen_lainnya"
                                           value="1"
                                           onchange="toggleDokumenPendukung(this, 'dokumen_lainnya')">
                                    <label class="form-check-label fw-semibold text-primary" for="ada_dokumen_lainnya">
                                        <i class="bi bi-folder-plus me-1"></i>Dokumen Pendukung Lainnya
                                    </label>
                                </div>
                                <div class="mt-2 d-none" id="detail_dokumen_lainnya">
                                    <input type="file"
                                           name="dokumen_pendukung_lainnya"
                                           class="form-control"
                                           accept=".pdf,.doc,.docx,.xlsx,.xls,.jpg,.jpeg,.png"
                                           disabled>
                                    <small class="text-muted">Format: PDF, Word, Excel, Gambar (Max: 5MB)</small>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ACTION BUTTONS -->
                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('pemohon.pengadaan') }}"
                           class="btn btn-outline-secondary rounded-pill px-4"
                           onclick="resetFormStorage()">
                            Batal
                        </a>

                        <div class="d-flex align-items-center gap-3">
                            <span class="draft-status text-muted small" id="draftStatus">
                                <i class="bi bi-cloud-check me-1"></i><span>Draft tersimpan</span>
                            </span>

                            <div class="d-flex gap-2">
                                <button type="button"
                                        class="btn btn-outline-primary rounded-pill px-4"
                                        id="btnPrevStep"
                                        onclick="keStepSebelumnya()"
                                        style="display:none;">
                                    <i class="bi bi-arrow-left me-1"></i>Sebelumnya
                                </button>

                                <button type="button"
                                        class="btn btn-primary rounded-pill px-4"
                                        id="btnNextStep"
                                        onclick="keStepBerikutnya()">
                                    Selanjutnya<i class="bi bi-arrow-right ms-1"></i>
                                </button>

                                <button type="submit"
                                        class="btn btn-success rounded-pill px-4"
                                        id="submitBtn"
                                        style="display:none;">
                                    <i class="bi bi-send-check me-1"></i>Kirim Pengajuan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<div class="pgj-toasts" id="pgjToasts" aria-live="polite"></div>

<!-- Modal sukses saat kirim pengajuan -->
<div class="pgj-modal" id="pgjSuccessModal" aria-hidden="true" role="alertdialog" aria-labelledby="pgjSuccessTitle">
    <div class="pgj-modal-box">
        <svg class="pgj-check" viewBox="0 0 52 52" aria-hidden="true">
            <circle class="pgj-check-circle" cx="26" cy="26" r="24" fill="none"/>
            <path class="pgj-check-tick" fill="none" d="M14 27l8 8 16-17"/>
        </svg>
        <h5 id="pgjSuccessTitle" class="fw-bold mb-1">Permintaan telah diajukan</h5>
        <p class="text-muted small mb-0">Mohon tunggu sebentar...</p>
    </div>
</div>

<style>
/* ===== Step indicator ===== */
.step-indicator{
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:4px;
    opacity:.5;
    transition:opacity .3s, transform .3s;
    user-select:none;
}
.step-indicator.active,
.step-indicator.done{ opacity:1; }
.step-indicator.done{ cursor:pointer; }
.step-indicator.done:hover{ transform:translateY(-2px); }

.step-number{
    width:32px;
    height:32px;
    border-radius:50%;
    background:#e9ecef;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
    transition:background .3s, color .3s, box-shadow .3s, transform .3s;
}
.step-indicator.active .step-number{
    background:#0d6efd;
    color:#fff;
    animation:stepPulse 1.8s ease-out infinite;
}
.step-indicator.done .step-number{
    background:#198754;
    color:#fff;
    animation:stepPop .35s ease;
}
@@keyframes stepPulse{
    0%   { box-shadow:0 0 0 0 rgba(13,110,253,.45); }
    70%  { box-shadow:0 0 0 10px rgba(13,110,253,0); }
    100% { box-shadow:0 0 0 0 rgba(13,110,253,0); }
}
@@keyframes stepPop{
    0%{ transform:scale(.6); }
    60%{ transform:scale(1.15); }
    100%{ transform:scale(1); }
}

.step-line{
    position:relative;
    width:40px;
    height:2px;
    background:#dee2e6;
    overflow:hidden;
}
.step-line::after{
    content:"";
    position:absolute;
    inset:0;
    width:0;
    background:#198754;
    transition:width .5s ease;
}
.step-indicator.done + .step-line::after{ width:100%; }

/* ===== Transisi antar step ===== */
.step-content.enter-forward{ animation:stepInFwd .38s cubic-bezier(.2,.7,.2,1); }
.step-content.enter-back{ animation:stepInBack .38s cubic-bezier(.2,.7,.2,1); }
@@keyframes stepInFwd { from{opacity:0; transform:translateX(26px);}  to{opacity:1; transform:none;} }
@@keyframes stepInBack{ from{opacity:0; transform:translateX(-26px);} to{opacity:1; transform:none;} }
.shake{ animation:shake .4s; }
@@keyframes shake{ 20%,60%{transform:translateX(-6px);} 40%,80%{transform:translateX(6px);} }

/* ===== Input interaktif ===== */
.form-control, .form-select{
    transition:border-color .2s, box-shadow .2s, background-color .2s;
}
.form-control:hover:not([readonly]):not(:disabled),
.form-select:hover:not(:disabled){
    border-color:#86b7fe;
}
.form-control.is-invalid, .form-select.is-invalid{
    border-color:#dc3545;
    box-shadow:0 0 0 .2rem rgba(220,53,69,.15);
}

/* ===== Kartu justifikasi / dokumen ===== */
.reason-card, .doc-card{
    transition:transform .2s, box-shadow .2s, background-color .2s, outline-color .2s;
    outline:2px solid transparent;
}
.reason-card:focus-within{
    transform:translateY(-2px);
    box-shadow:0 .5rem 1rem rgba(0,0,0,.08);
    background:#fff !important;
}
.doc-card:hover{ transform:translateY(-2px); box-shadow:0 .4rem .9rem rgba(0,0,0,.07); }
.doc-card.doc-active{
    background:#fff !important;
    outline-color:#0d6efd;
    box-shadow:0 .4rem 1rem rgba(13,110,253,.12);
}
.doc-card .reveal{ animation:reveal .3s ease; }
.char-count{ font-style:normal; white-space:nowrap; }

/* ===== Item barang ===== */
#itemsContainer{ counter-reset:itemno; }
.item-row{
    counter-increment:itemno;
    position:relative;
    transition:box-shadow .25s, background-color .25s;
}
.item-row::before{
    content:"Item " counter(itemno);
    position:absolute;
    top:-10px;
    left:16px;
    background:#0d6efd;
    color:#fff;
    font-size:.7rem;
    font-weight:600;
    padding:2px 10px;
    border-radius:999px;
}
.item-row:focus-within{
    background:#fff !important;
    box-shadow:0 .5rem 1.2rem rgba(13,110,253,.12);
}
.item-enter{ animation:itemIn .4s cubic-bezier(.2,.8,.2,1); }
.item-leave{ animation:itemOut .3s ease forwards; overflow:hidden; }
@@keyframes itemIn { from{opacity:0; transform:translateY(-14px) scale(.98);} to{opacity:1; transform:none;} }
@@keyframes itemOut{ to{opacity:0; transform:translateX(40px); max-height:0; padding-top:0; padding-bottom:0; margin-bottom:0;} }
.reveal{ animation:reveal .3s ease; }
@@keyframes reveal{ from{opacity:0; transform:translateY(-6px);} to{opacity:1; transform:none;} }

.total-harga{ font-weight:700; color:#0d6efd; }
#grandTotal.bump{ animation:bump .35s ease; }
@@keyframes bump{ 50%{ transform:scale(1.15);} }

/* ===== Tombol ===== */
.btn{ transition:transform .15s, box-shadow .2s, background-color .2s, color .2s, border-color .2s; }
.btn:not(:disabled):hover{ transform:translateY(-1px); }
.btn:not(:disabled):active{ transform:translateY(0) scale(.97); }
.btn-primary:not(:disabled):hover,
.btn-success:not(:disabled):hover{ box-shadow:0 .35rem .8rem rgba(0,0,0,.15); }

/* ===== Draft badge & toast ===== */
.draft-status{ transition:color .3s; }
.draft-status.saving{ color:#0d6efd !important; }
.pgj-toasts{
    position:fixed; right:1rem; bottom:1rem; z-index:1080;
    display:flex; flex-direction:column; gap:.5rem;
}
.pgj-toast{
    background:#212529; color:#fff; border-radius:.75rem;
    padding:.7rem 1rem; font-size:.85rem; box-shadow:0 .5rem 1.2rem rgba(0,0,0,.25);
    display:flex; align-items:center; gap:.5rem; animation:itemIn .3s;
}
.pgj-toast.error{ background:#b02a37; }

/* ===== Modal sukses ===== */
.pgj-modal{
    position:fixed; inset:0; z-index:2000;
    display:flex; align-items:center; justify-content:center;
    background:rgba(17,24,39,.45);
    backdrop-filter:blur(3px);
    opacity:0; visibility:hidden;
    transition:opacity .25s, visibility .25s;
}
.pgj-modal.show{ opacity:1; visibility:visible; }
.pgj-modal-box{
    background:#fff; border-radius:1.25rem;
    padding:2rem 2.5rem; min-width:300px; max-width:90vw;
    text-align:center;
    box-shadow:0 1.5rem 3rem rgba(0,0,0,.25);
    transform:scale(.85) translateY(10px);
    transition:transform .35s cubic-bezier(.2,1.2,.3,1);
}
.pgj-modal.show .pgj-modal-box{ transform:none; }
.pgj-check{ width:76px; height:76px; margin-bottom:.75rem; }
.pgj-check-circle{
    stroke:#198754; stroke-width:3;
    stroke-dasharray:151; stroke-dashoffset:151;
}
.pgj-check-tick{
    stroke:#198754; stroke-width:4; stroke-linecap:round; stroke-linejoin:round;
    stroke-dasharray:40; stroke-dashoffset:40;
}
.pgj-modal.show .pgj-check-circle{ animation:pgjDraw .5s ease forwards; }
.pgj-modal.show .pgj-check-tick{ animation:pgjDraw .35s .4s ease forwards; }
@@keyframes pgjDraw{ to{ stroke-dashoffset:0; } }

/* Textarea auto-resize untuk spesifikasi */
.auto-resize {
    resize: none;
    overflow: hidden;
    min-height: 38px;
    line-height: 1.4;
}

@@media (prefers-reduced-motion:reduce){
    *,*::before,*::after{ animation:none !important; transition:none !important; }
    .pgj-check-circle,.pgj-check-tick{ stroke-dashoffset:0 !important; }
}
</style>

<script>
let indeksItem = 0;
let stepSekarang = 1;
let grandTotalLama = 0;
let draftTimer = null;

// =========================
// UTIL: TOAST (pengganti alert)
// =========================
function toast(pesan, tipe) {
    const wrap = document.getElementById('pgjToasts');
    const el = document.createElement('div');
    el.className = 'pgj-toast ' + (tipe || '');
    el.innerHTML = '<i class="bi ' + (tipe === 'error' ? 'bi-x-circle' : 'bi-info-circle') + '"></i><span></span>';
    el.querySelector('span').textContent = pesan;
    wrap.appendChild(el);
    setTimeout(() => {
        el.style.transition = 'opacity .3s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 300);
    }, 3200);
}

// =========================
// AUTO-RESIZE TEXTAREA SPESIFIKASI
// =========================
function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = (el.scrollHeight + 2) + 'px';
}

function pasangAutoResize(container) {
    const area = container || document;
    area.querySelectorAll('textarea.auto-resize').forEach(t => autoResize(t));
}

// =========================
// COUNTER KARAKTER (Alasan / Dampak / Manfaat)
// =========================
function pasangCounter() {
    document.querySelectorAll('textarea.count-me').forEach(t => {
        const out = t.closest('.reason-card').querySelector('.char-count');
        const update = () => { out.textContent = t.value.length + ' karakter'; };
        t.addEventListener('input', update);
        update();
    });
}

// =========================
// TEMPLATE ITEM ROW
// =========================
function buatHTMLItemRow(index) {
    return `
        <!-- BARIS 1: Nama Barang, Spesifikasi (full), Satuan, Jumlah, Harga, Total, Hapus -->
        <div class="row g-3 align-items-start">
            <div class="col-md-3">
                <label class="form-label fw-semibold small">
                    Nama Barang <span class="text-danger">*</span>
                </label>
                <input type="text"
                       name="items[${index}][nama_barang]"
                       class="form-control item-required"
                       placeholder="Nama barang"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold small">Spesifikasi</label>
                <textarea name="items[${index}][spesifikasi]"
                          class="form-control auto-resize"
                          rows="1"
                          placeholder="Spesifikasi lengkap (bisa panjang)"
                          oninput="autoResize(this)"></textarea>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-semibold small">Satuan</label>
                <select name="items[${index}][satuan]" class="form-select">
                    <option value="Unit">Unit</option>
                    <option value="Buah">Buah</option>
                    <option value="Pcs">Pcs</option>
                    <option value="Box">Box</option>
                    <option value="Lainnya">Lainnya</option>
                    <option value="Paket">Paket</option>
                </select>
            </div>

            <div class="col-md-1">
                <label class="form-label fw-semibold small">
                    Jumlah <span class="text-danger">*</span>
                </label>
                <input type="number"
                       name="items[${index}][jumlah]"
                       class="form-control item-required hitung-total"
                       placeholder="0"
                       min="1"
                       required
                       oninput="hitungTotalItem(this)">
            </div>

            <div class="col-md-2">
                <label class="form-label fw-semibold small">
                    Harga Satuan (Rp) <span class="text-danger">*</span>
                </label>
                <input type="number"
                       name="items[${index}][harga_satuan]"
                       class="form-control item-required hitung-total"
                       placeholder="0"
                       min="0"
                       required
                       oninput="hitungTotalItem(this)">
            </div>

            <div class="col-md-1">
                <label class="form-label fw-semibold small">Total (Rp)</label>
                <input type="text"
                       name="items[${index}][total]"
                       class="form-control bg-light total-harga"
                       value="0"
                       readonly>
            </div>

            <div class="col-md-1">
                <label class="form-label fw-semibold small">&nbsp;</label>
                <button type="button"
                        class="btn btn-sm btn-outline-danger w-100"
                        onclick="hapusItem(this)"
                        title="Hapus item">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>

        <!-- BARIS KEPEMILIKAN PER ITEM -->
        <div class="row g-3 mt-2">
            <div class="col-md-6">
                <label class="form-label fw-semibold small">
                    Kepemilikan Barang <span class="text-danger">*</span>
                </label>
                <input type="text"
                    name="items[${index}][kepemilikan]"
                    class="form-control item-required"
                    placeholder="Contoh: milik ira, milik sendiri, milik RSUD..."
                    required>
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Tulis nama kepemilikan barang, contoh: <em>milik ira</em>
                </small>
            </div>
        </div>

        <!-- BARIS KEDUA: Data Barang Tersedia -->
        <div class="row g-3 mt-3 pt-3 border-top">
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input"
                           type="checkbox"
                           name="items[${index}][ada_barang_tersedia]"
                           id="barang_tersedia_${index}"
                           value="1"
                           onchange="toggleBarangTersedia(this, ${index})">
                    <label class="form-check-label fw-semibold text-success" for="barang_tersedia_${index}">
                        <i class="bi bi-box-seam me-1"></i>
                        Ada Barang Tersedia (Centang jika ada barang yang sudah tersedia)
                    </label>
                </div>
            </div>

            <div class="col-12" id="detail_barang_tersedia_${index}" style="display: none;">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">
                            Nama Barang Tersedia <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="items[${index}][barang_tersedia][nama_barang]"
                               class="form-control"
                               placeholder="Nama barang yang sudah tersedia"
                               disabled>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">
                            Jumlah Tersedia <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               name="items[${index}][barang_tersedia][jumlah]"
                               class="form-control"
                               placeholder="0"
                               min="0"
                               disabled>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">
                            Tahun Perolehan <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               name="items[${index}][barang_tersedia][tahun_perolehan]"
                               class="form-control"
                               placeholder="2020"
                               min="1900"
                               max="${new Date().getFullYear()}"
                               disabled>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">
                            Kondisi <span class="text-danger">*</span>
                        </label>
                        <select name="items[${index}][barang_tersedia][kondisi]" class="form-select" disabled>
                            <option value="">Pilih Kondisi</option>
                            <option value="Baik">Baik</option>
                            <option value="Cukup Baik">Cukup Baik</option>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                            <option value="Usang">Usang</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- BARIS KETIGA: Dokumen Upload per Item (toggle) -->
        <div class="row g-3 mt-3 pt-3 border-top">
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input"
                           type="checkbox"
                           name="items[${index}][ada_dokumen]"
                           id="ada_dokumen_${index}"
                           value="1"
                           onchange="toggleDokumenItem(this, ${index})">
                    <label class="form-check-label fw-semibold text-primary" for="ada_dokumen_${index}">
                        <i class="bi bi-paperclip me-1"></i>Upload Dokumen
                    </label>
                </div>
            </div>

            <div class="col-12" id="detail_dokumen_${index}" style="display: none;">
                <label class="form-label fw-semibold small">
                    Dokumen Upload
                </label>
                <input type="file"
                       name="items[${index}][dokumen_upload]"
                       class="form-control"
                       accept=".pdf,.jpg,.jpeg,.png,.xlsx,.xls"
                       disabled>
                <small class="text-muted">Format: PDF, JPG, PNG, Excel (Max: 5MB)</small>
            </div>
        </div>
    `;
}

// =========================
// TAMBAH ITEM
// =========================
function tambahItem() {
    const container = document.getElementById('itemsContainer');

    const itemRow = document.createElement('div');
    itemRow.className = 'item-row card p-3 mb-3 bg-light item-enter';
    itemRow.innerHTML = buatHTMLItemRow(indeksItem);

    container.appendChild(itemRow);
    pasangAutoResize(itemRow);
    indeksItem++;
    perbaruiTotalItem();
    perbaruiTombolHapus();
    simpanDataForm();

    itemRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
    const first = itemRow.querySelector('input[type="text"]');
    if (first) first.focus({ preventScroll: true });
}

// Versi tanpa auto-simpan (dipakai saat restore)
function tambahItemTanpaSimpan() {
    const container = document.getElementById('itemsContainer');

    const itemRow = document.createElement('div');
    itemRow.className = 'item-row card p-3 mb-3 bg-light';
    itemRow.innerHTML = buatHTMLItemRow(indeksItem);

    container.appendChild(itemRow);
    pasangAutoResize(itemRow);
    indeksItem++;
}

// =========================
// TOGGLE BARANG TERSEDIA
// =========================
function tampilkanDengan(detailDiv) {
    detailDiv.style.display = 'block';
    detailDiv.classList.remove('reveal');
    void detailDiv.offsetWidth;
    detailDiv.classList.add('reveal');
}

function toggleBarangTersedia(checkbox, index) {
    const detailDiv = document.getElementById('detail_barang_tersedia_' + index);
    const inputs = detailDiv.querySelectorAll('input, select');

    if (checkbox.checked) {
        tampilkanDengan(detailDiv);
        inputs.forEach(input => input.disabled = false);
    } else {
        detailDiv.style.display = 'none';
        inputs.forEach(input => {
            input.disabled = true;
            input.value = '';
        });
    }
    simpanDataForm();
}

// =========================
// TOGGLE DOKUMEN PER ITEM
// =========================
function toggleDokumenItem(checkbox, index) {
    const detailDiv = document.getElementById('detail_dokumen_' + index);
    if (!detailDiv) return;

    const inputs = detailDiv.querySelectorAll('input');

    if (checkbox.checked) {
        tampilkanDengan(detailDiv);
        inputs.forEach(input => input.disabled = false);
    } else {
        detailDiv.style.display = 'none';
        inputs.forEach(input => {
            input.disabled = true;
            input.value = '';
        });
    }
    simpanDataForm();
}

// =========================
// TOGGLE DOKUMEN PENDUKUNG (Step 3)
// =========================
function toggleDokumenPendukung(checkbox, fieldName) {
    const detailDiv = document.getElementById('detail_' + fieldName);
    if (!detailDiv) return;

    const inputs = detailDiv.querySelectorAll('input, select, textarea');
    const card = checkbox.closest('.doc-card');

    if (checkbox.checked) {
        detailDiv.classList.remove('d-none', 'reveal');
        void detailDiv.offsetWidth;
        detailDiv.classList.add('reveal');
        detailDiv.style.display = 'block';
        inputs.forEach(input => {
            input.disabled = false;
            if (input.type !== 'file') {
                input.setAttribute('required', 'required');
            }
        });
        if (card) card.classList.add('doc-active');
    } else {
        detailDiv.classList.add('d-none');
        detailDiv.style.display = 'none';
        inputs.forEach(input => {
            input.disabled = true;
            input.removeAttribute('required');
            if (input.type !== 'file') {
                input.value = '';
            }
        });
        if (card) card.classList.remove('doc-active');
    }

    simpanDataForm();
}

// =========================
// CEK UKURAN FILE (maks 5MB)
// =========================
document.addEventListener('change', function (e) {
    const el = e.target;
    if (el.type !== 'file' || !el.files) return;
    for (const f of el.files) {
        if (f.size > 5 * 1024 * 1024) {
            toast('"' + f.name + '" lebih dari 5MB. Pilih file yang lebih kecil.', 'error');
            el.value = '';
            return;
        }
    }
});

// =========================
// HITUNG TOTAL PER ITEM
// =========================
function hitungTotalItem(element) {
    const row = element.closest('.item-row');

    const jumlahInput = row.querySelector('input[name$="[jumlah]"]:not([name*="barang_tersedia"])');
    const hargaInput = row.querySelector('input[name*="[harga_satuan]"]');
    const totalInput = row.querySelector('input[name*="[total]"]');

    const jumlah = parseInt(jumlahInput.value) || 0;
    const harga = parseInt(hargaInput.value) || 0;

    const total = jumlah * harga;

    totalInput.value = formatRupiah(total);

    hitungGrandTotal();
}

// =========================
// FORMAT RUPIAH
// =========================
function formatRupiah(angka) {
    return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// =========================
// HITUNG GRAND TOTAL (dengan animasi angka)
// =========================
function hitungGrandTotal() {
    const totalInputs = document.querySelectorAll('.total-harga');
    let grandTotal = 0;

    totalInputs.forEach(input => {
        const value = input.value.replace(/\./g, '');
        grandTotal += parseInt(value) || 0;
    });

    const el = document.getElementById('grandTotal');
    const dari = grandTotalLama;
    const ke = grandTotal;
    grandTotalLama = ke;

    if (dari === ke) {
        el.textContent = formatRupiah(ke);
        return;
    }

    el.classList.remove('bump');
    void el.offsetWidth;
    el.classList.add('bump');

    const mulai = performance.now();
    const durasi = 400;
    function frame(now) {
        const t = Math.min((now - mulai) / durasi, 1);
        const e = 1 - Math.pow(1 - t, 3);
        el.textContent = formatRupiah(Math.round(dari + (ke - dari) * e));
        if (t < 1) requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);
}

// =========================
// HAPUS ITEM (dengan animasi)
// =========================
function hapusItem(button) {
    const rows = document.querySelectorAll('.item-row:not(.item-leave)');

    if (rows.length > 1) {
        const row = button.closest('.item-row');
        row.classList.add('item-leave');
        setTimeout(() => {
            row.remove();
            perbaruiTotalItem();
            perbaruiTombolHapus();
            simpanDataForm();
        }, 300);
    } else {
        toast('Minimal 1 item harus diisi!', 'error');
    }
}

function perbaruiTombolHapus() {
    const rows = document.querySelectorAll('.item-row');
    rows.forEach(r => {
        const b = r.querySelector('.btn-outline-danger');
        if (b) b.disabled = rows.length <= 1;
    });
}

// =========================
// PERBARUI TOTAL ITEM
// =========================
function perbaruiTotalItem() {
    const totalItem = document.querySelectorAll('.item-row:not(.item-leave)').length;
    document.getElementById('totalItem').textContent = totalItem;
    hitungGrandTotal();
}

// =========================
// VALIDASI STEP AKTIF
// =========================
function validasiStepSekarang() {
    const step = document.getElementById('step' + stepSekarang);
    const requiredFields = step.querySelectorAll('[required]');

    for (const field of requiredFields) {
        if (field.disabled) continue;
        if (!field.value) {
            field.classList.add('is-invalid');
            field.reportValidity();
            field.focus();

            step.classList.remove('shake');
            void step.offsetWidth;
            step.classList.add('shake');
            return false;
        }
    }
    return true;
}

// Hapus tanda merah begitu field diisi
document.addEventListener('input', e => e.target.classList && e.target.classList.remove('is-invalid'));
document.addEventListener('change', e => e.target.classList && e.target.classList.remove('is-invalid'));

// =========================
// NAVIGASI STEP
// =========================
function keStepBerikutnya() {
    if (!validasiStepSekarang()) return;
    if (stepSekarang < 3) {
        stepSekarang++;
        perbaruiUI('maju');
        simpanDataForm();
    }
}

function keStepSebelumnya() {
    if (stepSekarang > 1) {
        stepSekarang--;
        perbaruiUI('mundur');
        simpanDataForm();
    }
}

// Klik indikator step yang sudah selesai untuk kembali
function keStep(n) {
    if (n >= stepSekarang) return;
    stepSekarang = n;
    perbaruiUI('mundur');
    simpanDataForm();
}

// =========================
// PERBARUI UI STEP
// =========================
function perbaruiUI(arah) {
    sessionStorage.setItem('stepPengajuan', stepSekarang);

    for (let i = 1; i <= 3; i++) {
        const step = document.getElementById('step' + i);
        step.classList.remove('enter-forward', 'enter-back', 'shake');

        if (i === stepSekarang) {
            step.classList.remove('d-none');
            step.style.display = 'block';
            if (arah) {
                void step.offsetWidth;
                step.classList.add(arah === 'maju' ? 'enter-forward' : 'enter-back');
            }
            step.querySelectorAll('input:not([readonly]), select, textarea, button').forEach(el => {
                if (el.tagName === 'BUTTON' && el.closest('.item-row')) {
                    const rows = document.querySelectorAll('.item-row');
                    el.disabled = rows.length <= 1;
                } else if (el.tagName !== 'BUTTON') {
                    // jangan aktifkan lagi field yang sengaja dimatikan oleh toggle
                    const wadah = el.closest('[id^="detail_"]');
                    const tersembunyi = wadah && (wadah.classList.contains('d-none') || wadah.style.display === 'none');
                    el.disabled = !!tersembunyi;
                } else if (el.id === 'btnPrevStep' || el.id === 'btnNextStep' || el.id === 'submitBtn') {
                    // skip
                } else {
                    el.disabled = false;
                }
            });
        } else {
            step.classList.add('d-none');
            step.style.display = 'none';
            step.querySelectorAll('input, select, textarea, button').forEach(el => {
                if (el.id === 'btnPrevStep' || el.id === 'btnNextStep' || el.id === 'submitBtn') {
                    return;
                }
                if (el.hasAttribute('readonly')) {
                    return;
                }
                el.disabled = true;
            });
        }
    }

    document.querySelectorAll('.step-indicator').forEach((el, index) => {
        const n = index + 1;
        const selesai = n < stepSekarang;
        el.classList.toggle('active', n === stepSekarang);
        el.classList.toggle('done', selesai);
        el.querySelector('.step-number').innerHTML = selesai ? '<i class="bi bi-check-lg"></i>' : n;
    });

    const btnPrev = document.getElementById('btnPrevStep');
    const btnNext = document.getElementById('btnNextStep');
    const btnSubmit = document.getElementById('submitBtn');

    if (stepSekarang === 1) {
        btnPrev.style.display = 'none';
        btnNext.style.display = 'inline-block';
        btnSubmit.style.display = 'none';
    } else if (stepSekarang === 2) {
        btnPrev.style.display = 'inline-block';
        btnNext.style.display = 'inline-block';
        btnSubmit.style.display = 'none';
    } else if (stepSekarang === 3) {
        btnPrev.style.display = 'inline-block';
        btnNext.style.display = 'none';
        btnSubmit.style.display = 'inline-block';
    }

    if (arah) window.scrollTo({ top: 0, behavior: 'smooth' });
}

// =========================
// SIMPAN DATA FORM KE SESSIONSTORAGE
// =========================
function simpanDataForm() {
    const form = document.getElementById('formPengajuan');
    if (!form) return;

    const data = {};

    form.querySelectorAll('input, select, textarea').forEach(el => {
        if (!el.name) return;
        if (el.type === 'file') return;
        if (el.type === 'hidden' && el.name === '_token') return;

        if (el.type === 'checkbox') {
            data[el.name] = el.checked;
        } else if (el.type === 'radio') {
            if (el.checked) data[el.name] = el.value;
        } else {
            data[el.name] = el.value;
        }
    });

    data['__indeksItem'] = indeksItem;
    data['__stepSekarang'] = stepSekarang;
    data['__jumlahItemRow'] = document.querySelectorAll('.item-row').length;

    sessionStorage.setItem('dataPengajuan', JSON.stringify(data));

    // indikator "draft tersimpan"
    const badge = document.getElementById('draftStatus');
    if (badge) {
        badge.classList.add('saving');
        badge.querySelector('span').textContent = 'Menyimpan...';
        clearTimeout(draftTimer);
        draftTimer = setTimeout(() => {
            badge.classList.remove('saving');
            badge.querySelector('span').textContent = 'Draft tersimpan';
        }, 600);
    }
}

// =========================
// RESTORE DATA FORM DARI SESSIONSTORAGE
// =========================
function restoreDataForm() {
    const saved = sessionStorage.getItem('dataPengajuan');

    // Kalau tidak ada draft, buat 1 item default
    if (!saved) {
        tambahItemTanpaSimpan();
        pasangAutoResize();
        return;
    }

    let data;
    try {
        data = JSON.parse(saved);
    } catch (e) {
        console.warn('Gagal parse dataPengajuan', e);
        tambahItemTanpaSimpan();
        return;
    }

    if (data['__stepSekarang']) {
        stepSekarang = parseInt(data['__stepSekarang']);
    }

    const jumlahRow = parseInt(data['__jumlahItemRow']) || 1;
    while (document.querySelectorAll('.item-row').length < jumlahRow) {
        tambahItemTanpaSimpan();
    }

    if (data['__indeksItem']) {
        indeksItem = parseInt(data['__indeksItem']);
    }

    const form = document.getElementById('formPengajuan');
    Object.keys(data).forEach(name => {
        if (name.startsWith('__')) return;

        const els = form.querySelectorAll(`[name="${CSS.escape(name)}"]`);
        if (!els.length) return;

        els.forEach(el => {
            if (el.type === 'file') return;

            if (el.type === 'checkbox') {
                el.checked = !!data[name];

                const match = el.name.match(/items\[(\d+)\]/);
                if (match) {
                    const idx = match[1];
                    if (el.name.includes('[ada_barang_tersedia]') && el.checked) {
                        toggleBarangTersedia(el, idx);
                    }
                    if (el.name.includes('[ada_dokumen]') && el.checked) {
                        toggleDokumenItem(el, idx);
                    }
                }

                // pakai id (bukan name) supaya "ada_data_pengguna" -> "data_penggunaan" ikut cocok
                if (el.name.startsWith('ada_') && el.checked && !el.name.includes('items[')) {
                    const fieldName = el.id.replace('ada_', '');
                    toggleDokumenPendukung(el, fieldName);
                }
            } else if (el.type === 'radio') {
                el.checked = el.value === data[name];
            } else {
                el.value = data[name];
                if (el.classList.contains('auto-resize')) {
                    autoResize(el);
                }
            }
        });
    });

    const barjas = document.getElementById('barjas');
    if (barjas && barjas.value === 'lainnya') {
        const wrapper = document.getElementById('wrapper_barjas_lainnya');
        wrapper.classList.remove('d-none');
        wrapper.querySelector('input').setAttribute('required', 'required');
    }

    const dasarUsulan = document.getElementById('dasar_usulan');
    if (dasarUsulan && dasarUsulan.value === 'lainnya') {
        const wrapper = document.getElementById('wrapper_dasar_usulan_lainnya');
        wrapper.classList.remove('d-none');
        wrapper.querySelector('input').setAttribute('required', 'required');
    }

    document.querySelectorAll('.item-row').forEach(row => {
        const jumlahInput = row.querySelector('input[name$="[jumlah]"]:not([name*="barang_tersedia"])');
        if (jumlahInput && jumlahInput.value) {
            hitungTotalItem(jumlahInput);
        }
    });
    pasangAutoResize();
    perbaruiTotalItem();
}

// =========================
// INIT SAAT LOAD
// =========================
document.addEventListener('DOMContentLoaded', function () {
    // Cek kalau user datang dari tombol "Buat Pengajuan Baru"
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('fresh') === '1') {
        sessionStorage.removeItem('stepPengajuan');
        sessionStorage.removeItem('dataPengajuan');
        window.history.replaceState({}, document.title, window.location.pathname);
    }

    const savedStep = sessionStorage.getItem('stepPengajuan');
    stepSekarang = savedStep ? parseInt(savedStep) : 1;

    restoreDataForm();

    perbaruiUI();
    perbaruiTotalItem();
    perbaruiTombolHapus();
    pasangCounter();

    // klik indikator step yang sudah selesai = kembali ke step itu
    document.querySelectorAll('.step-indicator').forEach(el => {
        el.addEventListener('click', () => keStep(parseInt(el.dataset.step)));
    });

    const form = document.getElementById('formPengajuan');
    form.addEventListener('input', simpanDataForm);
    form.addEventListener('change', simpanDataForm);
});

// =========================
// SUBMIT FORM
// =========================
let sedangMengirim = false;
const DURASI_MODAL = 1600; // ms, ubah sesuai selera (1000-2000)

document.getElementById('formPengajuan').addEventListener('submit', function (e) {
    // Tahan dulu submit aslinya: tampilkan modal, baru kirim setelah jeda singkat
    e.preventDefault();
    if (sedangMengirim) return;
    sedangMengirim = true;

    const form = this;

    // Aktifkan field dari step yang tersembunyi,
    // tapi biarkan tetap nonaktif kalau memang dimatikan oleh toggle (barang tersedia, dokumen, dll)
    form.querySelectorAll('input, select, textarea').forEach(el => {
        const wadah = el.closest('[id^="detail_"]');
        const dimatikanToggle = wadah && (wadah.classList.contains('d-none') || wadah.style.display === 'none');
        if (!dimatikanToggle) el.disabled = false;
    });

    const formData = new FormData(form);
    console.log('📤 DATA YANG DIKIRIM:');
    for (let [key, value] of formData.entries()) {
        console.log(key, '=>', value);
    }

    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

    const modal = document.getElementById('pgjSuccessModal');
    modal.classList.add('show');
    modal.setAttribute('aria-hidden', 'false');

    setTimeout(() => {
        // submit() bawaan tidak memicu event 'submit' lagi, jadi tidak loop
        HTMLFormElement.prototype.submit.call(form);
    }, DURASI_MODAL);
});

// =========================
// TOGGLE LAINNYA
// =========================
function toggleBarjasLainnya() {
    const val = document.getElementById('barjas').value;
    const wrapper = document.getElementById('wrapper_barjas_lainnya');
    const input = wrapper.querySelector('input[name="barajas_lainnya"]');

    if (val === 'lainnya') {
        wrapper.classList.remove('d-none', 'reveal');
        void wrapper.offsetWidth;
        wrapper.classList.add('reveal');
        input.setAttribute('required', 'required');
        input.focus();
    } else {
        wrapper.classList.add('d-none');
        input.removeAttribute('required');
        input.value = '';
    }
    simpanDataForm();
}

function toggleDasarUsulanLainnya() {
    const val = document.getElementById('dasar_usulan').value;
    const wrapper = document.getElementById('wrapper_dasar_usulan_lainnya');
    const input = wrapper.querySelector('input[name="dasar_usulan_lainnya"]');

    if (val === 'lainnya') {
        wrapper.classList.remove('d-none', 'reveal');
        void wrapper.offsetWidth;
        wrapper.classList.add('reveal');
        input.setAttribute('required', 'required');
        input.focus();
    } else {
        wrapper.classList.add('d-none');
        input.removeAttribute('required');
        input.value = '';
    }
    simpanDataForm();
}

// =========================
// BERSIHKAN SESSION STORAGE
// =========================
function resetFormStorage() {
    sessionStorage.removeItem('stepPengajuan');
    sessionStorage.removeItem('dataPengajuan');
}
</script>
@endsection