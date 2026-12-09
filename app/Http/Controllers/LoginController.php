<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class LoginController extends BaseController
{
    public function index()
    {
        return view('login.index', [
            'title' => 'SIRAMAH LOGIN'
        ]);
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {

            // Regenerasi session setelah login
            $request->session()->regenerate();

            // Ambil user yang berhasil login
            $user = Auth::user();

            // Simpan session ID terbaru
            $user->forceFill([
                'session_id' => $request->session()->getId()
            ])->save();

            // Catat aktivitas awal
            $request->session()->put(
                'last_activity_at',
                time()
            );

            $hak = $user->hak_akses;

            if ($hak == 5) {
                return redirect()->intended('asses');
            } elseif ($hak == 3) {
                return redirect()->intended('radiologi');
            } elseif ($hak == 4) {
                return redirect()->intended('assesperawat');
            } elseif ($hak == 6) {
                return redirect()->intended('farmasi');
            } elseif ($hak == 11) {
                return redirect()->intended('bankdarah');
            } elseif ($hak == 12) {
                return redirect()->intended('laboratorium');
            } elseif ($hak == 13) {
                return redirect()->intended('forensik');
            } elseif ($hak == 14) {
                return redirect()->intended('penunjang');
            } elseif ($hak == 15) {
                return redirect()->intended('reporting');
            } elseif ($hak == 16) {
                return redirect()->intended('keuangan');
            } elseif ($hak == 17) {
                return redirect()->intended('gizi');
            } elseif ($hak == 18) {
                return redirect()->intended('monitoring');
            } elseif ($hak == 19) {
                return redirect()->intended('vk');
            }

            return redirect('/');
        }

        return back()->with('loginError', 'Login gagal !');
    }

   public function logout(Request $request)
{
    $user = Auth::user();

    if ($user) {

        // Hapus session ID hanya jika cocok
        User::where('id', $user->id)
            ->where('session_id', $request->session()->getId())
            ->update([
                'session_id' => null
            ]);
    }

    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect('/');
}
}
