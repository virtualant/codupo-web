# Footer (Theme Builder site part)

## Footer 2 (stari footer, rezerva)

- Post ID `143`, tip `footer`, `elementor_library`. Preimenovan 30. 12. 2026. iz "CODUPO Footer" u "Footer 2".
- Uvjet prikaza u trenutku preimenovanja: `include/general` (cijeli site), status `publish`. 30. 12. 2026. nakon aktivacije 977 uvjeti uklonjeni: objavljen, ali neaktivan (rezerva).
- `_elementor_data` 12.383 znakova. Nije brisan ni mijenjan, samo naslov.

### Zatečeni sadržaj (ID elementa, tekst, link)

Glavni dio (`9ec749ab` > `5e58059`):

- O nama blok (`c0d7659b`): logo `2d68d2e1` (e-image, attachment `132`, `CK-codupo-V.png`, 630x213 PNG, na pločici `880753a`), tekst `ea19c3ae`: "Savjetovanje i edukacije u području usklađenosti, etike, integriteta i antikorupcije. Iz Zagreba radimo s organizacijama u devet zemalja."
- Newsletter (`c9e43700`, mockup, ne šalje podatke): oznaka `ec751d81` "Mockup obrasca, ne šalje podatke", naslov `132e1cfd` "Newsletter o propisima, ISO normama i terminima edukacija", lažno polje `e5930f9b` s tekstom "vaša@email.adresa", gumb `8159bd1c` "Prijava" (bez linka).
- Stupac "Rješenja" (`f098beea`): IntegrityUP `/rjesenja/#integrityup`, ComplianceUP `/rjesenja/#complianceup`, VoiceUP `/voiceup/`, IntegrityLine `/integrityline/`.
- Stupac "CODUPO" (`6735a63b`): Edukacije `/edukacije/`, Savjetovanje `/savjetovanje/`, Konferencija `/konferencija/`, Blog i novosti `/blog-i-novosti/`, O nama `/o-nama/`.
- Stupac "Kontakt" (`7379f9fe`): CODUPO d.o.o., Kutnjački put 15, HR-10000 Zagreb, +385 1 3862 961 (`tel:+38513862961`), info@codupo.hr (`mailto:info@codupo.hr`), OIB 39562727688.

Donja traka (`b338c5c0` > `68e851ed`): "© 2026 CODUPO d.o.o. Sva prava pridržana.", Politika privatnosti `#`, Korištenje kolačića `#`.

Ikone: nema ih (ni uz kontakt ni društvene mreže). Društvenih mreža nema.

Globalne klase: `footer-*`, `newsletter*`, `field-input` (popis u `docs/ELEMENTOR-GLOBALS.md`).

## Novi footer "CODUPO Footer" (po uzoru na PECB)

- Post ID `977`, tip `footer`. Status: **objavljen i aktivan, `include/general`** (30. 12. 2026., uz vlasnikovo odobrenje). Točka povratka prve izrade: revizija 1003.

Struktura (odozgo):

1. Gornja traka `825883a7` (`ft-topbar`, `c-ink-soft`): mali izbornik `1f70fe43` (Edukacije, Savjetovanje, Konferencija, Blog i novosti, O nama; premješten iz starog stupca "CODUPO", skriven na mobitelu) i newsletter `91180f0d` (atomic `e-form`: oznaka "Pretplatite se na newsletter" (manja, `fs-xs`, iznad polja; vlasnik promijenio tekst 30. 12. 2026.), e-mail polje `newsletter-email`, gumb "→"; bez akcija, vidi `docs/OPEN-QUESTIONS.md` #54).
2. Glavni dio `86973e15` (`ft-main`, `c-ink`), mreža `d986bd54` 2 stupca na desktopu, 1 na tabletu i mobitelu. Lijevi stupac `30eff94a` (`ft-col-left`): logo `6eaede4a` (bijeli PNG, attachment 976, `ft-logo`, visina `ft-logo-h` 4.5rem) iznad teksta o nama `1f116570` (tekst iz starog footera, veličina običnog teksta `fs-base`, `c-white-80`). Desni stupac `c33b0f10` (`ft-col-right`): stupci `7bb7a07f` (Rješenja s 4 linka, Kontakt: CODUPO d.o.o., adresa, OIB) i kontakt `688d6620` (linija, telefon `tel:+38513862961`, e-mail `mailto:info@codupo.hr` s ikonama).
   Izmjena 30. 12. 2026. (vlasnik): tekst o nama više nije veliki slogan nego obični tekst, logo je premješten iznad njega i uvećan.
3. Donja traka `22df0ac9` (`ft-bottom`, `c-ink-deep`): copyright, Politika privatnosti `#`, Korištenje kolačića `#`, LinkedIn (iz headera, novi tab).

Tablet (30. 12. 2026., vlasnik): gornja traka u jednom redu, izbornik lijevo s visinom jednog reda (`tap-min`, `overflow: hidden`), pa se linkovi koji ne stanu ne prikazuju (na 768 px skriven je "O nama"), newsletter desno širine `ft-newsletter-w`; na mobitelu izbornik skriven, newsletter preko cijele širine. Redovi stupca Kontakt imaju `ft-tap` kao linkovi, pa je razmak u oba stupca jednak (44 px na tabletu i mobitelu).

Snimke: `docs/assets/screens/footer-1280.jpg`, `footer-820.jpg`, `footer-375.jpg`. Svi linkovi na 820 i 375 visoki 44 px, bez prelijevanja.
