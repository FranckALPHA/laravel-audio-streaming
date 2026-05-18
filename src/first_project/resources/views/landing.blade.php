<!DOCTYPE html>
<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script src="https://unpkg.com/lucide@latest"></script>
@include('theme.default')
</head>
<body class="bg-surface text-on-surface font-body selection:bg-primary selection:text-on-primary-container">

    @include('landing.partials.nav')

    <main>
        @include('landing.partials.hero')
        @include('landing.partials.immersive_audio')
        @include('landing.partials.curators')
        @include('landing.partials.listen_anywhere')
        @include('landing.partials.cta')
    </main>

    @include('landing.partials.footer')

    <script>
      lucide.createIcons();
    </script>
</body>
</html>>