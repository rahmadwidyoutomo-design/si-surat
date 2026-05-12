@extends('layouts.app')

@section('title', 'Edit Surat')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h6 class="mb-0"><i class="bi bi-pencil"></i> Edit Surat</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('surat.update', $surat) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Nomor Surat</label>
                    <input type="text" class="form-control" value="{{ $surat->nomor_surat }}" disabled>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori Surat <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $surat->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="draft" {{ $surat->status == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="diproses" {{ $surat->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ $surat->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="ditolak" {{ $surat->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_surat" class="form-control" value="{{ $surat->tanggal_surat->format('Y-m-d') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">File Lampiran</label>
                    <input type="file" name="file_lampiran" class="form-control" accept=".pdf,.doc,.docx,.jpg,.png">
                    @if($surat->file_lampiran)
                        <small class="text-muted">File saat ini: {{ basename($surat->file_lampiran) }}</small>
                    @endif
                </div>
                <div class="col-12">
                    <label class="form-label">Perihal <span class="text-danger">*</span></label>
                    <input type="text" name="perihal" class="form-control" value="{{ $surat->perihal }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nama Pemohon</label>
                    <input type="text" name="nama_pemohon" class="form-control" value="{{ $surat->nama_pemohon }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">NIK Pemohon</label>
                    <input type="text" name="nik_pemohon" class="form-control" value="{{ $surat->nik_pemohon }}" maxlength="16">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Alamat Pemohon</label>
                    <textarea name="alamat_pemohon" class="form-control" rows="1">{{ $surat->alamat_pemohon }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Isi Surat</label>
                    <textarea name="isi_surat" class="form-control" rows="5">{{ $surat->isi_surat }}</textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Surat</button>
                <a href="{{ route('surat.cetak', $surat) }}" target="_blank" class="btn btn-danger"><i class="bi bi-file-pdf"></i> Cetak PDF</a>
                <a href="{{ route('surat.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
