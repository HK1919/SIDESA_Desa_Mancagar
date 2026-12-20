<?php

namespace App\Http\Controllers;

use App\Models\KepalaDesa;
use App\Models\Penduduk;
use App\Models\Surat;
use App\Services\SuratDocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SuratController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $query = Surat::sktm()->with('user')->orderBy('id', 'desc');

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

        return view('surat.index', array_merge(
            compact('surat'),
            Surat::unreadNavbarData()
        ));
    }

    public function create()
    {
        return view('surat.create', Surat::unreadNavbarData());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nik' => 'required|min:16|max:16',
            'pilihsurat' => 'required|in:Surat Keterangan Tidak Mampu,Surat Keterangan Usaha,Surat Keterangan Domisili',
            'bidang_usaha' => 'nullable|string|max:255|required_if:pilihsurat,Surat Keterangan Usaha',
            'no_hp' => 'required',
            'permohonan' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $penduduk = Penduduk::where('nik', $request->get('nik'))->first();
        $kepalaDesa = KepalaDesa::orderBy('id')->first();
        $jenisSurat = Surat::jenisFromLabel($request->get('pilihsurat')) ?? Surat::JENIS_SKTM;

        $surat = new Surat();
        $surat->jenis_surat = $jenisSurat;
        $surat->nik = $request->get('nik');
        $surat->no_kk = $penduduk->no_kk ?? ($request->get('no_kk') ?? '-');
        $surat->nama = $penduduk->nama_lengkap ?? ($request->get('nama') ?? '-');
        $surat->jenis_kelamin = $penduduk->jenis_kelamin ?? '-';
        $surat->tempat_lahir = $penduduk->tempat_lahir ?? '-';
        $surat->tanggal_lahir = ! empty($penduduk?->tanggal_lahir)
            ? date('Y-m-d', strtotime($penduduk->tanggal_lahir))
            : date('Y-m-d');
        $surat->status_penduduk = $penduduk->status ?? '-';
        $surat->pekerjaan = $penduduk->pekerjaan ?? '-';
        $surat->dusun = $penduduk->dusun ?? '-';
        $surat->rt = $penduduk->rt ?? '-';
        $surat->rw = $penduduk->rw ?? '-';
        $surat->id_kades = $kepalaDesa ? $kepalaDesa->id : 1;
        $surat->nama_ttd = $kepalaDesa->nama_ttd ?? 'Kepala Desa Mancagar';
        $surat->ttd = $kepalaDesa->ttd ?? '-';
        $surat->bidang_usaha = $jenisSurat === Surat::JENIS_SKU ? $request->get('bidang_usaha') : null;
        $surat->permohonan = $request->get('permohonan');
        $surat->no_hp = $request->get('no_hp');
        $surat->status = 'Pending';
        $surat->user_id = Auth::id();
        $surat->is_read = false;
        $surat->save();

        return redirect()->route('suratindex');
    }

    public function show(string $id)
    {
        //
    }

    public function edit($id)
    {
        $surat = Surat::findOrFail($id);

        return view('surat.edit', compact('surat'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'pilihsurat' => 'required|in:Surat Keterangan Tidak Mampu,Surat Keterangan Usaha,Surat Keterangan Domisili',
            'no_hp' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $surat = Surat::findOrFail($id);
        $surat->jenis_surat = Surat::jenisFromLabel($request->get('pilihsurat')) ?? $surat->jenis_surat;
        if ($surat->jenis_surat !== Surat::JENIS_SKU) {
            $surat->bidang_usaha = null;
        }
        $surat->no_hp = $request->get('no_hp');
        $surat->save();

        return redirect()->route('suratindex')->with('success', 'Data surat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $surat = Surat::sktm()->findOrFail($id);
        $surat->delete();

        return redirect()->route('suratindex')->with('success', 'Data surat berhasil dihapus.');
    }

    public function cetak_surat($id, SuratDocumentService $docService)
    {
        $surat = Surat::sktm()->findOrFail($id);
        $pdf = $docService->buildPdf(Surat::JENIS_SKTM, $surat);

        return $pdf->stream('surat_keterangan_tidak_mampu.pdf');
    }

    public function upload(Request $request)
    {
        $folderPath = public_path('upload/');
        $image_parts = explode(';base64,', $request->signed);
        $image_type_aux = explode('image/', $image_parts[0]);
        $image_type = $image_type_aux[1];
        $image_base64 = base64_decode($image_parts[1]);
        $file = $folderPath . uniqid() . '.' . $image_type;
        file_put_contents($file, $image_base64);

        return back()->with('success', 'success Full upload signature');
    }
}
