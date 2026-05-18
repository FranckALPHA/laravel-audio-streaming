@extends('spa.layouts.app')

@push('styles')
<style>
    .theme-card { transition: all .2s ease; cursor: pointer; }
    .theme-card:hover { transform: translateY(-3px); }
    .theme-card.selected { box-shadow: 0 0 0 2px var(--ring-color, #72fe8f); }
    .toggle-track { transition: background .2s ease; }
    .toggle-thumb { transition: transform .2s ease; }
    input[type="checkbox"]:checked + .toggle-track { background-color: #72fe8f; }
    input[type="checkbox"]:checked + .toggle-track .toggle-thumb { transform: translateX(1.5rem); }
    .avatar-ring { box-shadow: 0 0 0 3px rgba(114,254,143,.35); }
</style>
@endpush

@section('content')
<div class="max-w-3xl mx-auto space-y-8 pb-8">

    {{-- En-tête --}}
    <header class="mb-4">
        <h1 class="text-4xl font-extrabold font-headline tracking-tighter text-white mb-2">Paramètres</h1>
        <p class="text-on-surface-variant text-sm">Gérez votre compte et vos préférences.</p>
    </header>

    {{-- ✅ Notifications --}}
    @foreach(['success_profile' => 'check-circle', 'success_password' => 'check-circle', 'success_theme' => 'palette', 'success_privacy' => 'shield'] as $key => $icon)
        @if(session($key))
        <div class="flex items-center gap-3 bg-primary/15 border border-primary/30 text-primary rounded-xl px-5 py-3 text-sm font-semibold animate-pulse">
            <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
            {{ session($key) }}
        </div>
        @endif
    @endforeach

    {{-- ============================================================
         Section Profil
    ============================================================ --}}
    <section id="theme" class="bg-surface-container rounded-2xl p-8 border border-outline-variant/15 shadow-xl">
        <div class="flex items-center gap-4 mb-8">
            <i data-lucide="user" class="text-primary w-6 h-6"></i>
            <h2 class="text-xl font-bold font-headline text-white">Profil</h2>
        </div>

        {{-- Avatar --}}
        <div class="flex items-center gap-6 mb-8 p-4 bg-surface-container-high rounded-xl">
            <div class="relative group">
                <label for="avatar-input" class="cursor-pointer block">
                    <div class="w-20 h-20 rounded-full bg-surface-container-highest border-4 border-primary/30 flex items-center justify-center overflow-hidden avatar-ring" id="avatar-preview-wrap">
                        @if($user->avatar)
                            <img id="avatar-preview" src="{{ Storage::url($user->avatar) }}" alt="Avatar"
                                 class="w-full h-full object-cover"/>
                        @else
                            <i data-lucide="user" class="w-10 h-10 text-on-surface-variant" id="avatar-icon"></i>
                            <img id="avatar-preview" src="" alt="" class="w-full h-full object-cover hidden"/>
                        @endif
                    </div>
                    <div class="absolute inset-0 rounded-full bg-black/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <i data-lucide="camera" class="text-white w-6 h-6"></i>
                    </div>
                </label>
            </div>
            <div class="flex-1">
                <p class="font-bold text-white text-lg">{{ $user->name }}</p>
                <p class="text-on-surface-variant text-sm">{{ $user->email }}</p>
                <span class="inline-block mt-1 bg-primary/15 text-primary text-xs font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                    {{ ucfirst($user->role ?? 'Membre') }}
                </span>
                <p class="text-xs text-on-surface-variant mt-2">Cliquez sur la photo pour changer l'avatar (max 2 Mo)</p>
            </div>
        </div>

        {{-- Upload avatar (formulaire séparé) --}}
        <form method="POST" action="{{ route('app.settings.avatar') }}" enctype="multipart/form-data" id="avatar-form" class="hidden">
            @csrf
            <input type="file" name="avatar" id="avatar-input" accept="image/*" class="hidden"
                   onchange="previewAvatar(this); document.getElementById('avatar-form').submit()"/>
        </form>

        {{-- Formulaire Profil --}}
        <form method="POST" action="{{ route('app.settings.profile') }}" class="space-y-5">
            @csrf
            <div class="grid md:grid-cols-2 gap-5">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-on-surface-variant uppercase tracking-widest" for="name">Nom complet</label>
                    <input id="name" name="name" type="text"
                           value="{{ old('name', $user->name) }}"
                           class="w-full bg-surface-container-high border @error('name') border-red-500 @else border-outline-variant/20 @enderror rounded-xl py-3 px-4 text-white text-sm focus:ring-1 focus:ring-primary focus:border-primary transition-colors placeholder:text-on-surface-variant"
                           placeholder="Votre nom"/>
                    @error('name')
                        <p class="text-red-400 text-xs mt-1 flex items-center gap-1"><i data-lucide="alert-circle" class="w-4 h-4"></i>{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-on-surface-variant uppercase tracking-widest" for="email">Adresse e-mail</label>
                    <input id="email" name="email" type="email"
                           value="{{ old('email', $user->email) }}"
                           class="w-full bg-surface-container-high border @error('email') border-red-500 @else border-outline-variant/20 @enderror rounded-xl py-3 px-4 text-white text-sm focus:ring-1 focus:ring-primary focus:border-primary transition-colors placeholder:text-on-surface-variant"
                           placeholder="votre@email.com"/>
                    @error('email')
                        <p class="text-red-400 text-xs mt-1 flex items-center gap-1"><i data-lucide="alert-circle" class="w-4 h-4"></i>{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-primary text-on-primary-container font-bold px-6 py-2.5 rounded-full hover:scale-105 active:scale-95 transition-transform text-sm">
                    Sauvegarder le profil
                </button>
            </div>
        </form>
    </section>

    {{-- ============================================================
         Section Mot de passe
    ============================================================ --}}
    <section class="bg-surface-container rounded-2xl p-8 border border-outline-variant/15 shadow-xl">
        <div class="flex items-center gap-4 mb-6">
            <i data-lucide="lock" class="text-primary w-6 h-6"></i>
            <h2 class="text-xl font-bold font-headline text-white">Mot de passe</h2>
        </div>

        <form method="POST" action="{{ route('app.settings.password') }}" class="space-y-5">
            @csrf
            <div class="space-y-2">
                <label class="text-xs font-bold text-on-surface-variant uppercase tracking-widest" for="current_password">Mot de passe actuel</label>
                <input id="current_password" name="current_password" type="password"
                       class="w-full bg-surface-container-high border @error('current_password') border-red-500 @else border-outline-variant/20 @enderror rounded-xl py-3 px-4 text-white text-sm focus:ring-1 focus:ring-primary focus:border-primary transition-colors"
                       placeholder="••••••••"/>
                @error('current_password')
                    <p class="text-red-400 text-xs mt-1 flex items-center gap-1"><i data-lucide="alert-circle" class="w-4 h-4"></i>{{ $message }}</p>
                @enderror
            </div>
            <div class="grid md:grid-cols-2 gap-5">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-on-surface-variant uppercase tracking-widest" for="password">Nouveau mot de passe</label>
                    <input id="password" name="password" type="password"
                           class="w-full bg-surface-container-high border @error('password') border-red-500 @else border-outline-variant/20 @enderror rounded-xl py-3 px-4 text-white text-sm focus:ring-1 focus:ring-primary focus:border-primary transition-colors"
                           placeholder="Min. 8 caractères"/>
                    @error('password')
                        <p class="text-red-400 text-xs mt-1 flex items-center gap-1"><i data-lucide="alert-circle" class="w-4 h-4"></i>{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-on-surface-variant uppercase tracking-widest" for="password_confirmation">Confirmer</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                           class="w-full bg-surface-container-high border border-outline-variant/20 rounded-xl py-3 px-4 text-white text-sm focus:ring-1 focus:ring-primary focus:border-primary transition-colors"
                           placeholder="Répétez le mot de passe"/>
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit"
                        class="border border-outline-variant/30 text-white font-bold px-6 py-2.5 rounded-full hover:bg-surface-container-highest active:scale-95 transition-all text-sm">
                    Changer le mot de passe
                </button>
            </div>
        </form>
    </section>

    {{-- ============================================================
         Section Apparence / Thème
    ============================================================ --}}
    <section class="bg-surface-container rounded-2xl p-8 border border-outline-variant/15 shadow-xl">
        <div class="flex items-center gap-4 mb-6">
            <i data-lucide="palette" class="text-primary w-6 h-6"></i>
            <h2 class="text-xl font-bold font-headline text-white">Apparence</h2>
        </div>
        <p class="text-on-surface-variant text-sm mb-6">Choisissez la couleur d'accent de l'interface.</p>

        @if(!$themeReady)
            <div class="mb-6 rounded-xl border border-amber-500/40 bg-amber-500/10 px-4 py-3 text-amber-200 text-sm">
                Les thèmes ne sont pas initialisés. Exécutez :
                <div class="mt-2 font-mono text-xs text-amber-100">
                    php artisan migrate<br/>
                    php artisan db:seed --class=ThemeSeeder
                </div>
            </div>
        @elseif($seeded)
            <div class="mb-6 rounded-xl border border-primary/30 bg-primary/10 px-4 py-3 text-primary text-sm">
                Thèmes installés automatiquement pour vous.
            </div>
        @elseif($themes->isEmpty())
            <div class="mb-6 rounded-xl border border-amber-500/40 bg-amber-500/10 px-4 py-3 text-amber-200 text-sm">
                Aucun thème disponible pour l’instant. Lancez le seeder ThemeSeeder.
            </div>
        @endif

        <form method="POST" action="{{ route('app.settings.theme') }}" id="theme-form">
            @csrf
            <input type="hidden" name="theme_id" id="selected-theme-id" value="{{ $user->theme_id }}"/>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($themes as $theme)
                @php
                    $cfg     = $theme->config ?? [];
                    $primary = $cfg['primary']           ?? '#72fe8f';
                    $from    = $cfg['gradientFrom']      ?? $primary;
                    $to      = $cfg['gradientTo']        ?? $primary;
                    $bg      = $cfg['surface']           ?? '#0e0e0e';
                    $active  = $user->theme_id == $theme->id;
                @endphp
                <div class="theme-card rounded-2xl border-2 p-4 flex flex-col items-center gap-3 select-none
                            {{ $active ? 'border-primary/80' : 'border-outline-variant/20 hover:border-outline-variant/50' }}"
                     data-theme-id="{{ $theme->id }}"
                     data-primary="{{ $primary }}"
                     onclick="selectTheme({{ $theme->id }}, '{{ $primary }}')"
                     style="{{ $active ? '--ring-color:' . $primary : '' }}">

                    {{-- Swatch --}}
                    <div class="w-12 h-12 rounded-full"
                         style="background: linear-gradient(135deg, {{ $from }}, {{ $to }})"></div>

                    <span class="text-sm font-bold text-white">{{ $theme->name }}</span>

                    {{-- Pastilles couleur --}}
                    <div class="flex gap-1">
                        <div class="w-4 h-4 rounded-full" style="background:{{ $cfg['surfaceContainer'] ?? '#1a1a1a' }}"></div>
                        <div class="w-4 h-4 rounded-full" style="background:{{ $primary }}"></div>
                        <div class="w-4 h-4 rounded-full" style="background:{{ $cfg['surfaceContainerHighest'] ?? '#262626' }}"></div>
                    </div>

                    @if($active)
                    <span class="text-xs font-bold text-primary flex items-center gap-1">
                        <i data-lucide="check-circle" class="w-4 h-4 fill-current"></i>Actif
                    </span>
                    @endif
                </div>
                @endforeach
            </div>
        </form>
    </section>

    {{-- ============================================================
         Section Abonnement
    ============================================================ --}}
    <section class="bg-surface-container rounded-2xl p-8 border border-outline-variant/15 shadow-xl">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <i data-lucide="crown" class="text-primary w-6 h-6 fill-current"></i>
                <div>
                    <h2 class="text-xl font-bold font-headline text-white">Abonnement</h2>
                    @if($currentAbonnement)
                        <p class="text-on-surface-variant text-sm mt-0.5">
                            Plan actuel:
                            <span class="text-white font-semibold">{{ ucfirst($currentAbonnement->type) }}</span>
                            • {{ number_format((float) $currentAbonnement->prix, 2) }} €/mois
                        </p>
                    @else
                        <p class="text-on-surface-variant text-sm mt-0.5">Aucun abonnement actif pour le moment.</p>
                    @endif
                </div>
            </div>
            <a href="{{ route('app.abonnements') }}"
               class="bg-primary text-on-primary-container font-bold px-5 py-2 rounded-full hover:scale-105 transition-transform text-sm">
                Voir les offres
            </a>
        </div>
    </section>

    {{-- ============================================================
         Section Confidentialité
    ============================================================ --}}
    <section class="bg-surface-container rounded-2xl p-8 border border-outline-variant/15 shadow-xl">
        <div class="flex items-center gap-4 mb-6">
            <i data-lucide="shield-alert" class="text-primary w-6 h-6"></i>
            <h2 class="text-xl font-bold font-headline text-white">Confidentialité</h2>
        </div>

        <div class="mb-3 rounded-xl border border-primary/30 bg-primary/10 px-4 py-3">
            <p class="text-xs text-primary font-semibold">
                Politique de confidentialité: acceptée (obligatoire pour utiliser la plateforme).
            </p>
        </div>

        <form method="POST" action="{{ route('app.settings.privacy') }}" class="space-y-2" id="privacy-form">
            @csrf
            @php
                $prefs = $user->preferences ?? [];
            @endphp

            @foreach([
                ['key' => 'public_playlists',  'label' => 'Playlists publiques',    'desc' => 'Rendre vos nouvelles playlists visibles par tous.'],
                ['key' => 'share_activity',    'label' => "Activité d'écoute",       'desc' => "Partager ce que vous écoutez avec vos abonnés."],
                ['key' => 'private_session',   'label' => 'Session privée',          'desc' => 'Arrêter de partager votre activité temporairement.'],
            ] as $pref)
            @php $checked = $prefs[$pref['key']] ?? false; @endphp
            <div class="flex items-center justify-between p-4 hover:bg-surface-container-high rounded-xl transition-colors">
                <div>
                    <p class="font-bold text-white text-sm">{{ $pref['label'] }}</p>
                    <p class="text-xs text-on-surface-variant mt-0.5">{{ $pref['desc'] }}</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer" for="toggle-{{ $pref['key'] }}">
                    <input type="checkbox"
                           id="toggle-{{ $pref['key'] }}"
                           name="{{ $pref['key'] }}"
                           class="sr-only peer"
                           {{ $checked ? 'checked' : '' }}
                           onchange="document.getElementById('privacy-form').submit()"/>
                    <div class="toggle-track w-12 h-6 rounded-full border border-outline-variant/30
                                peer-checked:bg-primary bg-surface-container-highest relative">
                        <div class="toggle-thumb absolute left-1 top-1 w-4 h-4 rounded-full bg-outline
                                    peer-checked:translate-x-6 peer-checked:bg-on-primary-container transition-all duration-200"></div>
                    </div>
                </label>
            </div>
            @endforeach
        </form>
    </section>

    {{-- ============================================================
         Danger Zone
    ============================================================ --}}
    <section class="bg-surface-container rounded-2xl p-8 border border-red-500/20 shadow-xl">
        <div class="flex items-center gap-4 mb-4">
            <i data-lucide="alert-triangle" class="text-red-400 w-6 h-6"></i>
            <h2 class="text-xl font-bold font-headline text-white">Compte</h2>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" id="open-logout-modal"
                    class="border border-outline-variant/30 text-on-surface-variant font-semibold px-5 py-2.5 rounded-full hover:text-white hover:bg-surface-container-highest transition-colors text-sm inline-flex items-center gap-2">
                <i data-lucide="log-out" class="w-4 h-4"></i>
                Se déconnecter
            </button>
            <button type="button" id="open-delete-modal"
                    class="bg-red-500/20 border border-red-500/30 text-red-300 font-bold px-5 py-2.5 rounded-full hover:bg-red-500/30 transition-colors text-sm inline-flex items-center gap-2">
                <i data-lucide="user-x" class="w-4 h-4"></i>
                Supprimer mon compte
            </button>
        </div>
    </section>

</div>

<!-- Modal confirmation compte -->
<div id="account-action-modal" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>
    <div class="relative z-10 h-full w-full flex items-center justify-center p-6">
        <div class="w-full max-w-md rounded-2xl bg-surface-container border border-outline-variant/20 shadow-2xl">
            <div class="flex items-center justify-between px-6 py-5 border-b border-outline-variant/15">
                <h2 id="account-modal-title" class="text-white font-bold text-lg">Confirmation</h2>
                <button id="close-account-modal" class="text-on-surface-variant hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="px-6 py-6 space-y-4">
                <p id="account-modal-text" class="text-sm text-on-surface-variant"></p>

                <form id="account-logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                    @csrf
                    <div class="flex justify-end gap-3">
                        <button type="button" id="cancel-account-modal"
                                class="px-4 py-2 rounded-full text-on-surface-variant hover:text-white hover:bg-surface-container-high transition-colors">
                            Annuler
                        </button>
                        <button type="submit"
                                class="px-5 py-2 rounded-full bg-primary text-on-primary-container font-bold">
                            Confirmer la déconnexion
                        </button>
                    </div>
                </form>

                <form id="account-delete-form" method="POST" action="{{ route('app.settings.anonymize') }}" class="hidden space-y-4">
                    @csrf
                    <div>
                        <label for="delete_password" class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">Mot de passe</label>
                        <input id="delete_password" name="delete_password" type="password"
                               class="mt-2 w-full bg-surface-container-high border @error('delete_password') border-red-500 @else border-outline-variant/20 @enderror rounded-xl py-3 px-4 text-white text-sm focus:ring-1 focus:ring-red-400 focus:border-red-400"
                               placeholder="Entrez votre mot de passe" required/>
                        @error('delete_password')
                            <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex justify-end gap-3">
                        <button type="button" id="cancel-delete-modal"
                                class="px-4 py-2 rounded-full text-on-surface-variant hover:text-white hover:bg-surface-container-high transition-colors">
                            Annuler
                        </button>
                        <button type="submit"
                                class="px-5 py-2 rounded-full bg-red-500/20 border border-red-500/30 text-red-300 font-bold">
                            Confirmer la suppression
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Prévisualisation avatar avant upload
function previewAvatar(input) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        const icon = document.getElementById('avatar-icon');
        const img  = document.getElementById('avatar-preview');
        if (icon) icon.classList.add('hidden');
        img.src = e.target.result;
        img.classList.remove('hidden');
    };
    reader.readAsDataURL(input.files[0]);
}

// Sélection de thème avec soumission auto
function selectTheme(id, primaryColor) {
    // Mettre à jour la sélection visuelle
    document.querySelectorAll('.theme-card').forEach(function(card) {
        card.classList.remove('border-primary/80');
        card.classList.add('border-outline-variant/20');
        card.style.removeProperty('--ring-color');
    });
    const selected = document.querySelector('[data-theme-id="' + id + '"]');
    if (selected) {
        selected.classList.add('border-primary/80');
        selected.classList.remove('border-outline-variant/20');
        selected.style.setProperty('--ring-color', primaryColor);
    }

    // Soumettre le formulaire
    document.getElementById('selected-theme-id').value = id;
    document.getElementById('theme-form').submit();
}

// Accessibilité : les toggles soumettent le formulaire automatiquement (déjà dans onchange)
// Fix : les checkboxes peer-checked ont besoin du CSS du parent
document.querySelectorAll('#privacy-form input[type="checkbox"]').forEach(function(cb) {
    cb.addEventListener('change', function() {
        const thumb = this.closest('label').querySelector('.toggle-thumb');
        if (this.checked) {
            this.closest('label').querySelector('.toggle-track').style.backgroundColor = '#72fe8f';
            thumb.style.transform = 'translateX(1.5rem)';
            thumb.style.backgroundColor = '#002a0c';
        } else {
            this.closest('label').querySelector('.toggle-track').style.backgroundColor = '';
            thumb.style.transform = '';
            thumb.style.backgroundColor = '';
        }
    });
    // Initialiser l'état visuel
    if (cb.checked) {
        const track = cb.closest('label').querySelector('.toggle-track');
        const thumb = cb.closest('label').querySelector('.toggle-thumb');
        track.style.backgroundColor = '#72fe8f';
        thumb.style.transform = 'translateX(1.5rem)';
        thumb.style.backgroundColor = '#002a0c';
    }
});

const accountModal = document.getElementById('account-action-modal');
const accountModalTitle = document.getElementById('account-modal-title');
const accountModalText = document.getElementById('account-modal-text');
const logoutForm = document.getElementById('account-logout-form');
const deleteForm = document.getElementById('account-delete-form');

function openAccountModal(type) {
    accountModal.classList.remove('hidden');

    if (type === 'logout') {
        accountModalTitle.textContent = 'Confirmer la déconnexion';
        accountModalText.textContent = 'Voulez-vous vraiment vous déconnecter ?';
        logoutForm.classList.remove('hidden');
        deleteForm.classList.add('hidden');
    } else {
        accountModalTitle.textContent = 'Supprimer mon compte';
        accountModalText.textContent = 'Entrez votre mot de passe pour confirmer la suppression de votre compte.';
        deleteForm.classList.remove('hidden');
        logoutForm.classList.add('hidden');
    }
}

function closeAccountModal() {
    accountModal.classList.add('hidden');
}

document.getElementById('open-logout-modal')?.addEventListener('click', function () {
    openAccountModal('logout');
});
document.getElementById('open-delete-modal')?.addEventListener('click', function () {
    openAccountModal('delete');
});
document.getElementById('close-account-modal')?.addEventListener('click', closeAccountModal);
document.getElementById('cancel-account-modal')?.addEventListener('click', closeAccountModal);
document.getElementById('cancel-delete-modal')?.addEventListener('click', closeAccountModal);
accountModal?.addEventListener('click', function (e) {
    if (e.target === accountModal) closeAccountModal();
});

@if(session('open_account_modal') === 'delete' || $errors->has('delete_password'))
openAccountModal('delete');
@endif
</script>
@endsection
