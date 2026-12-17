<?php

namespace App\Http\Controllers;

use App\Models\AparaturDesa;
use App\Models\KepalaDesa;
use App\Models\Surat;
use App\Models\Surat_KeteranganDomisili;
use App\Models\Surat_KeteranganUsaha;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SuratController extends Controller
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

        $query = Surat::with('user')->orderBy('id', 'desc');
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

        $surat = $query->paginate(15)->withQueryString();

        return view('surat.index', compact('surat', 'surat_ktm', 'surat_ku', 'surat_domisili', 'notifications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $surat_ktm = Surat::where('is_read', false)->count();
        $surat_ku = Surat_KeteranganUsaha::where('is_read', false)->count();

        $notifications_sktm = Surat::where('is_read', false)->get();
        $notifications_sku = Surat_KeteranganUsaha::where('is_read', false)->get();
        $notifications = $notifications_sktm->merge($notifications_sku);

        return view('surat.create', compact('surat_ktm', 'surat_ku', 'notifications'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'nik' => 'required|min:16|max:16',
            'pilihsurat' => 'required|in:Surat Keterangan Tidak Mampu,Surat Keterangan Usaha',
            'no_hp' => 'required',
            'read' => 'in:false,Surat Keterangan Usaha',
            'permohonan' => 'required',

        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $surat = $request->get('pilihsurat');
        if ($request->get('pilihsurat') === 'Surat Keterangan Tidak Mampu') {
            $surat = new Surat();
            $surat->nik = $request->get('nik');
            $surat->no_kk = $request->get('no_kk');
            $surat->nama = $request->get('nama');
            $surat->pilihsurat = $request->get('pilihsurat');
            $surat->permohonan = $request->get('permohonan');
            $surat->no_hp = $request->get('no_hp');
            $surat->status = 'Pending';
            $surat->user_id = Auth::user()->id;
            $surat->is_read = false;
            $surat->save();

            //     // Kirim notifikasi ke admin
            // $admin = Navbar::first(); // Anda bisa mengganti ini dengan logika pemilihan admin yang sesuai
            // $admin->notify(new SuratCreated($surat));
            return redirect()->route('suratindex');

        } elseif ($request->get('pilihsurat') === 'Surat Keterangan Usaha') {
            $surat = new Surat_KeteranganUsaha();
            $surat->nik = $request->get('nik');
            $surat->no_kk = $request->get('no_kk');
            $surat->nama = $request->get('nama');

            $surat->pilihsurat = $request->get('pilihsurat');

            $surat->permohonan = $request->get('permohonan');
            $surat->no_hp = $request->get('no_hp');
            $surat->status = 'Pending';
            $surat->user_id = Auth::user()->id;
            $surat->is_read = false;
            $surat->save();

            return redirect()->route('suratindex');
        }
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
    public function edit($id)
    {
        $surat = Surat::FindOrFail($id);

        return view('surat.edit', compact('surat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi data input
        $validator = Validator::make($request->all(), [
            'nik' => 'required|min:16|max:16',
            'pilihsurat' => 'required|in:Surat Keterangan Tidak Mampu,Surat Keterangan Usaha',
            'no_hp' => 'required',
        ]);

        // Periksa apakah validasi gagal
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Cari surat berdasarkan ID
        $surat = Surat::findOrFail($id);

        // Update data surat
        $surat->pilihsurat = $request->get('pilihsurat');
        $surat->no_hp = $request->get('no_hp');
        $surat->user_id = Auth::user()->id;

        $surat->save();

        return redirect()->route('suratindex');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $surat = Surat::FindOrFail($id);
        $surat->delete();

        return redirect()->route('suratindex');
    }

    public function cetak_surat($id)
    {
        $surat = Surat::FindOrFail($id);
        $kepalaDesa = KepalaDesa::orderBy('id')->first();
        $jabatanKades = AparaturDesa::where('posisi', 'kepala_desa')->where('is_active', true)->value('jabatan') ?? 'Pj. Kepala Desa';

        $pdf = Pdf::loadview('surat.cetak', [
            'surat' => $surat,
            'kepalaDesa' => $kepalaDesa,
            'jabatanKades' => $jabatanKades,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('surat_keterangan_tidak_mampu.pdf');
    }

    public function upload(Request $request)
    {
        $folderPath = public_path('upload/');
        $image_parts = explode(';base64,', $request->signed);
        $image_type_aux = explode('image/', $image_parts[0]);
        $image_type = $image_type_aux[1];
        $image_base64 = base64_decode($image_parts[1]);
        $file = $folderPath.uniqid().'.'.$image_type;
        file_put_contents($file, $image_base64);

        return back()->with('success', 'success Full upload signature');

    }
}
