<?php

namespace App\Http\Controllers;

use App\Http\Requests\AparaturRequest;
use App\Models\AparaturDesa;
use App\Models\Surat;
use App\Models\Surat_KeteranganDomisili;
use App\Models\Surat_KeteranganUsaha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StrukturDesaController extends Controller
{
    private function notificationData(): array
    {
        $surat_ktm = Surat::where('is_read', false)->count();
        $surat_ku = Surat_KeteranganUsaha::where('is_read', false)->count();
        $surat_domisili = Surat_KeteranganDomisili::where('is_read', false)->count();

        $notifications = Surat::where('is_read', false)->get()
            ->merge(Surat_KeteranganUsaha::where('is_read', false)->get())
            ->merge(Surat_KeteranganDomisili::where('is_read', false)->get());

        return compact('surat_ktm', 'surat_ku', 'surat_domisili', 'notifications');
    }

    public function index(Request $request)
    {
        $posisiFilter = $request->get('posisi');

        $query = AparaturDesa::query()->whereNotNull('nama')->ordered();
        if ($posisiFilter && array_key_exists($posisiFilter, AparaturDesa::POSISI_OPTIONS)) {
            $query->where('posisi', $posisiFilter);
        }

        $aparatur_desas = $query->get();
        $posisiOptions = AparaturDesa::POSISI_OPTIONS;

        return view('aparatur.index', array_merge(
            $this->notificationData(),
            compact('aparatur_desas', 'posisiOptions', 'posisiFilter')
        ));
    }

    public function create()
    {
        $posisiOptions = AparaturDesa::POSISI_OPTIONS;

        return view('aparatur.create', array_merge(
            $this->notificationData(),
            compact('posisiOptions')
        ));
    }

    public function store(AparaturRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('aparatur', 'public');
        }

        AparaturDesa::create($data);

        return redirect()
            ->route('aparaturindex')
            ->with('status', 'Data aparatur desa berhasil ditambahkan.');
    }

    public function show($strukturdesa)
    {
        return redirect()->route('aparaturindex');
    }

    public function edit($id)
    {
        $aparatur_desas = AparaturDesa::findOrFail($id);
        $posisiOptions = AparaturDesa::POSISI_OPTIONS;

        return view('aparatur.edit', array_merge(
            $this->notificationData(),
            compact('aparatur_desas', 'posisiOptions')
        ));
    }

    public function update(AparaturRequest $request, $id)
    {
        $aparatur = AparaturDesa::findOrFail($id);
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->boolean('hapus_foto') && $aparatur->foto) {
            Storage::disk('public')->delete($aparatur->foto);
            $data['foto'] = null;
        }

        if ($request->hasFile('foto')) {
            if ($aparatur->foto && Storage::disk('public')->exists($aparatur->foto)) {
                Storage::disk('public')->delete($aparatur->foto);
            }
            $data['foto'] = $request->file('foto')->store('aparatur', 'public');
        }

        $aparatur->update($data);

        return redirect()
            ->route('aparaturindex')
            ->with('status', 'Data aparatur desa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $aparatur = AparaturDesa::findOrFail($id);

        if ($aparatur->foto && Storage::disk('public')->exists($aparatur->foto)) {
            Storage::disk('public')->delete($aparatur->foto);
        }
        if ($aparatur->gambar_struktur && Storage::disk('public')->exists($aparatur->gambar_struktur)) {
            Storage::disk('public')->delete($aparatur->gambar_struktur);
        }

        $aparatur->delete();

        return redirect()
            ->route('aparaturindex')
            ->with('status', 'Data aparatur desa berhasil dihapus.');
    }
}
