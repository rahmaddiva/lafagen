<?php

namespace Tests\Feature;

use App\Enums\Community;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    private function member(): User
    {
        return User::factory()->create(['community' => Community::FAD, 'role' => 'anggota']);
    }

    public function test_guest_redirected_to_login(): void
    {
        $this->get('/fad/profile')->assertRedirect('/fad/login');
    }

    public function test_member_can_view_profile_page(): void
    {
        $u = $this->member();
        $this->actingAs($u)->get('/fad/profile')->assertOk()->assertInertia(
            fn ($p) => $p->component('Profile/Edit')
                ->where('user.email', $u->email)
                ->where('user.role', 'anggota')
        );
    }

    public function test_admin_can_view_profile_page(): void
    {
        $u = User::factory()->create(['community' => Community::FAD, 'role' => 'admin']);
        $this->actingAs($u)->get('/fad/profile')->assertOk()
            ->assertInertia(fn ($p) => $p->where('user.role', 'admin'));
    }

    public function test_member_can_update_own_profile(): void
    {
        $u = $this->member();
        $this->actingAs($u)->patch('/fad/profile', [
            'name' => 'Nama Baru',
            'email' => 'baru-profil@lafagen.test',
        ])->assertRedirect('/fad/profile');

        $fresh = $u->fresh();
        $this->assertSame('Nama Baru', $fresh->name);
        $this->assertSame('baru-profil@lafagen.test', $fresh->email);
    }

    public function test_profile_update_cannot_escalate_role_or_community(): void
    {
        $u = $this->member();
        $this->actingAs($u)->patch('/fad/profile', [
            'name' => 'Tetap Anggota',
            'email' => $u->email,
            'role' => 'admin',
            'community' => 'genre',
        ])->assertRedirect('/fad/profile');

        $fresh = $u->fresh();
        $this->assertSame('anggota', $fresh->role->value);
        $this->assertSame(Community::FAD, $fresh->community);
    }

    public function test_profile_update_rejects_duplicate_email(): void
    {
        User::factory()->create(['community' => Community::GENRE, 'email' => 'dipakai@lafagen.test']);
        $u = $this->member();

        $this->actingAs($u)->patch('/fad/profile', [
            'name' => $u->name,
            'email' => 'dipakai@lafagen.test',
        ])->assertSessionHasErrors('email');

        $this->assertNotSame('dipakai@lafagen.test', $u->fresh()->email);
    }

    public function test_update_password_success(): void
    {
        $u = $this->member(); // factory password = "password"
        $this->actingAs($u)->patch('/fad/profile/password', [
            'current_password' => 'password',
            'password' => 'PasswordBaru123',
            'password_confirmation' => 'PasswordBaru123',
        ])->assertRedirect('/fad/profile');

        $this->assertTrue(Hash::check('PasswordBaru123', $u->fresh()->password));
    }

    public function test_update_password_requires_correct_current_password(): void
    {
        $u = $this->member();
        $this->actingAs($u)->patch('/fad/profile/password', [
            'current_password' => 'salah-total',
            'password' => 'PasswordBaru123',
            'password_confirmation' => 'PasswordBaru123',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password', $u->fresh()->password));
    }

    public function test_update_password_requires_confirmation_and_min_length(): void
    {
        $u = $this->member();
        $this->actingAs($u)->patch('/fad/profile/password', [
            'current_password' => 'password',
            'password' => 'pendek',
            'password_confirmation' => 'beda',
        ])->assertSessionHasErrors(['password']);
    }

    public function test_new_password_must_differ_from_current(): void
    {
        $u = $this->member();
        $this->actingAs($u)->patch('/fad/profile/password', [
            'current_password' => 'password',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('password');
    }

    public function test_profile_is_community_scoped(): void
    {
        $genre = User::factory()->create(['community' => Community::GENRE, 'role' => 'anggota']);
        // User genre membuka /fad/profile → diarahkan ke dashboard komunitasnya.
        $this->actingAs($genre)->get('/fad/profile')->assertRedirect('/genre/dashboard');
    }

    public function test_weak_password_without_combination_is_rejected(): void
    {
        $u = $this->member(); // password saat ini: "password"

        // Huruf kecil + angka, tanpa huruf besar → ditolak kebijakan kombinasi.
        $this->actingAs($u)->patch('/fad/profile/password', [
            'current_password' => 'password',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password', $u->fresh()->password));
    }
}
