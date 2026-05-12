<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\SuratCategory;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SuratController extends Controller
{
    public function index()
    {
        $surats = Surat::with(['category', 'user'])->latest()->paginate(15);
        return view('surat.index', compact('surats'));
    }

    public function create()
    {
        $categories = SuratCategory::where('is_active', true)->get();
        return view('surat.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:surat_categories,id',
            'perihal' => 'required|string|max:255',
            'isi_surat' => 'nullable|string',
            'nama_pemohon' => 'nullable|string|max:255',
            'nik_pemohon' => 'nullable|string|max:16',
            'alamat_pemohon' => 'nullable|string',
            'tanggal_surat' => 'required|date',
            'status' => 'nullable|in:draft,diproses,selesai',
            'file_lampiran' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['nomor_surat'] = $this->generateNomorSurat($validated['category_id']);
        $validated['jenis'] = 'keluar';
        $validated['status'] = $validated['status'] ?? 'selesai';

        if ($request->hasFile('file_lampiran')) {
            $validated['file_lampiran'] = $request->file('file_lampiran')->store('lampiran', 'public');
        }

        $surat = Surat::create($validated);

        return redirect()->route('surat.show', $surat)->with('success', 'Surat berhasil dibuat. Anda bisa langsung mencetak PDF.');
    }

    public function show(Surat $surat)
    {
        $surat->load(['category', 'user']);
        return view('surat.show', compact('surat'));
    }

    public function edit(Surat $surat)
    {
        $categories = SuratCategory::where('is_active', true)->get();
        return view('surat.edit', compact('surat', 'categories'));
    }

    public function update(Request $request, Surat $surat)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:surat_categories,id',
            'perihal' => 'required|string|max:255',
            'isi_surat' => 'nullable|string',
            'nama_pemohon' => 'nullable|string|max:255',
            'nik_pemohon' => 'nullable|string|max:16',
            'alamat_pemohon' => 'nullable|string',
            'tanggal_surat' => 'required|date',
            'status' => 'required|in:draft,diproses,selesai,ditolak',
            'file_lampiran' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
        ]);

        if ($request->hasFile('file_lampiran')) {
            $validated['file_lampiran'] = $request->file('file_lampiran')->store('lampiran', 'public');
        }

        $surat->update($validated);

        return redirect()->route('surat.index')->with('success', 'Surat berhasil diperbarui.');
    }

    public function destroy(Surat $surat)
    {
        $surat->delete();
        return redirect()->route('surat.index')->with('success', 'Surat berhasil dihapus.');
    }

    public function cetak(Surat $surat)
    {
        $surat->load(['category.template', 'user']);
        $setting = \App\Models\SuratSetting::getInstance();

        // Tanggal dalam bahasa Indonesia
        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $tgl = $surat->tanggal_surat;
        $tanggalSurat = $tgl->day . ' ' . $bulanIndo[$tgl->month] . ' ' . $tgl->year;

        // Ambil template body jika ada
        $template = $surat->category->template ?? null;
        $bodyContent = '';
        $penutup = 'Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.';

        if ($template && $template->body_template) {
            $bodyContent = str_replace(
                ['{nama_pemohon}', '{nik_pemohon}', '{alamat_pemohon}', '{perihal}', '{isi_surat}', '{nomor_surat}', '{tanggal_surat}', '{nama_desa}', '{nama_kepala_desa}', '{nip_kepala_desa}', '{jabatan_ttd}'],
                [$surat->nama_pemohon ?? '-', $surat->nik_pemohon ?? '-', $surat->alamat_pemohon ?? '-', $surat->perihal ?? '', $surat->isi_surat ?? '', $surat->nomor_surat, $tanggalSurat, $setting->nama_desa, $setting->nama_kepala_desa, $setting->nip_kepala_desa ?? '', $setting->jabatan_ttd],
                $template->body_template
            );
            if ($template->penutup) {
                $penutup = $template->penutup;
            }
        } else {
            $bodyContent = "Yang bertanda tangan di bawah ini, {$setting->jabatan_ttd}, menerangkan bahwa:";
            $bodyContent .= "\n\nNama Lengkap : {$surat->nama_pemohon}";
            if ($surat->nik_pemohon) {
                $bodyContent .= "\nNIK : {$surat->nik_pemohon}";
            }
            if ($surat->alamat_pemohon) {
                $bodyContent .= "\nAlamat : {$surat->alamat_pemohon}";
            }
            if ($surat->isi_surat) {
                $bodyContent .= "\n\n{$surat->isi_surat}";
            }
        }

        // Parse body menjadi paragraf per baris
        $bodyParagraphs = array_filter(explode("\n", $bodyContent), function ($line) {
            return true; // keep all lines including empty for spacing
        });
        $bodyParagraphs = array_values(explode("\n", $bodyContent));

        $pdf = Pdf::loadView('surat.pdf', compact('surat', 'setting', 'bodyParagraphs', 'penutup', 'tanggalSurat'));
        $pdf->setPaper('A4', 'portrait');

        $filename = 'Surat_' . str_replace('/', '-', $surat->nomor_surat) . '.pdf';

        return $pdf->stream($filename);
    }

    private function generateNomorSurat(int $categoryId): string
    {
        $category = SuratCategory::find($categoryId);
        $count = Surat::where('category_id', $categoryId)->whereYear('created_at', now()->year)->count() + 1;
        $romawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

        return sprintf('%03d/%s/%s/%d', $count, $category->kode ?? 'UM', $romawi[now()->month], now()->year);
    }
}
