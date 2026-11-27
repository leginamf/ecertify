<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CmsController extends Controller
{
    public function templates()
    {
        $templates = Template::latest()->get();
        return view('admin.templates.index', compact('templates'));
    }

    public function storeTemplate(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'max:4096'],
        ]);

        $path = $request->file('image')->store('templates', 'public');

        Template::create([
            'name' => $validated['name'],
            'image_path' => $path,
            'is_active' => true,
        ]);

        return back()->with('success', 'Template berhasil ditambahkan.');
    }

    public function toggleTemplate(Template $template)
    {
        $template->update([
            'is_active' => ! $template->is_active,
        ]);

        return back()->with('success', 'Status template diperbarui.');
    }

    public function destroyTemplate(Template $template)
    {
        if (! empty($template->image_path) && Storage::disk('public')->exists($template->image_path)) {
            Storage::disk('public')->delete($template->image_path);
        }

        $template->delete();

        return back()->with('success', 'Template berhasil dihapus.');
    }
}
