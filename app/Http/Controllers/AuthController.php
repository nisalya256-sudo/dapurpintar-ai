<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Tampilkan formulir login.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Proses autentikasi login pengguna.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            if ($request->hasSession()) {
                $request->session()->regenerate();
            }

            return redirect()->intended(route('recipes.index'))
                ->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '! 👋');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * Tampilkan formulir pendaftaran akun baru.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Proses pendaftaran akun pengguna baru.
     */
    public function register(Request $request)
    {
        try {
            $validated = Validator::make($request->all(), [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'min:6', 'confirmed'],
            ], [
                'name.required' => 'Nama lengkap wajib diisi.',
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email ini sudah terdaftar. Silakan login.',
                'password.required' => 'Kata sandi wajib diisi.',
                'password.min' => 'Kata sandi minimal terdiri dari 6 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            ])->validate();

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);
        } catch (QueryException $exception) {
            $input = $request->except(['password', 'password_confirmation']);
            $sqlState = (string) $exception->getCode();
            $databaseError = strtolower($exception->getPrevious()?->getMessage() ?? '');

            Log::error('Database operation failed during registration.', [
                'exception_class' => get_class($exception),
                'sql_state' => $sqlState,
                'connection' => $exception->getConnectionName(),
                'query' => $exception->getSql(),
                'database_error' => $exception->getPrevious()?->getMessage(),
            ]);

            if ($exception instanceof UniqueConstraintViolationException) {
                return back()->withInput($input)->withErrors([
                    'email' => 'Email ini sudah terdaftar. Silakan login.',
                ]);
            }

            $missingTable = in_array($sqlState, ['42P01', '42S02'], true)
                || str_contains($databaseError, 'no such table');

            $message = $missingTable
                ? 'Pendaftaran gagal karena skema database belum lengkap. Jalankan php artisan migrate --force, lalu coba lagi.'
                : 'Pendaftaran gagal saat mengakses database. Periksa konfigurasi dan log aplikasi, lalu coba lagi.';

            return back()->withInput($input)->withErrors([
                'email' => $message,
            ]);
        }

        Auth::login($user);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        return redirect()->route('recipes.index')
            ->with('success', 'Akun berhasil dibuat! Selamat datang di DapurPintar AI, ' . $user->name . '! 🎉');
    }

    /**
     * Proses logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar.');
    }
}
