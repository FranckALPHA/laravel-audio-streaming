<!DOCTYPE html>
<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>AfroStream – Dashboard</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

@include('theme.default')

@auth
@php
    $activeTheme = auth()->user()->relationLoaded('theme')
        ? auth()->user()->theme
        : auth()->user()->load('theme')->theme;
    $cfg = $activeTheme?->config ?? [];
@endphp
@if($activeTheme && $cfg)
<style id="user-theme-override">
    /* Couleurs primaires dynamiques du thème sélectionné */
    :root {
        --color-primary-raw:              {{ ltrim($cfg['primary'] ?? '#72fe8f', '#') }};
        --color-primary-container-raw:    {{ ltrim($cfg['primaryContainer'] ?? '#1cb853', '#') }};
    }
</style>
<script>
    /* Applique le thème user dès le chargement de Tailwind */
    document.addEventListener('DOMContentLoaded', function () {
        tailwind.config.theme.extend.colors['primary']                  = '{{ $cfg['primary'] ?? '#72fe8f' }}';
        tailwind.config.theme.extend.colors['primary-container']        = '{{ $cfg['primaryContainer'] ?? '#1cb853' }}';
        tailwind.config.theme.extend.colors['on-primary-container']     = '{{ $cfg['onPrimaryContainer'] ?? '#002a0c' }}';
        tailwind.config.theme.extend.colors['primary-dim']              = '{{ $cfg['primaryDim'] ?? '#63ef82' }}';
        tailwind.config.theme.extend.colors['surface-dim']              = '{{ $cfg['surfaceDim'] ?? '#0e0e0e' }}';
        tailwind.config.theme.extend.colors['surface']                  = '{{ $cfg['surface'] ?? '#0e0e0e' }}';
        tailwind.config.theme.extend.colors['surface-container']        = '{{ $cfg['surfaceContainer'] ?? '#1a1a1a' }}';
        tailwind.config.theme.extend.colors['surface-container-high']   = '{{ $cfg['surfaceContainerHigh'] ?? '#20201f' }}';
        tailwind.config.theme.extend.colors['surface-container-highest']= '{{ $cfg['surfaceContainerHighest'] ?? '#262626' }}';
        tailwind.config.theme.extend.colors['on-surface-variant']       = '{{ $cfg['onSurfaceVariant'] ?? '#adaaaa' }}';
        tailwind.config.theme.extend.colors['outline-variant']          = '{{ $cfg['outlineVariant'] ?? '#484847' }}';
    });
</script>
<style id="dynamic-theme-css">
    .primary-gradient, .gradient-primary {
        background: linear-gradient(135deg, {{ $cfg['gradientFrom'] ?? '#72fe8f' }} 0%, {{ $cfg['gradientTo'] ?? '#1cb853' }} 100%);
    }
    .gradient-bg {
        background: radial-gradient(circle at 50% -20%, {{ $cfg['glowColor'] ?? '#1cb85315' }} 0%, {{ $cfg['surfaceDim'] ?? '#0e0e0e' }} 60%);
    }
    body {
        background-color: {{ $cfg['surface'] ?? '#0e0e0e' }};
    }
</style>
@endif
@endauth

<style>
  .scrollbar-hide::-webkit-scrollbar { display: none; }
  .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>

@stack('styles')
</head>
<body class="bg-surface font-body text-on-surface selection:bg-primary selection:text-on-primary-container overflow-hidden scrollbar-hide">
    @include('spa.partials.sidebar')
    @include('spa.partials.topbar')

    <!-- Main Content Canvas -->
    <main class="ml-64 pt-16 pb-32 min-h-screen border-t border-transparent bg-gradient-to-b from-[#1e1e1e] to-surface px-8 overflow-y-auto h-screen scrollbar-hide rounded-tl-2xl rounded-tr-2xl">
        @yield('content')
    </main>

    @include('spa.partials.player')
    <script>
      lucide.createIcons();
    </script>
</body>
</html>
