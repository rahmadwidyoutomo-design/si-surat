@extends('layouts.app')

@section('title', 'Template Surat')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h6 class="mb-0"><i class="bi bi-file-earmark-text"></i> Template Surat per Kategori</h6>
        <small class="text-muted">Edit template body surat untuk masing-masing kategori. Gunakan variabel yang tersedia.</small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kategori Surat</th>
                        <th>Kode</th>
                        <th>Template</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $i => $cat)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $cat->nama_kategori }}</td>
                        <td><code>{{ $cat->kode }}</code></td>
                        <td>
                            @if($cat->template)
                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> Sudah diatur</span>
                            @else
                                <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-circle"></i> Belum diatur</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('templates.edit', $cat) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i> Edit Template
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header bg-white">
        <h6 class="mb-0"><i class="bi bi-info-circle"></i> Variabel yang Tersedia</h6>
    </div>
    <div class="card-body">
        <p class="text-muted mb-2">Gunakan variabel berikut di dalam template body surat. Variabel akan otomatis diganti saat cetak PDF.</p>
        <div class="row g-2">
            <div class="col-md-4">
                <table class="table table-sm table-bordered mb-0">
                    <tr><td><code>{nama_pemohon}</code></td><td>Nama pemohon</td></tr>
                    <tr><td><code>{nik_pemohon}</code></td><td>NIK pemohon</td></tr>
                    <tr><td><code>{alamat_pemohon}</code></td><td>Alamat pemohon</td></tr>
                </table>
            </div>
            <div class="col-md-4">
                <table class="table table-sm table-bordered mb-0">
                    <tr><td><code>{perihal}</code></td><td>Perihal surat</td></tr>
                    <tr><td><code>{isi_surat}</code></td><td>Isi/keterangan surat</td></tr>
                    <tr><td><code>{nomor_surat}</code></td><td>Nomor surat</td></tr>
                </table>
            </div>
            <div class="col-md-4">
                <table class="table table-sm table-bordered mb-0">
                    <tr><td><code>{tanggal_surat}</code></td><td>Tanggal surat</td></tr>
                    <tr><td><code>{nama_desa}</code></td><td>Nama desa</td></tr>
                    <tr><td><code>{nama_kepala_desa}</code></td><td>Nama Kades</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
