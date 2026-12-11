<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Profile/Edit', [
            'title' => 'Pengaturan',
            'community' => $request->attributes->get('community')->config(),
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
                'community' => $user->community->value,
            ],
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        // Hanya nama & email — role/komunitas sengaja tidak dapat diubah sendiri.
        $user->update($request->safe()->only(['name', 'email']));

        return redirect('/'.$user->community->value.'/profile')
            ->with('success', 'Profil diperbarui.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        // Cast `hashed` pada model meng-hash nilai ini secara otomatis.
        $user->update(['password' => $request->validated()['password']]);

        return redirect('/'.$user->community->value.'/profile')
            ->with('success', 'Password diperbarui.');
    }
}
