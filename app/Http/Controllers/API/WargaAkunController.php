<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WargaAkunController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->where('role', 'warga');

        if ($request->input('status') === 'permintaan') {
            $query->whereNotNull('password_reset_requested_at');
        }

        if ($request->filled('q')) {
            $search = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $request->input('q'));
            $query->where(function ($query) use ($search) {
                $query->whereRaw('name LIKE ? ESCAPE ?', ["%{$search}%", '\\'])
                    ->orWhereRaw('phone LIKE ? ESCAPE ?', ["%{$search}%", '\\']);
            });
        }

        $resetRequests = User::query()
            ->where('role', 'warga')
            ->whereNotNull('password_reset_requested_at')
            ->count();

        $paginator = $query
            ->orderByRaw('password_reset_requested_at IS NULL')
            ->orderBy('password_reset_requested_at')
            ->orderByDesc('created_at')
            ->paginate(15);
        $data = $paginator->getCollection()->map(function (User $user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
                'created_at' => $user->created_at->format('Y-m-d'),
                'must_change_password' => (bool) $user->must_change_password,
                'password_reset_requested_at' => $user->password_reset_requested_at?->format('Y-m-d H:i'),
                'password_reset_requested_iso' => $user->password_reset_requested_at?->toIso8601String(),
                'reset_requested' => (bool) $user->password_reset_requested_at,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $data,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'total' => $paginator->total(),
                'reset_requests' => $resetRequests,
            ],
        ]);
    }

    public function resetPassword(Request $request, $id)
    {
        $user = User::query()->where('role', 'warga')->find($id);
        if (! $user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun warga tidak ditemukan.',
            ], 404);
        }

        $alphabet = '23456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz';
        $temporaryPassword = '';
        for ($i = 0; $i < 10; $i++) {
            $temporaryPassword .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        $user->password = $temporaryPassword;
        $user->must_change_password = true;
        $user->password_reset_requested_at = null;
        $user->save();
        $user->tokens()->delete();

        Log::info('Admin mereset sandi warga', [
            'admin_id' => $request->user()->id,
            'warga_id' => $user->id,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Sandi warga berhasil direset.',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
                'temporary_password' => $temporaryPassword,
            ],
        ])->header('Cache-Control', 'no-store');
    }

    public function dismissResetRequest($id)
    {
        $user = User::query()->where('role', 'warga')->find($id);
        if (! $user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun warga tidak ditemukan.',
            ], 404);
        }

        $user->password_reset_requested_at = null;
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Permintaan reset diabaikan.',
        ]);
    }
}
