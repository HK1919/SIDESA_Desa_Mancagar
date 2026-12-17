<?php

namespace App\Http\Controllers;

use App\Models\KepalaDesa;
use App\Models\Surat;
use App\Models\Surat_KeteranganDomisili;
use App\Models\Surat_KeteranganUsaha;
use App\Services\SuratDocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KepaladesaControler extends Controller
{
    public function index(Request $request, SuratDocumentService $docService)
    {
        $surat_ktm = Surat::where('is_read', false)->count();
        $surat_ku = Surat_KeteranganUsaha::where('is_read', false)->count();
        $surat_domisili = Surat_KeteranganDomisili::where('is_read', false)->count();
        $notifications_sktm = Surat::where('is_read', false)->get();
        $notifications_ku = Surat_KeteranganUsaha::where('is_read', false)->get();
        $notifications_domisili = Surat_KeteranganDomisili::where('is_read', false)->get();
        $notifications = $notifications_sktm->merge($notifications_ku)->merge($notifications_domisili);
        $kepaladesa = KepalaDesa::all();
        $defaultStempelUrl = asset(SuratDocumentService::DEFAULT_STEMPEL_RELATIVE);

        return view('kepaladesa.index', compact(
            'kepaladesa',
            'surat_ktm',
            'surat_ku',
            'surat_domisili',
            'notifications',
            'defaultStempelUrl'
        ));
    }

    public function create()
    {
        $surat_ktm = Surat::where('is_read', false)->count();
        $surat_ku = Surat_KeteranganUsaha::where('is_read', false)->count();
        $surat_domisili = Surat_KeteranganDomisili::where('is_read', false)->count();
        $notifications_sktm = Surat::where('is_read', false)->get();
        $notifications_ku = Surat_KeteranganUsaha::where('is_read', false)->get();
        $notifications_domisili = Surat_KeteranganDomisili::where('is_read', false)->get();
        $notifications = $notifications_sktm->merge($notifications_ku)->merge($notifications_domisili);
        $defaultStempelUrl = asset(SuratDocumentService::DEFAULT_STEMPEL_RELATIVE);

        return view('kepaladesa.create', compact(
            'surat_ktm',
            'surat_ku',
            'surat_domisili',
            'notifications',
            'defaultStempelUrl'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ttd' => 'required|string|max:160',
            'ttd' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
            'stempel' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
        ]);

        $kepaladesa = new KepalaDesa();
        if ($request->filled('id')) {
            $kepaladesa->id = $request->get('id');
        }
        $kepaladesa->nama_ttd = $request->get('nama_ttd');

        if ($request->hasFile('ttd')) {
            $kepaladesa->ttd = $request->file('ttd')->store('gambar', 'public');
        }

        if ($request->hasFile('stempel')) {
            $kepaladesa->stempel = $request->file('stempel')->store('gambar', 'public');
        }

        $kepaladesa->save();

        return redirect()->route('kepaladesaindex')->with('success', 'Data tanda tangan dan stempel Kepala Desa berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $surat_ktm = Surat::where('is_read', false)->count();
        $surat_ku = Surat_KeteranganUsaha::where('is_read', false)->count();
        $surat_domisili = Surat_KeteranganDomisili::where('is_read', false)->count();
        $notifications_sktm = Surat::where('is_read', false)->get();
        $notifications_ku = Surat_KeteranganUsaha::where('is_read', false)->get();
        $notifications_domisili = Surat_KeteranganDomisili::where('is_read', false)->get();
        $notifications = $notifications_sktm->merge($notifications_ku)->merge($notifications_domisili);
        $kepaladesa = KepalaDesa::findOrFail($id);
        $defaultStempelUrl = asset(SuratDocumentService::DEFAULT_STEMPEL_RELATIVE);

        return view('kepaladesa.edit', compact(
            'kepaladesa',
            'surat_ktm',
            'surat_ku',
            'surat_domisili',
            'notifications',
            'defaultStempelUrl'
        ));
    }

    public function update(Request $request, $id)
    {
        $kepaladesa = KepalaDesa::where('id', $id)->first();
        if ($kepaladesa === null) {
            return redirect()->route('kepaladesaindex');
        }

        $request->validate([
            'nama_ttd' => 'required|string|max:160',
            'ttd' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'stempel' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
        ]);

        $kepaladesa->nama_ttd = $request->get('nama_ttd');

        if ($request->hasFile('ttd')) {
            if ($kepaladesa->ttd && Storage::disk('public')->exists($kepaladesa->ttd)) {
                Storage::disk('public')->delete($kepaladesa->ttd);
            }
            $kepaladesa->ttd = $request->file('ttd')->store('gambar', 'public');
        }

        if ($request->boolean('hapus_stempel') && $kepaladesa->stempel) {
            if (Storage::disk('public')->exists($kepaladesa->stempel)) {
                Storage::disk('public')->delete($kepaladesa->stempel);
            }
            $kepaladesa->stempel = null;
        }

        if ($request->hasFile('stempel')) {
            if ($kepaladesa->stempel && Storage::disk('public')->exists($kepaladesa->stempel)) {
                Storage::disk('public')->delete($kepaladesa->stempel);
            }
            $kepaladesa->stempel = $request->file('stempel')->store('gambar', 'public');
        }

        $kepaladesa->save();

        return redirect()->route('kepaladesaindex')->with('success', 'Data tanda tangan dan stempel Kepala Desa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kepaladesa = KepalaDesa::where('id', $id)->firstOrFail();
        if ($kepaladesa->ttd && Storage::disk('public')->exists($kepaladesa->ttd)) {
            Storage::disk('public')->delete($kepaladesa->ttd);
        }
        if ($kepaladesa->stempel && Storage::disk('public')->exists($kepaladesa->stempel)) {
            Storage::disk('public')->delete($kepaladesa->stempel);
        }
        $kepaladesa->delete();

        return redirect()->route('kepaladesaindex')->with('success', 'Data kepala desa berhasil dihapus.');
    }
}
