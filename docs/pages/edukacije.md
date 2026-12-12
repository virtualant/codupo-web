# Edukacije (`edukacije.html`)

Status: gotovo (verzija 2). Arhiva: `edukacije-v1.html` (nigdje nepovezana).

Izvor teksta: `/Users/jure/Documents/Projects/Codupo/tekstovi/CODUPO_Edukacije_web_tekstovi_i_dizajn.docx` (strukturni brief - kratka, lako pretraživa glavna stranica, bez puno skrolanja) i `EDUKACIJE.docx` (dovršeni tekstovi po temama).

## Sekcije

1. Page hero: "Znanje koje se primjenjuje..." + mockup tražilice (`.search-row`) + dva CTA gumba ("Pregled edukacija" → `#nacini`, "Kalendar termina" → `#kalendar`).
2. **Odaberite način učenja** (`#nacini`) - četiri `.card-solution`: Otvorene edukacije, Certifikacijski programi, Compliance akademija, In-house edukacije → sve četiri buduće podstranice (`docs/SITEMAP.md`).
3. **Izdvojene edukacije** - tri `.card-event` s najbližim terminima, gumb → `#kalendar` (nema zasebne stranice po edukaciji još).
4. **Kalendar** (`#kalendar`) - 14 stvarnih termina (studeni 2026. do veljača 2027., preuzeto doslovno s codupo.hr/plan-edukacija/), grupirano po mjesecima (`.month-heading`). Prikaz "Lista / Kalendarski prikaz (uskoro)" - samo Lista stvarno postoji. Tematski filtri samo vizualni, bez JS filtriranja (`docs/OPEN-QUESTIONS.md` #8). Linkovi "Prijava"/"Više o programu" vode na `#` (nema podstranica po edukaciji).
5. **PECB certifikacije** - Silver Partner značka + četiri `.card-solution` (ISO 37301, ISO 37001, ISO 31000, GDPR DPO).
6. **In-house edukacije** (`#programi`) - kratak uvod + gumb → `in-house-edukacije.html`, zatim `.inhouse-card` za "Ljudska strana Compliance-a" → `ljudska-strana-compliancea.html`.
7. Mockup prijave na edukaciju (ime, organizacija, e-mail, termin).
8. CTA: "Imate pitanje o terminima ili grupnoj prijavi?"

Novi CSS uzorak: `.search-row`.

## Otvoreno

Pet poveznica (`otvorene-edukacije.html`, `certifikacijski-programi.html`, `compliance-akademija.html`, `in-house-edukacije.html`, `ljudska-strana-compliancea.html`) vode na stranice koje još ne postoje - tekst za sve već gotov u brief dokumentima. Padajući podizbornik u headeru nije izrađen za statičnu verziju (`docs/OPEN-QUESTIONS.md` #17) - WordPress to već rješava pravim izbornikom. Izjave polaznika (#9), kalendarski prikaz i stvarno filtriranje kalendara (#8) ostaju otvoreni.
