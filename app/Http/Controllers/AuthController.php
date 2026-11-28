<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class AuthController extends Controller
{
    /**
     * Tampilkan Halaman Login SIAKAD UKRI.
     */
    public function showLoginForm(Request $request): Response|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('siakad.portal');
        }

        $captcha = $this->generateCaptcha();
        $request->session()->put('siakad_captcha', $captcha['code']);

        return Inertia::render('Auth/Login', [
            'captchaSvg' => $captcha['svg'],
        ]);
    }

    /**
     * Refresh kode keamanan Captcha via AJAX.
     */
    public function refreshCaptcha(Request $request): JsonResponse
    {
        $captcha = $this->generateCaptcha();
        $request->session()->put('siakad_captcha', $captcha['code']);

        return response()->json([
            'captchaSvg' => $captcha['svg'],
        ]);
    }

    /**
     * Proses autentikasi login pengguna SIAKAD UKRI.
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'captcha' => ['required', 'string'],
        ], [
            'username.required' => 'Kolom Username wajib diisi.',
            'password.required' => 'Kolom Password wajib diisi.',
            'captcha.required' => 'Kode Keamanan wajib diisi.',
        ]);

        $storedCaptcha = (string) $request->session()->get('siakad_captcha', '');
        if ($storedCaptcha === '' || strtoupper($request->input('captcha')) !== strtoupper($storedCaptcha)) {
            return back()
                ->withErrors(['captcha' => 'Kode keamanan tidak sesuai. Silakan coba lagi.'])
                ->withInput($request->only('username'));
        }

        $usernameInput = trim($request->input('username'));
        $user = User::where('username', $usernameInput)
            ->orWhere('email', $usernameInput)
            ->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return back()
                ->withErrors(['username' => 'Username atau Password salah. Periksa kembali data login Anda.'])
                ->withInput($request->only('username'));
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $request->session()->forget('siakad_captcha');

        return redirect()->intended(route('siakad.portal'))
            ->with('success', "Selamat datang di SIAKAD UKRI, {$user->name}!");
    }

    /**
     * Logout dari sistem SIAKAD UKRI.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout dari SIAKAD UKRI.');
    }

    /**
     * Generate 5-karakter Captcha acak dan markup SVG keamanan.
     *
     * @return array{code: string, svg: string}
     */
    protected function generateCaptcha(): array
    {
        $chars = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $code = '';
        $length = 5;
        $maxIndex = strlen($chars) - 1;

        for ($i = 0; $i < $length; $i++) {
            $code .= $chars[random_int(0, $maxIndex)];
        }

        $width = 170;
        $height = 42;

        $lines = '';
        for ($i = 0; $i < 6; $i++) {
            $x1 = 0;
            $y1 = random_int(6, $height - 6);
            $cx1 = random_int(30, 65);
            $cy1 = random_int(4, $height - 4);
            $cx2 = random_int(95, 140);
            $cy2 = random_int(4, $height - 4);
            $x2 = $width;
            $y2 = random_int(6, $height - 6);
            $color = ['#fca5a5', '#f87171', '#fda4af', '#f43f5e', '#ef4444'][random_int(0, 4)];
            $lines .= "<path d=\"M {$x1} {$y1} C {$cx1} {$cy1}, {$cx2} {$cy2}, {$x2} {$y2}\" fill=\"none\" stroke=\"{$color}\" stroke-width=\"1.5\" opacity=\"0.6\" />";
        }

        // Noise dots
        $dots = '';
        for ($i = 0; $i < 30; $i++) {
            $dx = random_int(4, $width - 4);
            $dy = random_int(4, $height - 4);
            $r = random_int(1, 2);
            $dots .= "<circle cx=\"{$dx}\" cy=\"{$dy}\" r=\"{$r}\" fill=\"#f87171\" opacity=\"0.4\" />";
        }

        // Characters with rotation & slight vertical offset
        $textElements = '';
        $charX = 18;
        for ($i = 0; $i < $length; $i++) {
            $char = $code[$i];
            $rot = random_int(-14, 14);
            $y = random_int(27, 30);
            $textColor = ['#881337', '#991b1b', '#7f1d1d', '#9f1239'][random_int(0, 3)];
            $textElements .= "<text x=\"{$charX}\" y=\"{$y}\" fill=\"{$textColor}\" font-family=\"ui-monospace, monospace, Arial\" font-size=\"22\" font-weight=\"bold\" transform=\"rotate({$rot}, {$charX}, {$y})\">{$char}</text>";
            $charX += 28;
        }

        $svg = "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"{$width}\" height=\"{$height}\" viewBox=\"0 0 {$width} {$height}\" class=\"w-full h-full select-none\">"
            ."<rect width=\"{$width}\" height=\"{$height}\" rx=\"4\" fill=\"#fff8f8\" stroke=\"#fecdd3\" stroke-width=\"1\" />"
            .$lines
            .$dots
            .$textElements
            .'</svg>';

        return [
            'code' => $code,
            'svg' => $svg,
        ];
    }
}
