# Elementor globalne varijable i klase

Popis stanja na WordPress stranici (`codupo.virtualant.hr`), dohvaćen 12. 12. 2026. preko Novamire (`elementor://global-variables`, `elementor://global-classes`, samo čitanje). Ažuriraj ovu datoteku svaki put kad se doda nova globalna varijabla ili klasa - ne izlistavaj ponovno sve preko Novamire, samo dopiši novu stavku.

## Varijable (119 iz `:root`, sve pokrivene, plus 5 animacijskih od 30. 12. 2026.)

Provjereno grep-om nad `css/styles.css` `:root` blokom: svih 119 tokena ima odgovarajuću Elementor globalnu varijablu, nijedan ne nedostaje.

Format: `naziv | vrijednost | :root token`

Boje:
- `c-teal | #308681 | --c-teal`
- `c-teal-dark | #23655F | --c-teal-dark`
- `c-teal-tint | #E3F0EE | --c-teal-tint`
- `c-ink | #0D2928 | --c-ink`
- `c-ink-soft | #143836 | --c-ink-soft`
- `c-charcoal | #2B2A29 | --c-charcoal`
- `c-text | #3D4846 | --c-text`
- `c-muted | #66726F | --c-muted`
- `c-line | #DAE4E2 | --c-line`
- `c-bg | #FFFFFF | --c-bg`
- `c-bg-soft | #F2F6F5 | --c-bg-soft`
- `c-gold | #C9A227 | --c-gold`
- `c-white | #FFFFFF | --c-white`
- `c-white-80 | rgba(255,255,255,0.8) | --c-white-80`
- `c-white-60 | rgba(255,255,255,0.6) | --c-white-60`
- `c-white-20 | rgba(255,255,255,0.2) | --c-white-20`
- `c-white-10 | rgba(255,255,255,0.1) | --c-white-10`
- `c-overlay-start | rgba(9,32,31,0.94) | --c-overlay-start`
- `c-overlay-end | rgba(9,32,31,0.55) | --c-overlay-end`
- `c-shadow | rgba(13,41,40,0.08) | --c-shadow`
- `c-shadow-strong | rgba(13,41,40,0.18) | --c-shadow-strong`

Fontovi i tipografija:
- `f-head | Barlow Semi Condensed | --f-head`
- `f-body | Barlow | --f-body`
- `fs-xs | 0.8125rem | --fs-xs`
- `fs-sm | 0.9375rem | --fs-sm`
- `fs-base | 1.0625rem | --fs-base`
- `fs-md | 1.1875rem | --fs-md`
- `fs-lg | 1.375rem | --fs-lg`
- `fs-xl | 1.75rem | --fs-xl`
- `fs-2xl | 2.625rem | --fs-2xl`
- `fs-stat | 2.5rem | --fs-stat`
- `fs-hero | 3.75rem | --fs-hero`
- `fw-regular | 400 | --fw-regular`
- `fw-medium | 500 | --fw-medium`
- `fw-semibold | 600 | --fw-semibold`
- `fw-bold | 700 | --fw-bold`
- `lh-tight | 1.1 | --lh-tight`
- `lh-snug | 1.3 | --lh-snug`
- `lh-body | 1.65 | --lh-body`
- `ls-wide | 0.12em | --ls-wide`
- `ls-normal | 0px | --ls-normal` (ispravljeno 12. 12. 2026., bilo pokvareno kao string `"px"`)

Razmaci i raspored:
- `sp-0` do `sp-11 | 0 do 6.5rem (skala) | --sp-0...--sp-11` (`sp-0` ispravljen 12. 12. 2026., bio pokvaren kao string `"px"`)
- `container | 76rem | --container`
- `gutter | 2rem | --gutter`
- `section-y | 6.5rem | --section-y`
- `hero-y | 8rem | --hero-y`
- `page-hero-y | 3.5rem | --page-hero-y`
- `header-logo-h | 3rem | --header-logo-h`
- `footer-logo-h | 2.75rem | --footer-logo-h`
- `card-basis | 15rem | --card-basis`
- `card-basis-wide | 21rem | --card-basis-wide`
- `card-basis-duo | 32rem | --card-basis-duo`
- `card-scroll-w | 100% | --card-scroll-w`
- `post-basis | 20rem | --post-basis`
- `step-basis | 13rem | --step-basis`
- `hero-content-w | 40rem | --hero-content-w`
- `hero-card-w | 22rem | --hero-card-w`
- `lead-w | 42rem | --lead-w`
- `split-media-basis | 30rem | --split-media-basis`
- `split-content-basis | 28rem | --split-content-basis`
- `service-basis | 16rem | --service-basis`
- `event-date-w | 4.5rem | --event-date-w`
- `inhouse-basis | 22rem | --inhouse-basis`
- `inhouse-photo-h | 12rem | --inhouse-photo-h`
- `post-image-h | 12.5rem | --post-image-h`
- `portrait-h | 36rem | --portrait-h`
- `media-h | 26rem | --media-h`
- `media-tall-h | 34rem | --media-tall-h`
- `book-w | 4.5rem | --book-w`
- `book-w-lg | 9rem | --book-w-lg`
- `badge-w | 4.5rem | --badge-w`
- `stat-basis | 8rem | --stat-basis`
- `stat-basis-sm | 4.5rem | --stat-basis-sm`
- `value-basis | 9rem | --value-basis`
- `spotlight-h | 22rem | --spotlight-h`
- `spotlight-lift | 0.625rem | --spotlight-lift`
- `dot | 0.4rem | --dot`
- `nav-btn | 2.75rem | --nav-btn`
- `nav-input-w | 14rem | --nav-input-w`
- `progress-h | 0.25rem | --progress-h`
- `textarea-h | 8rem | --textarea-h`
- `mark-w | 1.75rem | --mark-w`
- `mark-h | 0.125rem | --mark-h`
- `bar-w | 2.5rem | --bar-w`
- `bar-h | 0.1875rem | --bar-h`
- `icon-sm | 1rem | --icon-sm`
- `icon-md | 1.5rem | --icon-md`
- `icon-lg | 1.75rem | --icon-lg`
- `icon-xl | 2.25rem | --icon-xl`
- `icon-tile | 3.5rem | --icon-tile`
- `icon-tile-lg | 5.5rem | --icon-tile-lg`
- `border | 1px | --border`
- `border-strong | 2px | --border-strong`
- `radius-sm | 0.375rem | --radius-sm`
- `radius | 0.75rem | --radius`
- `radius-lg | 1.25rem | --radius-lg`
- `radius-pill | 999px | --radius-pill`
- `shadow-y | 0.75rem | --shadow-y`
- `shadow-blur | 2rem | --shadow-blur`
- `shadow-y-lg | 1.5rem | --shadow-y-lg`
- `shadow-blur-lg | 3rem | --shadow-blur-lg`
- `full | 100% | --full`
- `half | 50% | --half`
- `zero | 0px | --zero` (ispravljeno 12. 12. 2026., bilo pokvareno kao string `"px"` - vidi `docs/WORDPRESS.md` "Ključni tehnički nalaz")
- `viewport-h | 100vh | --viewport-h`
- `stroke | 1.75 | --stroke`
- `z-header | 50 | --z-header`
- `t-fast | 0.18s | --t-fast`

Ulazne animacije (dodano 30. 12. 2026., samo WordPress, nemaju `:root` token u statičnom CSS-u, vidi odjeljak "Ulazne animacije" niže):
- `anim-duration | 600ms | size` (id `e-gv-61e97e4`)
- `anim-ease | ease-out | custom-size` (id `e-gv-aa159fb`)
- `anim-shift-up | 20px | size` (id `e-gv-1807cf9`)
- `anim-shift-right | 24px | size` (id `e-gv-a970be8`)
- `anim-stagger | 100ms | size` (id `e-gv-da3c4d9`)

Footer 977 (dodano 30. 12. 2026., samo WordPress, nemaju `:root` token):
- `c-ink-deep | #09201F | color` (id `e-gv-62ce175`), pozadina donje trake footera, ista nijansa kao osnova `c-overlay-start`
- `tap-min | 44px | size` (id `e-gv-79c916a`), najmanja visina dodirnog cilja; u px jer je osnovni font sitea 15 px
- `ft-logo-h | 4.5rem | size` (id `e-gv-6581dee`), visina logotipa u novom footeru
- `ft-newsletter-w | 20rem | size` (id `e-gv-ad661c2`), širina newsletter obrasca u gornjoj traci footera na tabletu

**Napomena 30. 12. 2026.:** `gutter` je na webu `0.2rem`, ne `2rem` kako stoji gore. Nije mijenjano, pitanje je u `docs/OPEN-QUESTIONS.md`.

## Klase (117, trenutno samo Naslovna + header/footer - vidi napomenu)

**Napomena:** ove klase pokrivaju samo ono što Naslovna stranica i header/footer site parts stvarno koriste (odluka iz prvog WordPress kruga - vidi `docs/WORDPRESS.md`). Ne pokrivaju cijelu tablicu uzoraka iz `docs/STATIC.md` - za svaku novu stranicu provjeri ovaj popis prije stvaranja nove klase, i dopiši novu stavku kad napraviš novu klasu.

Naziv (= isti naziv kao statična CSS klasa, bez točke):

Sekcije i naslovi: `eyebrow`, `eyebrow-light`, `eyebrow-mark`, `section-title`, `section-title-light`, `section-lead`, `body-text`, `text-light`, `section`, `section-soft`, `section-head`, `section-head-center`, `section-head-row`

Gumbi i poveznice: `button-primary`, `button-outline`, `button-ghost`, `button-light`, `button-row`, `link-arrow`, `link-arrow-mark`, `button-fill`, `button-fill-icon`

Dvostupčani raspored: `split`, `split-start`, `split-media`, `split-content`, `media-photo`, `media-tall`, `block-stack`

Kartice: `card-row`, `card-solution`, `card-basis`, `card-basis-wide`, `icon-tile`, `card-label`, `card-kicker`, `card-title`, `card-text`, `card-spotlight`, `card-spotlight-icon` (dodano 12. 12. 2026. za hover efekt sekcije 2 Naslovne - fotka u pozadini, bijeli tekst/ikona/obrub, gumb se puni bojom; vidi `docs/WORDPRESS.md`. **Napomena 14. 12. 2026.: `&:hover .card-title`-stil ugniježđeni descendant-selektori u njezinoj `custom_css` vjerojatno NIKAD nisu stvarno radili - potvrđeno da se taj obrazac tiho ne kompajlira, vidi `card-link` niže i tehnički nalaz u `docs/WORDPRESS.md`. NIJE popravljeno u ovoj rundi, samo dokumentirano.**)

Usluge: `service-list`, `service-item`, `service-num`, `service-body`, `service-title`, `service-text`

Edukacije: `event-list`, `card-event`, `event-date`, `event-day`, `event-month`, `event-body`, `event-tag`, `event-title`, `event-meta`

In-house i proof: `inhouse-card`, `inhouse-photo`, `inhouse-body`, `inhouse-title`, `inhouse-text`, `proof`, `stat-row`, `stat-item`, `stat-number`, `stat-label`. **Ispravka 17. 12. 2026.:** `proof-badge`/`proof-badge-img`/`proof-badge-text` (PECB značka na Edukacijama) NISU postojale kao Elementor globalne klase prije ove runde unatoč ranijoj pretpostavci - vidi "Edukacije, glavna stranica" niže gdje su stvorene.

Konferencija i meta: `conference`, `meta-list`, `meta-item`, `meta-dot`

Blog: `card-post`, `post-image`, `post-body`, `post-meta`, `post-cat`, `post-date`, `post-title`

CTA: `cta-band`, `cta-inner`, `cta-text`

Header: `topbar`, `topbar-inner`, `topbar-group`, `topbar-item`, `lang-switch`, `lang-current`, `lang-divider`, `lang-link`, `navbar`, `navbar-inner`, `brand`, `brand-logo`, `nav-cta`

Footer: `footer-main`, `footer-inner`, `footer-about`, `footer-logo-tile`, `footer-logo`, `footer-text`, `newsletter`, `newsletter-label`, `newsletter-row`, `field-input`, `newsletter-input`, `footer-col`, `footer-heading`, `footer-link`, `footer-line`, `footer-bottom`, `footer-bottom-inner`, `footer-bottom-links`, `footer-small`, `footer-small-link`

Novi footer (post 977, dodano 30. 12. 2026.; stare `footer-*` klase ostaju za Footer 2 i nisu mijenjane, osim što 977 ponovno koristi `footer-link`, `footer-line`, `footer-small`, `footer-small-link`): `ft-inner`, `ft-topbar`, `ft-topbar-inner`, `ft-menu` (sakriven na mobitelu), `ft-tap` (link-kutija, 44 px na tabletu i mobitelu), `ft-newsletter`, `ft-newsletter-label`, `ft-input`, `ft-submit`, `ft-main`, `ft-grid`, `ft-slogan`, `ft-cols`, `ft-col`, `ft-heading`, `ft-col-left`, `ft-col-right`, `ft-logo`, `ft-contact-wrap`, `ft-divider`, `ft-contact`, `ft-contact-item`, `ft-contact-icon`, `ft-contact-text`, `ft-bottom`, `ft-bottom-inner`, `ft-legal`, `ft-social-icon`

Hero (Naslovna, carousel zamjena za slider - vidi `docs/WORDPRESS.md`): `hero-content` (12. 12. 2026.: `max-width` lokalno prebačen na `56rem`, samo na ovoj klasi - dijeljena varijabla `--hero-content-w` ostaje `40rem` jer je koristi i `page-hero-inner` za buduće stranice), `hero-title` (12. 12. 2026.: `font-size` prebačen s `var(--fs-hero)` na `var(--fs-2xl)` radi 2 retka na svim sloganima - `--fs-hero` sad nigdje nije u uporabi), `hero-lead`, `hero-inner`, `hero-slide-base`, `hero-arrow-btn`, `hero-dot`

Ostalo: `container`, `icon-sm`, `icon-lg`, `mockup-tag`, `flex-column` (WP-only tehnička klasa, `flex-direction:column;`, bez gapa - nema ekvivalent u statičnom CSS-u, vidi `docs/WORDPRESS.md` "Ključni tehnički nalaz")

Savjetovanje (dodano 14. 12. 2026., vidi `docs/WORDPRESS.md`): `page-hero` (bazna, ponovno upotrebljiva na svim budućim podstranicama: `background:var(--c-ink)`, `padding-top/bottom:var(--page-hero-y)`), `page-hero-inner` (samostalna - uključuje i centriranje/gutter padding koji je u statičnom CSS-u dolazio od zasebne `container` klase, da ne bude sukoba prioriteta dviju klasa na istom elementu), `page-hero-savjetovanje` (modifikator, pozadinska mesh slika + gradient overlay, isti obrazac kao `card-spotlight-*`), `breadcrumb`, `breadcrumb-link` (`&:hover` bijela boja), `breadcrumb-current`, `card-row-wide` (`& .card-solution { flex-basis: var(--card-basis-wide); }` - descendant selector unutar klase), `card-link` (dodaje se UZ `card-solution` kad je cijela kartica link: resetira `text-decoration`/`color`, na `&:hover`/`&:focus-visible` (jedan state-variant kompajlira oboje) pozadina prelazi u `var(--c-teal-tint)`; na `@media(--mobile)` `transition: none` jer nema hover na dodir. **Ispravak 14. 12. 2026.: naslov/tekst/strelica NE mijenjaju se kroz ugniježđeni `&:hover .card-title {}` (taj obrazac se tiho ne kompajlira, vidi `docs/WORDPRESS.md`) - umjesto toga `card-link:hover` postavlja `--card-link-fg`/`--card-link-arrow-x` custom property, koju `card-title`/`card-text` (`color: var(--card-link-fg, var(--c-charcoal|c-muted))`) i `link-arrow-mark` (`transform: translateX(var(--card-link-arrow-x, 0))`) čitaju s fallbackom - fallback čini ovo neregresivno za SVE ostale upotrebe tih dijeljenih klasa na webu, potvrđeno stvarnim hoverom u izoliranom test pregledniku. Drugi ispravak isti dan: `text-decoration:none` na `card-link` sad ima `!important` jer ga inače Astrina `.ast-single-post .entry-content a` (veća specifičnost, prisutna na SVAKOJ stranici sajta) nadjača - vidi tehnički nalaz u `docs/WORDPRESS.md`. Svaka buduća "cijela kartica je link" klasa treba isti `!important` na `text-decoration`.**), `step-row` (`display:flex;flex-wrap:wrap;gap:var(--sp-6)`), `card-step`, `step-num`, `step-bar` - potonje četiri su obrazac "Kako radimo" (4 koraka), korekcija: dosad su NEDOSTAJALE iako ih ovaj dokument nije ni popisivao pod "Nedostaju".

Rješenja (dodano 15. 12. 2026., vidi `docs/WORDPRESS.md`): `card-soon` (modifikator UZ `card-solution`: `background:var(--c-bg-soft) !important; border-style:dashed !important` - `!important` nužan jer je klasa dodana NAKON `card-solution` u globalnom redoslijedu prioriteta pa bi inače gubila na konfliktnim svojstvima), `badge-soon` (pill oznaka "U pripremi", muted siva), `note-box`/`note-kicker`/`note-text` (tamna kartica sa zlatnim lijevim borderom, isti obrazac kao statični `.note-box`), `page-hero-rjesenja` (modifikator, mesh pozadina, isti obrazac kao `page-hero-savjetovanje`). Muted boja ikone/naslova unutar `card-soon` kartica NIJE globalna klasa (ne postoji radni descendant-selector obrazac za to) - riješeno lokalnim per-element stilom samo na te dvije kartice (`--card-link-fg: var(--c-muted)` na kartici + `background/color` izravno na `icon-tile` elementu), vidi tehnički nalaz niže.

Edukacije, Loop Item predlošci (dodano 16. 12. 2026., Korak 6, vidi `docs/WORDPRESS.md`): `termin-mjesec` (JEDINA nova klasa ove runde - `display:none`, pomoćni skriveni element na Kartici termina koji nosi "mjesec godina." tekst za budući kalendar-naslov skript). Kartica edukacije NIJE dobila novu klasu - u cijelosti izgrađena od postojećih `card-post`/`post-image`/`post-body`/`card-kicker`/`card-title`/`card-text`/`link-arrow`/`link-arrow-mark` (provjereno da već točno odgovaraju potrebnom izgledu prije gradnje). Kartica termina ponovno koristi `card-event`/`event-date`/`event-day`/`event-month`/`event-body`/`event-tag`/`event-title`/`event-meta`/`button-outline` (sve postojale od ranije).

Edukacije, Loop Item predlošci, dopuna 17. 12. 2026. (Korak 7, kalendar filtar): `termin-kategorija` - isti obrazac kao `termin-mjesec` (`display:none`), pomoćni skriveni element na Kartici termina (komponenta 473) koji nosi SLUG taksonomije "Kategorija edukacije" (ne čitljiv naziv) za JS filtar kalendara na Edukacijama. Odvojena klasa od `termin-mjesec` namjerno - da JS selektori `.termin-mjesec`/`.termin-kategorija` ne pokupe pogrešan element.

Edukacije, glavna stranica (dodano 17. 12. 2026., Korak 7, post 483, vidi `docs/WORDPRESS.md`): `page-hero-edukacije` (modifikator, mesh pozadina, isti obrazac kao `page-hero-savjetovanje`/`page-hero-rjesenja`), `search-row`, `month-heading`, `tag-row`, `tag`, `proof-badge`, `proof-badge-img`, `proof-badge-text` (sve CSS vrijednosti preuzete doslovno iz `css/styles.css`).

Vlasnikove ručne klase, Naslovna (21.-28. 12. 2026., utvrđeno 28. 12. samo čitanjem, vidi `docs/CHANGELOG.md`). Kit sada ima 160 klasa, nijedna dokumentirana ne nedostaje.
- `hero-swap`: pilula, flex, na hover pozadina #45b0ab i sjena. Bazna klasa komponenti 670/778.
- `hero-swap-2`: modifikator uz `hero-swap`, obrub 50px, na hover obrub `#308681 !important`. Koristi ga komponenta 778.
- `btn-hero-text`: tekst gumba unutar komponenti, font i težina 500.
- `btn-arrow`: SVG strelica unutar komponenti, max-width 21px, `path{fill:none !important}`.
- `fill-btn-to-right`: obrub 2px, gradijentno punjenje slijeva na hover. Ide uz `link-arrow` na CTA gumbu `7f27c77`.
- `box-heading-label`: naslovi kartica Savjetovanja, Edukacija i Rješenja. U kitu je prazna, stil joj daju ugniježđena pravila unutar `card-link`/`link-arrow` (prema tehničkom nalazu u `docs/WORDPRESS.md` takav ugniježđeni descendant obrazac se možda ne kompajlira, nije provjereno u posluženom CSS-u).
- `nav-fixed`, `nav-hidden`: postoje u kitu od 14. 12. (header, vidi CHANGELOG), ovdje dosad nisu bile popisane.

Ručno izmijenjene definicije postojećih klasa (22.-25. 12., vlasnik, prijašnja vrijednost nije dostupna jer ručne izmjene nisu u Novamirinoj povijesti): `card-row` (sada `display:grid`, 3 stupca, 1 na mobitelu, `width:100%`, umjesto flex + `flex-wrap`), `card-solution` (`justify-content:space-around`, gap na tabletu), `card-link` (na hover `.box-heading-label{color:teal}` i `span{color:rgb(41,41,41)}`), `link-arrow` (`width:200px`, hover varijable), `link-arrow-mark` (20×20, sada se koristi na `e-svg`), `card-title`, `card-text`, `button-light`, `topbar`, `navbar`. Prije izmjene tih klasa pročitati trenutnu definiciju, opisi gore u ovom dokumentu za njih su možda zastarjeli.

## Ulazne animacije (od 30. 12. 2026.)

Pravilo: animacije samo kad Jure izričito traži, i samo preko ovih globalnih vrijednosti. Nikad ručno upisano trajanje, delay ili pomak na elementu, niti Elementorove interakcije (Motion efekti) za ulazne animacije.

### Od čega se sastoji

| Dio | Gdje | Što radi |
|---|---|---|
| Varijable `anim-duration`, `anim-ease`, `anim-shift-up`, `anim-shift-right`, `anim-stagger` | Elementor → Variables (popis gore) | Jedine vrijednosti animacije. Promjena ovdje mijenja sve animirane elemente na webu. |
| Klasa `anim-up` (`g-92e4b93`) | Global Classes | Fade + pomak odozdo prema gore za `anim-shift-up`. |
| Klasa `anim-right` (`g-48d63ce`) | Global Classes | Fade + pomak slijeva udesno za `anim-shift-right`. |
| Klase `anim-delay-1` do `anim-delay-6` (`g-a6dba85`, `g-755c665`, `g-5286a05`, `g-40fe7ea`, `g-6854c0c`, `g-20cf965`) | Global Classes | Kašnjenje = `anim-stagger` × broj (100 do 600 ms). |
| Snippet "CODUPO: ulazne animacije" | Code Snippets, kod u `docs/snippets/codupo-ulazne-animacije.php` | Sakrije elemente s `anim-up`/`anim-right` i prikaže ih kad uđu u ekran, samo jednom. Bez snippeta se ništa ne animira, sadržaj je samo normalno vidljiv. |

Kako radi iznutra: klasa računa prozirnost i pomak iz pomoćne oznake `--anim-hide` (1 = skriveno, nema = vidljivo). Snippet postavi `--anim-hide: 1` pri učitavanju i makne je kad element uđe u ekran, a `transition` u klasi napravi glatki prijelaz. Snippet ne zna nijednu vrijednost, sve su u varijablama. Prozirnost i pomak su nativna svojstva klase, a samo `transition-*` (u `anim-up`/`anim-right`) i `--anim-delay` (u `anim-delay-*`) su u Custom CSS-u klase, kao ravne linije bez ugniježđenih selektora (ugniježđene preglednik ovdje odbacuje, vidi `docs/WORDPRESS.md`). U editoru, uz "smanji kretanje" u sustavu i bez JS-a elementi su odmah vidljivi.

### Kako animirati novi element (u editoru)

1. Odaberi element (naslov, paragraf, kontejner, cijeli red gumba).
2. Style → Classes: dodaj `anim-up` (ulazi odozdo) ili `anim-right` (ulazi slijeva).
3. Za redoslijed dodaj i `anim-delay-1` ... `anim-delay-6`. Prvi element u nizu ostaje bez delay klase, drugi dobiva `anim-delay-1`, treći `anim-delay-2` itd. Ono što treba ući zadnje dobiva najveći broj.
4. Ne dodavati ništa u Interactions panel elementa i ne upisivati trajanje ili delay ručno.
5. Spremi i provjeri na stranici (ne u editoru, tamo se namjerno ne animira).

Kroz Novamiru isto: `manage-elements` `update` s `classes: ["anim-up", "anim-delay-2"]` (labele, ne `g-` id).

### Kako promijeniti vrijednost za cijeli web

Elementor → Variables (ili Novamira `manage-global-variable` `update` s id-jem gore):
- sporije/brže: `anim-duration` (npr. 800ms)
- drugačiji osjećaj: `anim-ease` (npr. `ease-in-out` ili `cubic-bezier(0.16, 1, 0.3, 1)`)
- veći/manji pomak: `anim-shift-up`, `anim-shift-right`
- razmak u nizu: `anim-stagger` (delay klase ga množe)

Provjereno 30. 12. 2026.: `anim-duration` 600 → 1200 ms promijenio je trajanje na svih 7 elemenata sekcije Konferencija odjednom, zatim vraćeno.

Treba li nešto što ovo ne pokriva (npr. animacija koja se ponavlja, pomak udesno-ulijevo, više od 6 razina), ne raditi ručno: predložiti novu varijablu ili klasu i pitati Juru.

### Gdje se koristi

- Naslovna (post 155), sekcija Konferencija: datum `anim-up`; H2, podnaslov, opis, brojke i napomena `anim-up` + `anim-delay-1` do `-5`; red gumba `ccdd120` `anim-right` + `anim-delay-6`.
- Sekcija "CODUPO u brojkama" još ima stare nativne interakcije (ponavljaju se, pomak 100 px), čeka odluku, vidi `docs/OPEN-QUESTIONS.md` #52.

## Komponente (Elementor V4 Component, zaseban post tip `elementor_component`)

**PRAVILO (vlasnik, 28. 12. 2026.): za gumbe se koriste postojeće komponente (670, 778). Nova komponenta gumba ili gumb ručno složen od globalnih klasa (`button-primary` i sl.) samo uz vlasnikovo izričito dopuštenje.**

- **swap-btn (component_id 670)** - vlasnik, 22. 12. 2026., publish. `e-div-block.hero-swap` kao `<a>`, unutar `e-svg.btn-arrow` + `e-heading.btn-hero-text` (span). Overridable propovi: `btn-name` (tekst, zadano "ISTRAŽITE RJEŠENJA") i `btn-link` (zadano post 369 Rješenja). Na Naslovnoj 9 instanci: hero 1 `ec865a5` ("SAVJETODAVNE USLUGE", post 329), hero 2 `8344dd1` (bez overridea), hero 3 `2454521` ("SAZNAJTE VIŠE", /konferencija/), Savjetovanje `8f94899` ("SVE SAVJETODAVNE USLUGE", post 329), Edukacije `47fd5ff` ("KALENDAR EDUKACIJA", /edukacije/#kalendar), Istaknuta edukacija `7e6e33a` ("VIŠE O EDUKACIJI", /edukacije/), Iskustvo `88f907b` ("NAŠE ISKUSTVO", /o-nama/), Konferencija `d81dad7` ("SAZNAJTE VIŠE", /konferencija/), Zašto CODUPO `57345da` ("Upoznajte CODUPO", jedini nije verzalima). Nigdje drugdje. **Nacrt 28. 12. 2026. (nije objavljeno):** `47fd5ff` premješten desno od naslova "Nadolazeće edukacije", `7e6e33a` obrisan i zamijenjen s `97b64713` ("Saznajte više", dinamički `post-url` unutar Loopa na postu 500), nova instanca `e2dee830` ("Pogledajte sve edukacije", /edukacije/). Ukupno 10 instanci u nacrtu.
- **swap-btn-2 (component_id 778)** - vlasnik, 23. 12. 2026., publish. Ista struktura kao 670, klase `hero-swap hero-swap-2`, zadano "VIŠE O KONFERENCIJI" + post 369. Na Naslovnoj 3 instance u brzom odabiru: `c38c36e` "SAZNAJTE VIŠE", `34a2b30` "POGLEDAJTE EDUKACIJE", `acbdd02` "POGLEDAJTE PROGRAM". Nijedna nema `btn-link` override, pa sve vode na zadani link (Rješenja). Nigdje drugdje.
- **btn-fill-4 (component_id 818)** - vlasnik, 24. 12. 2026., **draft**. `e-flexbox.button-fill` kao `<a>` na /savjetovanje/, `button-fill-icon` + tekst "Istražite savjetovanje". Nije u uporabi nigdje.


Komponenta je ponovno upotrebljiv sklop widgeta koji se gradi JEDNOM pa se referencira na bilo koliko mjesta (`<e-component>` s `component_id`) - izmjena na komponenti se odmah odražava posvuda gdje je postavljena. Različito od globalne klase (samo stil) i globalne varijable (samo vrijednost) - komponenta nosi i strukturu i dynamic tagove/shortcodeove.

- **Kartica termina (component_id 473)** - dodano 17. 12. 2026. (Korak 6, vidi `docs/WORDPRESS.md`). Prikazuje jedan Termin: datum (dan + kratica mjeseca), naziv, kategorija + format, raspon datuma + cijena/napomena, gumb "Detalji i prijava". Koristi `card-event`/`event-*`/`button-outline` globalne klase i `termin-mjesec`/`termin-kategorija` (vidi niže) + shortcodeove `codupo_taxonomy_terms`/`codupo_acf_date`/`codupo_termin_datum_raspon`/`codupo_taxonomy_slug` (potonji dodan 17. 12. 2026., Korak 7, za kalendar filtar na Edukacijama).
- **Kartica edukacije (component_id 475)** - dodano 17. 12. 2026. Prikazuje jedan program Edukacije: slika, kategorija, naziv, kratki opis, "Saznajte više →". Koristi `card-post`/`post-*`/`card-kicker`/`card-title`/`card-text`/`link-arrow*` globalne klase.

Svaki budući Loop koji prikazuje termine ili edukacije treba koristiti ove dvije komponente, ne graditi karticu ponovno ručno.

## Nedostaju (za buduće stranice)

Klase iz `docs/STATIC.md` tablice uzoraka koje JOŠ nemaju Elementor globalnu klasu (trebat će ih kad se te stranice grade u WordPressu): `faq-list`/`faq-item`/`faq-question`/`faq-icon`/`faq-answer`, `card-row-duo`, `card-row-scroll`, `tool-visual`, `compare-table`/`compare-row`, `mockup-form`/`mockup-field`/`mockup-label`/`mockup-input`/`mockup-textarea`/`mockup-check-row`/`mockup-consent`, `form-card`, `link-plain`, `chip-row`/`chip`, `bio-more*`, `book-feature*`. (`page-hero`/`breadcrumb`/`card-soon`/`badge-soon` su sad dodani, vidi gore; `month-heading`/`search-row`/`tag-row`/`tag` dodani 17. 12. 2026., vidi "Edukacije, glavna stranica" gore.)
