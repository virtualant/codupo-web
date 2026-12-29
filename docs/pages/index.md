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
   - **WordPress (post 155, 28. 12. 2026., nacrt, nije objavljeno):** preuređeno prema vlasnikovim slikama (sadržaj i raspored, stil naš). Statični `index.html` nije usklađen.
     - Zaglavlje `80b8511f`: eyebrow "Edukacije" ostaje, H2 `95546f6e` "Edukacije i stručno usavršavanje", lead `f3ca550` novi.
     - `card-row` `eb3f8eec`, lokalno 4 stupca (tablet 2, mobitel 1): kartice `25b211a8` Certifikacijske edukacije, `6d013d8b` CODUPO Akademija, `6e6fe331` Otvorene edukacije, `6a080d33` In-house edukacije. Svaka je `card-post card-link` kao `<a>` na `/edukacije/` (post 483, arhive kategorija još ne postoje), `e-image` `post-image` sa slikom iz Pexelsa uvezenom kroz Instant Images, veličina `medium_large` (768 px): 894 Certifikacijske (RDNE Stock project), 895 Akademija (Pavel Danilyuk), 896 Otvorene (Matheus Bertelli), 897 In-house (Vlada Karpovich). Autor je upisan u opis (caption) svakog attachmenta, naslov `post-title box-heading-label`, tekst `card-text`, red `link-arrow` (`div`) + `e-svg` `link-arrow-mark`. Lokalno na karticama `padding: 0` i obrub 1px `c-line`. `card-title` nije korišten jer je ručno postavljen na 42 px.
     - Nadolazeće edukacije: red `8b7e457a` (`section-head-row`) s eyebrowom `4261723d` (`card-kicker`, "Nadolazeće edukacije") i komponentom 670 `47fd5ff` "KALENDAR EDUKACIJA" (`/edukacije/#kalendar`). Tekstualna varijanta gumba ne postoji, vidi `docs/OPEN-QUESTIONS.md` #47.
     - Loop `e8ea40a7` u `event-list` `a7de63bd`: izvor `termin`, query_id `nadolazeci_termini`, 3 stavke, komponenta 473. Ručne kartice termina uklonjene. Omotači `a7de63bd`, `e8ea40a7`, `6bde6f7e`, `b7db9606` lokalno `padding: 0` (zadanih 10 px po razini suzilo je karticu na mobitelu na 269 px), na mobitelu razmak među karticama `sp-3`. Layout `6bde6f7e` lokalno `grid-auto-rows: auto`, `a7de63bd` `flex: 0 0 auto`. Izgled kartice je u komponenti 473 (`docs/WORDPRESS.md`, popis uporabe komponenti).
     - Red `5daeb5ba` (`button-row`, centrirano): komponenta 670 `e2dee830` "Pogledajte sve edukacije" → `/edukacije/`.
     - Uklonjeno: tri stara boxa, `button-row` `6f48a71` s `button-ghost` "In-house edukacije" (`bf228b91`, sad pokriveno 4. karticom).
6. **Istaknuta edukacija** - "Ljudska strana compliancea", `.inhouse-card`.
   - **WordPress (post 155, 28. 12. 2026., nacrt):** zasebna sekcija `800ea0b2` ostaje ispod Edukacija. `inhouse-card` `9f0a2836` premješten u Loop `356ca88d` (izvor `manual`, samo post 500). Slika `5cd20720` je `post-featured-image` (attachment 482), naslov `78286f1f` je `post-title`, gumb je nova 670 `97b64713` "Saznajte više" s dinamičkim `post-url` (stara 670 `7e6e33a` "VIŠE O EDUKACIJI" obrisana). Opis `b568e44b` je ručno upisan tekst s vlasnikove slike jer se ACF `opis_kratki` posta 500 razlikuje. Ako post 500 nije objavljen, blok se ne prikazuje.
     - Lokalno dva stupca na desktopu i tabletu (slika 50 %, `radius`, tekst 50 %), na mobitelu jedan stupac. Tamna pozadina `inhouse-card` zadržana.
     - Kompaktno na mobitelu (28. 12., 4. runda): slika visoka 9rem s `object-fit: cover`, kartica `padding`/`gap` `sp-3`, naslov `fs-md`, opis `fs-sm`, omotači Loopa (`356ca88d`, `50b32680`, `7cd72811`) i gumba (`c183886`) bez zadanog paddinga. Visina na 375 px oko 400 px.
     - Naslov dolazi iz posta 500 i glasi "Ljudska strana Compliance-a: ...", na vlasnikovoj slici je "compliancea" (`docs/OPEN-QUESTIONS.md` #48).
7. **Rješenja koja podržavaju integritet** - samo VoiceUP i IntegrityLine (IntegrityUP/ComplianceUP namjerno izostavljeni s naslovnice).
   - **WordPress (post 155, 28. 12. 2026., nacrt, nije objavljeno):** u WP-u je ova sekcija 5. po redu (iza Savjetovanja, vlasnikova ručna izmjena) i sad pokriva sva četiri rješenja, prema odobrenom canvasu "Naslovna, sekcija Rješenja (prijedlog)". Statični `index.html` nije usklađen.
     - Vanjski `10ed69f7`: samo `section` (bez `section-soft`), lokalno `flex-direction: column`, bez donjeg paddinga. H2 `7bfd92eb`: "Rješenja za integritet i usklađenost".
     - VoiceUP blok `cdd49641` (`split`): `split-media` > `media-photo` (attachment 863, Pexels 8560026 kroz Instant Images, alt "Dvije žene u mirnom razgovoru za stolom u maloj sobi za sastanke"); `split-content` > h3 "VoiceUP" (`section-title`), h4 "Vanjska povjerljiva osoba" (lokalni stil), opis (`section-lead`), komponenta 670 `a0ac4997` "Otkrijte VoiceUP" → `#`. Slika je prva u DOM-u, na tabletu/mobitelu iznad teksta.
     - Siva traka `1be712ff` (`section-soft`, puna širina) > `8be3de87` (`container`) > `card-row` `4e0d885f` (lokalno 2 stupca na tabletu): ComplianceUP `4f3483f3` i IntegrityUP `498e93d3` s `badge-soon` "U pripremi", IntegrityLine `f3a60a24` (na tabletu preko oba stupca). Nazivi `card-label` lokalno `fs-xl`. Kartice lokalno: bijela pozadina, obrub 1px `c-line`, `justify-content: flex-start`, `position: relative`; oznake `badge-soon` apsolutno u gornjem desnom kutu (`sp-7`), pa su svi nazivi na istoj visini. Vlasnikove klase kartica (`card-link`, `box-heading-label`, `link-arrow`) zadržane.
     - Svi linkovi `#` jer stranice rješenja još ne postoje (`docs/OPEN-QUESTIONS.md` #44, #45).
8. **Iskustvo i povjerenje** (`.proof`) - 9+ zemalja, 185+ programa, 2050+ sudionika (četvrti broj iz briefa, "XX+ savjetodavnih klijenata", izostavljen - `docs/OPEN-QUESTIONS.md` #13).
9. **Compliance konferencija** - sljedeće izdanje 2027., 28. rujna 2027.
10. **Stručni uvidi i novosti** - tri članka (statična, ne dinamička).
11. **Završni poziv** - "Kontaktirajte nas", bez obrasca.

SEO: `<title>` i meta opis prema brief dokumentu.

Nema novih CSS uzoraka osim `--card-basis-wide`/`.card-row-wide` (mreža 6 kartica). Napomena iz briefa: na mobitelu kartice stackaju obično, NE horizontalni scroll-snap kao ostale stranice.
