# ACF prijedlog za Edukacije (CPT "Edukacija") - samo besplatni ACF

Ovo je prijedlog za vlasnikovu RUČNU izradu u ACF-u (ili uvoz gotove JSON datoteke, vidi dno) - ništa ovdje nije kreirano na WordPressu. Vidi `docs/WORDPRESS.md` odjeljak "Edukacije" za CPT/taksonomiju i tko gradi što.

**Ažurirano 16. 12. 2026. (v2) - prilagođeno besplatnom ACF-u (bez ACF PRO).** Vlasnik koristi samo besplatnu verziju: Repeater, Flexible Content, Gallery, Clone i Options Page NISU dostupni. Promjene u odnosu na prethodnu verziju (koja je pretpostavljala ACF PRO):

- **`termini` nije više repeater** - postaje zaseban CPT "Termin" (vidi niže), s Post Object poljem natrag na Edukaciju.
- **Komentari polaznika nisu više repeater** - tri fiksna tekstualna polja `komentar_1`/`komentar_2`/`komentar_3` izravno na Edukaciji, neobavezna, prazna polja se skrivaju u predlošku preko Display Conditions.
- **Glavni opis/uvod edukacije ide u standardni WordPress sadržaj posta (post_content)**, ne u ACF polje - radi WordPress pretrage (nativna pretraga indeksira `post_title`/`post_content`, ne ACF meta polja).
- **Program edukacije i ishodi učenja ostaju WYSIWYG polja** (nabrajanje/lista kroz standardni WP editor), kao i ranije - WYSIWYG Editor je besplatan ACF tip polja, nije Pro.
- **Certifikacijsko područje je taksonomija** (odluka donesena ovom porukom, vidi `docs/OPEN-QUESTIONS.md`), ne ACF select polje - dodjeljuje se kroz standardni WP meni za taksonomiju, ne kroz ACF polje.
- Relationship, Post Object, Select, Taxonomy, Image, File, WYSIWYG, True/False, Date Picker, Text, Textarea, Number, URL - svi ovi tipovi polja su besplatni, nisu dirani.

Ranija verzija (16. 12. 2026., v1) je bila prilagođena prema stvarnoj strukturi stranica na `codupo.hr` (provjereno uživo, ne izmišljeno): `/iso-37301/` (Certifikacijski), `/riskwork-radionica/` (In-house), `/funkcija-pracenja-uskladenosti-2/` (Usklađenost), `/upravljanje-sukobom-interesa/` (Akademija). Ti nalazi (cijena/format na razini programa, anonimni komentari, itd.) ostaju vrijediti - mijenja se samo MEHANIZAM polja (repeater → CPT/fiksna polja), ne sadržajna logika.

## CPT "Edukacija" i taksonomije

Jedan CPT "Edukacija" (slug `edukacija`) + dvije taksonomije:

- **"Kategorija edukacije"** (nepromijenjeno) - 4 terma: Usklađenost, Akademija usklađenosti, Certifikacijski programi, Programi (in-house).
- **"Certifikacijsko područje"** (nova, odluka 16. 12. 2026.) - termi: ISO 37301, ISO 37001, ISO 31000, GDPR. Relevantna samo za postove u kategoriji "Certifikacijski programi", ali kao taksonomija je tehnički dostupna na svakoj Edukaciji - predložak postavlja vidljivost preko Display Conditions po "Kategorija edukacije", ne preko same taksonomije.

## Glavni opis (post_content, ne ACF polje)

"Uvod / zašto sudjelovati" - glavni opisni tekst edukacije - piše se izravno u standardni WordPress uređivač sadržaja (Gutenberg/Classic, isto polje gdje ide tekst svake stranice/posta), NE u zasebno ACF polje. Razlog: WordPress-ova ugrađena pretraga po defaultu pretražuje `post_title` i `post_content`, ne ACF meta polja - stavljanjem glavnog opisa u sadržaj posta, edukacije postaju pronalažive kroz pretragu na webu.

Elementor predložak dohvaća ovaj tekst standardnim "Post Content" / "The Content" dinamičkim widgetom, ne ACF poljem.

## CPT "Predavač"

Zaseban CPT, ne polja na Edukaciji - omogućuje ponovnu upotrebu istog predavača na više edukacija bez prepisivanja biografije.

| Naziv polja | field_name | Tip | Obavezno |
|---|---|---|---|
| Ime i prezime | `ime_prezime` | Text | Da |
| Titula | `titula` | Text (npr. "dr. sc.") | Ne |
| Funkcija/uloga | `funkcija` | Text | Ne |
| Fotografija | `fotografija` | Image | Da |
| Biografija | `biografija` | WYSIWYG Editor | Da |

Napomena uz "Funkcija/uloga": na stvarnim stranicama ovo polje nosi različite stvari ovisno o predavaču/edukaciji - ponekad poslovni naslov ("Head of Compliance"), ponekad stručna kvalifikacija ("CCEP-I"). Slobodan tekst, ne Select.

### Veza Edukacija → Predavač

| Naziv polja | field_name | Tip | Obavezno | Kategorije |
|---|---|---|---|---|
| Predavač(i) | `predavac` | Relationship → CPT "Predavač" (dopustiti više od jednog zbog mogućih co-teaching slučajeva) | Ne | sve |

Relationship je besplatan tip polja (nije ACF PRO). Ne obavezno jer provjereni in-house primjer (`riskwork-radionica`) uopće ne navodi predavača javno (vjerojatno se dogovara po klijentu).

## CPT "Termin" (zamjena za repeater - besplatni ACF nema Repeater)

Zaseban CPT umjesto repeatera. Svaki termin edukacije je zaseban post tipa "Termin", povezan natrag na svoj program preko Post Object polja. Ne treba vlastitu javnu URL stranicu - vidi napomenu o vidljivosti niže.

| Naziv polja | field_name | Tip | Obavezno |
|---|---|---|---|
| Edukacija (program na koji se termin odnosi) | `edukacija` | Post Object → CPT "Edukacija" | Da |
| Datum početka | `datum_pocetka` | Date Picker | Da |
| Datum završetka (prazno = jednodnevno) | `datum_zavrsetka` | Date Picker | Ne |
| Vrijeme (npr. "09:00 do 15:00 h") | `vrijeme` | Text | Ne |
| Jezik predavanja za ovaj termin | `jezik_predavanja` | Select: HR / EN | Da |
| Status prijave | `status` | Select: otvorene / zatvorene / popunjeno | Da |
| Poveznica edukacije (keš) | `edukacija_link_cache` | URL, readonly | Ne (automatski) |
| Format (keš) | `format_cache` | Select: online / uživo / hibridno, readonly | Ne (automatski) |
| Cijena (keš) | `cijena_cache` | Number, readonly | Ne (automatski) |
| Napomena uz cijenu (keš) | `cijena_napomena_cache` | Text, readonly | Ne (automatski) |

**Dopuna 16. 12. 2026.:** zadnja četiri polja su keš kopije s povezane Edukacije, popunjava ih isključivo snippet "CODUPO: sinkronizacija termina" (vidi `docs/WORDPRESS.md`), nikad se ne upisuju ručno. `format_cache`/`cijena_cache`/`cijena_napomena_cache` dodani jer Elementorov ACF dynamic tag ne može pročitati polje preko Post Object veze (`edukacija`) - kartica termina treba lokalnu kopiju. `trajanje` i `predavac` namjerno NISU keširani - ne pojavljuju se ni na jednoj `card-event` kartici u statičnom dizajnu.

Post Object je besplatan tip polja. Stvaran primjer koji je ovo oblikovao: "Certified ISO 37301 ... Lead Implementer" 2.-5. 11. 2026. (engleski jezik) i isti program 9.-12. 11. 2026. (hrvatski jezik) - isti program, dva termina koji se razlikuju samo po datumu i jeziku predavanja, dok je cijena ista za oba (zato `cijena`/`format` ostaju na razini Edukacije, ne na Terminu - vidi niže).

### Kategorija edukacije na Terminu: automatska sinkronizacija (korak 5, planirano)

**Ispravka 16. 12. 2026.:** "Kategorija edukacije" na Terminu NE postavlja se ručno pri unosu termina. Postavlja se AUTOMATSKI kroz sync snippet, planiran kao budući "korak 5" izgradnje - taj snippet još nije napisan u ovoj sesiji (vlasnik je samo najavio da će taj korak postojati). Dok snippet ne postoji, ne pretpostavljati da je kategorija na Terminu točna bez provjere.

### Vidljivost CPT-a "Termin"

CPT "Termin" treba biti postavljen kao **ne-javan** (`public = false` ili barem `publicly_queryable = false`, bez `has_archive`) - termini nemaju vlastitu smislenu pojedinačnu stranicu niti arhivu, postoje samo kao podaci koje predlošci Edukacije i kalendara dohvaćaju upitom. Admin UI (popis u wp-adminu za unos) ostaje uključen.

### Kako se termini prikazuju bez repeatera

- **Na pojedinačnoj stranici Edukacije**: Elementor Pro Loop Grid/Loop Item upit nad CPT-om "Termin", filtriran "Meta Query: `edukacija` jednako Trenutni post ID" (dinamička vrijednost), sortirano po `datum_pocetka` uzlazno. Ovo je nativna Elementor Pro mogućnost (Query Builder → Meta Query s dinamičkom vrijednosti "Current Post ID"), ne treba custom kod.
- **Kalendar/"najbliži termini" na Naslovnoj**: Loop Grid upit nad CPT-om "Termin" (svi programi), sortirano po `datum_pocetka` uzlazno, bez filtra po Edukaciji - prikazuje "naziv programa (iz povezanog posta) + datum + jezik" za svaki nadolazeći termin. Također nativno, bez custom PHP-a.

Ovo je jednostavnije od ranijeg prijedloga (repeater + custom backend upit za kalendar) - prelaskom na CPT, kalendar i "termini na stranici edukacije" rade kao dva obična native Loop Grid upita s različitim filterom/opsegom, bez ikakvog dodatnog razvoja.

## Zajednička ACF grupa "Edukacija - osnovno"

| Naziv polja | field_name | Tip | Obavezno | Kategorije |
|---|---|---|---|---|
| Kratki opis (za karticu/Loop Item) | `opis_kratki` | Text/Textarea | Da | sve |
| Oznaka/tag na kartici (npr. "Državna poduzeća") | `oznaka_tag` | Text | Ne | sve |
| Program edukacije (cjeline/teme) | `program` | WYSIWYG Editor | Da za Usklađenost/Akademija, Ne za Certifikacijski/In-house (vidi napomenu) | sve |
| Ciljana publika (kome je namijenjeno) | `ciljana_publika` | WYSIWYG Editor | Da | sve |
| Ishodi učenja | `ishodi` | WYSIWYG Editor | Da | sve |
| Format | `format` | Select: online / uživo / hibridno | Da | Usklađenost, Akademija, Certifikacijski (Ne za In-house) |
| Trajanje (npr. "4 sata, 9:00-13:00h", "2 dana") | `trajanje` | Text | Da (Ne/informativno za In-house, vidi napomenu) | sve |
| Cijena | `cijena` | Number | Da | Usklađenost, Akademija, Certifikacijski (Ne za In-house) |
| Napomena uz cijenu (npr. "+ PDV") | `cijena_napomena` | Text | Ne | Usklađenost, Akademija, Certifikacijski |
| Predavač(i) | `predavac` | Relationship (vidi gore) | Ne | sve |
| Komentar polaznika 1 | `komentar_1` | Textarea | Ne | sve |
| Komentar polaznika 2 | `komentar_2` | Textarea | Ne | sve |
| Komentar polaznika 3 | `komentar_3` | Textarea | Ne | sve |
| Tekst CTA gumba | `cta_tekst` | Text | Ne | sve (zadano "Prijava" za Usklađenost/Akademija/Certifikacijski, "Zatražite ponudu" za In-house - vidi napomenu) |
| CTA odredište | `cta_url` | URL ili Page Link | Ne | sve |

Napomena: `program`/`ciljana_publika`/`ishodi` su WYSIWYG Editor polja upravo zato da program i ishodi mogu biti oblikovani kao nabrajanje (lista) u standardnom uređivaču, bez custom koda - WYSIWYG je besplatan ACF tip polja.

Termini više nisu polje na Edukaciji (vidi CPT "Termin" gore).

### Napomena: `program` nije posvuda vidljiv kao zaseban odjeljak

Provjereno uživo: Usklađenost (`funkcija-pracenja-uskladenosti-2`) i Akademija (`upravljanje-sukobom-interesa`) imaju jasan odjeljak "Program edukacije:" s nabrajanjem cjelina. Certifikacijski primjer (`iso-37301`) i In-house primjer (`riskwork-radionica`) NEMAJU takav zaseban odjeljak - sadržaj koji bi tu išao je uklopljen u glavni opis (post_content) ili pokriven s "Opis radionice". Polje ostaje dostupno za sve kategorije (može se popuniti ako god treba), samo obaveznost razlikuje.

### Napomena: `trajanje` kod In-house

Provjereni in-house primjer ne prikazuje javno trajanje/cijenu/format (vjerojatno se dogovara po klijentu u ponudi) - polje `trajanje` ostaje dostupno i za In-house kao interna napomena, ali nije obavezno niti nužno prikazano na stranici.

### Napomena: zadani CTA tekst po kategoriji

`cta_tekst` je slobodno polje bez logike, ali predložak (Elementor Single) treba postaviti RAZLIČIT placeholder/zadanu vrijednost ovisno o kategoriji ako polje ostane prazno: "Prijava" za Usklađenost/Akademija/Certifikacijski, "Zatražite ponudu" za In-house (vlasnikov izričiti zahtjev).

### Napomena: `komentar_1`/`komentar_2`/`komentar_3`

Tri fiksna, neobavezna tekstualna polja umjesto repeatera (besplatni ACF nema Repeater). U predlošku se svako prazno polje potpuno skriva kroz Elementor Display Conditions (ne prikazuje se prazan okvir) - ako edukacija ima samo 1 ili 2 komentara, ostatak jednostavno izostaje iz prikaza. Provjereno uživo (`iso-37301`, `funkcija-pracenja-uskladenosti-2`): komentari su kratki, ANONIMNI citati (bez imena/organizacije polaznika), pa polja ne trebaju sub-polja za ime/organizaciju - samo tekst citata.

Ako se u budućnosti pokaže potreba za više od 3 komentara po edukaciji ili za ponovnu upotrebu komentara na drugim stranicama (npr. zajednička "Što kažu polaznici" sekcija na Naslovnoj), razmotriti zaseban CPT "Komentar polaznika" - trenutno nepotrebno jer stvaran sadržaj ne pokazuje tu potrebu.

## ACF grupa "Edukacija - certifikacija" (location rule: Kategorija edukacije = Certifikacijski programi)

| Naziv polja | field_name | Tip | Obavezno |
|---|---|---|---|
| Naziv vjerodajnice | `naziv_vjerodajnice` | Text (npr. "PECB certificirani ISO 37301 Compliance Management Systems - Lead Implementer") | Da |
| Razina | `razina_certifikacije` | Select: Lead Implementer / Lead Auditor / Foundation / Lead Risk Manager / Certified DPO / GDPR Foundation | Da |
| PECB akreditacija | `pecb_akreditacija` | True/False | Ne |
| Jezik materijala i ispita | `jezik_materijala_ispita` | Select: HR / EN | Da |
| Mjesto polaganja ispita (npr. "Zagreb ili online") | `mjesto_ispita` | Text | Ne |
| Što cijena uključuje | `cijena_ukljucuje` | Textarea ili WYSIWYG (lista stavki) | Da |
| PDF brošura programa | `brosura_pdf` | File | Ne |

Certifikacijsko područje (ISO 37301/ISO 37001/ISO 31000/GDPR) **nije ovdje kao polje** - dodjeljuje se kroz taksonomiju "Certifikacijsko područje" (standardni WP metabox za taksonomiju na edit-ekranu posta), vidi gore.

Svi stavovi u ovoj tablici potvrđeni izravno na `codupo.hr/iso-37301/`: "PECB certificirani ISO 37301 ... Lead Implementer" (vjerodajnica), "Mogućnost polaganja ispita u Zagrebu ili online" (mjesto_ispita), "Predavanja su na hrvatskom jeziku, materijali i ispit na engleskom jeziku" (jezik_materijala_ispita - KONSTANTAN za program, za razliku od termin-razinskog `jezik_predavanja` koji se razlikuje PO terminu), "Cijena uključuje materijale, ispit, certifikaciju i održavanje certifikata u prvoj godini" (cijena_ukljucuje), "Zavirite u BROŠURU PROGRAMA!" (brosura_pdf).

Napomena uz `naziv_vjerodajnice`: tekst se može i automatski sastaviti u predlošku od "PECB certificirani" + termin taksonomije "Certifikacijsko područje" + `razina_certifikacije`, ali ostaje kao slobodno polje zbog mogućih razlika u formulaciji između certifikacijskih tijela/razina.

## Napomena za kategoriju "Programi in-house"

In-house programi rade kroz "Zatražite ponudu", ne kroz fiksne javne termine - CPT "Termin"/`cijena`/`format` za ovu kategoriju NISU korišteni (potvrđeno na `riskwork-radionica`: stranica ne prikazuje javno ni cijenu ni termin ni format, samo opis/ishode/ciljanu publiku i kontakt poziv). `cta_tekst` zadano "Zatražite ponudu", `cta_url` vodi na kontakt/upit.

## Certifikacijsko područje: taksonomija (odluka doneseno 16. 12. 2026.)

**Odluka: taksonomija**, ne ACF select polje. Omogućuje native Elementor Pro Loop Grid filter (dropdown/tabovi "Prikaži samo ISO 37001" bez custom koda) i automatsku arhivsku stranicu po području ako ikad zatreba, isto kao postojeća "Kategorija edukacije".

Napomena: treba paziti da se "Kategorija edukacije" (glavna grupa: Usklađenost/Akademija/Certifikacijski/In-house) i "Certifikacijsko područje" (pod-grupa SAMO unutar Certifikacijski programi) ne pomiješaju u izborniku/filterima - dvije odvojene taksonomije, prikazuju se odvojeno u wp-adminu i u predlošku.

Ovim je riješeno `docs/OPEN-QUESTIONS.md` #28.

## Modeliranje "komentara polaznika": tri fiksna polja (odluka doneseno 16. 12. 2026.)

**Odluka: tri fiksna tekstualna polja** `komentar_1`/`komentar_2`/`komentar_3` na postu Edukacije (vidi tablicu gore), ne repeater (nije dostupan u besplatnom ACF-u) niti zaseban CPT. Razlog: stvaran sadržaj na `codupo.hr` pokazuje najviše dva do tri kratka anonimna citata po edukaciji, bez potrebe za ponovnom upotrebom na drugim stranicama - tri fiksna polja pokrivaju to bez dodatnog administrativnog koraka (zaseban post po komentaru).

Ovim je riješeno `docs/OPEN-QUESTIONS.md` #29.

## Elementor predlošci (planirano)

- **Jedan Single predložak za Usklađenost + Akademija + Certifikacijski programi**, s uvjetnim (Display Conditions) sekcijama za certifikacijska polja (`naziv_vjerodajnice`/`razina_certifikacije`/`jezik_materijala_ispita`/`mjesto_ispita`/`cijena_ukljucuje`/`brosura_pdf` + taksonomija "Certifikacijsko područje") - prikazuju se samo kad je Kategorija edukacije = Certifikacijski programi. Isti predložak skriva prazna `komentar_1`/`komentar_2`/`komentar_3` polja pojedinačno.
- **Zaseban Single predložak za In-house** - bez termini/cijena/format sekcija, CTA "Zatražite ponudu".
- Jedan Loop Item (kartica za preglede, upit nad CPT-om "Edukacija"), kalendar + "najbliži termini" na Naslovnoj kao Loop Grid nad CPT-om "Termin" po `datum_pocetka`, "Termini" sekcija na pojedinačnoj Edukaciji kao Loop Grid nad CPT-om "Termin" filtriran Meta Query po trenutnom postu (vidi gore), pregledne stranice Usklađenost/Akademija/Certifikacije/In-house kao Loop Grid filtriran po kategoriji.

## Uvoz kroz ACF → Tools → Import

Generirana datoteka `docs/acf-import.json` (uz ovaj dokument, u istom direktoriju) sadrži CPT-ove "Edukacija" (rewrite slug `edukacija`), "Termin" (ne-javan), "Predavač", taksonomije "Kategorija edukacije" i "Certifikacijsko područje" (s gore navedenim termima), te tri ACF grupe polja ("Edukacija - osnovno", "Edukacija - certifikacija", "Termin - osnovno", "Predavač - osnovno") - sve polja/tipovi/location rules iz tablica gore.

**Postupak za vlasnika:** WP admin → Custom Fields (ACF) → Tools → tab "Import" → odabrati `docs/acf-import.json` → Import. Nakon uvoza, provjeriti u ACF sučelju (Post Types, Taxonomies, Field Groups) da su labele/rewrite/location rules kako je očekivano, prije prve upotrebe - JSON je ručno sastavljen prema ACF-ovoj export shemi (nije doslovno izvezen iz žive instalacije), pa mala ručna provjera nakon uvoza nije loša ideja.

**Napomena: termini taksonomija se ne uvoze JSON-om.** Uvoz registrira SAMO same taksonomije ("Kategorija edukacije", "Certifikacijsko područje") kao strukturu - stvarne vrijednosti (Usklađenost/Akademija.../Certifikacijski.../In-house, odnosno ISO 37301/ISO 37001/ISO 31000/GDPR) treba vlasnik ručno dodati kao termine u wp-adminu nakon uvoza (Edukacije → Kategorija edukacije / Certifikacijsko područje → Dodaj novi termin), isto kao i dosad s kategorijama/oznakama.

Ništa od ovoga nije kreirano/uvezeno na WordPress u ovoj sesiji - datoteka čeka vlasnikov uvoz.
