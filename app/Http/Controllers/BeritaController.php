<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $berita = Berita::orderBy('created_at', 'desc')->paginate(7);
        $cari = $request->get('keyword');
        if ($cari) {
            $berita = Berita::where('judul', 'LIKE', "%$cari%")->paginate(7);
        }

        return view('berita.index', array_merge(compact('berita'), Surat::unreadNavbarData()));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('berita.create', Surat::unreadNavbarData());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $judul = $request->get('judul');
        $berita = new Berita;
        $berita->judul = $judul;
        $berita->slug = str::slug($judul, '-');
        $berita->content = ($request->get('content'));
        $berita->user_id = Auth::user()->id;
        if ($request->file('gambar')) {
            $file = $request->file('gambar')->store('gambar', 'public');
            $berita->gambar = $file;
        }
        $berita->save();

        return redirect()->route('beritaindex');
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
        $berita = Berita::where('slug', $slug)->first();

        return view('berita.edit', array_merge(compact('berita'), Surat::unreadNavbarData()));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $slug)
    {
        $judul = $request->get('judul');
        $berita = Berita::where('slug', $slug)->first();
        $berita->judul = $judul;
        $berita->slug = str::slug($judul);
        $berita->content = ($request->get('content'));
        if ($request->file('gambar')) {
            if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $file = $request->file('gambar')->store('gambar', 'public');
            $berita->gambar = $file;
        }
        $berita->save();

        return redirect()->route('beritaindex');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($slug)
    {
        $berita = Berita::where('slug', $slug)->first();
        if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
            Storage::disk('public')->delete($berita->gambar);
        }
        $berita->delete();

        return redirect()->route('beritaindex');
    }
}
