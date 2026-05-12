@extends('layouts.app')

@section('title', 'Buat Surat Baru')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h6 class="mb-0"><i class="bi bi-plus-circle"></i> Buat Surat Baru</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('surat.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Kategori Surat <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_surat" class="form-control @error('tanggal_surat') is-invalid @enderror" value="{{ old('tanggal_surat', date('Y-m-d')) }}" required>
                    @error('tanggal_surat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="selesai" {{ old('status', 'selesai') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="diproses" {{ old('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Perihal <span class="text-danger">*</span></label>
                    <input type="text" name="perihal" class="form-control @error('perihal') is-invalid @enderror" value="{{ old('perihal') }}" placeholder="Perihal surat" required>
                    @error('perihal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nama Pemohon</label>
                    <input type="text" name="nama_pemohon" class="form-control @error('nama_pemohon') is-invalid @enderror" value="{{ old('nama_pemohon') }}" placeholder="Nama lengkap">
                    @error('nama_pemohon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">NIK Pemohon</label>
                    <input type="text" name="nik_pemohon" class="form-control @error('nik_pemohon') is-invalid @enderror" value="{{ old('nik_pemohon') }}" placeholder="16 digit NIK" maxlength="16">
                    @error('nik_pemohon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">File Lampiran</label>
                    <input type="file" name="file_lampiran" class="form-control @error('file_lampiran') is-invalid @enderror" accept=".pdf,.doc,.docx,.jpg,.png">
                    @error('file_lampiran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="text-muted">Max 5MB (PDF, DOC, JPG, PNG)</small>
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat Pemohon</label>
                    <textarea name="alamat_pemohon" class="form-control" rows="2" placeholder="Alamat lengkap pemohon">{{ old('alamat_pemohon') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Isi Surat / Keterangan</label>
                    <textarea name="isi_surat" class="form-control" rows="5" placeholder="Isi atau keterangan surat...">{{ old('isi_surat') }}</textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Surat</button>
                <a href="{{ route('surat.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
