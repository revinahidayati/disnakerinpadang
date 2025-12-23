<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /**
     * Buat 2 angka acak dan simpan ke session (untuk CAPTCHA).
     */
    private function makeCaptcha(Request $request): void
    {
        $request->session()->put('captcha_a', random_int(1, 9));
        $request->session()->put('captcha_b', random_int(1, 9));
    }

    /**
     * Helper: cek sudah login (kompatibel dengan session lama & baru).
     */
    private function isAuthenticated(Request $request): bool
    {
        return (bool) $request->session()->get('login', false)
            || $request->session()->has('user');
    }

    // ====== LOGIN ======

    // GET /login  -> tampilkan form dan bangun captcha
    public function showLogin(Request $request)
    {
        // Kalau sudah login, langsung ke home/dashboard
        if ($this->isAuthenticated($request)) {
            return redirect()->route('home');
        }

        $this->makeCaptcha($request); // agar {{ session('captcha_a') }} & {{ session('captcha_b') }} terisi
        return view('auth.login');
    }

    // POST /login -> proses login + validasi captcha
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'captcha'  => 'required|numeric',
        ], [
            'captcha.required' => 'Captcha wajib diisi.',
            'captcha.numeric'  => 'Captcha harus berupa angka.',
        ]);

        // ==== Validasi captcha ====
        $a = (int) $request->session()->get('captcha_a', 0);
        $b = (int) $request->session()->get('captcha_b', 0);
        $expected = $a + $b;

        if ((int) $request->input('captcha') !== $expected) {
            $this->makeCaptcha($request); // regenerate agar tidak bisa ditebak
            return back()
                ->withErrors(['captcha' => 'Jawaban captcha salah.'])
                ->with('error', 'Captcha salah. Coba lagi.')
                ->withInput();
        }

        // ==== Auth sesuai skema project (tabel "login", password plaintext) ====
        $user = DB::table('login')->where('username', $request->username)->first();

        if (!$user || (string) $user->password !== (string) $request->password) {
            $this->makeCaptcha($request);
            return back()
                ->withErrors(['username' => 'Username atau password salah.'])
                ->with('error', 'Username atau password salah.')
                ->withInput();
        }

        // ==== Penting: regenerate ID session untuk cegah session fixation ====
        // Lakukan sebelum set data sensitif agar ID lama tidak kebawa.
        $request->session()->regenerate();

        // ==== Set penanda login (dua kunci untuk kompatibilitas) ====
        $request->session()->put('login', true);
        $request->session()->put('username', $user->username);
        $request->session()->put('user', [
            'id'       => $user->id ?? null,
            'username' => $user->username,
            'name'     => $user->name ?? $user->username,
            'role'     => $user->role ?? 'user',
        ]);

        // Bersihkan captcha dari session
        $request->session()->forget(['captcha_a', 'captcha_b']);

        // Redirect ke intended (kalau sebelumnya ditahan middleware), fallback ke dashboard
        return redirect()->intended(route('dashboard'))->with('success', 'Login berhasil.');
    }

    // POST /logout
    public function logout(Request $request)
    {
        // Cara yang aman: invalidasi seluruh session & ganti CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Berhasil keluar.');
    }

    // ====== GANTI PASSWORD ======

    // GET /ganti-password
    public function showGantiPassword(Request $request)
    {
        if (!$this->isAuthenticated($request)) {
            return redirect()->route('login');
        }
        return view('auth.ganti-password');
    }

    // POST /ganti-password
    public function gantiPassword(Request $request)
    {
        if (!$this->isAuthenticated($request)) {
            return redirect()->route('login');
        }

        // Mengikuti nama field di blade: password_lama, password_baru, password_baru_confirmation
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:6|confirmed',
        ]);

        $username = $request->session()->get('username');
        if (!$username) {
            return redirect()->route('login')->with('error', 'Sesi berakhir. Silakan login kembali.');
        }

        $user = DB::table('login')->where('username', $username)->first();
        if (!$user || (string) $user->password !== (string) $request->password_lama) {
            return back()->withErrors(['password_lama' => 'Password lama salah.'])->with('error', 'Password lama salah.');
        }

        // Simpan password baru (PLAINTEXT sesuai skema saat ini)
        DB::table('login')->where('username', $username)->update([
            'password' => (string) $request->password_baru,
        ]);

        return redirect()->route('ganti-password')->with('success', 'Password berhasil diganti.');
    }
}
