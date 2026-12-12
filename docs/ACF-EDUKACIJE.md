# ACF prijedlog za Edukacije (CPT "Edukacija")

Ovo je prijedlog za vlasnikovu RUČNU izradu u ACF-u - ništa ovdje nije kreirano na WordPressu. Polja proizlaze iz stvarnog sadržaja: kalendar na `edukacije.html` (`.card-event`: datum, trajanje, format, vrijeme, cijena, oznaka), `docs/SITEMAP.md` (Usklađenost/Akademija/Certifikacijski/In-house), i certifikacijska područja/razine iz iste datoteke. Vidi `docs/WORDPRESS.md` odjeljak "Edukacije" za CPT/taksonomiju i tko gradi što.

## Zajednička ACF grupa "Edukacija - osnovno" (sve kategorije)

| Naziv polja | field_name | Tip | Obavezno | Kategorije |
|---|---|---|---|---|
| Kratki opis (za karticu) | `opis_kratki` | Text/Textarea | Da | sve |
| Puni opis programa | `opis_puni` | WYSIWYG Editor | Da | sve |
| Oznaka/tag na kartici (npr. "Državna poduzeća", "Sukob interesa") | `oznaka_tag` | Text | Ne | sve |
| **Termini** (repeater, vidi niže) | `termini` | Repeater | Da (osim In-house, vidi napomenu) | Usklađenost, Akademija, Certifikacijski |
| Tekst CTA gumba (zadano "Prijava") | `cta_tekst` | Text | Ne | sve |
| CTA odredište | `cta_url` | URL ili Page Link | Ne | sve |

### Sub-polja repeatera `termini`

| Naziv polja | field_name | Tip | Obavezno |
|---|---|---|---|
| Datum početka | `datum_pocetka` | Date Picker | Da |
| Datum završetka (prazno = jednodnevno) | `datum_zavrsetka` | Date Picker | Ne |
| Vrijeme (npr. "09:00 do 15:00 h") | `vrijeme` | Text | Ne |
| Format | `format` | Select: online / uživo / hibridno | Da |
| Jezik | `jezik` | Select: HR / EN | Da |
| Cijena | `cijena` | Number | Da |
| Napomena uz cijenu (npr. "+ PDV") | `cijena_napomena` | Text | Ne |
| Status prijave | `status_prijave` | Select: otvorene / zatvorene / popunjeno | Da |

Stvaran primjer koji je ovo oblikovao: "Certified ISO 37301 ... Lead Implementer (IN ENGLISH)" 2.-5. 11. i "Certified ISO 37301 ... Lead Implementer" (bez IN ENGLISH) 9.-12. 11. - isti program, dva termina koji se razlikuju samo po datumu i jeziku. Zato `jezik` i `format` žive na razini termina, ne na razini programa.

## ACF grupa "Edukacija - certifikacija" (location rule: Kategorija edukacije = Certifikacijski programi)

| Naziv polja | field_name | Tip | Obavezno |
|---|---|---|---|
| Područje | `podrucje_certifikacije` | Select: ISO 37301 / ISO 37001 / ISO 31000 / GDPR-DPO | Da |
| Razina | `razina_certifikacije` | Select: Lead Implementer / Lead Auditor / Foundation / Lead Risk Manager / Certified DPO / GDPR Foundation | Da |
| PECB akreditacija | `pecb_akreditacija` | True/False | Ne |

## Napomena za kategoriju "Programi in-house"

In-house programi na starom i statičnom webu rade kroz "Zatražite ponudu", ne kroz fiksne javne termine - `termini` repeater za ovu kategoriju vjerojatno nije potreban (ili ostaje prazan). Umjesto toga dovoljan je `cta_tekst`/`cta_url` koji vodi na kontakt/upit. Odluka ostaje na vlasniku pri ručnoj izradi - ako se in-house ipak nudi s fiksnim terminima, isti repeater se može uključiti i tu.

## Modeliranje više termina iste edukacije: repeater vs. zaseban post

**Preporuka: repeater (`termini`) na JEDNOM postu po programu**, ne zaseban post po terminu.

Razlog: ranija odluka (vidi `docs/WORDPRESS.md`/`docs/SITEMAP.md`) je da svaki program (npr. "Upravljanje sukobom interesa", "ISO 37301 Lead Implementer") dobiva TOČNO JEDAN URL/post, radi čistoće strukture i SEO-a (nema gotovo-identičnih dupliciranih stranica za svaki termin). Repeater to izravno podržava - jedan post, više redova s datumom/cijenom/jezikom/statusom.

**Utjecaj na kalendar:** Elementor Pro Loop Grid nativno upitava POSTOVE (po CPT-u/taksonomiji), ne pod-retke repeatera unutar jednog posta - prikaz "svaki termin kao zasebna kartica, kronološki, grupirano po mjesecu" (kakav kalendar ima danas) ne može se izgraditi kao čist native Loop Grid upit nad repeaterom bez dodatnog koraka. Dvije opcije za taj korak, obje izvan čistog Elementor Loop Grid-a:
1. Mala, zasebna PHP logika (ne Elementor HTML widget na stranici, nego pozadinska WP_Query/REST logika) koja "spljošti" repeater retke svih objavljenih programa u jedan kronološki popis za kalendar prikaz. Ovo NIJE isto što i "HTML widget s ručnim CSS/JS" iznimka iz `docs/WORDPRESS.md` - to je backend upit, ne front-end stil/markup, pa ne krši "bez stylesheeta/HTML widgeta" pravilo koje se odnosi na vizualni sloj.
2. Alternativa ako se repeater pokaže nezgodnim: zaseban post PO TERMINU (datumu), uz drugo, ne-hijerarhijsko polje/taksonomiju "Program" koja grupira termine istog programa radi eventualnog "povezani termini" prikaza. Ovo se prirodno uklapa u native Loop Grid (upit po datumu, kategoriji), ali narušava odluku "jedan post po programu" i uvodi blago dupliciranje polja (opis, oznaka) po svakom terminu.

Preporuka ostaje opcija 1 (repeater + mala backend logika za kalendar), uz jasnu napomenu vlasniku da taj dio kalendara neće biti čisti "povuci-spusti" Loop Grid nego treba custom upit - manji, jednokratni razvojni zadatak, ne ponavljajući posao po stranici.
