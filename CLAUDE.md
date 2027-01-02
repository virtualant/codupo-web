# CODUPO Compliance, novi web

CODUPO Compliance (CODUPO d.o.o., Zagreb) savjetuje i educira organizacije u području usklađenosti, etike, integriteta i antikorupcije. Radimo novi web u tri paralelna sustava: statična HTML/CSS verzija (ovaj repozitorij), Claude Design canvas (vizualni pregled, ručno sinkroniziran) i stvarna WordPress/Elementor izrada. Publika su uprave, compliance officeri, pravni odjeli, HR, interna revizija, državna poduzeća i javni sektor. Sadržaj se preuzima sa https://codupo.hr/ ili dobiva izravno od vlasnika - ne izmišljamo činjenice, brojke, cijene ni datume (osim gdje je vlasnik izričito odobrio iznimku, vidi `docs/pages/blog.md`).

## Pravila pisanja teksta

- Hrvatski jezik, kao da piše čovjek: kratko i konkretno.
- Bez em crtica (-) bilo gdje - ni u tekstu, ni u kodu, ni u dokumentaciji. Za raspone "do" ili obična crtica.
- Bez lorem ipsuma, placeholder teksta i floskula ("unlock", "elevate", "nije samo X nego Y" i hrvatski ekvivalenti).
- Ne izmišljamo činjenice. Nedostaje li podatak, pitamo vlasnika ili ga upisujemo u `docs/OPEN-QUESTIONS.md`.

## Koju datoteku čitati

| Zadatak | Datoteka |
|---|---|
| Bilo koji rad na statičnoj HTML/CSS stranici (pravila, tokeni, uzorci, mapa stranica, testiranje) | `docs/STATIC.md` |
| Rad na konkretnoj gotovoj stranici (sekcije, izvor teksta, otvorena pitanja te stranice) | `docs/pages/<stranica>.md` |
| Bilo koji rad u WordPressu/Elementoru (specifikacija, Custom CSS iznimka, status, tehnički nalazi) | `docs/WORDPRESS.md` |
| Koje Elementor globalne varijable/klase već postoje prije stvaranja nove | `docs/ELEMENTOR-GLOBALS.md` |
| Struktura cijelog weba, koja je stavka stranica/sidro/grupa | `docs/SITEMAP.md` |
| Što treba pitati vlasnika prije nastavka | `docs/OPEN-QUESTIONS.md` |
| Povijest izmjena, kronološki | `docs/CHANGELOG.md` |

## Pravila štednje tokena

- Čitaj samo datoteke iz `docs/` koje trenutni zadatak treba, prema tablici gore. Ne čitaj sve odjednom.
- Jedna stranica po sesiji. Na kraju ažuriraj status u `docs/WORDPRESS.md` (post ID) ili `docs/STATIC.md` (status) i datoteku te stranice, upiši kratak `docs/CHANGELOG.md` unos (najviše 3-5 redaka), predloži vlasniku `/clear`.
- Ne čitaj cijeli `css/styles.css` - grep-aj samo klase koje trebaju.
- Ne izlistavaj ponovno Elementor globalne varijable/klase preko Novamire - koristi `docs/ELEMENTOR-GLOBALS.md`, nove upisuj tamo.
- Velike odgovore alata (sheme widgeta, revizije, cijeli Elementor JSON) radi kroz forkani agent, u glavni kontekst vraćaj samo zaključak.
- Elementor izmjene ciljaj po ID-ju elementa, više sitnih izmjena grupiraj u jedan poziv.
- Snimke zaslona samo za završnu provjeru stranice ili kad vlasnik traži.
- `docs/CHANGELOG.md` unosi su sažeti: što i zašto, bez dnevnika debugiranja. Tehnički nalaz koji vrijedi ubuduće ide u `docs/WORDPRESS.md` ili `docs/STATIC.md`, ne u changelog.

## Radni dogovor

- Ne radimo nove stranice (statične ni WordPress) bez izričitog dopuštenja vlasnika - jednu po jednu ili u dogovorenim skupinama.
- Ne radimo git commit ni push sami - vlasnik je jedini koji radi na repozitoriju i sam upravlja commitovima. Snimke zaslona i provjera pravila i dalje da, samo bez git koraka na kraju.
- Ulazne animacije se dodaju samo kad Jure to izričito zatraži, i isključivo preko globalnih animacijskih varijabli/klasa iz `docs/ELEMENTOR-GLOBALS.md` (odjeljak "Ulazne animacije"), nikad hardcodiranim vrijednostima. Ako globalna ne pokriva potrebu, javi i predloži novu.
- U WordPressu, Novamira AI odobrenja (WP admin → Novamira → AI Activity) su vlasnikova odluka - nikad se ne odobravaju/odbijaju samostalno u njegovo ime.
