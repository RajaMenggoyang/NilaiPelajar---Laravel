<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Traits\CaptchaTrait;
use Illuminate\Support\Facades\Http;

class RegisterController extends Controller
{
    use CaptchaTrait;
    public function showRegistrationForm()
    {
        $mathCaptcha = $this->generateMathCaptcha();
        return view('auth.register', compact('mathCaptcha'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'nis' => ['required', 'string', 'max:20', 'unique:users'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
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
                    return back()->withErrors(['captcha' => 'ReCAPTCHA verification failed. Please try again.'])->withInput();
                }
            } catch (\Exception $e) {
                \Log::error('reCAPTCHA Verification Error (Register): ' . $e->getMessage());
                return back()->withErrors(['captcha' => 'reCAPTCHA service is currently unavailable. Please use the math captcha if available or try again later.'])->withInput();
            }
        } else {
             if (!$this->validateMathCaptcha($request->input('math_captcha'))) {
                return back()->withErrors(['captcha' => 'The math answer is incorrect.'])->withInput();
            }
        }

        $user = User::create([
            'nis' => $request->nis,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa', // Default role set to 'siswa'
        ]);

        // Auth::login($user); // Disable auto-login

        return redirect()->route('login')->with('success', 'Registration successful! Please login with your new account.');
    }
}
