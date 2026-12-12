Ova pravila vrijede za statičnu verziju (HTML/CSS). Za WordPress vrijede pravila iz `docs/WORDPRESS.md`.

## O tvrtki i publici

CODUPO Compliance (CODUPO d.o.o., Zagreb) savjetuje i educira organizacije u području usklađenosti, etike, integriteta i antikorupcije.

Slogan: *CODUPO Compliance promiče izvrsnost u poslovanju i pomaže organizacijama uspostaviti visoke standarde poslovanja.*

Publika su organizacije: uprave, compliance officeri, pravni odjeli, HR, interna revizija, državna poduzeća i javni sektor.

Usluge: 1. Implementacija i dizajn compliance programa, 2. Izrada GAP analize i evaluacija compliance programa, 3. Eksternalizirana funkcija usklađenosti, 4. Eksternalizirana funkcija povjerljive osobe, 5. Integrity Line, 6. Izrada etičkog kodeksa, 7. Izgradnja compliance kulture (Integrity Culture), 8. Compliance mentoring & coaching.

Kontakt podaci (sa starog weba, koriste se i u WordPress Custom CSS/sadržaju): CODUPO d.o.o., Kutnjački put 15, HR-10000 Zagreb (adresa je uklonjena iz headera 18. 11. 2026., ostaje u footeru i na Kontakt stranici) - +385 1 3862 961, info@codupo.hr - OIB 39562727688, MBS 080723230 - LinkedIn: https://www.linkedin.com/company/codupo

Sadržaj se preuzima sa https://codupo.hr/. Ne izmišljamo činjenice, brojke, cijene ni datume. Ako podatak nedostaje, pitamo vlasnika ili ga ostavljamo kao otvoreno pitanje (`docs/OPEN-QUESTIONS.md`).

## Pravila izrade (obavezna)

### Raspored i CSS

- Samo flexbox za raspored. Bez CSS grida.
- Bez `position: absolute` i `position: fixed`. Jedina iznimka je sticky navigacija (`site-header` ima `position: sticky`).
- Sve vrijednosti iz `:root`. Svaka boja, font, veličina fonta i razmak definira se jednom kao custom property u `:root` i koristi kroz `var()`. Iznimka: brojevi breakpointa u `@media` (1024px i 640px).
- Nazivi fontova u navodnicima (`"Barlow"`). Generički `sans-serif` ostaje bez navodnika.
- Jedna kratka opisna klasa po vizualnom uzorku (`card-service`, `button-primary`), ponovno iskorištena. Bez gomile utility klasa.
- Naslov se ne stilizira djelomično - drugi dio teksta je zaseban element.
- Bez vidljivih pseudo-elemenata (`::before`, `::after`). Točke, oznake i ukrasi su pravi elementi.
- Header i footer postoje samo jednom, kao komponente u `js/components.js`. Sadržaj stranice počinje ispod navigacije i završava iznad footera.

### Slike

- Koristimo fotografije i logo iz `assets-src/` i zadržavamo izvorne nazive datoteka. Slika koju stranica koristi kopira se u `images/`.
- Artlist (generiranje slika) smijemo koristiti samo uz dogovor po slučaju, jer troši kredite. Bez Artlista ne izmišljamo druge slike.
- Shutterstock fotografije u `assets-src/` imaju licencu za stari web - prije korištenja na novom webu treba potvrditi da licenca to dopušta (vidi `docs/OPEN-QUESTIONS.md` #4).

### Obrasci

- Svaki obrazac (kontakt, prijava na edukaciju, newsletter) je samo vizualni mockup: bez logike slanja, `type="button"` umjesto submit, označen `.mockup-tag` (npr. "Mockup obrasca, ne šalje podatke"). Ovo pravilo vrijedi samo za statičnu verziju - WordPress koristi prave Elementor Pro Form widgete, vidi `docs/WORDPRESS.md`.

### Prikazi

- Svaka stranica se dizajnira i prikazuje za desktop (1440), tablet (820) i mobitel (390).
- Mobitel se slaže namjerno: horizontalni scroll-snap redovi za kartice, kraći tekst, gumbi preko cijele širine.

### Pisanje teksta

- Hrvatski jezik, kao da piše čovjek: kratko i konkretno.
- Bez em crtica (-) bilo gdje, ni u tekstu ni u kodu ni u dokumentaciji. Za raspone koristimo "do" ili običnu crticu.
- Bez lorem ipsuma i placeholder teksta. Izbjegavamo floskule ("unlock", "elevate", "seamless", "nije samo X nego Y" i hrvatske ekvivalente).

### Smjer dizajna

Poslovni stil, inspiriran pecb.com te Themeforest kitovima Probiz i Primoire (iza Cloudflare zaštite, nisu izravno pregledani).

## Tehnička struktura

```
index.html            naslovna stranica
css/styles.css        svi stilovi, tokeni u :root
js/components.js      <site-header> i <site-footer> (Custom Elements)
images/               slike koje stranica koristi (izvorni nazivi)
assets-src/           izvorni WordPress uploads 2020 do 2026 (1595 datoteka)
screens/              snimke zaslona: <stranica>-desktop/-tablet/-mobile.png
preview/frame.html    pomoćna stranica za snimku mobitela (iframe zadane širine)
.claude/launch.json   lokalni server "codupo-static" na portu 5510
```

Bez build koraka: čisti HTML, CSS i JS.

### Komponente

- `<site-header active="kljuc">`: topbar (telefon, e-mail, LinkedIn, HR | EN - adresa uklonjena 18. 11. 2026., vidi `docs/CHANGELOG.md`) i navigacija s logom. Ključevi za `active`: `home`, `rjesenja`, `edukacije`, `savjetovanje`, `konferencija`, `blog`, `o-nama`. Gumb "Kontakt" vodi na `kontakt.html`. Redoslijed u izborniku (`NAV_ITEMS`): Savjetovanje, Rješenja, Edukacije, Konferencija, O nama, Blog i novosti.
  - Na tabletu i mobitelu izbornik se skriva iza gumba `.nav-toggle` i otvara u normalnom toku stranice (`.is-open`), bez apsolutnog pozicioniranja.
- `<site-footer>`: logo, kratki opis, newsletter mockup, stupci Rješenja / CODUPO / Kontakt (sad vode izravno na stvarne/buduće podstranice, ne na sidra), donja traka s godinom i pravnim poveznicama. Adresa u footeru nije dirana, ostaje puna.
- Novu stavku navigacije dodajemo samo u `NAV_ITEMS` u `js/components.js`.

### Kostur svake stranice

```html
<!doctype html>
<html lang="hr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Naslov stranice | CODUPO Compliance</title>
  <link rel="icon" href="images/CODUPO-icon.png">
  <link rel="stylesheet" href="css/styles.css">
  <script src="js/components.js" defer></script>
</head>
<body>
  <site-header active="kljuc"></site-header>
  <main>...sekcije...</main>
  <site-footer></site-footer>
</body>
</html>
```

### Dizajn tokeni (`:root` u `css/styles.css`)

- Boje (s loga): `--c-teal` #308681, `--c-teal-dark`, `--c-teal-tint`, `--c-charcoal` #2B2A29, `--c-ink` #0D2928, `--c-ink-soft`, `--c-gold` #C9A227, `--c-text`, `--c-muted`, `--c-line`, `--c-bg`, `--c-bg-soft`, `--c-white`, `--c-white-10/20/60/80`, `--c-overlay-start/end`, `--c-shadow`, `--c-shadow-strong`.
- Fontovi: `--f-head` "Barlow Semi Condensed" (naslovi), `--f-body` "Barlow" (tekst). Veličine `--fs-xs` do `--fs-hero`, težine `--fw-*`, prored `--lh-*`, razmak slova `--ls-*`.
- Razmaci: `--sp-0` do `--sp-11`, plus `--section-y`, `--hero-y`, `--gutter`.
- Raspored: `--container` (76rem), i svi `*-basis`, `*-h`, `*-w` tokeni (puni popis u `docs/ELEMENTOR-GLOBALS.md`, koji odražava svih 119 tokena iz `:root`).
- Ostalo: `--radius*`, `--border*`, `--icon-*`, `--z-header`, `--t-fast`, `--zero`, `--full`, `--half`, `--viewport-h`.
- Media upiti za tablet (≤1024px) i mobitel (≤640px) redefiniraju tokene u `:root`.

### Postojeći uzorci (klase za ponovnu upotrebu)

Prije nove klase provjeri postoji li već uzorak.

| Uzorak | Klase |
|---|---|
| Sekcije i naslovi | `.section`, `.section-soft`, `.section-head`, `.section-head-center`, `.section-head-row`, `.section-title`, `.section-title-light`, `.section-lead`, `.eyebrow`, `.eyebrow-light`, `.eyebrow-mark`, `.body-text`, `.text-light` |
| Gumbi i poveznice | `.button-primary`, `.button-outline`, `.button-ghost`, `.button-light`, `.button-fill` (fill animacija na hover), `.button-row`, `.link-arrow`, `.link-arrow-mark` |
| Dvostupčani raspored | `.split`, `.split-media`, `.split-content`, `.split-start`, `.split-top`, `.media-photo`, `.media-tall`, `.media-portrait` |
| Kartice | `.card-row`, `.card-row-scroll`, `.card-row-wide`, `.card-row-duo`, `.card-solution` (+ `.card-soon` "u pripremi", + `.card-spotlight` i `.card-spotlight-savjetovanje`/`-edukacije`/`-rjesenja` hover s fotografijom, samo naslovna), `.card-step`, `.card-event`, `.card-value`, `.card-post`, `.card-label`, `.card-title`, `.card-text`, `.card-kicker`, `.icon-tile` (+ `.card-spotlight-icon`, ikona koja na hover mijenja boju, ostaje vidljiva) |
| Brojke | `.stat-row`, `.stat-row-light`, `.stat-item`, `.stat-number`, `.stat-label` |
| Usluge | `.service-list`, `.service-item`, `.service-num`, `.service-title`, `.service-text` |
| Edukacije | `.event-list`, `.card-event`, `.event-date`, `.event-day`, `.event-month`, `.event-tag`, `.event-title`, `.event-meta`, `.meta-list`, `.meta-item`, `.meta-dot`, `.price` |
| Oznake | `.tag-row`, `.tag` (+ `.is-active` filter gumb), `.chip-row`, `.chip`, `.badge-soon` |
| Ostalo | `.hero`, `.hero-card`, `.proof`, `.note-box`, `.inhouse-card`, `.conference`, `.book-row`/`.book-feature*` (uvećana klikabilna kartica knjige, O nama), `.cta-band`, `.mockup-tag`, `.field-input`, `.bio-more*` (accordion za biografije, O nama) |
| Hero slider (naslovna) | `.hero-slider`, `.hero-slider-viewport`, `.hero-slider-track`, `.hero-slide` (+ 3 modifikatora), `.hero-slider-controls`, `.hero-slider-counter`, `.hero-slider-progress`/`-fill`, `.hero-slider-nav`/`-btn` - detalji strukture i JS-a u `docs/pages/index.md` |
| Podstranice | `.page-hero`, `.breadcrumb`, `.tool-visual`, `.compare-table`, `.compare-row`, `.page-hero-rjesenja` (primjer modifikatora s Artlist pozadinom), `.month-heading`, `.faq-list`/`.faq-item`/`.faq-question`/`.faq-icon`/`.faq-answer` |
| Mockup obrasci | `.mockup-form`, `.mockup-field`, `.mockup-label`, `.mockup-input`, `.mockup-textarea`, `.mockup-check-row`, `.mockup-consent`, `.search-row`, `.form-card`, `.link-plain` |
| Raspored | `.block-stack` (okomito slaganje više blokova s razmakom) |

### Mapa stranica

| Stranica | Datoteka | `active` | Status |
|---|---|---|---|
| Naslovna | `index.html` | `home` | Gotovo |
| Rješenja | `rjesenja.html` | `rjesenja` | Gotovo (v2) |
| IntegrityUP | `integrityup.html` | `rjesenja` | Čeka dopuštenje |
| ComplianceUP | `complianceup.html` | `rjesenja` | Čeka dopuštenje |
| VoiceUP | `voiceup.html` | `rjesenja` | Gotovo |
| IntegrityLine | `integrityline.html` | `rjesenja` | Gotovo |
| Edukacije | `edukacije.html` | `edukacije` | Gotovo (v2) |
| Otvorene edukacije / Certifikacijski programi / Compliance akademija / In-house edukacije / Ljudska strana Compliance-a | po jedna buduća datoteka | `edukacije` | Čeka dopuštenje |
| Savjetovanje | `savjetovanje.html` | `savjetovanje` | Gotovo |
| 6 Savjetovanje podstranica (`gap-analiza.html` itd., vidi `docs/SITEMAP.md`) | - | `savjetovanje` | Čeka dopuštenje |
| Konferencija / Prethodne konferencije | `konferencija.html` / `prethodne-konferencije.html` | `konferencija` | Čeka dopuštenje |
| Blog i novosti | `blog.html` | `blog` | Gotovo (sadržaj djelomično izmišljen) |
| Članak (predložak) | `clanak.html` | `blog` | Čeka dopuštenje |
| O nama | `o-nama.html` | `o-nama` | Gotovo |
| Kontakt | `kontakt.html` | (zaseban gumb) | Gotovo |

Napomena: footer i naslovna sad vode izravno na stvarne/buduće podstranice (`voiceup.html`, `integrityline.html`, 6 Savjetovanje podstranica, 5 Edukacije podstranica) umjesto na sidra - ažuriraj poveznicu kad podstranica nastane ako već ne vodi izravno na nju.

### Pregled i snimke zaslona

- Lokalni server: `python3 -m http.server 5510` (konfiguracija `codupo-static`), stranica na http://localhost:5510. `preview_start` iz Browser pane ne može pokrenuti Python na ovom računalu (sandbox), server se pokreće izravno u pozadini preko Bash alata.
- Desktop, tablet i mobitel: headless Google Chrome (`--headless --window-size=<širina>,<visina> --screenshot=screens/<stranica>-<veličina>.png`). `preview/frame.html` ostaje u repozitoriju za slučaj da zatreba, ali Chrome ide i ispod 500px širine pa obično nije potreban.
- Visinu prozora postavljamo na stvarni `document.documentElement.scrollHeight` da se ne pojavi bijeli pojas na dnu duge snimke.
- Snimke idu u `screens/` kao `<stranica>-desktop.png`, `-tablet.png`, `-mobile.png`.
- Čitanje `.docx` brief dokumenata: `pandoc` nije instaliran - dokument se otvara ručno (`unzip` na `word/document.xml`, pa Python/regex izvlači tekst, stilove i tablice paragraf po paragraf). Za obradu fotografija koristi se Pillow (`pip3 install --user Pillow`).
- **Poznati artefakti alata za testiranje (ne greške u kodu), vrijedi provjeriti prije zaključka da je kod pogrešan:**
  - Browser pane zna uporno poslužiti STARU verziju `css/styles.css` ili `js/components.js` čak i nakon reloada/novog taba - potvrdi pravim `fetch(url, {cache:'no-store'})` ili `curl` izravno na server; zaobiđi dodavanjem `?bust=<timestamp>` na `<link href>` ili ručnom primjenom svježeg JS-a na postojeće DOM elemente (`customElements.define` ne dopušta ponovnu registraciju iste oznake, pa se `<script src>` trik ne može ponoviti za `components.js`).
  - Mjerenja u novootvorenom, POZADINSKOM Browser pane tabu mogu biti netočna (Chrome throttling JS tajmera i renderiranja u pozadinskim tabovima) - dovedi tab u prednji plan (`tabs_select`) prije mjerenja vremenski osjetljivih stvari (animacije, brojači).
  - Ako korisnik paralelno klika po istom dijeljenom tabu dok se nešto testira, to može izgledati kao bug - provjeri je li riječ o stvarnoj interakciji, ne o kodu.

### Provjera prije predaje

- `grep` po `display: grid`, `position: absolute|fixed`, `::before|::after`, `-` (em crtica), `style=` (inline stilovi): rezultat mora biti prazan.
- Nema hex boja ni `px`/`rem` vrijednosti izvan `:root` (osim breakpointa).
- Na 390px nema horizontalnog scrolla (`document.documentElement.scrollWidth === 390`).
- Izbornik se otvara i zatvara na mobitelu, u konzoli nema grešaka.

### Git

GitHub: https://github.com/virtualant/codupo-web (remote `origin`). Remote `jure006` pokazuje na https://github.com/jure006/codupo-web, za sada prazan. Ne radimo git commit/push sami - vlasnik je jedini koji upravlja repozitorijem (vidi radni dogovor u `CLAUDE.md`).
