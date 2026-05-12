<?php

namespace App\Http\Controllers;

use App\Models\SuratSetting;
use Illuminate\Http\Request;

class SuratSettingController extends Controller
{
    public function edit()
    {
        $setting = SuratSetting::getInstance();
        return view('settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_kabupaten' => 'required|string|max:255',
            'nama_kecamatan' => 'required|string|max:255',
            'nama_desa' => 'required|string|max:255',
            'alamat_desa' => 'required|string|max:500',
            'kode_pos' => 'nullable|string|max:10',
            'telepon' => 'nullable|string|max:30',
            'email_desa' => 'nullable|string|max:255',
            'nama_kepala_desa' => 'required|string|max:255',
            'nip_kepala_desa' => 'nullable|string|max:50',
            'jabatan_ttd' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $setting = SuratSetting::getInstance();

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logo', 'public');
        }

        $setting->update($validated);

        return redirect()->route('settings.edit')->with('success', 'Pengaturan surat berhasil disimpan.');
    }
}
