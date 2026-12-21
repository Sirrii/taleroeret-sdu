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
            <div class="section-label"><span>02</span><span>Kandidater · SDU-valg 2026</span></div>
            <div class="team-candidates-heading">
                <h2>Hele holdet,<br><em>hele SDU.</em></h2>
                <p>Her er kandidaterne, der stillede op på tværs af fakulteterne og til bestyrelsen. HUM og SAMF fik ikke en plads ved dette valg.</p>
            </div>

            <div class="candidate-groups">
                <section class="candidate-group" data-faculty="board" aria-labelledby="candidates-board-title">
                    <div class="candidate-group-heading"><span>BESTYRELSE</span><h3 id="candidates-board-title">Til bestyrelsen</h3></div>
                    <ul>
                        <li><strong>Eren Dönmez</strong><small>Statskundskab · 3. semester</small></li>
                        <li><strong>Abdul-Aziz Alasadi</strong><small>Statskundskab · 3. semester · nuværende formand</small></li>
                    </ul>
                </section>

                <section class="candidate-group" data-faculty="hum" aria-labelledby="candidates-hum-title">
                    <div class="candidate-group-heading"><span>HUM</span><h3 id="candidates-hum-title">Humaniora</h3></div>
                    <p class="candidate-result">Ingen plads i Akademisk Råd denne gang</p>
                    <ul>
                        <li><strong>Samiro Abuukar Hasan Muuse</strong><small>Audiologopædi · 5. semester</small></li>
                    </ul>
                </section>

                <section class="candidate-group" data-faculty="nat" aria-labelledby="candidates-nat-title">
                    <div class="candidate-group-heading"><span>NAT</span><h3 id="candidates-nat-title">Naturvidenskab</h3></div>
                    <ul>
                        <li><strong>Josef Abou Chleih</strong><small>FKF, Farmaci · 5. semester</small></li>
                    </ul>
                </section>

                <section class="candidate-group" data-faculty="samf" aria-labelledby="candidates-samf-title">
                    <div class="candidate-group-heading"><span>SAMF</span><h3 id="candidates-samf-title">Samfundsvidenskab</h3></div>
                    <p class="candidate-result">Ingen plads i Akademisk Råd denne gang</p>
                    <ul>
                        <li><strong>Bayram Ali Demirel</strong><small>(HA) Jura · 5. semester</small></li>
                        <li><strong>Heena Sarwari</strong><small>Jura · 9. semester · 3. semester på kandidaten</small></li>
                    </ul>
                </section>

                <section class="candidate-group" data-faculty="sso" aria-labelledby="candidates-sso-title">
                    <div class="candidate-group-heading"><span>SSO</span><h3 id="candidates-sso-title">Studenterorganisation</h3></div>
                    <ul>
                        <li><strong>Samira</strong><small>Kandidat · SSO</small></li>
                    </ul>
                </section>

                <section class="candidate-group" data-faculty="sund" aria-labelledby="candidates-sund-title">
                    <div class="candidate-group-heading"><span>SUND</span><h3 id="candidates-sund-title">Sundhedsvidenskab</h3></div>
                    <ul>
                        <li><strong>Ali Hamza</strong><small>Medicin · 3. semester</small></li>
                        <li><strong>Visar Krasniqi</strong><small>Medicin · 9. semester · nuværende bestyrelsesmedlem</small></li>
                        <li><strong>Abdulaziz Kabbara</strong><small>Medicin · 6. semester</small></li>
                        <li><strong>Amar El Chiekh Khalil</strong><small>Medicin · 10. semester · nuværende bestyrelsesmedlem</small></li>
                        <li><strong>Mohamad Gomaa</strong><small>Farmaci · 10. semester</small></li>
                    </ul>
                </section>

                <section class="candidate-group" data-faculty="tek" aria-labelledby="candidates-tek-title">
                    <div class="candidate-group-heading"><span>TEK</span><h3 id="candidates-tek-title">Tekniske Fakultet</h3></div>
                    <ul>
                        <li><strong>Eddy Ezequiel Mutumane</strong><small>Diplomingeniør i maskinteknik · 3. semester</small></li>
                        <li><strong>Bashir Muhdi</strong><small>Softwareteknologi · 5. semester</small></li>
                    </ul>
                </section>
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
