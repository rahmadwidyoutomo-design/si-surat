@extends('layouts.app')

@section('title', 'Surat Keluar')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-envelope"></i> Daftar Surat Keluar</h6>
        <a href="{{ route('surat.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Buat Surat
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nomor Surat</th>
                        <th>Kategori</th>
                        <th>Perihal</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($surats as $i => $surat)
                    <tr>
                        <td>{{ $surats->firstItem() + $i }}</td>
                        <td><small class="fw-semibold">{{ $surat->nomor_surat }}</small></td>
                        <td><span class="badge bg-light text-dark">{{ $surat->category->nama_kategori }}</span></td>
                        <td>{{ Str::limit($surat->perihal, 40) }}</td>
                        <td>{{ $surat->tanggal_surat->format('d/m/Y') }}</td>
                        <td>
                            @switch($surat->status)
                                @case('draft') <span class="badge bg-secondary">Draft</span> @break
                                @case('diproses') <span class="badge bg-warning">Diproses</span> @break
                                @case('selesai') <span class="badge bg-success">Selesai</span> @break
                                @case('ditolak') <span class="badge bg-danger">Ditolak</span> @break
                            @endswitch
                        </td>
                        <td>
                            <a href="{{ route('surat.show', $surat) }}" class="btn btn-sm btn-outline-info" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('surat.cetak', $surat) }}" target="_blank" class="btn btn-sm btn-outline-danger" title="Cetak PDF">
                                <i class="bi bi-file-pdf"></i>
                            </a>
                            <a href="{{ route('surat.edit', $surat) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if(auth()->user()->isAdmin())
                            <form action="{{ route('surat.destroy', $surat) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus surat ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada surat keluar</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($surats->hasPages())
    <div class="card-footer bg-white">
        {{ $surats->links() }}
    </div>
    @endif
</div>
@endsection
