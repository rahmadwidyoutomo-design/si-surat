<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Http\Request;

class SuratMasukController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $suratMasuks = SuratMasuk::with(['penerima', 'penginput'])->latest()->paginate(15);
        } else {
            $suratMasuks = SuratMasuk::with(['penerima', 'penginput'])
                ->where('ditujukan_kepada', $user->id)
                ->latest()->paginate(15);
        }

        return view('surat-masuk.index', compact('suratMasuks'));
    }

    public function create()
    {
        $users = User::where('role', '!=', 'admin')->get();
        return view('surat-masuk.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'asal_surat' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'tanggal_surat' => 'required|date',
            'tanggal_diterima' => 'required|date',
            'ditujukan_kepada' => 'required|exists:users,id',
            'keterangan' => 'nullable|string',
            'file_surat' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
        ]);

        $validated['diinput_oleh'] = auth()->id();

        if ($request->hasFile('file_surat')) {
            $validated['file_surat'] = $request->file('file_surat')->store('surat-masuk', 'public');
        }

        SuratMasuk::create($validated);

        return redirect()->route('surat-masuk.index')->with('success', 'Surat masuk berhasil ditambahkan.');
    }

    public function show(SuratMasuk $suratMasuk)
    {
        if (!auth()->user()->isAdmin() && $suratMasuk->ditujukan_kepada !== auth()->id()) {
            abort(403);
        }

        $suratMasuk->load(['penerima', 'penginput']);

        if ($suratMasuk->ditujukan_kepada === auth()->id() && $suratMasuk->status === 'belum_dibaca') {
            $suratMasuk->update(['status' => 'dibaca']);
        }

        return view('surat-masuk.show', compact('suratMasuk'));
    }

    public function destroy(SuratMasuk $suratMasuk)
    {
        $suratMasuk->delete();
        return redirect()->route('surat-masuk.index')->with('success', 'Surat masuk berhasil dihapus.');
    }
}
