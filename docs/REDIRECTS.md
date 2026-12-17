# Stari URL → novi slug (prijedlog za 301 preusmjeravanja)

Samo prijedlog, ništa nije kreirano na WordPressu niti igdje drugdje. Primijeniti tek pri migraciji na klijentov hosting, nakon vlasnikove potvrde slugova u `docs/SITEMAP.md`. Svi stari URL-ovi provjereni uživo na `codupo.hr` 12. 12. 2026.

## Savjetovanje

| Stari URL | Novi slug | Napomena |
|---|---|---|
| `codupo.hr/gap-analiza-i-evaluacija-compliance-programa/` | `/savjetovanje/gap-analiza/` | |
| `codupo.hr/iso-37301-savjetovanje-consulting-compliance-uvodenje-funkcije-pracenja-uskladenosti/` | `/savjetovanje/implementacija-sustava/` | |
| `codupo.hr/eksternalizirana-funkcija-uskladenosti/` | `/savjetovanje/funkcija-uskladenosti/` | |
| `codupo.hr/iso-31000-risk-management/` | `/savjetovanje/erm-unutarnje-kontrole/` | Djelomičan match (šire ISO 31000 područje, ne 1:1) |
| - | `/savjetovanje/interni-auditi/` | Nema stari ekvivalent |
| `codupo.hr/procjena-organizacijske-kulture/` | `/savjetovanje/poslovna-etika/` | Srodno i: `codupo.hr/izrada-etickog-kodeksa-2/` |

## Rješenja

| Stari URL | Novi slug | Napomena |
|---|---|---|
| - | `/rjesenja/integrityup/` | Nema stari ekvivalent (`integrityup-training/` je edukacija, ne alat) |
| - | `/rjesenja/complianceup/` | Nema stari ekvivalent |
| `codupo.hr/eksternalizirana-funkcija-povjerljive-osobe/` | `/rjesenja/voiceup/` | |
| `codupo.hr/integrity-line/` | `/rjesenja/integrityline/` | |

## Edukacije - Usklađenost (10)

Svih 10 URL-ova ovdje dolazi izravno iz hiperlinkova ugrađenih u `Struktura weba CODUPO.docx` (provjereno 12. 12. 2026. raspakiravanjem `.docx`-a - `word/_rels/document.xml.rels`), ne iz neovisnog pretraživanja starog weba. Vlasnik je upozorio da su ti linkovi generirani kroz ChatGPT (`?utm_source=chatgpt.com`) i nepouzdani, pa je svih 10 otvoreno uživo i uspoređeno sa stvarnim naslovom/sadržajem stranice (ne samo sa slugom u URL-u) 12. 12. 2026. **Rezultat: svih 10 je potvrđen match.** Tri su prije bila označena kao sporna (#5, #9, #10) jer URL slug zvuči drugačije od novog naziva - ispostavilo se da stranica koristi stari, naslijeđen slug za sadržaj koji je u međuvremenu preimenovan; stvarni `<title>` i tekst na sve tri stranice odgovaraju točno novom nazivu. Ne treba daljnja provjera ovih deset.

| Stari URL | Novi slug | Napomena |
|---|---|---|
| `codupo.hr/funkcija-pracenja-uskladenosti-2/` | `/edukacija/funkcija-uskladenosti/` | Match (naslov stranice odgovara) |
| `codupo.hr/standardi-pravila-i-procedure/` | `/edukacija/standardi-pravila-procedure-uskladenosti/` | Match |
| `codupo.hr/procjena-i-upravljanje-rizicima/` | `/edukacija/procjena-upravljanje-rizicima-uskladenosti/` | Match |
| `codupo.hr/pracenje-i-revizija-uskladenosti/` | `/edukacija/pracenje-revizija-uskladenosti/` | Match |
| `codupo.hr/interna-istraga-radionica/` | `/edukacija/dubinska-analiza-trecih-strana/` | Match - slug je naslijeđen ("Interna istraga, radionica"), ali stvarni naslov/sadržaj stranice je "Dubinska analiza trećih strana" (3rd Party Due Diligence), potpuno odgovara |
| `codupo.hr/upravljanje-rizikom-korupcije-iso-37001-anti-bribery-management-systems/` | `/edukacija/upravljanje-rizikom-korupcije/` | Match |
| `codupo.hr/sustav-za-prijavu-nepravilnosti-whistleblowing-management-systems-iso-37002/` | `/edukacija/interni-sustav-prijave-nepravilnosti/` | Match |
| `codupo.hr/izrada-etickog-kodeksa/` | `/edukacija/izrada-etickog-kodeksa/` | Match - bez `-2` (ta varijanta je zasebna savjetodavna usluga) |
| `codupo.hr/osnove-etike-i-integriteta-u-funkciji-uskladenosti/` | `/edukacija/napredne-compliance-vjestine/` | Match - slug naslijeđen ("Osnove etike..."), stvarni naslov stranice je "Napredne Compliance vještine" |
| `codupo.hr/zakon-o-mjerama-ogranicavanja/` | `/edukacija/zastita-dostojanstva-radnika/` | Match - slug naslijeđen ("Zakon o mjerama ograničavanja"), stvarni naslov i sadržaj stranice je "Zaštita dostojanstva radnika" (Zakon o radu čl. 134, imenovanje povjerljivih osoba) |

**Ispravljeno 17. 12. 2026.:** sve ove slugove promijenila baza iz `/edukacije/` u `/edukacija/` (jednina) - ovih 10 postaju zaseban CPT "Edukacija" post svaki (ne `stranica`), razlog i detalji u `docs/SITEMAP.md` i `docs/WORDPRESS.md`.

## Edukacije - Akademija usklađenosti i korporativnog upravljanja (12)

| Stari URL | Novi slug | Napomena |
|---|---|---|
| `codupo.hr/novi-regulatorni-okvir-za-drzavna-poduzeca/` | `/edukacije/compliance-akademija/` (sadržaj stranice) | |
| `codupo.hr/funkcija-uskladenosti-u-drzavnim-poduzecima-od-regulatornog-zahtjeva-do-ucinkovite-funkcije/` | isto | |
| `codupo.hr/integrirano-upravljanje-rizicima-i-compliance-rizicima/` | isto | |
| `codupo.hr/sustav-unutarnjih-kontrola-prema-coso-okviru/` | isto | |
| `codupo.hr/upravljanje-sukobom-interesa/` | isto | |
| `codupo.hr/upravljanje-antikorupcijskim-programom-u-drzavnim-poduzecima/` | isto | |
| `codupo.hr/korporativno-upravljanje-i-compliance-uskladenost-s-kodeksom-korporativnog-upravljanja/` | isto | |
| `codupo.hr/interni-audit-funkcije-uskladenosti/` | isto | |
| `codupo.hr/izvjestavanje-o-uskladenosti-poslovanja-u-drzavnim-poduzecima/` | isto | |
| `codupo.hr/upravljanje-prijavama-nepravilnosti-povredama-etickih-pravila-i-zastitom-dostojanstva-radnika/` | isto | |
| `codupo.hr/upravljanje-uskladenoscu-poslovanja-za-upravu-i-nadzorni-odbor/` | isto | |
| `codupo.hr/integrirano-upravljanje-rizicima-erm-za-upravu-nadzorni-odbor-i-menadzment/` | isto | |

**Ažurirano 12. 12. 2026.:** odluka se promijenila - svih ovih 12 postaje ZASEBAN WordPress post (CPT "Edukacija", vidi `docs/WORDPRESS.md`/`docs/ACF-EDUKACIJE.md`) s vlastitim URL-om (`/edukacija/<slug>/`), ne sadržaj jedne zajedničke stranice. Svaki redak iznad dobiva svoj vlastiti 1:1 redirect na svoj budući post (slug po postu još nije dodijeljen - dodijelit će se kad vlasnik ručno kreira postove u ACF-u). `/edukacije/compliance-akademija/` ostaje zbirna pregledna/filter stranica, bez vlastitog preusmjeravanja sa starog weba (nema stari ekvivalent - nova je stranica).

## Edukacije - Certifikacijski programi (4 područja + 10 stupnjeva + e-learning)

| Stari URL | Novi slug | Napomena |
|---|---|---|
| `codupo.hr/certified-iso-37301-compliance-management-systems/` | `/edukacije/certifikacijski-programi/` (sadržaj) | ISO 37301 područje |
| `codupo.hr/iso-37301/` | isto | Lead Implementer |
| `codupo.hr/lead-auditor/` | isto | Lead Auditor |
| `codupo.hr/foundation/` | isto | Foundation |
| `codupo.hr/certified-iso-37001-anti-bribery-management-systems/` | isto | ISO 37001 područje |
| `codupo.hr/iso-37001-lead-implementer/` | isto | Lead Implementer |
| `codupo.hr/iso-37001/` | isto | Lead Auditor |
| `codupo.hr/iso-37001-foundation/` | isto | Foundation |
| `codupo.hr/certified-iso-31000-risk-management/` | isto | ISO 31000 područje |
| `codupo.hr/iso-31000/` | isto | Lead Risk Manager |
| `codupo.hr/iso-31000-foundation/` | isto | Foundation |
| `codupo.hr/certified-data-protection-officer-2/` | isto | GDPR/DPO područje |
| `codupo.hr/gdpr-certified-data-protection-officer/` | isto | Certified DPO |
| `codupo.hr/gdpr-foundation/` | isto | GDPR Foundation |
| `codupo.hr/summer-e-learning-self-study-certification/` | `/edukacija/e-ucenje-certifikacija/` | Jedina od ove grupe sa zasebnom novom stranicom (CPT post, ne arhiva kategorije) |

**Ažurirano 12. 12. 2026.:** isto kao Akademija gore - svaka od 14 razina (Lead Implementer/Lead Auditor/Foundation/Lead Risk Manager/Certified DPO/GDPR Foundation, redovi s "isto" u stupcu "Novi slug") postaje ZASEBAN post s vlastitim URL-om (`područje`/`razina` su ACF polja na tom postu, ne zasebna stranica za samo "područje"). `/edukacije/certifikacijski-programi/` ostaje zbirna arhiva kategorije. E-learning je jedina stavka ove grupe koja je VEĆ bila planirana kao zasebna stranica - **ispravljeno 17. 12. 2026.:** slug joj se mijenja iz `/edukacije/e-ucenje-certifikacija/` u `/edukacija/e-ucenje-certifikacija/` (jednina) jer i ona postaje CPT "Edukacija" post, isti razlog kao Usklađenost gore.

## Edukacije - In-house edukacije (8, referenca teksta)

| Stari URL | Novi slug | Napomena |
|---|---|---|
| `codupo.hr/riskwork-radionica/` | `/edukacije/in-house-edukacije/` (sadržaj) | |
| `codupo.hr/uloga-uprave-u-funkciji-uskladenosti/` | isto | Compliance@Work |
| `codupo.hr/integritet-u-poslovanju-etika-i-donosenje-odluka/` | **`/edukacija/ljudska-strana-compliancea/`** (ispravljeno 17. 12. 2026.) | Integrity@Work - jedina od ovih 8 koja je dobila vlastiti CPT "Edukacija" post (post 500, draft), vidi `docs/WORDPRESS.md` |
| `codupo.hr/sukob-interesa-darovi-gostoprimstvo-i-druge-pogodnosti/` | isto | Ethics@Work |
| `codupo.hr/deiwork-training/` | isto | DEI@Work |
| `codupo.hr/anti-corruptionwork/` | isto | Anti-corruption@Work |
| `codupo.hr/valueswork/` | isto | Values@Work |
| `codupo.hr/integrityup-training/` | isto | IntegrityUP training |

## Ostalo

| Stari URL | Novi slug | Napomena |
|---|---|---|
| `codupo.hr/plan-edukacija/` | `/edukacije/#kalendar` | Sidro, ne zasebna stranica |
| `codupo.hr/o-nama/` | `/o-nama/` | |
| `codupo.hr/blog/` | `/blog/` | Vidi plan za pravi WP blog u `docs/WORDPRESS.md` - svaka stara objava treba svoj zaseban redirect kad se migrira, nije popisano ovdje |
| `codupo.hr/kontakt/` | `/kontakt/` | |
| `conference.codupo.hr/compliance-konferencija-2027/` | `/konferencija/` ili `/konferencija/konferencija-2027/` | Ovisi hoće li vlasnik raditi zasebne stranice po godini |
| `conference.codupo.hr/compliance-konferencija-2026/` | `/konferencija/prethodne-konferencije/` ili `/konferencija/konferencija-2026/` | |
| `conference.codupo.hr/` | `/konferencija/prethodne-konferencije/` ili `/konferencija/konferencija-2025/` | |
| `codupo.hr/compliance-konferencija-2024/` | `/konferencija/prethodne-konferencije/` ili `/konferencija/konferencija-2024/` | |

## Nije pokriveno ovom tablicom

- Stare pojedinačne objave na `codupo.hr/blog/` - popisat će se kad se pravi WP blog stvarno gradi (`docs/WORDPRESS.md`).
- Stari `USLUGE` izbornik ima dublju ISO-standard-po-standard strukturu (`implementacija/`, `iso-37301-compliance-management-systems/`, `iso-37001-anti-bribery-management-systems/`, `iso-37002-whisteblowing-management-systems/`, `iso-37000-governance/`, `compliance-management/`, `coaching-individual-consulting/`) koja nema čist 1:1 par u novoj, pojednostavljenoj Savjetovanje strukturi od 6 stavki - namjerno NIJE prenesena u ovu tablicu niti u SITEMAP, dosljedno vlasnikovoj ranijoj uputi da se opseg weba gradi po dogovorenoj strukturi, ne po dubini starog weba. Ako vlasnik ipak želi preusmjeriti te stare URL-ove, najbliža nova odredišta su navedena iznad u tablici "Savjetovanje".
