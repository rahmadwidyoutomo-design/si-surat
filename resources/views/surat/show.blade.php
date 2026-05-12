@extends('layouts.app')

@section('title', 'Detail Surat')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-file-text"></i> Detail Surat</h6>
        <div>
            <a href="{{ route('surat.cetak', $surat) }}" target="_blank" class="btn btn-sm btn-danger">
                <i class="bi bi-file-pdf"></i> Cetak PDF
            </a>
            <a href="{{ route('surat.edit', $surat) }}" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('surat.index') }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <strong>Nomor Surat:</strong>
                <p>{{ $surat->nomor_surat }}</p>
            </div>
            <div class="col-md-6">
                <strong>Kategori:</strong>
                <p>{{ $surat->category->nama_kategori }}</p>
            </div>
            <div class="col-md-6">
                <strong>Tanggal Surat:</strong>
                <p>{{ $surat->tanggal_surat->format('d F Y') }}</p>
            </div>
            <div class="col-md-6">
                <strong>Status:</strong>
                <p>
                    @switch($surat->status)
                        @case('draft') <span class="badge bg-secondary">Draft</span> @break
                        @case('diproses') <span class="badge bg-warning">Diproses</span> @break
                        @case('selesai') <span class="badge bg-success">Selesai</span> @break
                        @case('ditolak') <span class="badge bg-danger">Ditolak</span> @break
                    @endswitch
                </p>
            </div>
            <div class="col-12">
                <strong>Perihal:</strong>
                <p>{{ $surat->perihal }}</p>
            </div>
            @if($surat->nama_pemohon)
            <div class="col-md-4">
                <strong>Nama Pemohon:</strong>
                <p>{{ $surat->nama_pemohon }}</p>
            </div>
            @endif
            @if($surat->nik_pemohon)
            <div class="col-md-4">
                <strong>NIK Pemohon:</strong>
                <p>{{ $surat->nik_pemohon }}</p>
            </div>
            @endif
            @if($surat->alamat_pemohon)
            <div class="col-12">
                <strong>Alamat Pemohon:</strong>
                <p>{{ $surat->alamat_pemohon }}</p>
            </div>
            @endif
            @if($surat->isi_surat)
            <div class="col-12">
                <strong>Isi Surat:</strong>
                <div class="border rounded p-3 bg-light">{!! nl2br(e($surat->isi_surat)) !!}</div>
            </div>
            @endif
            @if($surat->file_lampiran)
            <div class="col-12">
                <strong>Lampiran:</strong>
                <p><a href="{{ asset('storage/' . $surat->file_lampiran) }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i> Download Lampiran</a></p>
            </div>
            @endif
            <div class="col-12">
                <strong>Dibuat oleh:</strong>
                <p>{{ $surat->user->name }} - {{ $surat->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
