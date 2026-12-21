<!doctype html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#402638">
    <meta name="description" content="Mød Talerørets bestyrelse og kandidater på SDU.">
    <title>Mød holdet · Talerøret — Din stemme på SDU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght,SOFT,WONK@9..144,500,30,1;9..144,600,30,1;9..144,700,30,1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/taleroeret.css') }}">
    <link rel="stylesheet" href="{{ asset('css/holdet.css') }}?v=1">
</head>
<body>
    <a class="skip-link" href="#indhold">Gå til indhold</a>
    <header class="topbar">
        <a class="brand" href="{{ route('home') }}#top" aria-label="Talerøret — forsiden">
            <img src="{{ asset('images/taleroeret-round.png') }}?v=2" alt="">
            <span><strong>Talerøret</strong><small>Din stemme på SDU</small></span>
        </a>
        <button class="menu-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Åbn menu"><span></span><span></span></button>
        <nav id="main-nav" class="nav-links" aria-label="Hovedmenu">
            <a href="{{ route('home') }}#maerkesager">Mærkesager</a>
            <a href="{{ route('home') }}#fakulteter">Fakulteter</a>
            <a href="#bestyrelsen" aria-current="location">Bestyrelsen</a>
            <a href="#kandidater">Kandidater</a>
            <a class="nav-cta nav-cta-team" href="#bestyrelsen">Mød holdet <span aria-hidden="true">↗</span></a>
            <a class="nav-cta" href="{{ route('home') }}#kontakt">Tag fat i os <span aria-hidden="true">↗</span></a>
        </nav>
    </header>

    <main id="indhold">
        <section class="team-hero" id="top">
            <div class="team-hero-copy">
                <p class="eyebrow"><span class="eyebrow-dot"></span> Talerøret · mennesker bag stemmen</p>
                <h1>Et hold.<br><em>Flere stemmer.</em></h1>
                <p>Vi er studerende fra forskellige fag og erfaringer, samlet om at gøre det lettere for flere at blive hørt på SDU.</p>
            </div>
            <div class="team-hero-art" aria-label="Talerørets runde logo">
                <span class="team-art-note">ALLE STEMMER<br>HAR EN PLADS</span>
                <img src="{{ asset('images/taleroeret-round.png') }}?v=2" alt="Talerørets runde logo med et stiliseret talerør">
                <span class="team-art-index">BESTYRELSE · KANDIDATER · SDU</span>
            </div>
        </section>

        <section class="team-board" id="bestyrelsen">
            <div class="section-label"><span>01</span><span>Bestyrelsen</span></div>
            <div class="team-section-heading">
                <h2>Et fælles ansvar,<br><em>et stærkt fællesskab.</em></h2>
                <p>Bestyrelsen samler trådene og arbejder for, at Talerøret bliver en tydelig og åben stemme for studerende på tværs af SDU.</p>
            </div>

            <div class="team-board-leads">
                <article class="team-person team-person-lead">
                    <span class="team-person-role">Formand</span>
                    <h3 class="team-person-name">Abdul-aziz Alasadi</h3>
                </article>
                <article class="team-person team-person-lead">
                    <span class="team-person-role">Næstformand</span>
                    <h3 class="team-person-name">Lea Sirri</h3>
                </article>
            </div>
            <div class="team-board-roles">
                <article class="team-person">
                    <span class="team-person-role">Sekretær</span>
                    <h3 class="team-person-name">Saraali Mohamed Mahommud</h3>
                </article>
                <article class="team-person">
                    <span class="team-person-role">Kasserer</span>
                    <h3 class="team-person-name">Zaurbek Nazhaev</h3>
                </article>
                <article class="team-person">
                    <span class="team-person-role">Bestyrelsesmedlemmer</span>
                    <div class="team-person-names"><span>Visar Krasniqi</span><span>Amar Khalil</span></div>
                </article>
            </div>
        </section>

        <section class="team-candidates" id="kandidater">
            <div class="section-label"><span>02</span><span>Kandidater</span></div>
            <div class="team-candidates-heading">
                <h2>De stillede op<br><em>for flere stemmer.</em></h2>
                <p>Bayram, Heena og Samiro stillede op ved fakultetsvalget for HUM og SAMF, men blev ikke valgt ind denne gang. Deres stemmer og engagement er stadig en del af Talerørets fortælling.</p>
            </div>
            <div class="candidate-list" aria-label="Kandidater fra HUM og SAMF">
                <article class="candidate-card"><span>HUM · SAMF</span><h3>Bayram</h3></article>
                <article class="candidate-card"><span>HUM · SAMF</span><h3>Heena</h3></article>
                <article class="candidate-card"><span>HUM · SAMF</span><h3>Samiro</h3></article>
            </div>
        </section>

        <section class="team-invite">
            <p>Har du også en idé<br>til et SDU med plads til flere?</p>
            <a class="button-link" href="{{ route('home') }}#vaer-med">Vær med <span aria-hidden="true">↗</span></a>
        </section>
    </main>

    <footer class="footer" id="kontakt">
        <a class="brand brand-footer" href="{{ route('home') }}#top"><img src="{{ asset('images/taleroeret-round.png') }}?v=2" alt=""><span><strong>Talerøret</strong><small>Din stemme på SDU</small></span></a>
        <p>Et studenterparti på Syddansk Universitet.</p>
        <div class="footer-links"><a href="{{ route('home') }}#kontakt">Kontakt ↗</a><a href="{{ route('home') }}#top">Til forsiden ↑</a></div>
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
