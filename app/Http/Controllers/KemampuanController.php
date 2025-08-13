<?php

namespace App\Http\Controllers;

use App\Models\Kemampuan;
use Illuminate\Http\Request;

class KemampuanController extends Controller
{
    // Menampilkan semua data kemampuan
    public function index()
    {
        $kemampuans = Kemampuan::all();
        return view('kemampuan.index', compact('kemampuans'));
    }

    // Menampilkan form tambah kemampuan
    public function create()
    {
        return view('kemampuan.create');
    }

    // Menyimpan data kemampuan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'tingkat' => 'required|string|max:50',
        ]);

        Kemampuan::create($request->all());

        return redirect()->route('kemampuan.index')
                         ->with('success', 'Kemampuan berhasil ditambahkan.');
    }

    // Menampilkan form edit kemampuan
    public function edit(Kemampuan $kemampuan)
    {
        return view('kemampuan.edit', compact('kemampuan'));
    }

    // Memperbarui data kemampuan
    public function update(Request $request, Kemampuan $kemampuan)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'tingkat' => 'required|string|max:50',
        ]);

        $kemampuan->update($request->all());

        return redirect()->route('kemampuan.index')
                         ->with('success', 'Kemampuan berhasil diperbarui.');
    }

    // Menghapus data kemampuan
    public function destroy(Kemampuan $kemampuan)
    {
        $kemampuan->delete();

        return redirect()->route('kemampuan.index')
                         ->with('success', 'Kemampuan berhasil dihapus.');
    }
}