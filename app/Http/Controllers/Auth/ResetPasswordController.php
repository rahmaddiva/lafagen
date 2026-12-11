<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Inertia\Inertia;
use Inertia\Response;

class ResetPasswordController extends Controller
{
    public function edit(Request $request, string $token): Response
    {
        return Inertia::render('Auth/ResetPassword', [
            'title' => 'Atur Ulang Password',
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function store(ResetPasswordRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Route reset bersifat global (tanpa prefix komunitas). Komunitas tujuan
        // login ditentukan dari akun pemilik email, bukan dari URL.
        $loginCommunity = User::query()
            ->where('email', $data['email'])
            ->first()
            ?->community?->value ?? 'fad';

        $status = Password::reset($data, function (User $user, string $password) {
            // Cast `hashed` pada model meng-hash nilai ini secara otomatis.
            $user->forceFill(['password' => $password])->save();
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect('/'.$loginCommunity.'/login')
                ->with('success', 'Kata sandi berhasil diubah. Silakan masuk.');
        }

        // Token salah/kedaluwarsa, email tak dikenal, dsb. — pesan dari broker
        // Bahasa Indonesia sudah sesuai; tampilkan pada field email.
        return back()->withErrors(['email' => [__($status)]]);
    }
}
