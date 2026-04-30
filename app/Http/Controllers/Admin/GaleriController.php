<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    // UNTUK HALAMAN DEPAN (GALERI.BLADE.PHP)
    public function indexFront()
    {
        $galeries = Gallery::latest()->get();
        return view('galeri', compact('galeries'));
    }

    // --- SISANYA UNTUK ADMIN ---
    public function index()
    {
        $galeries = Gallery::latest()->get();
        return view('admin.galeri.index', compact('galeries'));
    }

    public function create() { return view('admin.galeri.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'foto'  => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        $foto = $request->file('foto');
        $namaFoto = $foto->hashName();
        $foto->storeAs('galeri', $namaFoto, 'public');

        Gallery::create([
            'judul' => $request->judul,
            'foto'  => $namaFoto,
        ]);

        return redirect()->route('galeri.index')->with('success', 'Foto berhasil ditambahkan!');
    }

    public function show($id)
    {
        $galeri = Gallery::findOrFail($id);
        return view('admin.galeri.show', compact('galeri'));
    }

    public function edit($id)
    {
        $galeri = Gallery::findOrFail($id);
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'foto'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        if ($request->hasFile('foto')) {
            if ($gallery->foto) {
                Storage::disk('public')->delete('galeri/' . $gallery->foto);
            }
            $foto = $request->file('foto');
            $namaFoto = $foto->hashName();
            $foto->storeAs('galeri', $namaFoto, 'public');
            $gallery->foto = $namaFoto;
        }

        $gallery->judul = $request->judul;
        $gallery->save();

        return redirect()->route('galeri.index')->with('success', 'Foto berhasil diupdate!');
    }

    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);
        if ($gallery->foto) {
            Storage::disk('public')->delete('galeri/' . $gallery->foto);
        }
        $gallery->delete();

        return redirect()->route('galeri.index')->with('success', 'Foto berhasil dihapus!');
    }
}