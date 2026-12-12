# WordPress / Elementor izrada

Treći, zaseban sustav usporedo sa statičnom stranicom (`docs/STATIC.md`) i Claude Design canvasom. Repozitorij (`index.html`, `css/styles.css`, `js/components.js`) služi samo kao izvor "dizajna" - čita se, ne mijenja se u ovom radu. Sav rad živi u WordPress bazi na `codupo.virtualant.hr`.

## Alat

Jedini "Elementor MCP" konektor koji postoji je Novamira (`novamira-codupo-virtualant`, id `797a8757-5813-46ee-975d-51b3f26f6af4`) - nema zasebnog Elementor konektora. Kroz generički `mcp-adapter-execute-ability` poziv izlaže `elementor/*` abilities (`build-composition`, `manage-elements`, `manage-classes`, `manage-global-variable`, `manage-site-parts`, `upload-media`, `get-widget-schemas`, `read-resource` za `elementor://global-variables`/`elementor://global-classes`, itd.) koje upravljaju Elementor v4 (atomic) elementima. Veliki/tehnički dio rada (sheme widgeta, revizije) izvodi se kroz forkani agent da ne puni glavni kontekst.

**Novamira AI odobrenja:** promjene na stranici iznad određenog praga rizika čekaju vlasnikovo ručno odobrenje u WP admin → Novamira → AI Activity prije izvršenja. Ovo je očekivano, ne greška. Nikad se ne odobrava/odbija samostalno u ime vlasnika.

## Specifikacija (vrijedi za sve stranice u WordPressu)

- Samo Elementor v4 atomic elementi (`e-` tipovi). Bez HTML widgeta i bez shortcodea, OSIM dogovorene iznimke niže.
- Header i footer kao Theme Builder site parts. Svaka stranica počinje ispod navigacije, završava iznad footera.
- Slike: prije uploada pretvoriti u WebP, najduža stranica ≤1600px i <400KB. Logo i providne slike ostaju PNG. Lokalne datoteke i URL slike iz dizajna preuzeti pa optimizirati pa uploadati - nikad kao pozadina praznog kontejnera, uvijek pravi `e-image` widget.
- Svaki CSS token iz `:root` postaje Elementor globalna varijabla, svaka ponovljena klasa Elementor globalna klasa - referenciraju se, ne postavlja se vrijednost pojedinačno. Trenutno stanje u `docs/ELEMENTOR-GLOBALS.md`.
- Bez zasebnog stylesheeta, Astra Additional CSS-a ili child themea - svaki stil mora biti globalna klasa/varijabla ili u panelu samog elementa, uz Custom CSS fallback iznimku niže.
- Naslovi uvijek s eksplicitnom bojom (Astrina zadana boja inače pobjeđuje).
- Svaka stranica: Elementor Full Width predložak + Astra full-width/bez sidebara/sakriven naslov.
- Responsive ponašanje rekreirano kroz Elementorove per-device kontrole (`@media(--tablet)`/`@media(--mobile)`) - ne pretpostaviti da stare media query vrijednosti vrijede identično.

## Custom CSS fallback (dogovorena iznimka)

Neki V3 Elementor widgeti (npr. `nav-menu`) imaju ograničenu shemu po "style target"-u - vrijednost ili svojstvo koje widget izvorno ne podržava (keyword vrijednosti poput `auto`/`fit-content`, svojstva poput `gap`/`justify-content`/`position` s per-breakpoint vrijednošću, negativne margin vrijednosti) alat sam, automatski, upiše u widgetovo vlastito "Custom CSS" polje (Advanced tab) umjesto da baci grešku. To NIJE ručno otvaranje Custom CSS polja niti kršenje pravila "bez stylesheeta" (ostaje na panelu elementa), ali je stvaran, pisani CSS izvan native atomic stila.

Vlasnik je ovo primijetio na headeru i nakon objašnjenja izričito odobrio korištenje kad god je potrebno. Pravilo: pokušati native shemu prvo (`elementor/get-widget-schemas`), fallback koristiti tek kad native put stvarno ne postoji, uvijek jasno prijaviti što je i gdje palo u fallback. Trenutno korišteno na header `nav-menu` widgetu (id `735f6bb`): vodoravno pozicioniranje/veličina hamburger gumba, vertikalno centriranje (zatvaranje unutarnjeg flex gapa), `position: absolute` za dropdown-kao-preklop.

## HTML widget iznimka: komponente koje se ne mogu vjerno prenijeti

Prije gradnje interaktivne komponente koja ne postoji kao nativni Elementor v4/Pro element (npr. hero slider: fade prijelaz, postepeno pojavljivanje teksta, brojač "1 / 3", samostalna CSS traka trajanja od 7s, strelice na dnu fotografije, automatska rotacija bez pauze na hover), prvo procijeni može li se vjerno prenijeti kroz Elementor Pro Slides/Carousel ili atomic elemente. Ako ne može, DOPUŠTENO je koristiti HTML widget s postojećim HTML/CSS/JS-om iz `index.html`/`css/styles.css`, prilagođenim na Elementor globalne varijable gdje je moguće - dogovorena iznimka od "bez HTML widgeta". Vrijedi i za druge slične komponente. Obavezno prijaviti vlasniku što je i zašto išlo u HTML widget.

(Prva verzija Naslovne u WordPressu koristila je nativni `e-carousel` kao zamjenu za slider, bez brojača/trake trajanja - vidi status niže. Ovu iznimku primijeniti ako se odluči na vjerniji prijenos.)

## Obrasci

Koriste se Elementor Pro Form widgeti (kontakt, prijava na edukaciju, newsletter) - stvarni obrasci, ne mockupi. Pravilo o mockup obrascima iz `docs/STATIC.md` vrijedi samo za statičnu verziju. Prije izrade svakog obrasca treba od vlasnika: e-mail primatelja, tekst poruka uspjeha/greške, GDPR privolu i poveznicu na Politiku privatnosti (stranica još ne postoji), odluku o zaštiti od spama (vidi `docs/OPEN-QUESTIONS.md` #21).

## Edukacije

**ACF strukturu (post type, taksonomiju, polja) izrađuje vlasnik RUČNO - mi je ne kreiramo.** Tek kad je ACF gotov, preko Novamire se rade Elementor predlošci (Single, Loop Item, Loop Grid/kalendar) - isti MCP tijek kao header/footer/Naslovna.

Preporučena struktura za vlasnikovu ručnu izradu (puni prijedlog polja u `docs/ACF-EDUKACIJE.md`):

- Jedan CPT "Edukacija" (slug npr. `edukacija`) + taksonomija "Kategorija edukacije" s 4 terma: Usklađenost, Akademija usklađenosti, Certifikacijski programi, Programi (in-house).
- Zajednička ACF grupa polja za sve (kratki/puni opis, repeater `termini` za datume/cijenu/format/jezik/status prijave, CTA).
- Dodatna polja po kategoriji (npr. područje/razina za certifikacije) kroz zasebnu ACF grupu s location rule po kategoriji ili conditional logic.
- Modeliranje više termina iste edukacije: repeater na jednom postu (ne zaseban post po terminu) - obrazloženje i utjecaj na kalendar u `docs/ACF-EDUKACIJE.md`.

Planirani Elementor predlošci: jedan Single (zasebni po kategoriji samo ako dizajn to stvarno traži, kroz Display Conditions), jedan Loop Item, kalendar + "najbliži termini" na Naslovnoj kao Loop Grid po datumu (rješava `docs/OPEN-QUESTIONS.md` #14), pregledne stranice Usklađenost/Akademija/Certifikacije/In-house kao Loop Grid filtriran po kategoriji.

**Posljedica za SITEMAP/REDIRECTS (odluka 12. 12. 2026.):** svaka edukacija/program postaje zaseban post s vlastitim URL-om (`/edukacija/<slug>/`), ne sadržaj zbirne stranice - 12 stavki Akademije i 14 certifikacijskih razina dobivaju 1:1 preusmjeravanje na svoj budući post, ne na zbirnu pregednu stranicu (vidi `docs/SITEMAP.md`, `docs/REDIRECTS.md`). Zbirne stranice (Akademija, Certifikacijski programi, itd.) ostaju pregledi/filtri, odvojeno od pojedinačnih postova.

## Blog (plan, još nije izveden)

1. Preuzeti SVE objave sa https://codupo.hr/blog/ (naslov, tekst, datum objave, naslovna slika) - NE prenositi izmišljene objave iz statične verzije.
2. Slike pretvoriti po istim pravilima kao gore (WebP, ≤1600px, <400KB).
3. Predložiti popis kategorija prema stvarnom sadržaju i potvrditi ga s vlasnikom PRIJE kreiranja, pa kategorizirati objave.
4. Stranica Blog: Elementor Pro Loop Grid + filtar po kategoriji.
5. Ako codupo.hr nije dostupan iz okruženja (bio je nedostupan ranije u projektu), stati i javiti vlasniku, ne izmišljati.

## Izbornik

WP izbornik "CODUPO Glavni izbornik". Podizbornici za Savjetovanje, Rješenja, Edukacije i Konferenciju (pod Konferencijom poveznice na prethodne konferencije). Grupni nazivi koji nisu stranice (npr. "Usklađenost" pod Edukacijama, potvrđeno - vidi `docs/SITEMAP.md`) su Custom Link stavke bez prave stranice, samo grupa u izborniku.

## Izrada novih stranica u budućnosti

Vlasnik će raditi i stranice koje ne postoje u statičnoj verziji (npr. 10 Usklađenost stranica, Akademija, Certifikacijski programi - vidi `docs/SITEMAP.md`). Pravila:

- Grade se izravno u Elementoru, bez statične HTML verzije, osim ako vlasnik zatraži.
- Koriste se postojeće globalne varijable i klase iz `docs/ELEMENTOR-GLOBALS.md`, ne nove vrijednosti.
- Novi vizualni uzorak postaje nova globalna klasa i odmah se upisuje u `docs/ELEMENTOR-GLOBALS.md`.
- Prije izrade pogledati sličan postojeći uzorak (tablica u `docs/STATIC.md`) kao referencu dizajna.
- Claude Design canvas se više ne sinkronizira automatski, samo na izričit zahtjev.

## Status WP stranica

| Stranica | Post ID | Status | Napomena |
|---|---|---|---|
| Header (site part) | 142 | Objavljeno | Više rundi dorade - vidi tehnički nalaz niže i `docs/CHANGELOG.md` |
| Footer (site part) | 143 | Objavljeno | Bez posebnih doteranja nakon početne izrade |
| Naslovna | 155 | Draft | Poznat preostali layout bug u sekcijama 2/3/5/7/10 (uski stupci, isti uzrok kao header prije ispravke) - ispravka nije primijenjena, čeka vlasnikovo "idi dalje" |

Nijedna druga stranica još nije građena u WordPressu.

## Migracija

`codupo.virtualant.hr` je razvojna stranica. Po završetku projekta sve se seli na `codupo.hr`. `conference.codupo.hr` se GASI - njegovi URL-ovi ostaju u `docs/REDIRECTS.md` i preusmjeravaju na `/konferencija/` i stranicu/postove prethodnih izdanja. **Napomena:** poddomena mora i nakon gašenja i dalje negdje odgovarati (server ili DNS/hosting preusmjeravanje) da bi 301 uopće mogao raditi - mrtva poddomena ne može poslužiti preusmjeravanje. Sadržaj i fotografije prethodnih konferencija treba preuzeti PRIJE gašenja `conference.codupo.hr` - vidi `docs/OPEN-QUESTIONS.md`.

Kontrolna lista migracije:

- Zamjena domene isključivo kroz `wp search-replace` ili migracijski plugin - NIKAD običan SQL replace (Elementorovi podaci su serijalizirani, string-replace bi ih pokvario).
- Elementor → Tools → Regenerate CSS & Data nakon zamjene domene.
- Provjeriti da dev stranica do tog trenutka ima `noindex`.
- 301 preusmjeravanja iz `docs/REDIRECTS.md` uključiti TEK na `codupo.hr`, ne na dev domeni.
- Prije migracije izvući SVE URL-ove iz `codupo.hr/sitemap.xml` (i Search Consolea ako dostupan) - svaki koji nije u tablici preusmjeravanja treba ići na najbliže novo odredište (stari USLUGE izbornik, blog objave, stare edukacije) - nijedan ne smije ostati 404.
- Nakon migracije: ponovno poslati sitemap u Search Console.

## Ključni tehnički nalaz (vrijedi za sve buduće Elementor stranice)

- Elementor v4 atomic kontejneri (`e-div-block`/`e-flexbox`) bez eksplicitnog ograničenja širine defaultaju na "razvuci se na ~100% retka" - susjedni elementi dijele prostor ravnomjerno umjesto da se svaki skupi na svoj sadržaj. Uobičajena ispravka: `flex: 0 0 auto; width: fit-content;` na klasu koja treba stati na svoj sadržaj. Uzrok više bugova na headeru (`.brand`, `.topbar-group`, `.topbar-item`, nav-menu widget) i poznatog, još neispravljenog bug na Naslovnoj (sekcije 2/3/5/7/10).
- Izmjena globalne klase sama po sebi ne regenerira kompajlirani CSS dokumenta/site parta - treba trivijalan re-save + re-publish dokumenta nakon izmjene klase.
- Prvo pravilo na novom breakpointu za neki dokument ponekad treba i `elementor/clear-cache` PLUS naknadni publish prije nego se CSS datoteka za taj breakpoint uopće generira - jedan clear-cache ponekad nije dovoljan.
- Pravilo "tablet" breakpoint (`max-width:1024px`) matcha i mobilne širine (`<1024px`) - ako se nešto sakriva samo na tabletu, treba eksplicitan mobile-breakpoint override da se vrati na mobitelu ako tamo treba ostati vidljivo.
- V3 widgeti (npr. `nav-menu`) imaju ograničenu shemu stilova po "style target"-u (`wrapper`, `toggle`, `dropdown`) - provjeriti `elementor/get-widget-schemas` prije pokušaja postaviti svojstvo koje možda nije podržano (vidi Custom CSS fallback gore).
