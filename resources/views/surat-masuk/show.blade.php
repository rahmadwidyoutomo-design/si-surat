@extends('layouts.app')

@section('title', 'Detail Surat Masuk')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-envelope-open"></i> Detail Surat Masuk</h6>
        <a href="{{ route('surat-masuk.index') }}" class="btn btn-sm btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <strong>Nomor Surat:</strong>
                <p>{{ $suratMasuk->nomor_surat }}</p>
            </div>
            <div class="col-md-6">
                <strong>Asal Surat:</strong>
                <p>{{ $suratMasuk->asal_surat }}</p>
            </div>
            <div class="col-12">
                <strong>Perihal:</strong>
                <p>{{ $suratMasuk->perihal }}</p>
            </div>
            <div class="col-md-4">
                <strong>Tanggal Surat:</strong>
                <p>{{ $suratMasuk->tanggal_surat->format('d F Y') }}</p>
            </div>
            <div class="col-md-4">
                <strong>Tanggal Diterima:</strong>
                <p>{{ $suratMasuk->tanggal_diterima->format('d F Y') }}</p>
            </div>
            <div class="col-md-4">
                <strong>Status:</strong>
                <p>
                    @switch($suratMasuk->status)
                        @case('belum_dibaca') <span class="badge bg-warning">Belum Dibaca</span> @break
                        @case('dibaca') <span class="badge bg-primary">Dibaca</span> @break
                        @case('ditindaklanjuti') <span class="badge bg-success">Ditindaklanjuti</span> @break
                    @endswitch
                </p>
            </div>
            <div class="col-md-6">
                <strong>Ditujukan Kepada:</strong>
                <p><span class="badge bg-info text-dark">{{ $suratMasuk->penerima->name }}</span></p>
            </div>
            <div class="col-md-6">
                <strong>Diinput Oleh:</strong>
                <p>{{ $suratMasuk->penginput->name }}</p>
            </div>
            @if($suratMasuk->keterangan)
            <div class="col-12">
                <strong>Keterangan:</strong>
                <p>{{ $suratMasuk->keterangan }}</p>
            </div>
            @endif
            @if($suratMasuk->file_surat)
            <div class="col-12">
                <strong>File Surat:</strong>
                <p><a href="{{ asset('storage/' . $suratMasuk->file_surat) }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i> Download File</a></p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
