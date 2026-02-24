<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Traits\CaptchaTrait;
use Illuminate\Support\Facades\Http;

class LoginController extends Controller
{
    use CaptchaTrait;
    public function showLoginForm()
    {
        $mathCaptcha = $this->generateMathCaptcha();
        return view('auth.login', compact('mathCaptcha'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'g-recaptcha-response' => ['nullable', 'string'],
            'math_captcha' => ['nullable', 'string'],
        ]);

        // Smart CAPTCHA Validation
        if ($request->filled('g-recaptcha-response')) {
            try {
                $response = Http::asForm()->timeout(10)->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => env('GOOGLE_RECAPTCHA_SECRET'),
                    'response' => $request->input('g-recaptcha-response'),
                    'remoteip' => $request->ip(),
                ]);

                if (!$response->successful() || !$response->json()['success']) {
                    return back()->withErrors(['captcha' => 'ReCAPTCHA verification failed. Please try again.'])->onlyInput('email');
                }
            } catch (\Exception $e) {
                // Log the error or handle it (currently falling back to math captcha or just allowing if recaptcha fails)
                \Log::error('reCAPTCHA Verification Error: ' . $e->getMessage());
                return back()->withErrors(['captcha' => 'reCAPTCHA service is currently unavailable. Please use the math captcha if available or try again later.'])->onlyInput('email');
            }
        } else {
             if (!$this->validateMathCaptcha($request->input('math_captcha'))) {
                return back()->withErrors(['captcha' => 'The math answer is incorrect.'])->onlyInput('email');
            }
        }

        // Remove captcha fields from credentials before attempting login
        unset($credentials['g-recaptcha-response']);
        unset($credentials['math_captcha']);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
