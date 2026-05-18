import './bootstrap';

const app = document.getElementById('app');

app.innerHTML = `
  <div class="min-h-screen bg-[#0b0f14] text-white">
    <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top,_rgba(34,197,94,0.18),_transparent_45%),radial-gradient(circle_at_20%_80%,_rgba(59,130,246,0.18),_transparent_40%)]"></div>

    <header class="px-6 md:px-12 py-6 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="h-10 w-10 rounded-2xl bg-gradient-to-br from-emerald-400 to-lime-300"></div>
        <div>
          <div class="text-lg font-semibold tracking-wide">AfroStream</div>
          <div class="text-xs text-white/60">Plateforme de streaming audio</div>
        </div>
      </div>
      <nav class="hidden md:flex items-center gap-6 text-sm text-white/80">
        <a class="hover:text-white" href="#decouvrir">Decouvrir</a>
        <a class="hover:text-white" href="#tendances">Tendances</a>
        <a class="hover:text-white" href="#artistes">Artistes</a>
        <a class="hover:text-white" href="#abonnement">Abonnement</a>
      </nav>
      <div class="flex items-center gap-3">
        <button class="hidden md:inline-flex px-4 py-2 text-sm rounded-full border border-white/20 hover:border-white/50">Se connecter</button>
        <button class="px-4 py-2 text-sm rounded-full bg-white text-black font-semibold">Essai Premium</button>
      </div>
    </header>

    <section id="decouvrir" class="px-6 md:px-12 pt-8 pb-14">
      <div class="grid lg:grid-cols-[1.15fr_0.85fr] gap-10 items-center">
        <div>
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-white/15 text-xs text-white/70">
            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
            Nouveau mix Afrobeats du vendredi
          </div>
          <h1 class="mt-6 text-4xl md:text-5xl lg:text-6xl font-semibold leading-tight">
            Toute l'energie d'Afrique, dans une experience audio premium.
          </h1>
          <p class="mt-4 text-white/70 text-base md:text-lg max-w-2xl">
            Decouvre les artistes, playlists et albums qui font vibrer Kinshasa, Abidjan et Lagos. Lecture fluide, recommandations locales, telechargement hors ligne.
          </p>
          <div class="mt-6 flex flex-wrap gap-3">
            <button class="px-6 py-3 rounded-xl bg-emerald-400 text-black font-semibold">Lancer la lecture</button>
            <button class="px-6 py-3 rounded-xl border border-white/20 text-white">Explorer les playlists</button>
          </div>
          <div class="mt-8 grid grid-cols-3 max-w-md gap-4 text-center">
            <div class="rounded-2xl bg-white/5 p-4">
              <div class="text-2xl font-semibold">120k+</div>
              <div class="text-xs text-white/60">Pistes locales</div>
            </div>
            <div class="rounded-2xl bg-white/5 p-4">
              <div class="text-2xl font-semibold">8.4k</div>
              <div class="text-xs text-white/60">Artistes verifies</div>
            </div>
            <div class="rounded-2xl bg-white/5 p-4">
              <div class="text-2xl font-semibold">99.9%</div>
              <div class="text-xs text-white/60">Disponibilite</div>
            </div>
          </div>
        </div>
        <div class="rounded-3xl border border-white/10 bg-gradient-to-b from-white/10 to-white/5 p-6">
          <div class="flex items-center justify-between text-xs text-white/60">
            <span>Maintenant</span>
            <span>Haut debit</span>
          </div>
          <div class="mt-4 rounded-2xl bg-black/40 p-4">
            <div class="flex items-center gap-4">
              <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-orange-400 to-pink-500"></div>
              <div>
                <div class="text-sm text-white/60">Fally Ipupa</div>
                <div class="text-lg font-semibold">Eloko Oyo</div>
              </div>
            </div>
            <div class="mt-4 h-2 w-full rounded-full bg-white/10">
              <div class="h-2 w-2/3 rounded-full bg-emerald-400"></div>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs text-white/50">
              <span>1:22</span>
              <span>3:45</span>
            </div>
            <div class="mt-4 flex items-center justify-center gap-4">
              <button class="h-10 w-10 rounded-full border border-white/20">Prev</button>
              <button class="h-12 w-12 rounded-full bg-white text-black font-semibold">Play</button>
              <button class="h-10 w-10 rounded-full border border-white/20">Next</button>
            </div>
          </div>
          <div class="mt-6 grid grid-cols-2 gap-3 text-xs">
            <div class="rounded-2xl border border-white/10 p-3">
              <div class="text-white/60">Qualite</div>
              <div class="text-sm font-semibold">320 kbps</div>
            </div>
            <div class="rounded-2xl border border-white/10 p-3">
              <div class="text-white/60">Mode</div>
              <div class="text-sm font-semibold">Hors ligne</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="tendances" class="px-6 md:px-12 py-12">
      <div class="flex items-end justify-between">
        <div>
          <h2 class="text-2xl md:text-3xl font-semibold">Tendances Afropulse</h2>
          <p class="text-white/60">Les titres qui explosent cette semaine.</p>
        </div>
        <button class="hidden md:inline-flex text-sm text-emerald-300">Voir tout</button>
      </div>
      <div class="mt-6 grid md:grid-cols-3 gap-5">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
          <div class="h-36 rounded-2xl bg-gradient-to-br from-emerald-400 to-cyan-300"></div>
          <div class="mt-4 text-sm text-white/60">Afrobeats</div>
          <div class="text-lg font-semibold">Afro Vibes</div>
          <div class="mt-2 text-xs text-white/50">38 pistes - 2h 11</div>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
          <div class="h-36 rounded-2xl bg-gradient-to-br from-purple-400 to-pink-400"></div>
          <div class="mt-4 text-sm text-white/60">Amapiano</div>
          <div class="text-lg font-semibold">Cape Town Heat</div>
          <div class="mt-2 text-xs text-white/50">24 pistes - 1h 24</div>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
          <div class="h-36 rounded-2xl bg-gradient-to-br from-amber-300 to-orange-400"></div>
          <div class="mt-4 text-sm text-white/60">Highlife</div>
          <div class="text-lg font-semibold">Golden Accra</div>
          <div class="mt-2 text-xs text-white/50">29 pistes - 1h 55</div>
        </div>
      </div>
    </section>

    <section id="artistes" class="px-6 md:px-12 py-12">
      <div class="flex items-end justify-between">
        <div>
          <h2 class="text-2xl md:text-3xl font-semibold">Artistes verifies</h2>
          <p class="text-white/60">Suivez les artistes qui comptent.</p>
        </div>
        <button class="hidden md:inline-flex text-sm text-emerald-300">Voir tout</button>
      </div>
      <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
          <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-fuchsia-400 to-rose-400"></div>
          <div class="mt-3 font-semibold">Fally Ipupa</div>
          <div class="text-xs text-white/50">Congo - 50k abonnes</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
          <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-emerald-400 to-lime-300"></div>
          <div class="mt-3 font-semibold">Aya Nakamura</div>
          <div class="text-xs text-white/50">Mali - 72k abonnes</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
          <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-blue-400 to-indigo-400"></div>
          <div class="mt-3 font-semibold">Burna Boy</div>
          <div class="text-xs text-white/50">Nigeria - 80k abonnes</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
          <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-400"></div>
          <div class="mt-3 font-semibold">Dadju</div>
          <div class="text-xs text-white/50">Cote d'Ivoire - 65k abonnes</div>
        </div>
      </div>
    </section>

    <section id="abonnement" class="px-6 md:px-12 py-14">
      <div class="rounded-3xl border border-white/10 bg-white/5 p-8 md:p-10">
        <div class="grid lg:grid-cols-[1.2fr_0.8fr] gap-8 items-center">
          <div>
            <h2 class="text-2xl md:text-3xl font-semibold">Passe Premium</h2>
            <p class="mt-3 text-white/60">Telechargement illimite, audio HD, playlists collaboratives et zero pub.</p>
            <div class="mt-6 flex flex-wrap gap-3">
              <button class="px-6 py-3 rounded-xl bg-white text-black font-semibold">Demarrer a 4,99/mois</button>
              <button class="px-6 py-3 rounded-xl border border-white/20 text-white">Voir les offres</button>
            </div>
          </div>
          <div class="rounded-2xl bg-black/40 p-6">
            <div class="text-xs text-white/60">Ce mois-ci</div>
            <div class="mt-2 text-3xl font-semibold">30 jours Premium</div>
            <ul class="mt-4 space-y-2 text-sm text-white/70">
              <li>Lecture hors ligne</li>
              <li>Qualite 320 kbps</li>
              <li>Support Mobile Money</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <footer class="px-6 md:px-12 py-10 text-xs text-white/50">
      AfroStream 2026 — Powered by Laravel + Vite
    </footer>
  </div>
`;
