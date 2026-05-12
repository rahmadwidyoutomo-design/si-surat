@extends('layouts.app')

@section('title', 'Surat Masuk')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-envelope-open"></i> Daftar Surat Masuk</h6>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('surat-masuk.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle"></i> Input Surat Masuk
        </a>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nomor Surat</th>
                        <th>Asal Surat</th>
                        <th>Perihal</th>
                        <th>Ditujukan Kepada</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suratMasuks as $i => $sm)
                    <tr class="{{ $sm->status === 'belum_dibaca' && $sm->ditujukan_kepada === auth()->id() ? 'table-warning' : '' }}">
                        <td>{{ $suratMasuks->firstItem() + $i }}</td>
                        <td><small class="fw-semibold">{{ $sm->nomor_surat }}</small></td>
                        <td>{{ $sm->asal_surat }}</td>
                        <td>{{ Str::limit($sm->perihal, 35) }}</td>
                        <td><span class="badge bg-info text-dark">{{ $sm->penerima->name }}</span></td>
                        <td>{{ $sm->tanggal_diterima->format('d/m/Y') }}</td>
                        <td>
                            @switch($sm->status)
                                @case('belum_dibaca') <span class="badge bg-warning">Belum Dibaca</span> @break
                                @case('dibaca') <span class="badge bg-primary">Dibaca</span> @break
                                @case('ditindaklanjuti') <span class="badge bg-success">Ditindaklanjuti</span> @break
                            @endswitch
                        </td>
                        <td>
                            <a href="{{ route('surat-masuk.show', $sm) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            @if(auth()->user()->isAdmin())
                            <form action="{{ route('surat-masuk.destroy', $sm) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada surat masuk</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($suratMasuks->hasPages())
    <div class="card-footer bg-white">
        {{ $suratMasuks->links() }}
    </div>
    @endif
</div>
@endsection
