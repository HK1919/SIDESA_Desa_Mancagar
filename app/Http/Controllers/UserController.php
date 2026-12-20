<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Penduduk;
use App\Models\Surat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::orderByDesc('created_at')->get();

        return view('user.index', array_merge(compact('user'), Surat::unreadNavbarData()));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.create', Surat::unreadNavbarData());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {

        $user = new User;
        $user->name = $request->get('name');
        $user->email = $request->get('email');
        $user->password = bcrypt($request->get('password'));
        $user->level = $request->get('level');
        $user->save();

        return redirect()->route('userindex');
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
        $user = User::findOrFail($id);

        return view('user.edit', array_merge(compact('user'), Surat::unreadNavbarData()));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, string $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validated();

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->level = $data['level'];

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()->route('userindex')->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        if ((int) Auth::id() === (int) $user->id) {
            return redirect()->route('userindex')->with('error', 'Tidak bisa menghapus akun yang sedang dipakai login.');
        }

        if ($user->level === 'admin' && User::where('level', 'admin')->count() <= 1) {
            return redirect()->route('userindex')->with('error', 'Admin terakhir tidak boleh dihapus.');
        }

        $user->delete();

        return redirect()->route('userindex')->with('success', 'User berhasil dihapus.');
    }

    public function resetPasswordWarga(string $id)
    {
        $user = User::findOrFail($id);
        if (empty($user->nik)) {
            return redirect()->route('userindex')->with('error', 'Akun ini tidak terhubung dengan NIK penduduk.');
        }

        $penduduk = Penduduk::where('nik', $user->nik)->first();
        if (! $penduduk) {
            return redirect()->route('userindex')->with('error', 'Data penduduk untuk NIK ' . $user->nik . ' tidak ditemukan.');
        }

        $defaultPass = User::buildDefaultCitizenPassword($penduduk);
        $user->password = Hash::make($defaultPass);
        $user->has_custom_password = false;
        $user->wa_verified_at = null;
        $user->setRememberToken(Str::random(60));
        $user->save();

        return redirect()->route('userindex')->with(
            'success',
            'Akun warga ' . $user->name . ' berhasil direset (sandi kembali ke Tempat Lahir + Tanggal Lahir, dan warga dapat memverifikasi ulang nomor WhatsApp barunya saat login).'
        );
    }
}
