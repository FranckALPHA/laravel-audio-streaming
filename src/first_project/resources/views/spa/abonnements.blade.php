@extends('spa.layouts.app')

@section('content')
<div class="space-y-8">

    <div>
        <h1 class="font-headline font-extrabold text-4xl text-white tracking-tight">Abonnements</h1>
        <p class="text-on-surface-variant mt-1 text-sm font-medium">Gérez votre abonnement</p>
    </div>

    <!-- Abonnement actif de l'utilisateur -->
    @php
        $actif = $abonnements->where('actif', true)->where('user_id', auth()->id())->first();
    @endphp

    @if($actif)
    <div class="bg-gradient-to-r from-primary/20 to-primary-container/20 border border-primary/30 rounded-2xl p-6 flex items-center gap-6">
        <div class="w-16 h-16 rounded-full bg-primary/20 flex items-center justify-center flex-shrink-0">
            <i data-lucide="crown" class="w-8 h-8 text-primary fill-current"></i>
        </div>
        <div class="flex-1">
            <div class="flex items-center gap-3 mb-1">
                <h2 class="font-headline font-bold text-xl text-white">{{ ucfirst($actif->type) }}</h2>
                <span class="bg-primary text-on-primary-container text-xs font-bold px-2.5 py-1 rounded-full">Actif</span>
            </div>
            <p class="text-on-surface-variant text-sm">
                Du <strong class="text-white">{{ $actif->date_debut->format('d M Y') }}</strong>
                au <strong class="text-white">{{ $actif->date_fin->format('d M Y') }}</strong>
                &bull; <strong class="text-primary">{{ number_format($actif->prix, 2) }} €/mois</strong>
            </p>
        </div>
        <button class="text-on-surface-variant hover:text-error transition-colors text-sm font-bold">Annuler</button>
    </div>
    @else
    <div class="bg-surface-container border border-outline-variant/20 rounded-2xl p-6 text-center">
        <i data-lucide="crown" class="w-12 h-12 text-on-surface-variant mb-3 mx-auto block"></i>
        <p class="font-bold text-white text-lg mb-1">Aucun abonnement actif</p>
        <p class="text-on-surface-variant text-sm mb-4">Passez à Premium pour une expérience sans publicité.</p>
        <button class="bg-primary text-on-primary-container font-bold px-6 py-2.5 rounded-full hover:scale-105 transition-transform text-sm">
            Explorer Premium
        </button>
    </div>
    @endif

    <!-- Offres disponibles -->
    <div>
        <h2 class="font-headline text-2xl font-bold mb-6">Offres</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Free -->
            <div class="bg-surface-container rounded-2xl p-6 border border-outline-variant/20 hover:border-outline-variant/50 transition-colors">
                <h3 class="font-headline font-bold text-xl text-white mb-1">Gratuit</h3>
                <p class="text-3xl font-extrabold text-white mb-4">0 €<span class="text-sm font-normal text-on-surface-variant">/mois</span></p>
                <ul class="space-y-2 text-sm text-on-surface-variant mb-6">
                    <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-primary"></i>Écoute avec publicités</li>
                    <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-primary"></i>Qualité standard</li>
                    <li class="flex items-center gap-2"><i data-lucide="x" class="w-4 h-4 text-on-surface-variant/40"></i>Mode hors-ligne</li>
                </ul>
                <button class="w-full border border-outline-variant/40 text-white font-bold py-2.5 rounded-full hover:bg-surface-container-highest transition-colors text-sm">
                    Plan actuel
                </button>
            </div>
            <!-- Premium Individual -->
            <div class="bg-gradient-to-b from-primary-container/30 to-surface-container rounded-2xl p-6 border border-primary/40 relative">
                <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-primary text-on-primary-container text-xs font-bold px-3 py-1 rounded-full">Populaire</span>
                <h3 class="font-headline font-bold text-xl text-white mb-1">Premium</h3>
                <p class="text-3xl font-extrabold text-white mb-4">9,99 €<span class="text-sm font-normal text-on-surface-variant">/mois</span></p>
                <ul class="space-y-2 text-sm text-on-surface-variant mb-6">
                    <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-primary"></i>Sans publicités</li>
                    <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-primary"></i>Qualité haute-fidélité</li>
                    <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-primary"></i>Mode hors-ligne</li>
                </ul>
                <button class="w-full bg-primary text-on-primary-container font-bold py-2.5 rounded-full hover:scale-105 transition-transform text-sm">
                    S'abonner
                </button>
            </div>
            <!-- Premium Family -->
            <div class="bg-surface-container rounded-2xl p-6 border border-outline-variant/20 hover:border-outline-variant/50 transition-colors">
                <h3 class="font-headline font-bold text-xl text-white mb-1">Famille</h3>
                <p class="text-3xl font-extrabold text-white mb-4">14,99 €<span class="text-sm font-normal text-on-surface-variant">/mois</span></p>
                <ul class="space-y-2 text-sm text-on-surface-variant mb-6">
                    <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-primary"></i>6 comptes Premium</li>
                    <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-primary"></i>Contrôle parental</li>
                    <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-primary"></i>Qualité haute-fidélité</li>
                </ul>
                <button class="w-full border border-outline-variant/40 text-white font-bold py-2.5 rounded-full hover:bg-surface-container-highest transition-colors text-sm">
                    S'abonner
                </button>
            </div>
        </div>
    </div>

    <!-- Historique -->
    @if($abonnements->isNotEmpty())
    <div>
        <h2 class="font-headline text-xl font-bold mb-4">Historique</h2>
        <div class="bg-surface-container rounded-xl overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-outline-variant/20 text-on-surface-variant text-xs uppercase tracking-widest font-bold">
                        <th class="text-left py-3 px-4">Type</th>
                        <th class="text-left py-3 px-4">Début</th>
                        <th class="text-left py-3 px-4">Fin</th>
                        <th class="text-left py-3 px-4">Prix</th>
                        <th class="text-left py-3 px-4">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($abonnements as $abo)
                    <tr class="border-b border-outline-variant/10 hover:bg-surface-container-highest transition-colors">
                        <td class="py-3 px-4 font-semibold text-white">{{ ucfirst($abo->type) }}</td>
                        <td class="py-3 px-4 text-on-surface-variant">{{ $abo->date_debut->format('d M Y') }}</td>
                        <td class="py-3 px-4 text-on-surface-variant">{{ $abo->date_fin->format('d M Y') }}</td>
                        <td class="py-3 px-4 text-white font-medium">{{ number_format($abo->prix, 2) }} €</td>
                        <td class="py-3 px-4">
                            @if($abo->actif)
                                <span class="bg-primary/20 text-primary text-xs font-bold px-2 py-0.5 rounded-full">Actif</span>
                            @else
                                <span class="bg-surface-container-highest text-on-surface-variant text-xs font-bold px-2 py-0.5 rounded-full">Expiré</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>
@endsection
