<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test halaman login dapat dirender dengan komponen Inertia dan Captcha.
     */
    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Auth/Login')
            ->has('captchaSvg')
        );
        $this->assertNotEmpty(session('siakad_captcha'));
    }

    /**
     * Test refresh kode keamanan captcha via AJAX JSON.
     */
    public function test_captcha_can_be_refreshed_via_ajax(): void
    {
        $response = $this->getJson(route('captcha.refresh'));

        $response->assertStatus(200);
        $response->assertJsonStructure(['captchaSvg']);
        $this->assertNotEmpty(session('siakad_captcha'));
    }

    /**
     * Test gagal login apabila captcha salah.
     */
    public function test_user_cannot_login_with_invalid_captcha(): void
    {
        $user = User::create([
            'name' => 'Admin SIAKAD',
            'username' => 'admin',
            'email' => 'admin@ukri.ac.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $response = $this->withSession(['siakad_captcha' => 'ABCDE'])
            ->post(route('login.post'), [
                'username' => 'admin',
                'password' => 'password',
                'captcha' => 'WRONG',
            ]);

        $response->assertSessionHasErrors(['captcha']);
        $this->assertGuest();
    }

    /**
     * Test berhasil login menggunakan username (NPM/NIP/Admin) dan captcha valid.
     */
    public function test_user_can_login_with_username_and_valid_captcha(): void
    {
        $user = User::create([
            'name' => 'Admin SIAKAD',
            'username' => 'admin',
            'email' => 'admin@ukri.ac.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $response = $this->withSession(['siakad_captcha' => 'FP0P3'])
            ->post(route('login.post'), [
                'username' => 'admin',
                'password' => 'password',
                'captcha' => 'FP0P3',
            ]);

        $response->assertRedirect(route('siakad.portal'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test berhasil login menggunakan alamat email (case-insensitive captcha).
     */
    public function test_user_can_login_with_email_and_case_insensitive_captcha(): void
    {
        $user = User::create([
            'name' => 'Dosen UKRI',
            'username' => '198503122010121002',
            'email' => 'dosen@ukri.ac.id',
            'role' => 'dosen',
            'password' => Hash::make('password'),
        ]);

        $response = $this->withSession(['siakad_captcha' => 'FP0P3'])
            ->post(route('login.post'), [
                'username' => 'dosen@ukri.ac.id',
                'password' => 'password',
                'captcha' => 'fp0p3',
            ]);

        $response->assertRedirect(route('siakad.portal'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test user yang sudah login dapat melakukan logout.
     */
    public function test_authenticated_user_can_logout(): void
    {
        $user = User::create([
            'name' => 'Mahasiswa Utama',
            'username' => '2210631170000',
            'email' => 'mahasiswa@ukri.ac.id',
            'role' => 'mahasiswa',
            'password' => Hash::make('password'),
        ]);

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    /**
     * Test user yang sudah terautentikasi dialihkan bila membuka /login.
     */
    public function test_authenticated_user_is_redirected_away_from_login(): void
    {
        $user = User::create([
            'name' => 'Admin SIAKAD',
            'username' => 'admin',
            'email' => 'admin@ukri.ac.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $response = $this->actingAs($user)->get(route('login'));

        $response->assertRedirect(route('siakad.portal'));
    }
}
