<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Inertia\Inertia;
use Inertia\Response;

class ForgotPasswordController extends Controller
{
    public function create(Request $request): Response
    {
        return Inertia::render('Auth/ForgotPassword', [
            'title' => 'Lupa Password',
            'community' => $request->attributes->get('community')->config(),
        ]);
    }

    public function store(ForgotPasswordRequest $request): RedirectResponse
    {
        $community = $request->attributes->get('community');

        // Email unik secara global, tetapi tautan reset hanya dikirim bila akun
        // memang milik komunitas di URL ini — mencegah tautan reset menyeberang
        // komunitas lewat /genre/forgot-password untuk email akun FAD, dst.
        $user = User::query()
            ->where('email', $request->validated()['email'])
            ->where('community', $community->value)
            ->first();

        if ($user) {
            Password::sendResetLink(['email' => $user->email]);
        }

        // Pesan seragam baik email terdaftar maupun tidak (anti-enumerasi akun).
        return redirect('/'.$community->value.'/forgot-password')
            ->with('success', 'Jika email terdaftar, kami telah mengirim tautan untuk mengatur ulang kata sandi.');
    }
}
