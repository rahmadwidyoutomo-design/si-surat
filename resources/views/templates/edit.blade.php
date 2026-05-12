@extends('layouts.app')

@section('title', 'Edit Template: ' . $category->nama_kategori)

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-pencil"></i> Edit Template: {{ $category->nama_kategori }}</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('templates.update', $category) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Body Surat <span class="text-danger">*</span></label>
                        <textarea name="body_template" class="form-control @error('body_template') is-invalid @enderror" rows="15" required placeholder="Tulis isi template surat di sini...">{{ old('body_template', $template->body_template) }}</textarea>
                        @error('body_template') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Gunakan variabel seperti <code>{nama_pemohon}</code>, <code>{nik_pemohon}</code>, dll. Lihat panel kanan untuk daftar lengkap.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Penutup Surat</label>
                        <textarea name="penutup" class="form-control" rows="3" placeholder="Demikian surat ini dibuat...">{{ old('penutup', $template->penutup ?? 'Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Template</button>
                    <a href="{{ route('templates.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-code-slash"></i> Variabel</h6>
            </div>
            <div class="card-body">
                <p class="text-muted small">Klik untuk menyalin variabel:</p>
                <div class="d-flex flex-wrap gap-1">
                    <button type="button" class="btn btn-sm btn-outline-secondary var-btn" data-var="{nama_pemohon}">{nama_pemohon}</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary var-btn" data-var="{nik_pemohon}">{nik_pemohon}</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary var-btn" data-var="{alamat_pemohon}">{alamat_pemohon}</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary var-btn" data-var="{perihal}">{perihal}</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary var-btn" data-var="{isi_surat}">{isi_surat}</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary var-btn" data-var="{nomor_surat}">{nomor_surat}</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary var-btn" data-var="{tanggal_surat}">{tanggal_surat}</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary var-btn" data-var="{nama_desa}">{nama_desa}</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary var-btn" data-var="{nama_kepala_desa}">{nama_kepala_desa}</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary var-btn" data-var="{nip_kepala_desa}">{nip_kepala_desa}</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary var-btn" data-var="{jabatan_ttd}">{jabatan_ttd}</button>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-lightbulb"></i> Contoh Template</h6>
            </div>
            <div class="card-body small">
                <p class="text-muted">Contoh untuk Surat Keterangan Domisili:</p>
                <pre class="bg-light p-2 rounded" style="font-size: 11px; white-space: pre-wrap;">Dengan ini Kepala Desa {nama_desa}, menerangkan dengan sebenarnya bahwa:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Berdasarkan permohonannya serta catatan kependudukan yang ada di kantor kami, nama tersebut benar berdomisili di alamat tersebut di atas.

Surat Keterangan ini diberikan untuk keperluan: {isi_surat}</pre>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.var-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const textarea = document.querySelector('textarea[name="body_template"]');
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const text = textarea.value;
        const varText = this.dataset.var;
        textarea.value = text.substring(0, start) + varText + text.substring(end);
        textarea.selectionStart = textarea.selectionEnd = start + varText.length;
        textarea.focus();
    });
});
</script>
@endpush
@endsection
