<!-- Top Navigation Bar -->
<header class="fixed top-0 right-0 w-[calc(100%-16rem)] h-16 z-40 bg-[#0e0e0e]/70 backdrop-blur-md flex items-center justify-between px-8 border-b border-outline-variant/10">

    {{-- Gauche : navigation + recherche --}}
    <div class="flex items-center gap-x-4">
        <div class="flex gap-x-2">
            <button onclick="history.back()"
                    class="w-8 h-8 rounded-full bg-black/40 flex items-center justify-center text-white hover:bg-black/60 transition-all" title="Retour">
                <i data-lucide="chevron-left" class="w-5 h-5"></i>
            </button>
            <button onclick="history.forward()"
                    class="w-8 h-8 rounded-full bg-black/40 flex items-center justify-center text-white hover:bg-black/60 transition-all" title="Suivant">
                <i data-lucide="chevron-right" class="w-5 h-5"></i>
            </button>
        </div>
        <form action="{{ route('app.search') }}" method="GET" class="relative group ml-4">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant group-focus-within:text-white transition-colors w-4 h-4"></i>
            <input name="q"
                   class="bg-surface-container-highest border-none rounded-full py-2 pl-10 pr-4 w-72 text-sm focus:ring-1 focus:ring-white/20 transition-all placeholder:text-on-surface-variant"
                   placeholder="Rechercher artistes, titres..."
                   type="text"
                   value="{{ request('q') }}"/>
        </form>
    </div>

    {{-- Droite : liens + dropdown profil --}}
    <div class="flex items-center gap-x-5 font-headline text-sm font-bold">
        <nav class="hidden lg:flex items-center gap-x-5">
            <a class="text-on-surface-variant hover:text-white hover:scale-105 transition-all" href="{{ route('app.abonnements') }}">Premium</a>
            <a class="text-on-surface-variant hover:text-white hover:scale-105 transition-all" href="mailto:support@soniccurator.app">Support</a>
        </nav>
        <div class="h-5 w-px bg-outline-variant/30 hidden lg:block"></div>

        {{-- Notifications --}}
        <button class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center text-on-surface-variant hover:text-white hover:bg-surface-container-high transition-all"
                title="Notifications">
            <i data-lucide="bell" class="w-4 h-4"></i>
        </button>

        {{-- Dropdown Profil --}}
        <div class="relative" id="profile-menu-wrapper">
            <button id="profile-btn"
                    class="flex items-center gap-2 px-2 py-1 rounded-full hover:bg-surface-container-high transition-all group"
                    onclick="toggleProfileMenu()"
                    aria-haspopup="true" aria-expanded="false">

                {{-- Avatar ou initiale --}}
                <div class="w-9 h-9 rounded-full bg-surface-container-highest border-2 border-primary/40 flex items-center justify-center overflow-hidden flex-shrink-0 group-hover:border-primary transition-colors">
                    @if(auth()->user()->avatar)
                        <img src="{{ Storage::url(auth()->user()->avatar) }}"
                             alt="{{ auth()->user()->name }}"
                             class="w-full h-full object-cover"/>
                    @else
                        <span class="text-white font-bold text-sm">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
                    @endif
                </div>

                <span class="hidden xl:block text-white text-sm font-medium max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                <i data-lucide="chevron-down" class="text-on-surface-variant w-4 h-4 transition-transform" id="profile-chevron"></i>
            </button>

            {{-- Menu dropdown --}}
            <div id="profile-dropdown"
                 class="absolute right-0 top-full mt-2 w-60 bg-surface-container border border-outline-variant/20 rounded-2xl shadow-2xl overflow-hidden z-50 hidden origin-top-right"
                 style="animation: dropIn .15s ease forwards">

                {{-- Header utilisateur --}}
                <div class="px-4 py-4 bg-surface-container-high flex items-center gap-3 border-b border-outline-variant/10">
                    <div class="w-10 h-10 rounded-full bg-surface-container-highest border-2 border-primary/30 flex items-center justify-center overflow-hidden flex-shrink-0">
                        @if(auth()->user()->avatar)
                            <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="" class="w-full h-full object-cover"/>
                        @else
                            <span class="text-white font-bold">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
                        @endif
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-white font-bold text-sm truncate">{{ auth()->user()->name }}</p>
                        <p class="text-on-surface-variant text-xs truncate">{{ auth()->user()->email }}</p>
                        <span class="inline-block mt-0.5 bg-primary/10 text-primary text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">
                            {{ ucfirst(auth()->user()->role ?? 'Membre') }}
                        </span>
                    </div>
                </div>

                {{-- Liens du menu --}}
                <nav class="py-2">
                    <a href="{{ route('app.settings') }}"
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-on-surface-variant hover:bg-surface-container-high hover:text-white transition-colors">
                        <i data-lucide="user" class="w-4 h-4"></i>
                        Paramètres du profil
                    </a>
                    <a href="{{ route('app.abonnements') }}"
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-on-surface-variant hover:bg-surface-container-high hover:text-white transition-colors">
                        <i data-lucide="crown" class="w-4 h-4"></i>
                        Mon abonnement
                    </a>
                    <a href="{{ route('app.streamings') }}"
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-on-surface-variant hover:bg-surface-container-high hover:text-white transition-colors">
                        <i data-lucide="history" class="w-4 h-4"></i>
                        Historique d'écoute
                    </a>
                    <a href="{{ route('app.settings') }}#theme"
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-on-surface-variant hover:bg-surface-container-high hover:text-white transition-colors">
                        <i data-lucide="palette" class="w-4 h-4"></i>
                        Apparence
                    </a>
                </nav>

                {{-- Séparateur + logout --}}
                <div class="border-t border-outline-variant/10 py-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-400 hover:bg-surface-container-high transition-colors">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            Se déconnecter
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

<style>
@keyframes dropIn {
    from { opacity: 0; transform: scale(.95) translateY(-6px); }
    to   { opacity: 1; transform: scale(1)  translateY(0); }
}
</style>

<script>
function toggleProfileMenu() {
    const dropdown = document.getElementById('profile-dropdown');
    const btn      = document.getElementById('profile-btn');
    const chevron  = document.getElementById('profile-chevron');
    const isOpen   = !dropdown.classList.contains('hidden');

    if (isOpen) {
        dropdown.classList.add('hidden');
        btn.setAttribute('aria-expanded', 'false');
        chevron.style.transform = '';
    } else {
        dropdown.classList.remove('hidden');
        btn.setAttribute('aria-expanded', 'true');
        chevron.style.transform = 'rotate(180deg)';
    }
}

// Fermer le menu en cliquant ailleurs
document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('profile-menu-wrapper');
    if (wrapper && !wrapper.contains(e.target)) {
        const dropdown = document.getElementById('profile-dropdown');
        const btn      = document.getElementById('profile-btn');
        const chevron  = document.getElementById('profile-chevron');
        dropdown.classList.add('hidden');
        btn.setAttribute('aria-expanded', 'false');
        if (chevron) chevron.style.transform = '';
    }
});
</script>
