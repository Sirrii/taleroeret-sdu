<!doctype html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff8e9">
    <meta name="description" content="Vi er Talerøret, et studenterparti på SDU. Vi arbejder for, at alle studerende bliver hørt.">
    <title>Talerøret — Din stemme på SDU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght,SOFT,WONK@9..144,500,30,1;9..144,600,30,1;9..144,700,30,1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/taleroeret.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fakulteter.css') }}">
</head>
<body>
    <a class="skip-link" href="#indhold">Gå til indhold</a>
    <header class="topbar">
        <a class="brand" href="#top" aria-label="Talerøret — forsiden">
            <img src="{{ asset('images/taleroeret-round.png') }}?v=2" alt="">
            <span><strong>Talerøret</strong><small>Din stemme på SDU</small></span>
        </a>
        <button class="menu-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Åbn menu"><span></span><span></span></button>
        <nav id="main-nav" class="nav-links" aria-label="Hovedmenu">
            <a href="#maerkesager">Det kæmper vi for</a>
            <a href="#arbejde">Sådan arbejder vi</a>
            <a href="#fakulteter">Fakulteter</a>
            <a href="#om-os">Hvem er vi?</a>
            <a href="#vaer-med">Vær med</a>
            <a class="nav-cta nav-cta-team" href="{{ route('holdet') }}">Mød holdet <span aria-hidden="true">↗</span></a>
            <a class="nav-cta" href="#kontakt">Tag fat i os <span aria-hidden="true">↗</span></a>
        </nav>
    </header>

    <main id="indhold">
        <section class="hero" id="top">
            <div class="hero-copy" data-reveal>
                <p class="eyebrow"><span class="eyebrow-dot"></span> Et nyt studenterparti på SDU</p>
                <h1>Din stemme<br><em>skal kunne</em><br>høres.</h1>
                <div class="hero-bottom">
                    <p>Vi er Talerøret. Vi arbejder for et SDU, hvor flere bliver lyttet til — og hvor idéer bliver til handling.</p>
                    <a class="round-link" href="#maerkesager" aria-label="Læs vores mærkesager">↓</a>
                </div>
            </div>
            <div class="hero-art" aria-label="Talerørets logo i fokus" data-reveal>
                <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
                <span class="art-note note-top">LYT TIL<br>HINANDEN</span>
                <img class="hero-logo" src="{{ asset('images/taleroeret-round.png') }}?v=2" alt="Talerørets runde logo med et stiliseret talerør">
                <span class="art-note note-bottom">ALLE STEMMER<br>HAR EN PLADS</span>
                <span class="hero-index">SDU · ODENSE · 2026</span>
            </div>
            <div class="hero-ticker" aria-hidden="true"><span>Din stemme på SDU</span><i>✳</i><span>Plads til flere</span><i>✳</i><span>Sammen skaber vi forandring</span><i>✳</i></div>
        </section>

        <section class="manifesto" id="om-os" data-reveal>
            <div class="section-label"><span>01</span><span>Hvorfor Talerøret?</span></div>
            <div class="manifesto-content">
                <h2>Et universitet<br>bliver stærkere,<br><em>når alle kan mærke</em><br>at de hører til.</h2>
                <div class="manifesto-side">
                    <span class="asterisk">✳</span>
                    <p>Vi startede Talerøret, fordi studielivet formes bedst, når dem, det handler om, også får lov at sætte retningen.</p>
                    <p class="small-copy">Vi vil skabe en åben, nærværende og handlekraftig stemme for studerende på tværs af fag, campusser og baggrunde.</p>
                    <a class="text-link" href="#kontakt">Lær os at kende <span>↗</span></a>
                </div>
            </div>
        </section>

        <section class="causes" id="maerkesager" data-reveal>
            <div class="causes-heading">
                <div class="section-label section-label-light"><span>02</span><span>Vores mærkesager</span></div>
                <h2>Et bedre<br>studieliv er<br><em>noget, vi skaber.</em></h2>
                <p>Tre løfter. Én fælles retning: et SDU, der giver plads til hele dig.</p>
            </div>
            <div class="cause-list">
                <article class="cause-card cause-yellow" data-reveal>
                    <div class="cause-number">01 <span>TRIVSEL</span></div>
                    <div class="cause-main"><h3>Et studieliv,<br>man kan holde til.</h3><p>Trivsel skal ikke være et ekstra fag, du selv skal løse. Vi vil styrke fællesskaber, gøre hjælpen lettere at finde og tage presset alvorligt — også før det bliver for meget.</p></div>
                    <span class="cause-symbol">↗</span>
                </article>
                <article class="cause-card cause-cream" data-reveal>
                    <div class="cause-number">02 <span>INDDRAGELSE</span></div>
                    <div class="cause-main"><h3>Din erfaring skal<br>kunne flytte noget.</h3><p>Studerende skal med, når beslutninger bliver til. Vi vil gøre vejen fra idé til indflydelse tydeligere, så repræsentation ikke kun er for dem, der allerede kender systemet.</p></div>
                    <span class="cause-symbol">✳</span>
                </article>
                <article class="cause-card cause-lilac" data-reveal>
                    <div class="cause-number">03 <span>FÆLLESSKAB</span></div>
                    <div class="cause-main"><h3>Plads til at være<br>forskellige sammen.</h3><p>Ingen skal føle sig som gæst på sit eget universitet. Vi arbejder for tilgængelige fællesskaber, respekt for forskellige liv og flere naturlige mødesteder på tværs.</p></div>
                    <span class="cause-symbol">↘</span>
                </article>
            </div>
        </section>

        <section class="faculty-switcher" id="fakulteter" data-reveal>
            <div class="faculty-copy">
                <p class="eyebrow"><span class="eyebrow-dot"></span> På tværs af SDU</p>
                <h2>Fem fakulteter.<br><em>Én fælles stemme.</em></h2>
                <p>Vælg dit fakultet, og se Talerørets budskab med jeres farver og perspektiver.</p>
            </div>
            <div class="faculty-picker">
                <div class="faculty-choice-grid">
                    <a class="faculty-choice" data-faculty="hum" href="{{ route('faculties.show', ['faculty' => 'hum']) }}"><span>HUM</span><strong>Humaniora</strong><b aria-hidden="true">↗</b></a>
                    <a class="faculty-choice" data-faculty="nat" href="{{ route('faculties.show', ['faculty' => 'nat']) }}"><span>NAT</span><strong>Naturvidenskab</strong><b aria-hidden="true">↗</b></a>
                    <a class="faculty-choice" data-faculty="samf" href="{{ route('faculties.show', ['faculty' => 'samf']) }}"><span>SAMF</span><strong>Samfundsvidenskab</strong><b aria-hidden="true">↗</b></a>
                    <a class="faculty-choice" data-faculty="sund" href="{{ route('faculties.show', ['faculty' => 'sund']) }}"><span>SUND</span><strong>Sundhedsvidenskab</strong><b aria-hidden="true">↗</b></a>
                    <a class="faculty-choice" data-faculty="tek" href="{{ route('faculties.show', ['faculty' => 'tek']) }}"><span>TEK</span><strong>Tekniske Fakultet</strong><b aria-hidden="true">↗</b></a>
                </div>
                <p class="faculty-footnote">Samme fællesskab. Fem fakulteter. Plads til flere stemmer.</p>
            </div>
        </section>

        <section class="work-section" id="arbejde" aria-labelledby="work-title">
            <div class="work-topline"><span>03 · Talerøret i arbejde</span><span>FRA STEMME TIL HANDLING</span></div>
            <div class="work-intro" data-reveal>
                <h2 id="work-title">Det begynder<br>med at <em>lytte.</em></h2>
                <p>Et stærkere studieliv bliver til, når erfaringer får plads, bliver samlet og fulgt op. Det er den retning, vi vil arbejde i — på tværs af SDU.</p>
            </div>
            <div class="work-steps">
                <article class="work-step work-step-listen" data-reveal>
                    <span class="work-step-number">01</span><span class="work-step-label">LYT</span>
                    <h3>Giv plads<br>til erfaringer.</h3>
                    <p>Vi vil tage udgangspunkt i det, studerende selv oplever i deres hverdag.</p>
                    <span class="work-step-mark" aria-hidden="true">◌</span>
                </article>
                <article class="work-step work-step-gather" data-reveal>
                    <span class="work-step-number">02</span><span class="work-step-label">SAML</span>
                    <h3>Find det,<br>vi kan løfte sammen.</h3>
                    <p>Perspektiver fra forskellige fag og campusser skal kunne mødes.</p>
                    <span class="work-step-mark" aria-hidden="true">✳</span>
                </article>
                <article class="work-step work-step-follow" data-reveal>
                    <span class="work-step-number">03</span><span class="work-step-label">FØLG OP</span>
                    <h3>Lad idéer<br>bevæge sig videre.</h3>
                    <p>Vi vil gøre vejen fra en idé til næste skridt mere tydelig.</p>
                    <span class="work-step-mark" aria-hidden="true">↗</span>
                </article>
            </div>
            <div class="work-bottom"><span>ET FÆLLESSKAB PÅ TVÆRS</span><a class="text-link" href="{{ route('holdet') }}">Mød menneskene bag <span>↗</span></a></div>
        </section>

        <section class="join" id="vaer-med" data-reveal>
            <div class="join-mark"><img src="{{ asset('images/taleroeret-round.png') }}?v=2" alt=""></div>
            <div class="join-text"><p class="eyebrow">03 · Det begynder med dig</p><h2>Hvad ville du<br><em>ændre på SDU?</em></h2><p>Du behøver ikke have en færdig plan. En samtale, et spørgsmål eller en idé er et godt sted at starte.</p><a class="button-link" href="#kontakt">Fortæl os det <span>↗</span></a></div>
            <div class="join-side">Alle stemmer<br>har en plads.<span>— Talerøret</span></div>
        </section>
    </main>

    <footer class="footer" id="kontakt">
        <a class="brand brand-footer" href="#top"><img src="{{ asset('images/taleroeret-round.png') }}?v=2" alt=""><span><strong>Talerøret</strong><small>Din stemme på SDU</small></span></a>
        <p>Et studenterparti på Syddansk Universitet.<br>Her skal vi tilføje vores kontaktoplysninger og links til sociale medier.</p>
        <div class="footer-links"><a href="#vaer-med">Vær med ↗</a><a href="#top">Til toppen ↑</a></div>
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

      const revealItems = document.querySelectorAll('[data-reveal]');
      const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if ('IntersectionObserver' in window && !reduceMotion) {
        document.documentElement.classList.add('has-reveal');
        const revealObserver = new IntersectionObserver((entries, observer) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              observer.unobserve(entry.target);
            }
          });
        }, { threshold: 0.14, rootMargin: '0px 0px -24px 0px' });
        revealItems.forEach((item) => revealObserver.observe(item));
      }
    </script>
</body>
</html>
