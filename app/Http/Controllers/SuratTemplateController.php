<?php

namespace App\Http\Controllers;

use App\Models\SuratCategory;
use App\Models\SuratTemplate;
use Illuminate\Http\Request;

class SuratTemplateController extends Controller
{
    public function index()
    {
        $categories = SuratCategory::with('template')->where('is_active', true)->get();
        return view('templates.index', compact('categories'));
    }

    public function edit(SuratCategory $category)
    {
        $template = SuratTemplate::firstOrNew(['category_id' => $category->id]);
        return view('templates.edit', compact('category', 'template'));
    }

    public function update(Request $request, SuratCategory $category)
    {
        $validated = $request->validate([
            'body_template' => 'required|string',
            'penutup' => 'nullable|string',
        ]);

        SuratTemplate::updateOrCreate(
            ['category_id' => $category->id],
            $validated
        );

        return redirect()->route('templates.index')->with('success', 'Template surat "' . $category->nama_kategori . '" berhasil disimpan.');
    }
}
