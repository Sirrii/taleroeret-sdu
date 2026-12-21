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
            <a href="#om-os">Hvem er vi?</a>
            <a href="#vaer-med">Vær med</a>
            <a class="nav-cta" href="#kontakt">Tag fat i os <span aria-hidden="true">↗</span></a>
        </nav>
    </header>

    <main id="indhold">
        <section class="hero" id="top">
            <div class="hero-copy">
                <p class="eyebrow"><span class="eyebrow-dot"></span> Et nyt studenterparti på SDU</p>
                <h1>Din stemme<br><em>skal kunne</em><br>høres.</h1>
                <div class="hero-bottom">
                    <p>Vi er Talerøret. Vi arbejder for et SDU, hvor flere bliver lyttet til — og hvor idéer bliver til handling.</p>
                    <a class="round-link" href="#maerkesager" aria-label="Læs vores mærkesager">↓</a>
                </div>
            </div>
            <div class="hero-art" aria-label="Talerørets logo i fokus">
                <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
                <span class="art-note note-top">LYT TIL<br>HINANDEN</span>
                <img class="hero-logo" src="{{ asset('images/taleroeret-round.png') }}?v=2" alt="Talerørets runde logo med et stiliseret talerør">
                <span class="art-note note-bottom">ALLE STEMMER<br>HAR EN PLADS</span>
                <span class="hero-index">SDU · ODENSE · 2026</span>
            </div>
            <div class="hero-ticker" aria-hidden="true"><span>Din stemme på SDU</span><i>✳</i><span>Plads til flere</span><i>✳</i><span>Sammen skaber vi forandring</span><i>✳</i></div>
        </section>

        <section class="manifesto" id="om-os">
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

        <section class="causes" id="maerkesager">
            <div class="causes-heading">
                <div class="section-label section-label-light"><span>02</span><span>Vores mærkesager</span></div>
                <h2>Et bedre<br>studieliv er<br><em>noget, vi skaber.</em></h2>
                <p>Tre løfter. Én fælles retning: et SDU, der giver plads til hele dig.</p>
            </div>
            <div class="cause-list">
                <article class="cause-card cause-yellow">
                    <div class="cause-number">01 <span>TRIVSEL</span></div>
                    <div class="cause-main"><h3>Et studieliv,<br>man kan holde til.</h3><p>Trivsel skal ikke være et ekstra fag, du selv skal løse. Vi vil styrke fællesskaber, gøre hjælpen lettere at finde og tage presset alvorligt — også før det bliver for meget.</p></div>
                    <span class="cause-symbol">↗</span>
                </article>
                <article class="cause-card cause-cream">
                    <div class="cause-number">02 <span>INDDRAGELSE</span></div>
                    <div class="cause-main"><h3>Din erfaring skal<br>kunne flytte noget.</h3><p>Studerende skal med, når beslutninger bliver til. Vi vil gøre vejen fra idé til indflydelse tydeligere, så repræsentation ikke kun er for dem, der allerede kender systemet.</p></div>
                    <span class="cause-symbol">✳</span>
                </article>
                <article class="cause-card cause-lilac">
                    <div class="cause-number">03 <span>FÆLLESSKAB</span></div>
                    <div class="cause-main"><h3>Plads til at være<br>forskellige sammen.</h3><p>Ingen skal føle sig som gæst på sit eget universitet. Vi arbejder for tilgængelige fællesskaber, respekt for forskellige liv og flere naturlige mødesteder på tværs.</p></div>
                    <span class="cause-symbol">↘</span>
                </article>
            </div>
        </section>

        <section class="faculty-switcher" id="fakulteter" data-faculty="hum">
            <div class="faculty-copy">
                <p class="eyebrow"><span class="eyebrow-dot"></span> På tværs af SDU</p>
                <h2>Hele SDU<br><em>skal kunne høres.</em></h2>
                <p>Vores fællesskab rummer mange fag og perspektiver. Vælg dit fakultet, og se det i Talerørets farver.</p>
            </div>
            <div class="faculty-picker">
                <div class="faculty-tabs" role="tablist" aria-label="Vælg fakultet">
                    <button class="faculty-tab" id="faculty-tab-hum" type="button" role="tab" aria-selected="true" aria-controls="faculty-panel" tabindex="0" data-faculty="hum">HUM</button>
                    <button class="faculty-tab" id="faculty-tab-nat" type="button" role="tab" aria-selected="false" aria-controls="faculty-panel" tabindex="-1" data-faculty="nat">NAT</button>
                    <button class="faculty-tab" id="faculty-tab-samf" type="button" role="tab" aria-selected="false" aria-controls="faculty-panel" tabindex="-1" data-faculty="samf">SAMF</button>
                    <button class="faculty-tab" id="faculty-tab-sund" type="button" role="tab" aria-selected="false" aria-controls="faculty-panel" tabindex="-1" data-faculty="sund">SUND</button>
                    <button class="faculty-tab" id="faculty-tab-tek" type="button" role="tab" aria-selected="false" aria-controls="faculty-panel" tabindex="-1" data-faculty="tek">TEK</button>
                </div>
                <div class="faculty-panel" id="faculty-panel" role="tabpanel" aria-labelledby="faculty-tab-hum" tabindex="0" aria-live="polite">
                    <span class="faculty-code" id="faculty-code">HUM · HUMANIORA</span>
                    <h3 id="faculty-title">Din stemme på Humaniora.</h3>
                    <p id="faculty-description">Vi vil sikre, at studerende fra Humaniora bliver hørt og inddraget, når beslutninger på SDU påvirker deres studieliv.</p>
                    <span class="faculty-soundmark" aria-hidden="true">〰</span>
                </div>
                <p class="faculty-footnote">Samme fællesskab. Fem fakulteter. Plads til flere stemmer.</p>
            </div>
        </section>

        <section class="photo-break">
            <div class="photo-caption"><span>ET SDU MED PLADS TIL FLERE</span><span>ODENSE · SØNDERBORG · KOLDING · ESBJERG</span></div>
            <div class="photo-frame">
                <div class="photo-art"><span class="photo-shape shape-a"></span><span class="photo-shape shape-b"></span><span class="photo-shape shape-c"></span><span class="photo-placeholder">Her skal vi have<br>et billede fra Talerørets<br>hverdag på SDU.</span><span class="photo-mark">T</span></div>
                <p class="photo-note">Her skal vi indsætte et billede fra en aktivitet på SDU, hvor vores fællesskab kan ses.</p>
            </div>
        </section>

        <section class="join" id="vaer-med">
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
      const facultyTabs = [...document.querySelectorAll('.faculty-tab')];
      const facultySwitcher = document.querySelector('.faculty-switcher');
      const facultyPanel = document.querySelector('#faculty-panel');
      const facultyInfo = {
        hum: { code: 'HUM · HUMANIORA', name: 'Humaniora' },
        nat: { code: 'NAT · NATURVIDENSKAB', name: 'Naturvidenskab' },
        samf: { code: 'SAMF · SAMFUNDSVIDENSKAB', name: 'Samfundsvidenskab' },
        sund: { code: 'SUND · SUNDHEDSVIDENSKAB', name: 'Sundhedsvidenskab' },
        tek: { code: 'TEK · TEKNISKE FAKULTET', name: 'Tekniske Fakultet' }
      };
      function selectFaculty(tab, moveFocus = false) {
        const faculty = facultyInfo[tab.dataset.faculty];
        facultySwitcher.dataset.faculty = tab.dataset.faculty;
        facultyTabs.forEach((item) => {
          const selected = item === tab;
          item.setAttribute('aria-selected', String(selected));
          item.tabIndex = selected ? 0 : -1;
        });
        document.querySelector('#faculty-code').textContent = faculty.code;
        document.querySelector('#faculty-title').textContent = `Din stemme på ${faculty.name}.`;
        document.querySelector('#faculty-description').textContent =
          `Vi vil sikre, at studerende fra ${faculty.name} bliver hørt og inddraget, når beslutninger på SDU påvirker deres studieliv.`;
        facultyPanel.setAttribute('aria-labelledby', tab.id);
        if (moveFocus) tab.focus();
      }
      facultyTabs.forEach((tab, index) => {
        tab.addEventListener('click', () => selectFaculty(tab));
        tab.addEventListener('keydown', (event) => {
          let nextIndex;
          if (event.key === 'ArrowRight') nextIndex = (index + 1) % facultyTabs.length;
          if (event.key === 'ArrowLeft') nextIndex = (index - 1 + facultyTabs.length) % facultyTabs.length;
          if (event.key === 'Home') nextIndex = 0;
          if (event.key === 'End') nextIndex = facultyTabs.length - 1;
          if (nextIndex !== undefined) {
            event.preventDefault();
            selectFaculty(facultyTabs[nextIndex], true);
          }
        });
      });
    </script>
</body>
</html>
