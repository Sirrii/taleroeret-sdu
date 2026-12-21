<!doctype html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="{{ $faculty['background'] }}">
    <meta name="description" content="Talerøret på {{ $faculty['name'] }}: {{ $faculty['intro'] }}">
    <title>{{ $faculty['code'] }} · Talerøret — Din stemme på SDU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght,SOFT,WONK@9..144,500,30,1;9..144,600,30,1;9..144,700,30,1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/taleroeret.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fakulteter.css') }}">
</head>
<body class="faculty-page" style="--faculty-bg: {{ $faculty['background'] }}; --faculty-ink: {{ $faculty['ink'] }}; --faculty-accent: {{ $faculty['accent'] }};">
    <a class="skip-link" href="#indhold">Gå til indhold</a>
    <header class="topbar">
        <a class="brand" href="{{ route('home') }}" aria-label="Talerøret — forsiden">
            <img src="{{ asset('images/taleroeret-round.png') }}?v=2" alt="">
            <span><strong>Talerøret</strong><small>Din stemme på SDU</small></span>
        </a>
        <button class="menu-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Åbn menu"><span></span><span></span></button>
        <nav id="main-nav" class="nav-links" aria-label="Hovedmenu">
            <a href="{{ route('home') }}#maerkesager">Det kæmper vi for</a>
            <a href="{{ route('home') }}#om-os">Hvem er vi?</a>
            <a href="{{ route('home') }}#vaer-med">Vær med</a>
            <a class="nav-cta" href="{{ route('home') }}#kontakt">Tag fat i os <span aria-hidden="true">↗</span></a>
        </nav>
    </header>

    <main id="indhold">
        <section class="faculty-hero">
            <div class="faculty-hero-copy">
                <p class="eyebrow"><span class="eyebrow-dot"></span> Talerøret · {{ $faculty['code'] }}</p>
                <h1>Din stemme<br><em>på {{ $faculty['short_name'] }}.</em></h1>
                <p class="faculty-intro">{{ $faculty['intro'] }}</p>
                <a class="faculty-back" href="{{ route('home') }}#fakulteter"><span aria-hidden="true">←</span> Alle fakulteter</a>
            </div>
            <div class="faculty-hero-art" aria-label="Talerørets budskab for {{ $faculty['name'] }}">
                <span class="faculty-orbit faculty-orbit-a"></span>
                <span class="faculty-orbit faculty-orbit-b"></span>
                <img src="{{ asset('images/taleroeret-round.png') }}?v=2" alt="Talerørets runde logo">
                <span class="faculty-stamp">{!! $faculty['stamp'] !!}</span>
                <span class="faculty-art-caption">{{ $faculty['code'] }} · SDU</span>
            </div>
        </section>

        <section class="faculty-page-causes" id="maerkesager">
            <div class="section-label"><span>01</span><span>Det kæmper vi for</span></div>
            <div class="faculty-page-heading">
                <h2>Et studieliv,<br><em>der giver plads.</em></h2>
                <p>Vores fælles mærkesager gælder på hele SDU. Her på {{ $faculty['name'] }} skal de tage udgangspunkt i de studerendes hverdag og erfaringer.</p>
            </div>
            <div class="faculty-page-cause-list">
                <article><span>01 · TRIVSEL</span><h3>Et studieliv,<br>man kan holde til.</h3><p>Vi vil styrke fællesskaber, gøre hjælpen lettere at finde og tage presset alvorligt — også før det bliver for meget.</p></article>
                <article><span>02 · INDDRAGELSE</span><h3>Din erfaring skal<br>kunne flytte noget.</h3><p>Studerende skal med, når beslutninger bliver til. Vejen fra idé til indflydelse skal være tydeligere og åben for flere.</p></article>
                <article><span>03 · FÆLLESSKAB</span><h3>Plads til at være<br>forskellige sammen.</h3><p>Vi arbejder for tilgængelige fællesskaber, respekt for forskellige liv og flere naturlige mødesteder på tværs.</p></article>
            </div>
        </section>

        <section class="faculty-page-join">
            <div><p class="eyebrow">Din stemme på SDU</p><h2>Har du en idé<br><em>for {{ $faculty['short_name'] }}?</em></h2></div>
            <p>Vi vil gerne høre, hvad der betyder noget i din studiehverdag. Du behøver ikke have en færdig plan — en samtale er et godt sted at starte.</p>
            <a class="button-link" href="{{ route('home') }}#kontakt">Tag fat i os <span>↗</span></a>
        </section>

        <section class="faculty-directory" aria-labelledby="faculty-directory-title">
            <div class="section-label"><span>02</span><span>På tværs af SDU</span></div>
            <h2 id="faculty-directory-title">Vælg et andet<br><em>fakultet.</em></h2>
            <div class="faculty-choice-grid">
                @foreach ($faculties as $slug => $item)
                    <a class="faculty-choice{{ $slug === request()->route('faculty') ? ' is-current' : '' }}" href="{{ route('faculties.show', ['faculty' => $slug]) }}" style="--choice-bg: {{ $item['background'] }}; --choice-ink: {{ $item['ink'] }}; --choice-accent: {{ $item['accent'] }};" @if ($slug === request()->route('faculty')) aria-current="page" @endif>
                        <span>{{ $item['code'] }}</span><strong>{{ $item['name'] }}</strong><b aria-hidden="true">↗</b>
                    </a>
                @endforeach
            </div>
        </section>
    </main>

    <footer class="footer" id="kontakt">
        <a class="brand brand-footer" href="{{ route('home') }}"><img src="{{ asset('images/taleroeret-round.png') }}?v=2" alt=""><span><strong>Talerøret</strong><small>Din stemme på SDU</small></span></a>
        <p>Et studenterparti på Syddansk Universitet.<br>Her skal vi tilføje vores kontaktoplysninger og links til sociale medier.</p>
        <div class="footer-links"><a href="{{ route('home') }}#vaer-med">Vær med ↗</a><a href="{{ route('home') }}">Til forsiden ↑</a></div>
        <span class="copyright">© {{ date('Y') }} Talerøret</span>
    </footer>
    <script>
      const toggle = document.querySelector('.menu-toggle');
      const nav = document.querySelector('#main-nav');
      toggle.addEventListener('click', () => {
        const open = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', String(!open));
        nav.classList.toggle('is-open', !open);
      });
      nav.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => {
        toggle.setAttribute('aria-expanded', 'false');
        nav.classList.remove('is-open');
      }));
    </script>
</body>
</html>
