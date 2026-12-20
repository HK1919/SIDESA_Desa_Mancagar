<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Services\SuratDocumentService;
use Illuminate\Http\Request;

class Surat_KeteranganDomisiliController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $query = Surat::skd()->with('user')->orderBy('id', 'desc');

        if ($status && in_array($status, ['Pending', 'Approve', 'Cancel'], true)) {
            $query->where('status', $status);
        }

        $cari = trim((string) $request->get('keyword', ''));
        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('nik', 'LIKE', "%{$cari}%")
                    ->orWhere('nama', 'LIKE', "%{$cari}%");
            });
        }

        $surat__KeteranganDomisili = $query->paginate(15)->withQueryString();

        return view('surat_KeteranganDomisili.index', array_merge(
            compact('surat__KeteranganDomisili'),
            Surat::unreadNavbarData()
        ));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        $surat_KeteranganDomisili = Surat::skd()->findOrFail($id);
        $surat_KeteranganDomisili->delete();

        return redirect()->route('surat_keterangandomisiliindex')->with('success', 'Data Surat Domisili berhasil dihapus.');
    }

    public function cetak_surat($id, SuratDocumentService $docService)
    {
        $surat_KeteranganDomisili = Surat::skd()->findOrFail($id);
        $pdf = $docService->buildPdf(Surat::JENIS_SKD, $surat_KeteranganDomisili);

        return $pdf->stream('surat_keterangan_domisili.pdf');
    }
}
