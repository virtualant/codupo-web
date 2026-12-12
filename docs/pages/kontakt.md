# Kontakt (`kontakt.html`)

Status: gotovo.

Izvor teksta: vlasnikov tekst dan izravno u chatu (adresa, e-mail, telefon, OIB, MBS, upis u sudski registar, temeljni kapital, IBAN), uz staru stranicu https://www.codupo.hr/kontakt/ samo kao strukturna referenca (obrazac za upit), ne izvor teksta.

## Sekcije

1. Page hero (`.page-hero-kontakt`, Artlist mesh pozadina s ikonama poruke/telefona/chata/lokacije): "Razgovarajmo o potrebama vaše organizacije". `<site-header>` bez `active` atributa (Kontakt je zaseban gumb, nije u `NAV_ITEMS`).
2. Dvostupčani `.split`:
   - Lijevo: `.meta-list` s ikonama (adresa, telefon, e-mail, LinkedIn), `.note-box` s pravnim podacima tvrtke.
   - Desno: `.form-card` s mockup obrascem (ime, e-mail, predmet, poruka, checkbox "Nisam robot", poveznica na Politiku privatnosti → `#`, stranica još ne postoji), gumb "Pošaljite poruku" (`type="button"`), `.mockup-tag`.
3. "Lokacija" - adresa + gumb "Otvori u Google kartama" (vanjska poveznica, bez iframea).

Nema `.cta-band` trake (stranica je sama odredište za CTA) ni FAQ sekcije (nije bilo potvrđenih odgovora o trajanju/besplatnosti uvodnog razgovora - nije izmišljeno).

Novi CSS uzorci: `.form-card`, `.mockup-textarea`/`.mockup-check-row`/`.mockup-consent`, `.meta-icon`, `.link-plain`.
