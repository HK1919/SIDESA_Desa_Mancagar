<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgendaKarangtarunaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $agenda_karangtaruna = Agenda::karangtaruna()->with('user')->orderBy('created_at', 'desc')->paginate(7);
        $cari = $request->get('keyword');
        if ($cari) {
            $agenda_karangtaruna = Agenda::karangtaruna()->with('user')
                ->where('judul', 'LIKE', "%$cari%")
                ->paginate(7);
        }

        return view('agenda_karangtaruna.index', array_merge(compact('agenda_karangtaruna'), Surat::unreadNavbarData()));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('agenda_karangtaruna.create', Surat::unreadNavbarData());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validateAgenda($request);

        $agenda_karangtaruna = new Agenda();
        $agenda_karangtaruna->kategori = Agenda::KATEGORI_KARANGTARUNA;
        $agenda_karangtaruna->judul = $data['judul'];
        $agenda_karangtaruna->tanggal = $data['tanggal'];
        $agenda_karangtaruna->jam = $data['jam'];
        $agenda_karangtaruna->acara = $data['acara'];
        $agenda_karangtaruna->tempat = $data['tempat'];
        $agenda_karangtaruna->content = $data['content'];
        $agenda_karangtaruna->user_id = Auth::user()->id;

        $agenda_karangtaruna->save();

        return redirect()->route('agenda_karangtarunaindex')->with('success', 'Agenda karang taruna berhasil ditambahkan.');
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
        $agenda_karangtaruna = $this->findAgendaKarangtaruna($id);

        if (! $agenda_karangtaruna) {
            return redirect()->route('agenda_karangtarunaindex')->with('error', 'Agenda tidak ditemukan.');
        }

        return view('agenda_karangtaruna.edit', array_merge(compact('agenda_karangtaruna'), Surat::unreadNavbarData()));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $agenda_karangtaruna = $this->findAgendaKarangtaruna($id);

        if (! $agenda_karangtaruna) {
            return redirect()->route('agenda_karangtarunaindex')->with('error', 'Agenda tidak ditemukan.');
        }

        $data = $this->validateAgenda($request);

        $agenda_karangtaruna->judul = $data['judul'];
        $agenda_karangtaruna->tanggal = $data['tanggal'];
        $agenda_karangtaruna->jam = $data['jam'];
        $agenda_karangtaruna->acara = $data['acara'];
        $agenda_karangtaruna->tempat = $data['tempat'];
        $agenda_karangtaruna->content = $data['content'];

        $agenda_karangtaruna->save();

        return redirect()->route('agenda_karangtarunaindex')->with('success', 'Agenda berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $agenda_karangtaruna = $this->findAgendaKarangtaruna($id);

        if ($agenda_karangtaruna) {
            $agenda_karangtaruna->delete();

            return redirect()->route('agenda_karangtarunaindex')->with('success', 'Agenda berhasil dihapus.');
        }

        return redirect()->route('agenda_karangtarunaindex')->with('error', 'Agenda tidak ditemukan.');
    }

    private function validateAgenda(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'jam' => ['required', 'string', 'max:255'],
            'acara' => ['required', 'string', 'max:255'],
            'tempat' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);
    }

    private function findAgendaKarangtaruna($identifier): ?Agenda
    {
        return Agenda::karangtaruna()->find($identifier)
            ?? Agenda::karangtaruna()->where('judul', $identifier)->first();
    }
}
