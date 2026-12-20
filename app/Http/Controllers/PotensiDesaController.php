<?php

namespace App\Http\Controllers;

use App\Models\Potensi_desa;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PotensiDesaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $potensi_desa = Potensi_desa::orderBy('judul', 'desc')->paginate(7);
        $cari = $request->get('keyword');
        if ($cari) {
            $potensi_desa = Potensi_desa::where('judul', 'LIKE', "%$cari%")->paginate(7);
        }

        return view('potensi_desa.index', array_merge(compact('potensi_desa'), Surat::unreadNavbarData()));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('potensi_desa.create', Surat::unreadNavbarData());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $judul = $request->get('judul');
        $potensi_desa = new Potensi_desa();
        $potensi_desa->judul = $judul;
        $potensi_desa->slug = str::slug($judul, '-');
        $potensi_desa->content = ($request->get('content'));
        if ($request->file('gambar')) {
            $file = $request->file('gambar')->store('gambar', 'public');
            $potensi_desa->gambar = $file;
        }
        $potensi_desa->save();

        return redirect()->route('potensi_desaindex');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($slug)
    {
        $potensi_desa = Potensi_desa::where('slug', $slug)->first();

        return view('potensi_desa.edit', array_merge(compact('potensi_desa'), Surat::unreadNavbarData()));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $slug)
    {
        $judul = $request->get('judul');
        $potensi_desa = Potensi_desa::where('slug', $slug)->first();
        $potensi_desa->judul = $judul;
        $potensi_desa->slug = str::slug($judul);
        $potensi_desa->content = ($request->get('content'));
        if ($request->file('gambar')) {
            if ($potensi_desa->gambar && Storage::disk('public')->exists($potensi_desa->gambar)) {
                Storage::disk('public')->delete($potensi_desa->gambar);
            }
            $file = $request->file('gambar')->store('gambar', 'public');
            $potensi_desa->gambar = $file;
        }
        $potensi_desa->save();

        return redirect()->route('potensi_desaindex');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($slug)
    {
        $potensi_desa = Potensi_desa::where('slug', $slug)->first();
        if ($potensi_desa->gambar && Storage::disk('public')->exists($potensi_desa->gambar)) {
            Storage::disk('public')->delete($potensi_desa->gambar);
        }
        $potensi_desa->delete();

        return redirect()->route('potensi_desaindex');
    }
}
