<?php

namespace App\Http\Controllers;

use App\Models\Projek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjekController extends Controller
{
  public function index()
{
    $projeks = Projek::latest()->get();
    return view('projek.index', compact('projeks'));
}


    public function create()
    {
        return view('projek.create');
    }

   // app/Http/Controllers/ProjekController.php
public function store(Request $request)
{
    $validated = $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'link' => 'nullable|url',
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ]);

    if ($request->hasFile('gambar')) {
        $validated['gambar'] = $request->file('gambar')->store('projek', 'public');
    }

    Projek::create($validated);

    return redirect()->route('projek.index')->with('success', 'Projek berhasil ditambahkan!');
}

    public function edit(Projek $projek)
    {
        return view('projek.edit', compact('projek'));
    }

    public function update(Request $request, Projek $projek)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'link' => 'nullable|url'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            if ($projek->gambar) {
                Storage::disk('public')->delete($projek->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('projek', 'public');
        }

        $projek->update($data);

        return redirect()->route('projek.index')->with('success', 'Projek berhasil diperbarui!');
    }

    public function destroy(Projek $projek)
    {
        if ($projek->gambar) {
            Storage::disk('public')->delete($projek->gambar);
        }
        $projek->delete();

        return redirect()->route('projek.index')->with('success', 'Projek berhasil dihapus!');
    }
}