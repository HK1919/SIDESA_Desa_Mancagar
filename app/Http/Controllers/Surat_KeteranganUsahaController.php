<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Services\SuratDocumentService;
use Illuminate\Http\Request;

class Surat_KeteranganUsahaController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $query = Surat::sku()->with('user')->orderBy('id', 'desc');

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

        $surat__KeteranganUsaha = $query->paginate(15)->withQueryString();

        return view('surat_KeteranganUsaha.index', array_merge(
            compact('surat__KeteranganUsaha'),
            Surat::unreadNavbarData()
        ));
    }

    public function create()
    {
        return view('surat_KeteranganUsaha.create');
    }

    public function destroy(string $id)
    {
        $surat__KeteranganUsaha = Surat::sku()->findOrFail($id);
        $surat__KeteranganUsaha->delete();

        return redirect()->route('surat_keteranganusahaindex')->with('success', 'Data SKU berhasil dihapus.');
    }

    public function cetak_surat($id, SuratDocumentService $docService)
    {
        $surat__KeteranganUsaha = Surat::sku()->findOrFail($id);
        $pdf = $docService->buildPdf(Surat::JENIS_SKU, $surat__KeteranganUsaha);

        return $pdf->stream('surat_keterangan_usaha.pdf');
    }
}
