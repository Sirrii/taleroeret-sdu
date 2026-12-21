<!doctype html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="{{ $faculty['background'] }}">
    <meta name="description" content="Talerøret på {{ $faculty['name'] }} — din stemme på SDU.">
    <title>{{ $faculty['code'] }} · Talerøret — Din stemme på SDU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght,SOFT,WONK@9..144,500,30,1;9..144,600,30,1;9..144,700,30,1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/taleroeret.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fakulteter.css') }}?v=20261222-1">
</head>
<body class="faculty-page" style="--faculty-bg: {{ $faculty['background'] }}; --faculty-ink: {{ $faculty['ink'] }}; --faculty-accent: {{ $faculty['accent'] }};">
    <a class="skip-link" href="#indhold">Gå til indhold</a>
    <header class="topbar">
        <a class="brand" href="{{ route('home') }}" aria-label="Talerøret — forsiden">
            <img src="{{ asset('images/taleroeret-round.png') }}?v=2" alt="">
            <span><strong>Talerøret</strong><small>Din stemme på SDU</small></span>
        </a>
        <nav class="faculty-nav" aria-label="Hovedmenu">
            <a href="{{ route('home') }}#maerkesager">Mærkesager</a>
            <a href="{{ route('home') }}#vaer-med">Vær med</a>
            <a class="nav-cta nav-cta-team" href="{{ route('holdet') }}">Mød holdet ↗</a>
            <a class="nav-cta" href="{{ route('home') }}#kontakt">Tag fat i os ↗</a>
        </nav>
    </header>

    <nav class="faculty-top-nav" aria-label="Vælg fakultet">
        @foreach ($allFaculties as $slug => $item)
            <a class="faculty-top-link{{ $slug === request()->route('faculty') ? ' is-current' : '' }}" href="{{ route('faculties.show', ['faculty' => $slug]) }}" style="--tab-bg: {{ $item['background'] }}; --tab-ink: {{ $item['ink'] }}; --tab-accent: {{ $item['accent'] }};" @if ($slug === request()->route('faculty')) aria-current="page" @endif>
                <span>{{ $item['code'] }}</span><strong>{{ $item['name'] }}</strong>
            </a>
        @endforeach
    </nav>

    <main id="indhold">
        <section class="faculty-hero">
            <div class="faculty-hero-copy">
                <p class="eyebrow"><span class="eyebrow-dot"></span> {{ $faculty['code'] }} · Talerøret på SDU</p>
                <h1>Din stemme<br><em>på {{ $faculty['name'] }}.</em></h1>
                <p class="faculty-intro">{{ $faculty['intro'] }}</p>
                <a class="faculty-back" href="{{ route('home') }}#fakulteter">← Se alle fakulteter</a>
            </div>
            <div class="faculty-hero-art" aria-label="Talerøret på {{ $faculty['name'] }}">
                <span class="faculty-orbit faculty-orbit-a"></span>
                <span class="faculty-orbit faculty-orbit-b"></span>
                <img src="{{ asset('images/taleroeret-round.png') }}?v=2" alt="Talerørets runde logo">
                <span class="faculty-stamp">{{ $faculty['code'] }}<br>HAR EN<br>STEMME</span>
                <span class="faculty-art-caption">SDU · {{ $faculty['code'] }}</span>
            </div>
        </section>

        <section class="faculty-content">
            <div class="section-label"><span>01</span><span>Det kæmper vi for</span></div>
            <div class="faculty-content-heading">
                <h2>Et studieliv,<br><em>der giver plads.</em></h2>
                <p>@yield('faculty-focus') Vores fælles mærkesager skal også kunne mærkes i hverdagen på {{ $faculty['name'] }}.</p>
            </div>
            <div class="faculty-causes">
                <article><span>01 · TRIVSEL</span><h3>Et studieliv,<br>man kan holde til.</h3><p>Vi vil styrke fællesskaber, gøre hjælpen lettere at finde og tage presset alvorligt — også før det bliver for meget.</p></article>
                <article><span>02 · INDDRAGELSE</span><h3>Din erfaring skal<br>kunne flytte noget.</h3><p>Studerende skal med, når beslutninger bliver til. Vejen fra idé til indflydelse skal være tydeligere og åben for flere.</p></article>
                <article><span>03 · FÆLLESSKAB</span><h3>Plads til at være<br>forskellige sammen.</h3><p>Vi arbejder for tilgængelige fællesskaber, respekt for forskellige liv og flere naturlige mødesteder på tværs.</p></article>
            </div>
        </section>


    </main>

    <footer class="footer">
        <a class="brand brand-footer" href="{{ route('home') }}"><img src="{{ asset('images/taleroeret-round.png') }}?v=2" alt=""><span><strong>Talerøret</strong><small>Din stemme på SDU</small></span></a>
        <p>Et studenterparti på Syddansk Universitet.</p>
        <div class="footer-links"><a href="{{ route('home') }}#kontakt">Kontakt ↗</a><a href="{{ route('home') }}">Til forsiden ↑</a></div>
        <span class="copyright">© {{ date('Y') }} Talerøret</span>
    </footer>
</body>
</html>
