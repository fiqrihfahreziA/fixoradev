
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Database Manager</h3>
        <p class="text-muted">Kelola backup dan mirror database SIMRS.</p>
    </div>

    @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Backup Database</h5>
                    <p class="text-muted">
                        Membuat file SQL sebagai cadangan database utama.
                    </p>

                    <span class="badge bg-success mb-3">
                        Database: {{ $sourceDatabase }}
                    </span>

                    <form method="POST" action="{{ route('admin.database.backup') }}"
                          onsubmit="return confirm('Buat backup database utama sekarang?')">
                        @csrf
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-database me-1"></i>
                            Backup Database
                        </button>
                    </form>

                    <small class="d-block text-muted mt-3">
                        Backup disimpan di penyimpanan privat server.
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Mirror Database</h5>
                    <p class="text-muted">
                        Menyalin database utama ke database mirror.
                    </p>

                    <span class="badge bg-success mb-3">
                        Sumber: {{ $sourceDatabase }}
                    </span>
                    <span class="badge bg-warning text-dark mb-3">
                        Target: {{ $mirrorDatabase }}
                    </span>

                    <form method="POST" action="{{ route('admin.database.mirror') }}"
                          onsubmit="return confirm('PERHATIAN: Isi tabel database mirror akan diperbarui dari database utama. Lanjutkan?')">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-sync-alt me-1"></i>
                            Mirror Database
                        </button>
                    </form>

                    <small class="d-block text-muted mt-3">
                        Sistem membuat backup database utama sebelum proses mirror.
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Riwayat Backup</h5>

            @if(count($backups))
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nama File</th>
                                <th>Tanggal</th>
                                <th>Ukuran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($backups as $backup)
                                <tr>
                                    <td>{{ $backup['filename'] }}</td>
                                    <td>{{ $backup['date'] }}</td>
                                    <td>{{ number_format($backup['size'] / 1024, 2) }} KB</td>
                                    <td>
                                        <a href="{{ route('admin.database.download', ['filename' => $backup['filename']]) }}"
                                           class="btn btn-sm btn-success">
                                            <i class="fas fa-download"></i> Unduh
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0">Belum ada file backup.</p>
            @endif
        </div>
    </div>

</div>
@endsection
