<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function index()
    {
        $languages = Language::orderBy('sort_order')->get();
        return view('admin.languages.index', compact('languages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:5|unique:languages',
            'name' => 'required|string|max:255',
            'flag_icon' => 'nullable|string|max:10',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
            'sort_order' => 'integer',
        ]);

        if ($validated['is_default'] ?? false) {
            Language::where('is_default', true)->update(['is_default' => false]);
        }

        Language::create($validated);

        return redirect()->route('admin.languages.index')
            ->with('success', 'Dil başarıyla eklendi.');
    }

    public function update(Request $request, Language $language)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'flag_icon' => 'nullable|string|max:10',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
            'sort_order' => 'integer',
        ]);

        if ($validated['is_default'] ?? false) {
            Language::where('id', '!=', $language->id)
                ->where('is_default', true)
                ->update(['is_default' => false]);
        }

        $language->update($validated);

        return redirect()->route('admin.languages.index')
            ->with('success', 'Dil başarıyla güncellendi.');
    }

    public function toggleActive(Language $language)
    {
        if ($language->is_default && $language->is_active) {
            return back()->with('error', 'Varsayılan dil devre dışı bırakılamaz.');
        }

        $language->update(['is_active' => !$language->is_active]);

        return back()->with('success', 'Dil durumu güncellendi.');
    }

    public function updateOrder(Request $request)
    {
        $order = $request->input('order', []);
        
        foreach ($order as $index => $id) {
            Language::where('id', $id)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }

    public function destroy(Language $language)
    {
        if ($language->is_default) {
            return back()->with('error', 'Varsayılan dil silinemez.');
        }

        $language->delete();

        return redirect()->route('admin.languages.index')
            ->with('success', 'Dil başarıyla silindi.');
    }
}
