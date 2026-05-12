@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card primary p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total Surat</h6>
                    <h3 class="mb-0">{{ $data['totalSurat'] }}</h3>
                </div>
                <i class="bi bi-envelope fs-1 text-primary opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card success p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Surat Masuk</h6>
                    <h3 class="mb-0">{{ $data['totalSuratMasuk'] }}</h3>
                </div>
                <i class="bi bi-envelope-open fs-1 text-success opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card warning p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Surat Bulan Ini</h6>
                    <h3 class="mb-0">{{ $data['suratBulanIni'] }}</h3>
                </div>
                <i class="bi bi-calendar-event fs-1 text-warning opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card info p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total Pengguna</h6>
                    <h3 class="mb-0">{{ $data['totalUser'] }}</h3>
                </div>
                <i class="bi bi-people fs-1 text-purple opacity-50"></i>
            </div>
        </div>
    </div>
</div>

@if(isset($data['suratMasukBelumDibaca']) && $data['suratMasukBelumDibaca'] > 0)
<div class="alert alert-info">
    <i class="bi bi-info-circle"></i> Anda memiliki <strong>{{ $data['suratMasukBelumDibaca'] }}</strong> surat masuk yang belum dibaca.
    <a href="{{ route('surat-masuk.index') }}" class="alert-link">Lihat sekarang</a>
</div>
@endif

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-clock-history"></i> Surat Terbaru</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No. Surat</th>
                                <th>Perihal</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Surat::with('category')->latest()->take(5)->get() as $surat)
                            <tr>
                                <td><small>{{ $surat->nomor_surat }}</small></td>
                                <td>{{ Str::limit($surat->perihal, 30) }}</td>
                                <td><span class="badge bg-light text-dark">{{ $surat->category->nama_kategori ?? '-' }}</span></td>
                                <td><small>{{ $surat->tanggal_surat->format('d/m/Y') }}</small></td>
                                <td>
                                    @switch($surat->status)
                                        @case('draft') <span class="badge bg-secondary">Draft</span> @break
                                        @case('diproses') <span class="badge bg-warning">Diproses</span> @break
                                        @case('selesai') <span class="badge bg-success">Selesai</span> @break
                                        @case('ditolak') <span class="badge bg-danger">Ditolak</span> @break
                                    @endswitch
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">Belum ada surat</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-lightning"></i> Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('surat.create') }}" class="btn btn-primary w-100 mb-2">
                    <i class="bi bi-plus-circle"></i> Buat Surat Baru
                </a>
                @if(auth()->user()->isAdmin())
                <a href="{{ route('surat-masuk.create') }}" class="btn btn-success w-100 mb-2">
                    <i class="bi bi-envelope-plus"></i> Input Surat Masuk
                </a>
                <a href="{{ route('users.create') }}" class="btn btn-info w-100 mb-2 text-white">
                    <i class="bi bi-person-plus"></i> Tambah Pengguna
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
