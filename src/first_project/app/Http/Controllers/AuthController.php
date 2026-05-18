<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:4|confirmed',
            'accepted_privacy_policy' => 'accepted',
        ]);

        $code = rand(100000, 999999);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'verification_code' => $code,
            'preferences' => [
                'privacy_policy_accepted' => true,
                'public_playlists' => false,
                'share_activity' => false,
                'private_session' => false,
            ],
        ]);

        // Envoyer l'email avec le code
        try {
            Mail::raw("Votre code de vérification est : $code", function ($message) use ($user) {
                $message->to($user->email)
                        ->subject("Code de vérification - " . config('app.name'));
            });
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning("Impossible d'envoyer l'email de vérification : " . $e->getMessage());
            // Pour faciliter le test en local si le serveur de mail n'est pas configuré
            session()->flash('verification_code_fallback', "Le serveur de messagerie n'est pas configuré. Pour le test, votre code de vérification est : $code");
        }

        Auth::login($user);

        return redirect()->route('verification.notice');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('app.home'));
        }

        return back()->withErrors([
            'email' => 'Les identifiants ne correspondent pas.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function showVerify()
    {
        if (auth()->user() && auth()->user()->hasVerifiedEmail()) {
            return redirect()->route('app.home');
        }
        return view('auth.verify');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = auth()->user();

        if ((string)$request->code === (string)$user->verification_code) {
            $user->email_verified_at = now();
            $user->verification_code = null;
            $user->save();

            return redirect()->route('app.home');
        }

        return back()->withErrors([
            'code' => 'Le code de vérification est incorrect.',
        ]);
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        try {
            $status = Password::sendResetLink(
                $request->only('email')
            );

            return $status === Password::RESET_LINK_SENT
                        ? back()->with(['status' => __($status)])
                        : back()->withErrors(['email' => __($status)]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning("Impossible d'envoyer le mail de réinitialisation : " . $e->getMessage());
            
            $user = User::where('email', $request->email)->first();
            if ($user) {
                $token = Password::getRepository()->create($user);
                $resetUrl = route('password.reset', ['token' => $token, 'email' => $request->email]);
                return back()->with(['status' => "Le serveur de messagerie n'est pas configuré. Pour vos tests en local, voici le lien de réinitialisation : " . $resetUrl]);
            }
            
            return back()->withErrors(['email' => "Nous n'avons pas trouvé d'utilisateur avec cette adresse email."]);
        }
    }

    public function showResetPassword(Request $request, $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:4|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
                    ? redirect()->route('login')->with('status', __($status))
                    : back()->withErrors(['email' => __($status)]);
    }
}
