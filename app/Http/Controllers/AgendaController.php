<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $agenda = Agenda::desa()->with('user')->orderBy('created_at', 'desc')->paginate(7);
        $cari = $request->get('keyword');
        if ($cari) {
            $agenda = Agenda::desa()->with('user')
                ->where('judul', 'LIKE', "%$cari%")
                ->paginate(7);
        }

        return view('agenda.index', array_merge(compact('agenda'), Surat::unreadNavbarData()));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('agenda.create', Surat::unreadNavbarData());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validateAgenda($request);

        $agenda = new Agenda;
        $agenda->kategori = Agenda::KATEGORI_DESA;
        $agenda->judul = $data['judul'];
        $agenda->tanggal = $data['tanggal'];
        $agenda->jam = $data['jam'];
        $agenda->acara = $data['acara'];
        $agenda->tempat = $data['tempat'];
        $agenda->content = $data['content'];
        $agenda->user_id = Auth::user()->id;

        $agenda->save();

        return redirect()->route('agendaindex')->with('success', 'Agenda berhasil ditambahkan.');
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
        $agenda = $this->findAgenda($id);

        if (! $agenda) {
            return redirect()->route('agendaindex')->with('error', 'Agenda tidak ditemukan.');
        }

        return view('agenda.edit', array_merge(compact('agenda'), Surat::unreadNavbarData()));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $agenda = $this->findAgenda($id);

        if (! $agenda) {
            return redirect()->route('agendaindex')->with('error', 'Agenda tidak ditemukan.');
        }

        $data = $this->validateAgenda($request);

        $agenda->judul = $data['judul'];
        $agenda->tanggal = $data['tanggal'];
        $agenda->jam = $data['jam'];
        $agenda->acara = $data['acara'];
        $agenda->tempat = $data['tempat'];
        $agenda->content = $data['content'];

        $agenda->save();

        return redirect()->route('agendaindex')->with('success', 'Agenda berhasil diperbarui.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $agenda = $this->findAgenda($id);

        if (! $agenda) {
            return redirect()->route('agendaindex')->with('error', 'Agenda tidak ditemukan.');
        }

        $agenda->delete();

        return redirect()->route('agendaindex')->with('success', 'Agenda berhasil dihapus.');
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

    private function findAgenda($identifier): ?Agenda
    {
        return Agenda::desa()->find($identifier)
            ?? Agenda::desa()->where('judul', $identifier)->first();
    }
}
