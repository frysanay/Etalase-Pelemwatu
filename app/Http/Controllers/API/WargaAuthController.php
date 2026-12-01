<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\PersonalAccessToken;

class WargaAuthController extends Controller
{
    /**
     * POST /api/warga/register
     * Daftarkan akun warga baru. Auto-login: kembalikan token setelah registrasi.
     */
    public function register(Request $request)
    {
        if (! $this->verifyRecaptcha($request)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Verifikasi reCAPTCHA gagal. Silakan coba lagi.',
            ], 422);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['nullable', 'email:rfc', 'max:100', 'unique:users,email'],
            'phone' => ['required', 'regex:/^08[1-9][0-9]{7,10}$/', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required', 'string'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.regex' => 'Nomor HP tidak valid. Contoh: 08123456789.',
            'phone.unique' => 'Nomor HP ini sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => 'warga',
        ]);

        // Batasi maksimal 5 token aktif per user
        $excess = $user->tokens()->count() - 4;
        if ($excess > 0) {
            $ids = $user->tokens()->oldest()->limit($excess)->pluck('id');
            $user->tokens()->whereIn('id', $ids)->delete();
        }

        $token = $user->createToken('warga-token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Akun berhasil dibuat.',
            'data' => [
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role' => $user->role,
                ],
            ],
        ], 201);
    }

    /**
     * POST /api/warga/login
     * Login dengan nomor HP atau email.
     */
    public function login(Request $request)
    {
        if (! $this->verifyRecaptcha($request)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Verifikasi reCAPTCHA gagal. Silakan coba lagi.',
            ], 422);
        }

        $data = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'login.required' => 'Email atau nomor HP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $login = trim($data['login']);

        // Deteksi: input nomor HP atau email
        $user = null;
        if (preg_match('/^(08|\+62)/', $login)) {
            // Normalisasi: +62 → 0
            $phone = preg_replace('/^\+?62(?=8)/', '0', preg_replace('/[\s\-()]/', '', $login));
            $user = User::where('phone', $phone)->where('role', 'warga')->first();
        } else {
            $user = User::whereRaw('LOWER(email) = ?', [strtolower($login)])
                ->where('role', 'warga')
                ->first();
        }

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nomor HP/email atau password salah.',
            ], 401);
        }

        // Batasi maksimal 5 token aktif per user
        $excess = $user->tokens()->count() - 4;
        if ($excess > 0) {
            $ids = $user->tokens()->oldest()->limit($excess)->pluck('id');
            $user->tokens()->whereIn('id', $ids)->delete();
        }

        $token = $user->createToken('warga-token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil.',
            'data' => [
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role' => $user->role,
                    'must_change_password' => (bool) $user->must_change_password,
                ],
            ],
        ]);
    }

    /**
     * POST /api/warga/forgot-password
     * Ajukan permintaan reset sandi ke admin desa.
     */
    public function forgotPassword(Request $request)
    {
        if (! $this->verifyRecaptcha($request)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Verifikasi reCAPTCHA gagal. Silakan coba lagi.',
            ], 422);
        }

        $data = $request->validate([
            'login' => ['required', 'string', 'max:255'],
        ], [
            'login.required' => 'Email atau nomor HP wajib diisi.',
        ]);

        $login = trim($data['login']);
        if (preg_match('/^(08|\+62)/', $login)) {
            $phone = preg_replace('/^\+?62(?=8)/', '0', preg_replace('/[\s\-()]/', '', $login));
            $user = User::where('phone', $phone)->where('role', 'warga')->first();
        } else {
            $user = User::whereRaw('LOWER(email) = ?', [strtolower($login)])
                ->where('role', 'warga')
                ->first();
        }

        if ($user && $user->password_reset_requested_at === null) {
            $user->password_reset_requested_at = now();
            $user->save();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Jika nomor atau email terdaftar, permintaan reset sandi Anda telah diteruskan ke admin desa. Admin akan mengirim sandi sementara melalui WhatsApp ke nomor yang terdaftar.',
        ]);
    }

    /**
     * POST /api/warga/logout
     */
    public function logout(Request $request)
    {
        $token = $request->user()->currentAccessToken();
        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return response()->json(['status' => 'success', 'message' => 'Logout berhasil.']);
    }

    /**
     * GET /api/warga/verify
     */
    public function verify(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'warga') {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role' => $user->role,
                    'must_change_password' => (bool) $user->must_change_password,
                ],
            ],
        ]);
    }

    /**
     * Verifikasi token reCAPTCHA v2 ke server Google.
     * Mengembalikan true jika secret kosong (fitur nonaktif) atau jika Google mengonfirmasi success.
     * Fail closed: jika Google tidak bisa dihubungi atau terjadi error, kembalikan false.
     */
    private function verifyRecaptcha(Request $request): bool
    {
        $secret = config('services.recaptcha.secret');

        if (empty($secret)) {
            return true;
        }

        $token = $request->input('recaptcha_token', '');

        if (empty($token)) {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(5)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $request->ip(),
            ]);

            return $response->json('success') === true;
        } catch (\Throwable) {
            return false;
        }
    }
}
