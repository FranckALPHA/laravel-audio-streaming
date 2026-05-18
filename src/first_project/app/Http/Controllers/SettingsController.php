<?php

namespace App\Http\Controllers;

use App\Models\Abonnement;
use App\Models\Theme;
use Database\Seeders\ThemeSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function index()
    {
        $user = auth()->user()->load('theme');
        $themeReady = Schema::hasTable('themes') && Schema::hasColumn('users', 'theme_id');
        $currentAbonnement = Abonnement::query()
            ->where('user_id', $user->id)
            ->where('actif', true)
            ->orderByDesc('date_debut')
            ->first();

        $themes = collect();
        $seeded = false;
        if ($themeReady) {
            if (Theme::count() === 0) {
                (new ThemeSeeder())->run();
                $seeded = true;
            }
            $themes = Theme::all();
        }

        return view('spa.settings', compact('user', 'themes', 'themeReady', 'seeded', 'currentAbonnement'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success_profile', 'Profil mis à jour avec succès.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.'])
                         ->with('open_password', true);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success_password', 'Mot de passe modifié avec succès.');
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        $user = auth()->user();

        // Supprimer l'ancien avatar si existant
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        return back()->with('success_profile', 'Photo de profil mise à jour.');
    }

    public function updateTheme(Request $request)
    {
        if (!Schema::hasTable('themes') || !Schema::hasColumn('users', 'theme_id')) {
            return back()->withErrors(['theme_id' => 'Les thèmes ne sont pas initialisés. Lancez les migrations et le seeder.']);
        }

        $request->validate([
            'theme_id' => ['required', 'exists:themes,id'],
        ]);

        auth()->user()->update(['theme_id' => $request->theme_id]);

        return back()->with('success_theme', 'Thème appliqué avec succès.');
    }

    public function updatePrivacy(Request $request)
    {
        $user = auth()->user();

        $prefs = $user->preferences ?? [];
        // Toujours vrai: consentement RGPD/politique validé à l'inscription.
        $prefs['privacy_policy_accepted'] = true;
        $prefs['public_playlists']  = $request->boolean('public_playlists');
        $prefs['share_activity']    = $request->boolean('share_activity');
        $prefs['private_session']   = $request->boolean('private_session');

        $user->update(['preferences' => $prefs]);

        return back()->with('success_privacy', 'Préférences de confidentialité mises à jour.');
    }

    public function anonymizeAccount(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'delete_password' => ['required', 'string'],
        ]);

        if (!Hash::check($request->delete_password, $user->password)) {
            return back()
                ->withErrors(['delete_password' => 'Mot de passe incorrect.'])
                ->with('open_account_modal', 'delete');
        }

        DB::transaction(function () use ($user) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $anonEmail = sprintf(
                'anonymized_%d_%d@anon.local',
                $user->id,
                now()->timestamp
            );

            $user->forceFill([
                'name' => 'Utilisateur supprimé',
                'email' => $anonEmail,
                'password' => Hash::make(Str::random(48)),
                'avatar' => null,
                'preferences' => [
                    'privacy_policy_accepted' => true,
                    'account_anonymized' => true,
                    'anonymized_at' => now()->toIso8601String(),
                ],
                'remember_token' => null,
            ])->save();

            $user->tokens()->delete();
        });

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Votre compte a été supprimé.');
    }
}
