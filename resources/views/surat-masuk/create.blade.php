@extends('layouts.app')

@section('title', 'Input Surat Masuk')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h6 class="mb-0"><i class="bi bi-envelope-plus"></i> Input Surat Masuk</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('surat-masuk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nomor Surat <span class="text-danger">*</span></label>
                    <input type="text" name="nomor_surat" class="form-control @error('nomor_surat') is-invalid @enderror" value="{{ old('nomor_surat') }}" placeholder="Nomor surat masuk" required>
                    @error('nomor_surat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Asal Surat <span class="text-danger">*</span></label>
                    <input type="text" name="asal_surat" class="form-control @error('asal_surat') is-invalid @enderror" value="{{ old('asal_surat') }}" placeholder="Instansi/pengirim" required>
                    @error('asal_surat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Perihal <span class="text-danger">*</span></label>
                    <input type="text" name="perihal" class="form-control @error('perihal') is-invalid @enderror" value="{{ old('perihal') }}" placeholder="Perihal surat" required>
                    @error('perihal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_surat" class="form-control @error('tanggal_surat') is-invalid @enderror" value="{{ old('tanggal_surat') }}" required>
                    @error('tanggal_surat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Diterima <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_diterima" class="form-control @error('tanggal_diterima') is-invalid @enderror" value="{{ old('tanggal_diterima', date('Y-m-d')) }}" required>
                    @error('tanggal_diterima') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ditujukan Kepada <span class="text-danger">*</span></label>
                    <select name="ditujukan_kepada" class="form-select @error('ditujukan_kepada') is-invalid @enderror" required>
                        <option value="">-- Pilih Penerima --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('ditujukan_kepada') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ ucfirst(str_replace('_', ' ', $user->role)) }})
                            </option>
                        @endforeach
                    </select>
                    @error('ditujukan_kepada') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">File Surat</label>
                    <input type="file" name="file_surat" class="form-control @error('file_surat') is-invalid @enderror" accept=".pdf,.doc,.docx,.jpg,.png">
                    @error('file_surat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="text-muted">Max 5MB (PDF, DOC, JPG, PNG)</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Keterangan tambahan">{{ old('keterangan') }}</textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan Surat Masuk</button>
                <a href="{{ route('surat-masuk.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
