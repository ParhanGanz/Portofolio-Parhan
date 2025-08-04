<?php

namespace App\Http\Controllers;

use App\Models\Informasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InformasiController extends Controller
{
    public function index()
    {
        $informasi = Informasi::all();
        return view('informasi.index', compact('informasi'));
    }

    public function create()
    {
        return view('informasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'status' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'telepon' => 'required',
            'email' => 'required|email',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto_informasi', 'public');
        }

        Informasi::create($data);

        return redirect()->route('informasi.index')->with('success', 'Data berhasil disimpan.');
    }

    public function edit(Informasi $informasi)
    {
        return view('informasi.edit', compact('informasi'));
    }

    public function update(Request $request, Informasi $informasi)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'status' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'telepon' => 'required',
            'email' => 'required|email',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            if ($informasi->foto) {
                Storage::disk('public')->delete($informasi->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto_informasi', 'public');
        }

        $informasi->update($data);

        return redirect()->route('informasi.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(Informasi $informasi)
    {
        if ($informasi->foto) {
            Storage::disk('public')->delete($informasi->foto);
        }
        $informasi->delete();
        return redirect()->route('informasi.index')->with('success', 'Data berhasil dihapus.');
    }
}