# Sažetak za vanjskog savjetnika

Ovo je kratki pregled projekta za drugi Claude chat koji daje savjete bez pristupa ovom repozitoriju ili WordPress bazi. Ažurira se nakon svakog većeg koraka (nova stranica ili funkcionalnost), pravilo u `docs/WORDPRESS.md`.

## Projekt i stack

CODUPO Compliance (CODUPO d.o.o., Zagreb) savjetuje i educira organizacije u usklađenosti, etici, integritetu i antikorupciji. Publika: uprave, compliance officeri, pravni odjeli, HR, interna revizija, državna poduzeća, javni sektor. Novi web se gradi u tri paralelna sustava:

1. **Statična HTML/CSS verzija** (ovaj repozitorij) - izvor dizajna, čisti HTML/CSS/JS bez builda, pravila u `docs/STATIC.md`.
2. **Claude Design canvas** - vizualni pregled, ručno sinkroniziran, više ne automatski.
3. **Stvarni WordPress/Elementor** na `codupo.virtualant.hr` - stvarna izrada, Elementor v4 (atomic) elementi, kroz Novamira MCP konektor. Pravila u `docs/WORDPRESS.md`.

Sadržaj se preuzima s https://codupo.hr/, iz vlasnikovih brief dokumenata (`.docx`) ili dobiva izravno od vlasnika. Ne izmišljaju se činjenice, brojke, cijene ni datumi - nedostajuće ide u `docs/OPEN-QUESTIONS.md`.

## Pravila rada

- Hrvatski jezik, kratko i konkretno. Bez em crtica igdje. Bez lorem ipsuma i floskula.
- Jedna stranica po sesiji (statična ili WordPress). Nove stranice se ne rade bez vlasnikovog izričitog dopuštenja.
- Claude ne radi git commit/push - vlasnik jedini upravlja repozitorijem.
- Samo Elementor v4 atomic elementi, globalne varijable/klase umjesto pojedinačnih vrijednosti, Full Width predložak bez sidebara.

## Dogovorene iznimke (WordPress)

- **ACF struktura (CPT-ovi, taksonomije, polja) se nikad ne mijenja izravno preko Novamire** - isključivo kroz `docs/acf-import.json` + vlasnikov ručni uvoz (ACF → Tools → Import). Razlog: izravan upis jednom je nenamjerno obrisao cijelu strukturu dva CPT-a.
- **Code Snippets (PHP) kod se nikad ne upisuje izravno u `wp_snippets`** - Claude piše datoteku u `docs/snippets/`, vlasnik je ručno lijepi u WP admin. Isto za Custom CSS fallback na widgetima koji nemaju native shemu (dogovorena, rijetka iznimka, uvijek prijavljena).
- **JS za frontend ide u Elementor Custom Code, nikad u Code Snippets** - besplatni Code Snippets ne može poslužiti `<script>`, a Elementor Custom Code ima vlastite Display Conditions koje rade i preko preview linka. PHP (REST ruta i slično) i JS se zato isporučuju kao dvije odvojene datoteke u `docs/snippets/` (`.php` i `.js`).
- **HTML widget** (nije izložen kroz Novamirin MCP sloj, ali postoji u WP-u) dopušten je samo za komponente koje se ne mogu vjerno prenijeti native elementima (npr. hero slider) - uvijek prijavljeno zašto.
- **Novamira AI odobrenja** (WP admin → Novamira → AI Activity) su isključivo vlasnikova odluka.

## Arhitektura Edukacija (glavni trenutni modul)

Besplatni ACF (bez PRO, bez Repeatera): CPT "Edukacija" (program, slug `edukacija`), zaseban CPT "Termin" (datum/status po terminu, povezan Post Object poljem), zaseban CPT "Predavač" (relationship), taksonomija "Kategorija edukacije" (Usklađenost/Akademija usklađenosti/Certifikacijski programi/In-house) i "Certifikacijsko područje". Cijena/format su na razini programa, ne termina.

Pregledne stranice po kategoriji su arhive taksonomije (`/edukacije/<term-slug>/`), ne ručne stranice - pojedinačne edukacije su CPT postovi na `/edukacija/<slug>/` (jednina). Rewrite slug taksonomije mijenja se u "edukacije" (pripremljeno, čeka vlasnikov uvoz + spremanje Stalnih veza).

## Status po stranicama (WordPress)

| Stranica | Status |
|---|---|
| Header/Footer (site parts) | Objavljeno. Footer zamijenjen 30. 12. 2026. novim (977, po uzoru na PECB), stari 143 "Footer 2" je neaktivna rezerva |
| Naslovna (155) | Publish |
| Savjetovanje (329) | Publish |
| Rješenja (369) | Publish |
| Edukacije (483) | Draft (zbirna stranica), 5/7 sekcija gotovo i funkcionalno (hero+Live Results pretraga, kategorije, najbliži termini, kalendar s filtrom, PECB, In-house, CTA) |
| Pojedinačne Edukacije (8 CPT postova, uklj. 500 "Ljudska strana Compliance-a") | Publish - URL-ovi `/edukacija/<slug>/` rade |

Statična HTML verzija: Naslovna, Rješenja, VoiceUP, IntegrityLine, Edukacije (glavna), Savjetovanje, Blog, O nama, Kontakt su gotovi. Čeka dopuštenje: IntegrityUP/ComplianceUP, 5 Edukacije podstranica, 6 Savjetovanje podstranica, Konferencija.

## Sljedeći koraci

1. Vlasnik uvozi `docs/acf-import.json` (novi rewrite slug "edukacije" za taksonomiju Kategorija edukacije, trenutno još stari `kategorija-edukacije`) i sprema Stalne veze.
2. Live Results pretraga je izgrađena i popravljena (bila nevidljiva zbog Elementorovog vlastitog `overflow:hidden` na widgetu, sad radi) - vlasnik je ručno dodao oba dijela (Code Snippets + Elementor Custom Code).
3. Izrada preostalih pojedinačnih Edukacija (12 Akademija, 14 certifikacijskih, 10 Usklađenost, 1 E-learning) - čeka vlasnikov unos/dopuštenje.
4. Arhiva predložak za 4 kategorije taksonomije (sljedeći veći Elementor korak na Edukacijama).
   Single predložak edukacije: dizajn s prijavnicom gotov na canvasu (red 11), čeka vlasnikovo odobrenje prije WordPressa (`docs/pages/edukacija-single.md`).
5. Objava same zbirne stranice Edukacije (483), i dalje draft dok se ne potvrdi da je sve gotovo.
6. Blog (plan postoji, nije izveden) - preuzimanje stvarnog sadržaja s https://codupo.hr/blog/.
7. Puni popis otvorenih pitanja i odluka: `docs/OPEN-QUESTIONS.md`.
