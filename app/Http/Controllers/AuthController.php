<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');

        // Debug: Cek apakah user ada
        $user = User::where('email', $credentials['email'])->first();
        
        if (!$user) {
            Log::error('Login failed: User not found', ['email' => $credentials['email']]);
            return redirect()->back()->with('error', 'Email tidak ditemukan.')->withInput();
        }

        // Debug: Cek password
        if (!Hash::check($credentials['password'], $user->password)) {
            Log::error('Login failed: Password mismatch', ['email' => $credentials['email']]);
            return redirect()->back()->with('error', 'Password salah.')->withInput();
        }

        // Debug: Cek attempt login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            Log::info('Login successful', ['user_id' => $user->id, 'email' => $user->email]);
            return redirect()->intended('/dashboard')->with('success', 'Login berhasil! Selamat datang kembali.');
        }

        Log::error('Login failed: Auth attempt failed', ['email' => $credentials['email']]);
        return redirect()->back()->with('error', 'Login gagal. Silakan coba lagi.')->withInput();
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'nisn' => 'required|string|unique:siswas,nisn',
        'asal_sekolah' => 'required|string|max:255',
        'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        'no_hp' => 'required|string|max:15'
    ]);

    if ($validator->fails()) {
        \Log::error('Validation failed', ['errors' => $validator->errors()->toArray()]);
        return redirect()->back()->withErrors($validator)->withInput();
    }

    try {
        \DB::beginTransaction();

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => false,
        ]);

        \Log::info('User created', ['user_id' => $user->id, 'email' => $user->email]);

        // Create siswa profile
        $siswa = Siswa::create([
            'user_id' => $user->id,
            'nama_lengkap' => $request->name,
            'nisn' => $request->nisn,
            'asal_sekolah' => $request->asal_sekolah,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_hp' => $request->no_hp,
            // Default values untuk field JSON
            'nilai_akademik' => [],
            'minat_bakat' => [],
            'jawaban_tes_minat' => [],
            'preferensi_jurusan' => []
        ]);

        \Log::info('Siswa created', ['siswa_id' => $siswa->id, 'user_id' => $user->id]);

        \DB::commit();

        // Login user
        Auth::login($user);

        \Log::info('Registration completed successfully');

        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil! Selamat datang di sistem rekomendasi jurusan.');

    } catch (\Exception $e) {
        \DB::rollBack();
        \Log::error('Registration failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return redirect()->back()
            ->with('error', 'Terjadi kesalahan saat registrasi: ' . $e->getMessage())
            ->withInput();
    }
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logout berhasil.');
    }
}