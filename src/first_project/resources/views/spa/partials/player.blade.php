<!-- Floating Playback Bar Shell -->
<footer id="app-player-shell" class="fixed bottom-4 left-4 md:left-[17rem] right-4 h-24 glass-player rounded-xl z-50 flex items-center justify-between px-6 shadow-2xl border border-outline-variant/10">
    <video id="app-player-media" preload="metadata" playsinline class="hidden"></video>

    <!-- Current Song Info -->
    <div id="app-player-main-info" class="flex items-center gap-x-4 w-1/3 min-w-0">
        <div id="app-player-cover-box" class="w-14 h-14 rounded-lg overflow-hidden shadow-lg bg-surface-container-high flex items-center justify-center">
            <img id="app-player-cover" alt="Current Track" class="w-full h-full object-cover hidden"/>
            <i id="app-player-cover-fallback" data-lucide="music-2" class="w-6 h-6 text-on-surface-variant"></i>
        </div>
        <div id="app-player-meta" class="min-w-0">
            <h4 id="app-player-title" class="font-bold text-sm truncate">Sélectionnez un titre</h4>
            <p id="app-player-artist" class="text-xs text-on-surface-variant truncate">Le player est prêt</p>
        </div>
    </div>

    <!-- Playback Controls -->
    <div id="app-player-controls" class="flex flex-col items-center gap-y-2 w-1/3 min-w-0">
        <div class="flex items-center gap-x-6">
            <button id="app-player-shuffle" type="button" class="text-on-surface-variant hover:text-white transition-colors" title="Aléatoire">
                <i data-lucide="shuffle" class="w-5 h-5"></i>
            </button>
            <button id="app-player-prev" type="button" class="text-white hover:scale-110 transition-transform" title="Précédent">
                <i data-lucide="skip-back" class="w-8 h-8 fill-current"></i>
            </button>
            <button id="app-player-toggle" type="button" class="w-10 h-10 bg-white text-black rounded-full flex items-center justify-center hover:scale-110 transition-transform" title="Lecture / Pause">
                <span id="app-player-toggle-glyph" class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;">play_arrow</span>
            </button>
            <button id="app-player-next" type="button" class="text-white hover:scale-110 transition-transform" title="Suivant">
                <i data-lucide="skip-forward" class="w-8 h-8 fill-current"></i>
            </button>
            <button id="app-player-repeat" type="button" class="text-on-surface-variant hover:text-white transition-colors" title="Répéter">
                <i data-lucide="repeat" class="w-5 h-5"></i>
            </button>
        </div>
        <div class="flex items-center gap-x-2 w-full max-w-md text-[10px] text-on-surface-variant font-medium">
            <span id="app-player-current-time">0:00</span>
            <input id="app-player-progress" type="range" min="0" max="1000" step="1" value="0" class="w-full h-1 appearance-none rounded-full bg-white/10 cursor-pointer"/>
            <span id="app-player-duration">0:00</span>
        </div>
    </div>

    <!-- Extra Controls -->
    <div id="app-player-extras" class="flex items-center justify-end gap-x-4 w-1/3">
        <button id="app-player-fullscreen" type="button" class="text-on-surface-variant hover:text-white transition-colors" title="Plein écran">
            <span id="app-player-fullscreen-glyph" class="material-symbols-outlined text-[22px]">fullscreen</span>
        </button>
        <button id="app-player-queue-toggle" type="button" class="text-on-surface-variant hover:text-white transition-colors" title="File de lecture">
            <i data-lucide="list-music" class="w-5 h-5"></i>
        </button>
        <div class="flex items-center gap-x-2 w-32">
            <button id="app-player-mute" type="button" class="text-on-surface-variant hover:text-white transition-colors" title="Muet">
                <i data-lucide="volume-2" class="w-5 h-5"></i>
            </button>
            <input id="app-player-volume" type="range" min="0" max="1" step="0.01" value="0.8" class="w-full h-1 appearance-none rounded-full bg-white/10 cursor-pointer"/>
        </div>
    </div>
</footer>
<style>
    #app-player-shell {
        --player-fs-cover: none;
    }

    #app-player-media {
        display: none;
        background: #000;
    }

    #app-player-shell.player-fs-active {
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        height: 230px;
        border-radius: 28px 28px 0 0;
        border-left: 0;
        border-right: 0;
        border-bottom: 0;
        padding: 1.15rem 1.5rem 1.1rem;
        background: linear-gradient(180deg, rgba(18, 18, 18, 0.88) 0%, rgba(10, 10, 10, 0.95) 100%);
    }

    #app-player-shell.player-fs-active::before {
        content: '';
        position: fixed;
        inset: 0;
        z-index: 0;
        background-image: var(--player-fs-cover);
        background-size: cover;
        background-position: center;
        filter: saturate(1.1) contrast(1.03) brightness(0.75);
    }

    #app-player-shell.player-fs-active::after {
        content: '';
        position: fixed;
        inset: 0;
        z-index: 1;
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.1) 0%, rgba(0, 0, 0, 0.55) 100%);
    }

    #app-player-shell.player-fs-video::before {
        display: none;
    }

    #app-player-shell.player-fs-video #app-player-media {
        display: block;
        position: fixed;
        inset: 0;
        width: 100vw;
        height: 100vh;
        object-fit: cover;
        z-index: 0;
    }

    #app-player-shell.player-fs-active #app-player-main-info {
        position: absolute;
        left: 50%;
        top: 46%;
        transform: translate(-50%, -50%);
        width: auto;
        flex-direction: column;
        gap: 0.9rem;
        align-items: center;
        text-align: center;
        z-index: 2;
    }

    #app-player-shell.player-fs-active #app-player-cover-box {
        width: clamp(240px, 34vw, 460px);
        height: clamp(240px, 34vw, 460px);
        border-radius: 22px;
        box-shadow: 0 18px 70px rgba(0, 0, 0, 0.45);
    }

    #app-player-shell.player-fs-active #app-player-meta {
        max-width: min(460px, 85vw);
    }

    #app-player-shell.player-fs-active #app-player-controls {
        position: absolute;
        left: 50%;
        bottom: 16px;
        transform: translateX(-50%);
        width: min(680px, calc(100% - 250px));
        z-index: 2;
    }

    #app-player-shell.player-fs-active #app-player-extras {
        position: absolute;
        right: 24px;
        bottom: 18px;
        width: auto;
        z-index: 3;
    }

    @media (max-width: 900px) {
        #app-player-shell.player-fs-active {
            height: 270px;
            padding: 1rem 1rem 1.1rem;
        }

        #app-player-shell.player-fs-active #app-player-main-info {
            top: 43%;
        }

        #app-player-shell.player-fs-active #app-player-cover-box {
            width: clamp(180px, 56vw, 300px);
            height: clamp(180px, 56vw, 300px);
        }

        #app-player-shell.player-fs-active #app-player-meta {
            max-width: min(300px, 88vw);
        }

        #app-player-shell.player-fs-active #app-player-controls {
            width: calc(100% - 2rem);
            bottom: 14px;
        }

        #app-player-shell.player-fs-active #app-player-extras {
            left: 1rem;
            right: auto;
            bottom: 92px;
        }
    }
</style>
<aside id="app-player-queue-panel" class="fixed bottom-32 right-4 md:right-4 w-[340px] max-h-[55vh] bg-surface-container border border-outline-variant/20 rounded-xl shadow-2xl z-50 hidden overflow-hidden">
    <div class="px-4 py-3 border-b border-outline-variant/15 flex items-center justify-between">
        <h3 class="text-sm font-bold text-white">File d'attente</h3>
        <button id="app-player-queue-close" type="button" class="text-on-surface-variant hover:text-white transition-colors">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
    <div id="app-player-queue-list" class="overflow-y-auto max-h-[45vh]"></div>
</aside>
<div id="app-track-actions-menu" class="fixed z-[70] hidden w-64 rounded-xl border border-outline-variant/20 bg-surface-container shadow-2xl overflow-hidden">
    <button type="button" data-player-action="play-now" class="w-full text-left px-4 py-2.5 text-sm text-white hover:bg-surface-container-high transition-colors">Lire maintenant</button>
    <button type="button" data-player-action="play-next" class="w-full text-left px-4 py-2.5 text-sm text-white hover:bg-surface-container-high transition-colors">Lire ensuite</button>
    <button type="button" data-player-action="add-queue" class="w-full text-left px-4 py-2.5 text-sm text-white hover:bg-surface-container-high transition-colors">Ajouter à la file d'attente</button>
    <div class="border-t border-outline-variant/15 px-4 py-2 text-[11px] uppercase tracking-widest text-on-surface-variant font-bold">Ajouter à une playlist</div>
    <div id="app-track-actions-playlists" class="max-h-44 overflow-y-auto"></div>
</div>
<div id="app-player-toast" class="fixed bottom-32 left-1/2 -translate-x-1/2 z-[75] hidden rounded-full bg-surface-container-high px-4 py-2 text-sm text-white border border-outline-variant/20 shadow-xl"></div>
@php
    $playerUserPlaylists = auth()->user()->playlists()->orderBy('nom')->get(['id', 'nom']);
@endphp
<script type="application/json" id="app-player-user-playlists">{!! $playerUserPlaylists->toJson(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

<script>
(function () {
    const media = document.getElementById('app-player-media');
    if (!media) return;
    const playerShell = document.getElementById('app-player-shell');

    const el = {
        title: document.getElementById('app-player-title'),
        artist: document.getElementById('app-player-artist'),
        cover: document.getElementById('app-player-cover'),
        coverFallback: document.getElementById('app-player-cover-fallback'),
        currentTime: document.getElementById('app-player-current-time'),
        duration: document.getElementById('app-player-duration'),
        progress: document.getElementById('app-player-progress'),
        volume: document.getElementById('app-player-volume'),
        playPause: document.getElementById('app-player-toggle'),
        prev: document.getElementById('app-player-prev'),
        next: document.getElementById('app-player-next'),
        shuffle: document.getElementById('app-player-shuffle'),
        repeat: document.getElementById('app-player-repeat'),
        mute: document.getElementById('app-player-mute'),
        fullscreen: document.getElementById('app-player-fullscreen'),
        fullscreenGlyph: document.getElementById('app-player-fullscreen-glyph'),
        queueToggle: document.getElementById('app-player-queue-toggle'),
        queuePanel: document.getElementById('app-player-queue-panel'),
        queueClose: document.getElementById('app-player-queue-close'),
        queueList: document.getElementById('app-player-queue-list'),
        actionsMenu: document.getElementById('app-track-actions-menu'),
        actionsPlaylists: document.getElementById('app-track-actions-playlists'),
        toast: document.getElementById('app-player-toast'),
        toggleGlyph: document.getElementById('app-player-toggle-glyph'),
    };

    const csrfToken = '{{ csrf_token() }}';
    const playlistEndpointTemplate = '{{ url('/app/playlists/__ID__/tracks') }}';
    const userPlaylistsNode = document.getElementById('app-player-user-playlists');
    const userPlaylists = userPlaylistsNode ? JSON.parse(userPlaylistsNode.textContent || '[]') : [];
    const PLAYER_STORAGE_KEY = 'afrostream_player_state_v1';

    const queueCache = new Map();
    let queue = [];
    let queueId = null;
    let currentIndex = -1;
    let shuffle = false;
    let repeat = false;
    let seeking = false;
    let actionTrack = null;
    let toastTimer = null;
    let lastPersistAt = 0;
    let currentMediaType = 'audio';

    const fmt = (s) => {
        if (!Number.isFinite(s) || s < 0) return '0:00';
        const m = Math.floor(s / 60);
        const sec = Math.floor(s % 60).toString().padStart(2, '0');
        return `${m}:${sec}`;
    };

    const inferMediaTypeFromSrc = (src = '') => {
        if (!src) return 'audio';
        const path = src.split('?')[0].toLowerCase();
        return /\.(mp4|webm|ogv|m3u8|mov|mkv)$/i.test(path) ? 'video' : 'audio';
    };

    const detectMediaType = (track) => {
        if (!track) return 'audio';
        if (track.mediaType === 'video' || track.mediaType === 'audio') {
            return track.mediaType;
        }
        return inferMediaTypeFromSrc(track.src || '');
    };

    const applyMediaPresentation = () => {
        const fullscreenActive = !!document.fullscreenElement;
        const showVideo = fullscreenActive && currentMediaType === 'video';
        playerShell?.classList.toggle('player-fs-video', showVideo);
        media.classList.toggle('hidden', !showVideo);
    };

    const updateFullscreenCover = (coverUrl) => {
        if (!playerShell) return;
        if (coverUrl) {
            const safeCover = String(coverUrl).replace(/"/g, '\\"');
            playerShell.style.setProperty('--player-fs-cover', `url("${safeCover}")`);
            return;
        }
        playerShell.style.setProperty('--player-fs-cover', 'linear-gradient(180deg, #1f1f1f 0%, #0c0c0c 100%)');
    };

    const refreshIcons = () => {
        const fullscreenActive = !!document.fullscreenElement;
        playerShell?.classList.toggle('player-fs-active', fullscreenActive);
        applyMediaPresentation();

        if (el.toggleGlyph) {
            el.toggleGlyph.textContent = media.paused ? 'play_arrow' : 'pause';
        }
        if (el.fullscreenGlyph) {
            el.fullscreenGlyph.textContent = fullscreenActive ? 'fullscreen_exit' : 'fullscreen';
        }
        el.playPause?.setAttribute('aria-pressed', media.paused ? 'false' : 'true');
        el.playPause?.setAttribute('title', media.paused ? 'Lecture' : 'Pause');
        el.fullscreen?.setAttribute('aria-pressed', fullscreenActive ? 'true' : 'false');
        el.fullscreen?.setAttribute('title', fullscreenActive ? 'Quitter le plein écran' : 'Plein écran');
        el.shuffle.classList.toggle('text-primary', shuffle);
        el.repeat.classList.toggle('text-primary', repeat);
    };

    const persistState = () => {
        try {
            const currentTrack = (currentIndex >= 0 && queue[currentIndex]) ? queue[currentIndex] : null;
            localStorage.setItem(PLAYER_STORAGE_KEY, JSON.stringify({
                queue,
                queueId,
                currentIndex,
                currentTime: Number.isFinite(media.currentTime) ? media.currentTime : 0,
                isPlaying: !media.paused,
                volume: Number.isFinite(media.volume) ? media.volume : 0.8,
                muted: !!media.muted,
                currentMediaType,
                shuffle,
                repeat,
                currentTrack,
            }));
        } catch (e) {}
    };

    const restoreState = () => {
        try {
            const raw = localStorage.getItem(PLAYER_STORAGE_KEY);
            if (!raw) return null;
            return JSON.parse(raw);
        } catch (e) {
            return null;
        }
    };

    const getQueue = (id) => {
        if (!id) return [];
        if (queueCache.has(id)) return queueCache.get(id);
        const node = document.getElementById(`player-queue-${id}`);
        if (!node) return [];
        try {
            const parsed = JSON.parse(node.textContent || '[]');
            queueCache.set(id, parsed);
            return parsed;
        } catch (e) {
            return [];
        }
    };

    const updateMeta = (track) => {
        if (!track) return;
        el.title.textContent = track.title || 'Titre inconnu';
        el.artist.textContent = track.artist || 'Artiste inconnu';
        if (track.cover) {
            updateFullscreenCover(track.cover);
            el.cover.src = track.cover;
            el.cover.classList.remove('hidden');
            el.coverFallback.classList.add('hidden');
        } else {
            updateFullscreenCover('');
            el.cover.classList.add('hidden');
            el.coverFallback.classList.remove('hidden');
        }
    };

    const renderQueue = () => {
        if (!el.queueList) return;
        if (!queue.length) {
            el.queueList.innerHTML = '<p class="px-4 py-6 text-sm text-on-surface-variant">Aucune piste en file.</p>';
            return;
        }

        el.queueList.innerHTML = queue.map((track, index) => {
            const active = index === currentIndex;
            const title = (track.title || 'Titre inconnu').replace(/</g, '&lt;');
            const artist = (track.artist || 'Artiste inconnu').replace(/</g, '&lt;');
            return `
                <button type="button" data-app-player-queue-index="${index}" class="w-full text-left px-4 py-3 border-b border-outline-variant/10 hover:bg-surface-container-high transition-colors ${active ? 'bg-surface-container-high' : ''}">
                    <p class="text-sm font-semibold ${active ? 'text-primary' : 'text-white'} truncate">${index + 1}. ${title}</p>
                    <p class="text-xs text-on-surface-variant truncate">${artist}</p>
                </button>
            `;
        }).join('');
    };

    const playIndex = async (index, autoPlay = true) => {
        if (!queue.length || !queue[index]) return;
        const track = queue[index];
        if (!track.src) return;

        currentIndex = index;
        currentMediaType = detectMediaType(track);
        media.src = track.src;
        updateMeta(track);

        if (Number.isFinite(track.duration) && track.duration > 0) {
            el.duration.textContent = fmt(track.duration);
        } else {
            el.duration.textContent = '0:00';
        }

        if (autoPlay) {
            try { await media.play(); } catch (e) {}
        }
        renderQueue();
        refreshIcons();
        persistState();
    };

    const showToast = (message) => {
        if (!el.toast) return;
        el.toast.textContent = message;
        el.toast.classList.remove('hidden');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => el.toast.classList.add('hidden'), 1800);
    };

    const closeActionsMenu = () => {
        el.actionsMenu?.classList.add('hidden');
        actionTrack = null;
    };

    const getTrackFromTrigger = (triggerEl) => {
        const id = triggerEl.getAttribute('data-player-queue-id');
        const idx = Number(triggerEl.getAttribute('data-player-index'));
        const sourceQueue = getQueue(id);
        if (!sourceQueue.length || !Number.isInteger(idx) || !sourceQueue[idx]) {
            return null;
        }
        return { ...sourceQueue[idx], queueId: id, index: idx };
    };

    const renderActionsPlaylists = () => {
        if (!el.actionsPlaylists) return;
        if (!userPlaylists.length) {
            el.actionsPlaylists.innerHTML = '<p class="px-4 py-2 text-xs text-on-surface-variant">Aucune playlist disponible.</p>';
            return;
        }
        el.actionsPlaylists.innerHTML = userPlaylists.map((playlist) => `
            <button type="button" data-player-add-playlist-id="${playlist.id}" class="w-full text-left px-4 py-2 text-sm text-on-surface-variant hover:text-white hover:bg-surface-container-high transition-colors">
                ${playlist.nom}
            </button>
        `).join('');
    };

    const openActionsMenu = (triggerEl) => {
        actionTrack = getTrackFromTrigger(triggerEl);
        if (!actionTrack || !el.actionsMenu) return;

        renderActionsPlaylists();
        const rect = triggerEl.getBoundingClientRect();
        const top = Math.min(window.innerHeight - 260, rect.bottom + 6);
        const left = Math.max(12, rect.right - 250);
        el.actionsMenu.style.top = `${top}px`;
        el.actionsMenu.style.left = `${left}px`;
        el.actionsMenu.classList.remove('hidden');
    };

    const insertPlayNext = (track) => {
        if (!queue.length) {
            queue = getQueue(track.queueId);
            queueId = track.queueId;
            playIndex(track.index, true);
            showToast('Lecture démarrée.');
            persistState();
            return;
        }
        const insertAt = currentIndex >= 0 ? currentIndex + 1 : 0;
        queue.splice(insertAt, 0, { ...track });
        renderQueue();
        showToast('Ajouté en lecture suivante.');
        persistState();
    };

    const appendToQueue = (track) => {
        if (!queue.length) {
            queue = getQueue(track.queueId);
            queueId = track.queueId;
        }
        queue.push({ ...track });
        renderQueue();
        showToast('Ajouté à la file.');
        persistState();
    };

    const addTrackToPlaylist = async (playlistId, trackId) => {
        const endpoint = playlistEndpointTemplate.replace('__ID__', String(playlistId));
        const res = await fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ track_id: trackId }),
        });

        if (!res.ok) {
            throw new Error('Erreur lors de l’ajout');
        }

        return res.json();
    };

    const nextIndex = () => {
        if (!queue.length) return -1;
        if (shuffle) return Math.floor(Math.random() * queue.length);
        return (currentIndex + 1) % queue.length;
    };

    const prevIndex = () => {
        if (!queue.length) return -1;
        if (shuffle) return Math.floor(Math.random() * queue.length);
        return (currentIndex - 1 + queue.length) % queue.length;
    };

    document.addEventListener('click', (event) => {
        const actionTrigger = event.target.closest('[data-track-actions-trigger]');
        if (actionTrigger) {
            event.preventDefault();
            event.stopPropagation();
            openActionsMenu(actionTrigger);
            return;
        }

        const actionBtn = event.target.closest('[data-player-action]');
        if (actionBtn && actionTrack) {
            const action = actionBtn.getAttribute('data-player-action');
            if (action === 'play-now') {
                queue = getQueue(actionTrack.queueId);
                queueId = actionTrack.queueId;
                playIndex(actionTrack.index, true);
            } else if (action === 'play-next') {
                insertPlayNext(actionTrack);
            } else if (action === 'add-queue') {
                appendToQueue(actionTrack);
            }
            closeActionsMenu();
            return;
        }

        const addPlaylistBtn = event.target.closest('[data-player-add-playlist-id]');
        if (addPlaylistBtn && actionTrack?.id) {
            const playlistId = Number(addPlaylistBtn.getAttribute('data-player-add-playlist-id'));
            addTrackToPlaylist(playlistId, actionTrack.id)
                .then(() => showToast('Titre ajouté à la playlist.'))
                .catch(() => showToast('Impossible d’ajouter le titre.'));
            closeActionsMenu();
            return;
        }

        if (!event.target.closest('#app-track-actions-menu')) {
            closeActionsMenu();
        }

        const trackTrigger = event.target.closest('[data-player-queue-id][data-player-index]');
        if (trackTrigger) {
            const explicitTrigger = event.target.closest('[data-player-trigger]');
            const isInteractiveClick = event.target.closest('a, form, input, textarea, select, label, button');
            if (isInteractiveClick && !explicitTrigger) {
                return;
            }

            const id = trackTrigger.getAttribute('data-player-queue-id');
            const idx = Number(trackTrigger.getAttribute('data-player-index'));
            const nextQueue = getQueue(id);
            if (nextQueue.length && Number.isInteger(idx)) {
                queue = nextQueue;
                queueId = id;
                playIndex(idx, true);
                renderQueue();
                persistState();
            }
            return;
        }

        const firstTrigger = event.target.closest('[data-player-play-first]');
        if (firstTrigger) {
            const id = firstTrigger.getAttribute('data-player-play-first');
            const nextQueue = getQueue(id);
            if (nextQueue.length) {
                queue = nextQueue;
                queueId = id;
                playIndex(0, true);
                renderQueue();
                persistState();
            }
        }

        const queuePick = event.target.closest('[data-app-player-queue-index]');
        if (queuePick) {
            const idx = Number(queuePick.getAttribute('data-app-player-queue-index'));
            if (Number.isInteger(idx)) {
                playIndex(idx, true);
            }
        }
    });

    el.playPause.addEventListener('click', async () => {
        if (!queue.length && queueId) queue = getQueue(queueId);
        if (!queue.length) return;
        if (media.src) {
            if (media.paused) {
                try { await media.play(); } catch (e) {}
            } else {
                media.pause();
            }
        } else {
            playIndex(0, true);
        }
        refreshIcons();
        persistState();
    });

    el.next.addEventListener('click', () => {
        const idx = nextIndex();
        if (idx >= 0) playIndex(idx, true);
    });

    el.prev.addEventListener('click', () => {
        if (media.currentTime > 3) {
            media.currentTime = 0;
            return;
        }
        const idx = prevIndex();
        if (idx >= 0) playIndex(idx, true);
    });

    el.shuffle.addEventListener('click', () => {
        shuffle = !shuffle;
        refreshIcons();
        persistState();
    });

    el.repeat.addEventListener('click', () => {
        repeat = !repeat;
        refreshIcons();
        persistState();
    });

    el.mute.addEventListener('click', () => {
        media.muted = !media.muted;
        persistState();
    });

    el.fullscreen?.addEventListener('click', async () => {
        if (!document.fullscreenElement) {
            try {
                const target = playerShell || document.documentElement;
                await target.requestFullscreen();
            } catch (e) {}
        } else {
            try { await document.exitFullscreen(); } catch (e) {}
        }
        refreshIcons();
    });

    document.addEventListener('fullscreenchange', refreshIcons);

    el.queueToggle?.addEventListener('click', () => {
        el.queuePanel?.classList.toggle('hidden');
    });

    el.queueClose?.addEventListener('click', () => {
        el.queuePanel?.classList.add('hidden');
    });

    el.volume.addEventListener('input', () => {
        media.volume = Number(el.volume.value);
        media.muted = media.volume === 0;
        persistState();
    });

    el.progress.addEventListener('input', () => {
        seeking = true;
    });
    el.progress.addEventListener('change', () => {
        if (media.duration) {
            media.currentTime = (Number(el.progress.value) / 1000) * media.duration;
        }
        seeking = false;
    });

    media.addEventListener('timeupdate', () => {
        el.currentTime.textContent = fmt(media.currentTime);
        if (!seeking && media.duration) {
            const value = Math.round((media.currentTime / media.duration) * 1000);
            el.progress.value = String(Math.min(1000, Math.max(0, value)));
        }
        const nowTs = Date.now();
        if (nowTs - lastPersistAt > 1000) {
            persistState();
            lastPersistAt = nowTs;
        }
    });

    media.addEventListener('loadedmetadata', () => {
        el.duration.textContent = fmt(media.duration);
    });

    media.addEventListener('play', () => {
        refreshIcons();
        persistState();
    });
    media.addEventListener('pause', () => {
        refreshIcons();
        persistState();
    });
    media.addEventListener('ended', () => {
        if (repeat) {
            media.currentTime = 0;
            media.play();
            persistState();
            return;
        }
        const idx = nextIndex();
        if (idx >= 0) playIndex(idx, true);
    });

    const savedState = restoreState();
    if (savedState) {
        queue = Array.isArray(savedState.queue) ? savedState.queue : [];
        queueId = savedState.queueId ?? null;
        currentIndex = Number.isInteger(savedState.currentIndex) ? savedState.currentIndex : -1;
        shuffle = !!savedState.shuffle;
        repeat = !!savedState.repeat;
        currentMediaType = savedState.currentMediaType === 'video' ? 'video' : 'audio';
        media.volume = Number.isFinite(savedState.volume) ? savedState.volume : 0.8;
        media.muted = !!savedState.muted;
        if (el.volume) {
            el.volume.value = String(media.volume);
        }

        const savedTrack = savedState.currentTrack || queue[currentIndex];
        if (savedTrack && savedTrack.src) {
            currentMediaType = detectMediaType(savedTrack);
            media.src = savedTrack.src;
            updateMeta(savedTrack);
            const resumeTime = Number(savedState.currentTime || 0);
            let resumeApplied = false;

            const applyResumeState = () => {
                if (resumeApplied) return;
                if (resumeTime > 0) {
                    try {
                        const maxTime = Number.isFinite(media.duration) && media.duration > 0
                            ? media.duration
                            : resumeTime;
                        media.currentTime = Math.min(resumeTime, maxTime);
                    } catch (e) {}
                }
                if (savedState.isPlaying) {
                    media.play().catch(() => {});
                }
                resumeApplied = true;
            };

            if (media.readyState >= 1) {
                applyResumeState();
            } else {
                media.addEventListener('loadedmetadata', applyResumeState, { once: true });
                media.addEventListener('canplay', applyResumeState, { once: true });
                setTimeout(applyResumeState, 400);
            }
        }
    }

    document.addEventListener('click', (event) => {
        const navLink = event.target.closest('a[href]');
        if (!navLink) return;
        if (navLink.target && navLink.target !== '_self') return;
        persistState();
    });

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'hidden') {
            persistState();
        }
    });

    window.addEventListener('beforeunload', persistState);
    window.addEventListener('pagehide', persistState);
    renderQueue();
    refreshIcons();
})();
</script>
