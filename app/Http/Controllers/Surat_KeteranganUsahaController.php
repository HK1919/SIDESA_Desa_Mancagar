<?php

namespace App\Http\Controllers;

use App\Models\AparaturDesa;
use App\Models\KepalaDesa;
use App\Models\Surat;
use App\Models\Surat_KeteranganDomisili;
use App\Models\Surat_KeteranganUsaha;
use App\Services\SuratDocumentService;
use Illuminate\Http\Request;

class Surat_KeteranganUsahaController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $surat_ktm = Surat::where('is_read', false)->count();
        $surat_ku = Surat_KeteranganUsaha::where('is_read', false)->count();
        $surat_domisili = Surat_KeteranganDomisili::where('is_read', false)->count();
        $notifications_sktm = Surat::where('is_read', false)->get();
        $notifications_ku = Surat_KeteranganUsaha::where('is_read', false)->get();
        $notifications_domisili = Surat_KeteranganDomisili::where('is_read', false)->get();
        $notifications = $notifications_sktm->merge($notifications_ku)->merge($notifications_domisili);

        $query = Surat_KeteranganUsaha::with('user')->orderBy('id', 'desc');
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

        return view('surat_KeteranganUsaha.index', compact('surat__KeteranganUsaha', 'surat_ktm', 'surat_ku', 'surat_domisili', 'notifications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('surat_KeteranganUsaha.create');
    }

    public function destroy(string $id)
    {

        $surat__KeteranganUsaha = Surat_KeteranganUsaha::FindOrFail($id);
        $surat__KeteranganUsaha->delete();

        return redirect()->route('surat_keteranganusahaindex');
    }

    public function cetak_surat($id, SuratDocumentService $docService)
    {
        $surat__KeteranganUsaha = Surat_KeteranganUsaha::findOrFail($id);
        $pdf = $docService->buildPdf('sku', $surat__KeteranganUsaha);

        return $pdf->stream('surat_keterangan_usaha.pdf');
    }
}
