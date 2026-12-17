# Struktura weba

Izvor: `/Users/jure/Downloads/Struktura weba CODUPO.docx` (vlasnikov dokument, pročitan 11. 12. 2026.), dopunjeno slugovima i starim URL-ovima sa `codupo.hr` 12. 12. 2026. nakon vlasnikovih odluka o otvorenim pitanjima. Puna tablica stari→novi URL za buduća 301 preusmjeravanja: `docs/REDIRECTS.md`. Vrste stavki: `stranica` (prava WP stranica), `sidro` (poveznica na sekciju unutar glavne stranice), `grupa` (samo naziv za grupiranje u izborniku, bez stranice), `vanjski` (postojeći URL na codupo.hr), `?` (nejasno, vidi otvoreno na dnu).

Pravilo sluga: hrvatski, mala slova, bez dijakritika, bez sufiksa tipa "-2", ravno pod glavnom sekcijom (npr. `/savjetovanje/gap-analiza/`, ne ugniježđeno dublje). Iznimka: pojedinačne Edukacije su CPT postovi na `/edukacija/<slug>/` (jednina, zaseban rewrite od pregledne `/edukacije/` stranice i njenih 4 arhiva kategorija - vidi niže, odluka 17. 12. 2026.).

- **NASLOVNICA** - `stranica`, postoji: `index.html`, slug `/`
- **SAVJETOVANJE** - `stranica`, postoji: `savjetovanje.html`, slug `/savjetovanje/`
  - GAP analiza i procjena zrelosti - `stranica`, slug `/savjetovanje/gap-analiza/` (budući `gap-analiza.html`) - stari URL: `codupo.hr/gap-analiza-i-evaluacija-compliance-programa/`
  - Implementacija ISO sustava - `stranica`, slug `/savjetovanje/implementacija-sustava/` (budući `implementacija-sustava.html`) - stari URL: `codupo.hr/iso-37301-savjetovanje-consulting-compliance-uvodenje-funkcije-pracenja-uskladenosti/`
  - Compliance funkcija - `stranica`, slug `/savjetovanje/funkcija-uskladenosti/` (budući `funkcija-uskladenosti.html`) - stari URL: `codupo.hr/eksternalizirana-funkcija-uskladenosti/`
  - ERM i COSO unutarnje kontrole - `stranica`, slug `/savjetovanje/erm-unutarnje-kontrole/` (budući `erm-unutarnje-kontrole.html`) - stari URL (djelomičan, šire ISO 31000 područje, ne 1:1): `codupo.hr/iso-31000-risk-management/`
  - Interni auditi i predcertifikacijske provjere - `stranica`, slug `/savjetovanje/interni-auditi/` (budući `interni-auditi.html`) - stari URL nije pronađen, nema jasnog ekvivalenta na starom webu
  - Etika i organizacijska kultura - `stranica`, slug `/savjetovanje/poslovna-etika/` (budući `poslovna-etika.html`) - stari URL: `codupo.hr/procjena-organizacijske-kulture/` (srodno i: `codupo.hr/izrada-etickog-kodeksa-2/`, zasebna savjetodavna usluga)
- **RJEŠENJA** - `stranica`, postoji: `rjesenja.html`, slug `/rjesenja/`
  - IntegrityUP - `stranica`, slug `/rjesenja/integrityup/` (budući `integrityup.html`) - stari URL nije pronađen (postoji samo `codupo.hr/integrityup-training/`, to je edukacija/radionica, ne digitalni alat - nije isto)
  - ComplianceUP - `stranica`, slug `/rjesenja/complianceup/` (budući `complianceup.html`) - stari URL nije pronađen
  - VoiceUP - `stranica`, postoji: `voiceup.html`, slug `/rjesenja/voiceup/` - stari URL: `codupo.hr/eksternalizirana-funkcija-povjerljive-osobe/`
  - IntegrityLine - `stranica`, postoji: `integrityline.html`, slug `/rjesenja/integrityline/` - stari URL: `codupo.hr/integrity-line/`
- **EDUKACIJE** - `stranica`, postoji: `edukacije.html`, slug `/edukacije/`
  - Kalendar i najave edukacija / Pregled nadolazećih edukacija / Datumi, programi i prijave - `sidro` (`edukacije.html#kalendar`, postoji) - stari URL (cijeli kalendar): `codupo.hr/plan-edukacija/`
  - **Usklađenost** - u glavnom WP izborniku **ostaje grupa** (riješeno 12. 12. 2026.: samo naziv grupe, Custom Link bez vlastite stavke u izborniku - 10 stavki izravno ispod; hoće li sam naziv grupe ipak voditi na arhivu, vidi `docs/OPEN-QUESTIONS.md` #38). **Ispravka 17. 12. 2026.:** Usklađenost IPAK ima preglednu stranicu, kao arhiva taksonomije "Kategorija edukacije" (slug `/edukacije/uskladenost/`, Archive predložak izrađuje se u kasnijem koraku, vidi `docs/WORDPRESS.md`) - koristi je kartica "Usklađenost" u sekciji "Odaberite način učenja" na glavnoj stranici Edukacije, odvojeno od izbornika. Isto vrijedi za sve 4 kategorije (Usklađenost/Akademija usklađenosti/Certifikacijski programi/In-house) - svaka ima arhivu, ne zasebnu ručno građenu stranicu. **Ispravka 17. 12. 2026.:** 10 stavki ispod Usklađenosti NISU `stranica` nego, dosljedno Akademiji i Certifikacijskim programima niže, zaseban CPT "Edukacija" post svaka, na `/edukacija/<slug>/` (jednina) - razlog: arhiva taksonomije "Kategorija edukacije" sad živi na `/edukacije/<term-slug>/` (množina), pa bi stranica na `/edukacije/<nešto>/` bila u sukobu s tim rewriteom. Term slug Usklađenosti je `uskladenost` (term_id 5, nepromijenjen):
    1. Funkcija usklađenosti/Compliance Officer - slug `/edukacija/funkcija-uskladenosti/` - stari URL: `codupo.hr/funkcija-pracenja-uskladenosti-2/`
    2. Standardi, pravila i procedure usklađenosti - slug `/edukacija/standardi-pravila-procedure-uskladenosti/` - stari URL: `codupo.hr/standardi-pravila-i-procedure/`
    3. Procjena i upravljanje rizicima usklađenosti - slug `/edukacija/procjena-upravljanje-rizicima-uskladenosti/` - stari URL: `codupo.hr/procjena-i-upravljanje-rizicima/`
    4. Praćenje i revizija usklađenosti - slug `/edukacija/pracenje-revizija-uskladenosti/` - stari URL: `codupo.hr/pracenje-i-revizija-uskladenosti/`
    5. Dubinska analiza trećih strana - slug `/edukacija/dubinska-analiza-trecih-strana/` - stari URL: `codupo.hr/interna-istraga-radionica/` (potvrđeno 12. 12. 2026.: URL slug je naslijeđen, stvarni naslov/sadržaj stranice je "Dubinska analiza trećih strana" - match)
    6. Upravljanje rizikom korupcije - slug `/edukacija/upravljanje-rizikom-korupcije/` - stari URL: `codupo.hr/upravljanje-rizikom-korupcije-iso-37001-anti-bribery-management-systems/`
    7. Interni sustav za prijavu nepravilnosti - slug `/edukacija/interni-sustav-prijave-nepravilnosti/` - stari URL: `codupo.hr/sustav-za-prijavu-nepravilnosti-whistleblowing-management-systems-iso-37002/`
    8. Izrada etičkog kodeksa - slug `/edukacija/izrada-etickog-kodeksa/` - stari URL: `codupo.hr/izrada-etickog-kodeksa/` (bez `-2` - ta varijanta je zasebna savjetodavna usluga, vidi Savjetovanje gore)
    9. Napredne Compliance vještine - slug `/edukacija/napredne-compliance-vjestine/` - stari URL: `codupo.hr/osnove-etike-i-integriteta-u-funkciji-uskladenosti/` (potvrđeno 12. 12. 2026.: slug naslijeđen, stvarni naslov stranice je "Napredne Compliance vještine" - match)
    10. Zaštita dostojanstva radnika - slug `/edukacija/zastita-dostojanstva-radnika/` - stari URL: `codupo.hr/zakon-o-mjerama-ogranicavanja/` (potvrđeno 12. 12. 2026.: slug naslijeđen, stvarni naslov i sadržaj stranice je "Zaštita dostojanstva radnika", čl. 134. Zakona o radu - match, nije dvije različite teme)
  - **Akademija usklađenosti i korporativnog upravljanja** - **arhiva kategorije** (ispravljeno 17. 12. 2026., bila označena kao `stranica`; term slug usklađen 17. 12. 2026. s `akademija-uskladenosti` na `compliance-akademija` baš zbog ovog sluga), slug `/edukacije/compliance-akademija/` - **ovo je isti koncept kao već planirani `compliance-akademija.html`** iz postojeće sekcije "Odaberite način učenja" na `edukacije.html` (pomireno 12. 12. 2026., nije nova stranica). Ispravak (razriješeno 12. 12. 2026.): dokument strukture doslovno ima 13 REDAKA u ovoj tablici, ali prvi red ("Strukturirani program stručnog usavršavanja") je podnaslov/opis cijele tablice, ne stavka - stvarnih stavki je **12** (provjereno raspakiravanjem `.docx`-a). Svih 12 postoji na starom webu pod identičnim nazivima - dobar znak da se tekst može izravno preuzeti/prilagoditi, ne izmišljati iznova. Svaki od 12 postaje ZASEBAN post s vlastitim URL-om (`/edukacija/<slug>/`, vidi `docs/WORDPRESS.md` odjeljak "Edukacije" i `docs/ACF-EDUKACIJE.md`) - ova pregledna stranica (`/edukacije/compliance-akademija/`) ostaje zbirni pregled/filtar, ne sadrži sav tekst izravno:
      1. Novi regulatorni okvir za državna poduzeća - `codupo.hr/novi-regulatorni-okvir-za-drzavna-poduzeca/`
      2. Funkcija usklađenosti u državnim poduzećima - `codupo.hr/funkcija-uskladenosti-u-drzavnim-poduzecima-od-regulatornog-zahtjeva-do-ucinkovite-funkcije/`
      3. Integrirano upravljanje rizicima i compliance rizicima - `codupo.hr/integrirano-upravljanje-rizicima-i-compliance-rizicima/`
      4. Sustav unutarnjih kontrola prema COSO okviru - `codupo.hr/sustav-unutarnjih-kontrola-prema-coso-okviru/`
      5. Upravljanje sukobom interesa - `codupo.hr/upravljanje-sukobom-interesa/`
      6. Upravljanje antikorupcijskim programom - `codupo.hr/upravljanje-antikorupcijskim-programom-u-drzavnim-poduzecima/`
      7. Korporativno upravljanje i compliance - `codupo.hr/korporativno-upravljanje-i-compliance-uskladenost-s-kodeksom-korporativnog-upravljanja/`
      8. Interni audit funkcije usklađenosti - `codupo.hr/interni-audit-funkcije-uskladenosti/`
      9. Izvještavanje o usklađenosti poslovanja - `codupo.hr/izvjestavanje-o-uskladenosti-poslovanja-u-drzavnim-poduzecima/`
      10. Upravljanje prijavama/nepravilnostima/etičkim pitanjima - `codupo.hr/upravljanje-prijavama-nepravilnosti-povredama-etickih-pravila-i-zastitom-dostojanstva-radnika/`
      11. Upravljanje usklađenošću poslovanja za Upravu i Nadzorni odbor - `codupo.hr/upravljanje-uskladenoscu-poslovanja-za-upravu-i-nadzorni-odbor/`
      12. Integrirano upravljanje rizicima (ERM) za Upravu i Nadzorni odbor - `codupo.hr/integrirano-upravljanje-rizicima-erm-za-upravu-nadzorni-odbor-i-menadzment/`
  - **Certifikacijski programi** - **arhiva kategorije** (ispravljeno 17. 12. 2026., bila označena kao `stranica`; term slug se nije morao mijenjati, već se poklapao), slug `/edukacije/certifikacijski-programi/` - isti koncept kao već planirani `certifikacijski-programi.html`, ostaje zbirni pregled/filtar. 4 područja × stupnjevi, svi postoje na starom webu; svaka od 14 razina (ne i same 4 "područje" stranice, vidi `docs/ACF-EDUKACIJE.md` - područje/razina su polja na postu, ne zasebna stranica za samo područje) postaje ZASEBAN post s vlastitim URL-om, isto kao Akademija gore (odluka 12. 12. 2026., vidi `docs/WORDPRESS.md` odjeljak "Edukacije"):
    - ISO 37301 Compliance Management Systems - područje: `codupo.hr/certified-iso-37301-compliance-management-systems/` - Lead Implementer: `codupo.hr/iso-37301/` - Lead Auditor: `codupo.hr/lead-auditor/` - Foundation: `codupo.hr/foundation/`
    - ISO 37001 Anti-Bribery Management Systems - područje: `codupo.hr/certified-iso-37001-anti-bribery-management-systems/` - Lead Implementer: `codupo.hr/iso-37001-lead-implementer/` - Lead Auditor: `codupo.hr/iso-37001/` - Foundation: `codupo.hr/iso-37001-foundation/`
    - ISO 31000 Risk Management - područje: `codupo.hr/certified-iso-31000-risk-management/` - Lead Risk Manager: `codupo.hr/iso-31000/` - Foundation: `codupo.hr/iso-31000-foundation/`
    - GDPR/DPO - područje: `codupo.hr/certified-data-protection-officer-2/` - Certified DPO: `codupo.hr/gdpr-certified-data-protection-officer/` - GDPR Foundation: `codupo.hr/gdpr-foundation/`
    - E-learning & Self-Study Certification - **CPT "Edukacija" post** (ispravljeno 17. 12. 2026., bila označena kao `stranica` na `/edukacije/`), slug `/edukacija/e-ucenje-certifikacija/` (jednina, isti razlog kao 10 stavki Usklađenosti gore) - stari URL: `codupo.hr/summer-e-learning-self-study-certification/`
  - **In-house edukacije** - **arhiva kategorije** (ispravljeno 17. 12. 2026., bila označena kao `stranica`; term slug usklađen 17. 12. 2026. s `in-house` na `in-house-edukacije` baš zbog ovog sluga), slug `/edukacije/in-house-edukacije/` - isti koncept kao već planirani `in-house-edukacije.html`. 6 tema iz dokumenta ostaju sadržaj te jedne stranice (ne podstranice) - stari web ipak ima 8 ZASEBNIH radionica (šira dubina, samo kao referenca teksta, ne obavezna nova struktura). **Iznimka 17. 12. 2026.:** "Integrity@Work" je dobila vlastiti CPT "Edukacija" post pod novim nazivom "Ljudska strana Compliance-a: kako donosimo (ne)etičke odluke pod pritiskom?" - slug `/edukacija/ljudska-strana-compliancea/` (post 500, draft), jer je njezin gumb na glavnoj stranici Edukacije (post 483) trebao stvaran cilj. Sadržaj preuzet sa starog `codupo.hr/integritet-u-poslovanju-etika-i-donosenje-odluka/` (predavač dr.sc. Silvija Vig). Ostalih 7 radionica ostaju samo referenca teksta, bez vlastitog posta, dok vlasnik ne odluči drugačije:
    - Risk@Work - `codupo.hr/riskwork-radionica/`
    - Compliance@Work - `codupo.hr/uloga-uprave-u-funkciji-uskladenosti/`
    - Integrity@Work - `codupo.hr/integritet-u-poslovanju-etika-i-donosenje-odluka/` - **sad "Ljudska strana Compliance-a", `/edukacija/ljudska-strana-compliancea/`, vidi gore**
    - Ethics@Work - `codupo.hr/sukob-interesa-darovi-gostoprimstvo-i-druge-pogodnosti/`
    - DEI@Work - `codupo.hr/deiwork-training/`
    - Anti-corruption@Work - `codupo.hr/anti-corruptionwork/`
    - Values@Work - `codupo.hr/valueswork/`
    - IntegrityUP training - `codupo.hr/integrityup-training/`
- **O NAMA** - `stranica`, postoji: `o-nama.html`, slug `/o-nama/` - stari URL: `codupo.hr/o-nama/`
- **BLOG/NOVOSTI** - `stranica`, postoji: `blog.html`, slug `/blog/` - stari URL: `codupo.hr/blog/`
- **KONTAKT** - `stranica`, postoji: `kontakt.html`, slug `/kontakt/` - stari URL: `codupo.hr/kontakt/`

## Konferencija (riješeno 12. 12. 2026. - potvrđeno izravno od vlasnika, NIJE u `Struktura weba CODUPO.docx`)

Dokument strukture ne spominje "Konferenciju" kao rubriku uopće. Vlasnik je 12. 12. 2026. izravno potvrdio (ne dokumentom) da ide u SITEMAP kao glavna rubrika + podizbornik s poveznicama na prethodna izdanja - vlasnik će ovo sam dodati u WP izbornik, ovo je samo dokumentacija strukture.

- **Konferencija** - `stranica`, slug `/konferencija/` (budući `konferencija.html`) - trenutno/sljedeće izdanje. Stari site koristi poseban poddomen po izdanju, nema jedinstven "trenutni" URL.
- **Prethodne konferencije** - `stranica`, slug `/konferencija/prethodne-konferencije/` (budući `prethodne-konferencije.html`) - preporučena struktura: JEDNA pregledna stranica koja linkа na pojedina izdanja (ne duboko ugniježđene podstranice), dosljedno pravilu "ravno pod sekcijom". Stari web ima zaseban URL po izdanju - ako vlasnik kasnije poželi zasebnu stranicu po godini, prijedlog ravnih slugova: `/konferencija/konferencija-2024/`, `/konferencija/konferencija-2025/`, `/konferencija/konferencija-2026/`, `/konferencija/konferencija-2027/` (umjesto ugniježđenog `/konferencija/prethodne-konferencije/2026/`).
  - Compliance konferencija 2027. (najava) - `conference.codupo.hr/compliance-konferencija-2027/`
  - Compliance konferencija 2026. - `conference.codupo.hr/compliance-konferencija-2026/`
  - Compliance konferencija 2025. - `conference.codupo.hr/` (korijen poddomene)
  - Compliance konferencija 2024. - `codupo.hr/compliance-konferencija-2024/`

## Otvoreno (vlasnikov pregled potreban)

Pitanja 1 i 2 (grupa "Usklađenost", uključivanje Konferencije) riješena su 12. 12. 2026. izravno s vlasnikom - vidi odgovarajuće stavke gore.

3. **Predloženi slugovi gore (puna tablica u `docs/REDIRECTS.md`) čekaju vlasnikov pregled prije izrade.** Svih 10 Usklađenost URL-ova (jedini koji potječu izravno iz hiperlinkova u `Struktura weba CODUPO.docx`) provjereno 12. 12. 2026. uživo, naslov/sadržaj stranice uspoređen sa SVAKIM novim nazivom (ne samo sa slugom) - svih 10 je match, uključujući tri prije sporna (#5, #9, #10), gdje je uzrok bio naslijeđeni slug, ne stvarno drugačiji sadržaj. Preostaje samo: pet stavki bez jasnog starog URL-a (Interni auditi/Savjetovanje, IntegrityUP, ComplianceUP) nemaju kamo preusmjeriti (nove su stranice) - to je očekivano, ne greška.
