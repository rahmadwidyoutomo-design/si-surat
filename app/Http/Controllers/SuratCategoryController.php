<?php

namespace App\Http\Controllers;

use App\Models\SuratCategory;
use Illuminate\Http\Request;

class SuratCategoryController extends Controller
{
    public function index()
    {
        $categories = SuratCategory::withCount('surats')->latest()->paginate(15);
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'kode' => 'nullable|string|max:20',
            'deskripsi' => 'nullable|string',
        ]);

        SuratCategory::create($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori surat berhasil ditambahkan.');
    }

    public function edit(SuratCategory $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, SuratCategory $category)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'kode' => 'nullable|string|max:20',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori surat berhasil diperbarui.');
    }

    public function destroy(SuratCategory $category)
    {
        if ($category->surats()->count() > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki surat.');
        }

        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Kategori surat berhasil dihapus.');
    }
}
