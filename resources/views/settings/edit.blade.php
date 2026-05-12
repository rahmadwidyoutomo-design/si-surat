@extends('layouts.app')

@section('title', 'Pengaturan Surat')

@section('content')
<form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="row g-4">
        {{-- KOP SURAT --}}
        <div class="col-md-7">
            <div class="card">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-building"></i> Kop Surat (Header)</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Kabupaten/Kota <span class="text-danger">*</span></label>
                            <input type="text" name="nama_kabupaten" class="form-control" value="{{ old('nama_kabupaten', $setting->nama_kabupaten) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Kecamatan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_kecamatan" class="form-control" value="{{ old('nama_kecamatan', $setting->nama_kecamatan) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Nama Desa <span class="text-danger">*</span></label>
                            <input type="text" name="nama_desa" class="form-control" value="{{ old('nama_desa', $setting->nama_desa) }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Alamat Desa <span class="text-danger">*</span></label>
                            <input type="text" name="alamat_desa" class="form-control" value="{{ old('alamat_desa', $setting->alamat_desa) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kode Pos</label>
                            <input type="text" name="kode_pos" class="form-control" value="{{ old('kode_pos', $setting->kode_pos) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $setting->telepon) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Desa</label>
                            <input type="text" name="email_desa" class="form-control" value="{{ old('email_desa', $setting->email_desa) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Logo Desa</label>
                            <input type="file" name="logo" class="form-control" accept="image/png,image/jpeg">
                            @if($setting->logo)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo" style="height: 60px;">
                                    <small class="text-muted d-block">Logo saat ini</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TANDA TANGAN --}}
        <div class="col-md-5">
            <div class="card">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-pen"></i> Tanda Tangan</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama Kepala Desa <span class="text-danger">*</span></label>
                            <input type="text" name="nama_kepala_desa" class="form-control" value="{{ old('nama_kepala_desa', $setting->nama_kepala_desa) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">NIP Kepala Desa</label>
                            <input type="text" name="nip_kepala_desa" class="form-control" value="{{ old('nip_kepala_desa', $setting->nip_kepala_desa) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Jabatan (untuk TTD) <span class="text-danger">*</span></label>
                            <input type="text" name="jabatan_ttd" class="form-control" value="{{ old('jabatan_ttd', $setting->jabatan_ttd) }}" required>
                            <small class="text-muted">Contoh: Kepala Desa, An. Kepala Desa Sukadamai</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PREVIEW --}}
            <div class="card mt-3">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-eye"></i> Preview TTD</h6>
                </div>
                <div class="card-body text-center" style="font-family: 'Times New Roman', serif;">
                    <p class="mb-0">{{ $setting->nama_desa }}, ................</p>
                    <p class="mb-4">{{ $setting->jabatan_ttd }}</p>
                    <br><br>
                    <p class="mb-0"><strong><u>{{ $setting->nama_kepala_desa }}</u></strong></p>
                    @if($setting->nip_kepala_desa)
                        <p class="mb-0"><small>NIP. {{ $setting->nip_kepala_desa }}</small></p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Pengaturan</button>
    </div>
</form>
@endsection
