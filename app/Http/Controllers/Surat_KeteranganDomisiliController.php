<?php

namespace App\Http\Controllers;

use App\Models\AparaturDesa;
use App\Models\KepalaDesa;
use App\Models\Surat;
use App\Models\Surat_KeteranganDomisili;
use App\Models\Surat_KeteranganUsaha;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class Surat_KeteranganDomisiliController extends Controller
{
    /**
     * Display a listing of the resource.
     */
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
        $query = Surat_KeteranganDomisili::with('user')->orderBy('id', 'desc');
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

        return view('surat_KeteranganDomisili.index', compact('surat__KeteranganDomisili', 'surat_ktm', 'surat_ku', 'surat_domisili', 'notifications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function edit(string $id)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $surat_KeteranganDomisili = Surat_KeteranganDomisili::FindOrFail($id);
        $surat_KeteranganDomisili->delete();

        return redirect()->route('surat_keterangandomisiliindex');
    }

    public function cetak_surat($id)
    {
        $surat_KeteranganDomisili = Surat_KeteranganDomisili::FindOrFail($id);
        $kepalaDesa = KepalaDesa::orderBy('id')->first();
        $jabatanKades = AparaturDesa::where('posisi', 'kepala_desa')->where('is_active', true)->value('jabatan') ?? 'Pj. Kepala Desa';

        $pdf = Pdf::loadview('surat_KeteranganDomisili.cetak', [
            'surat__KeteranganDomisili' => $surat_KeteranganDomisili,
            'kepalaDesa' => $kepalaDesa,
            'jabatanKades' => $jabatanKades,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('surat_keterangan_domisili.pdf');
    }
}
