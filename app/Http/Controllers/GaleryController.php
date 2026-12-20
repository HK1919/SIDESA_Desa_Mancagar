<?php

namespace App\Http\Controllers;

use App\Models\Galery;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $galery = Galery::all();

        return view('galery.index', array_merge(compact('galery'), Surat::unreadNavbarData()));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('galery.create', Surat::unreadNavbarData());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nama = $request->get('nama');
        $galery = new Galery();
        $galery->nama = $nama;

        if ($request->file('gambar')) {
            $file = $request->file('gambar')->store('gambar', 'public');
            $galery->gambar = $file;
        }

        $galery->save();

        return redirect()->route('galeryindex');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id_galery)
    {
        $galery = Galery::find($id_galery);
        if ($galery === null) {
            return redirect()->route('galeryindex');
        }

        return view('galery.edit', array_merge(compact('galery'), Surat::unreadNavbarData()));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id_galery)
    {
        $galery = Galery::where('id_galery', $id_galery)->first(); // Sesuaikan kolom primary key
        if ($galery === null) {
            return redirect()->route('galeryindex');
        }

        $galery->nama = $request->get('nama');
        if ($request->file('gambar')) {
            if ($galery->gambar && Storage::disk('public')->exists($galery->gambar)) {
                Storage::disk('public')->delete($galery->gambar);
            }
            $file = $request->file('gambar')->store('gambar', 'public');
            $galery->gambar = $file;
        }

        $galery->save();

        return redirect()->route('galeryindex');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_galery)
    {
        $galery = Galery::where('id_galery', $id_galery)->firstOrFail(); // Sesuaikan kolom primary key
        if ($galery->gambar && Storage::disk('public')->exists($galery->gambar)) {
            Storage::disk('public')->delete($galery->gambar);
        }
        $galery->delete();

        return redirect()->route('galeryindex')->with('success', 'Galeri berhasil dihapus.');
    }
}
