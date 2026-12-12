# Naslovna (`index.html`)

Status: gotovo (verzija 2). Arhiva: `index-v1.html` (nigdje nepovezana, čuva se za referencu - vidi `docs/CHANGELOG.md`).

Izvor teksta: `/Users/jure/Documents/Projects/Codupo/tekstovi/CODUPO_Naslovnica_web_tekstovi_i_dizajn.docx` (gotovi tekstovi, struktura i upute za dizajn).

## Sekcije (trenutni raspored)

1. **Hero slider** (`.hero-slider`) - rotirajući slider od tri najave umjesto starog jedinstvenog `.hero`:
   1. Naslovna poruka (identičan tekst/foto kao stari jedinstveni hero, prvi slajd)
   2. Rješenja (tekst preuzet s `rjesenja.html` page-hero, nova Artlist fotografija)
   3. Compliance konferencija (tekst preuzet iz postojeće sekcije "Compliance konferencija" niže na istoj stranici, nova Artlist fotografija)
   - Fade tranzicija (ne slide), tekst/gumbi se postupno pojavljuju sa stupnjevanim kašnjenjem, kontinuirana automatska rotacija svakih 7s bez pauze na hover (mijenja se samo klikom na strelice). Donja traka (brojač "x / 3", traka trajanja, strelice prethodna/sljedeća) sjedi izravno na dnu fotografije. Traka trajanja je samostalna, beskonačno ponavljajuća CSS animacija (`@keyframes hero-slider-fill`, 7s), potpuno odvojena od JS logike promjene slajdova - ne resetira se ni ne prekida pri promjeni slajda.
   - Klase: `.hero-slider`, `.hero-slider-viewport`, `.hero-slider-track`, `.hero-slide` (+ 3 modifikatora), `.hero-slider-controls`, `.hero-slider-counter`, `.hero-slider-progress`/`-fill`, `.hero-slider-nav`/`-btn`. `.hero-inner`/`.hero-content`/`.hero-title`/`.hero-lead` ponovno iskorišteni unutar svakog slajda.
   - Stara `.hero` klasa i sadržaj nisu dirani (koristi ih `index-v1.html`).
   - **Povijest debugiranja (sažeto):** prošao kroz nekoliko rundi ispravki - crossfade bez `position:absolute` kroz display/opacity prijelaze, kontrole premještene na dno fotke bez da razvlače visinu stranice, nekoliko stvarnih bugova (dupli `setInterval` kad se `start()` pozvala dvaput bez čišćenja prethodnog, traka trajanja koja se nije resetirala na automatskoj rotaciji, kontrole bez bočnog gutter paddinga) - svi ispravljeni i potvrđeni mjerenjem u pregledniku, ne samo vizualno.
2. **Brzi odabir** - tri `.card-solution.card-spotlight` (Savjetovanje, Edukacije, Rješenja), PECB-stil hover: fotografija kao `background-image` na hover, ikona ostaje vidljiva i mijenja boju (`.card-spotlight-icon`), lift efekt (`translateY` gore), gumb `.button-fill` sa strelicom koja se širi na hover gumba.
3. **Savjetovanje, šest područja** (`.section-soft`, `.card-row-wide`) - vodi izravno na 6 budućih podstranica (vidi `docs/SITEMAP.md`).
4. **Zašto CODUPO** - `.service-item` uzorak, gumb → `o-nama.html`.
5. **Edukacije** (`.section-soft`) - tri kategorije + 3 najbliža termina (ručno upisani, trebaju ažuriranje kad prođu - `docs/OPEN-QUESTIONS.md` #14).
6. **Istaknuta edukacija** - "Ljudska strana compliancea", `.inhouse-card`.
7. **Rješenja koja podržavaju integritet** - samo VoiceUP i IntegrityLine (IntegrityUP/ComplianceUP namjerno izostavljeni s naslovnice).
8. **Iskustvo i povjerenje** (`.proof`) - 9+ zemalja, 185+ programa, 2050+ sudionika (četvrti broj iz briefa, "XX+ savjetodavnih klijenata", izostavljen - `docs/OPEN-QUESTIONS.md` #13).
9. **Compliance konferencija** - sljedeće izdanje 2027., 28. rujna 2027.
10. **Stručni uvidi i novosti** - tri članka (statična, ne dinamička).
11. **Završni poziv** - "Kontaktirajte nas", bez obrasca.

SEO: `<title>` i meta opis prema brief dokumentu.

Nema novih CSS uzoraka osim `--card-basis-wide`/`.card-row-wide` (mreža 6 kartica). Napomena iz briefa: na mobitelu kartice stackaju obično, NE horizontalni scroll-snap kao ostale stranice.
