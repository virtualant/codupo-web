# Otvorena pitanja za vlasnika

Brojevi se ne mijenjaju kad se pitanje riješi (samo se briše) - ostali dokumenti i commit poruke referenciraju ove brojeve.

1. Potvrda teksta za IntegrityUP i ComplianceUP - brief ih namjerno ne razrađuje jer alati još nisu spremni (VoiceUP i IntegrityLine su riješeni, imaju gotov tekst i stranicu).
4. Licence za Shutterstock fotografije na novom webu - četiri slike bez `shutterstock_` oznake koriste se na `rjesenja.html` uz vlasnikovo dopuštenje da koristimo najbolje dostupno, ali izvor/licenca nije posebno provjerena.
5. Smijemo li prikazati logotipe klijenata?
6. Format IntegrityTalka (podcast, video, članci).
7. Engleska verzija: preklopnik HR | EN postoji u headeru, ali EN stranice nisu u planu. Radimo li ih?
8. Kalendar edukacija (`edukacije.html`) ostaje samo vizualan filtar dok se posebno ne zatraži stvarno filtriranje (blog filtar već radi).
9. Postoje li stvarne izjave polaznika edukacija za objavu na `edukacije.html`? Nismo ih našli na starom webu.
10. Puni tekst misije i vizije na `o-nama.html` je sažetak - treba li ga zamijeniti točnim tekstom sa stranice?
11. Postoji li YouTube ili drugi link za video "Meet the Trainer, Silvija Vig" spomenut na starom webu? Nije pronađen.
13. Naslovnica v2: broj "XX+ savjetodavnih klijenata" iz briefa nije prikazan jer ne postoji potvrđen podatak - dodati kao četvrti broj kad se potvrdi?
14. Naslovnica v2, sekcija "Edukacije": termini su ručno upisani (27. 11., 30. 11.-3. 12., 4. 12. 2026.) i trebaju se ručno ažurirati kad prođu ili kad kalendar na `edukacije.html` promijeni.
15. Prije objave potvrditi: točne brojke i metodologiju/razdoblje za statistiku; stvaran status i funkcionalnosti IntegrityLine digitalnog sustava; dostupnost IntegrityUP-a i ComplianceUP-a; status prijava i temu za Compliance konferenciju 2027.; prava korištenja fotografija i reference.
16. VoiceUP/IntegrityLine prije objave: dvostruka pravna provjera navedenih pragova/rokova, potvrda stvarnih funkcionalnosti IntegrityLine-a (anonimna dvosmjerna komunikacija, prava pristupa, praćenje statusa), stvarna snimka sučelja IntegrityLine-a (hero nema sliku/mockup sučelja), odredišne stranice/obrasci za CTA gumbe (trenutačno svi vode na `kontakt.html`).
17. Padajući podizbornik u glavnoj navigaciji (Savjetovanje/Edukacije sa svojim podstranicama) - za statičnu verziju `<site-header>` trenutno podržava samo ravnu navigaciju bez podizbornika, nije odlučeno radimo li to kao veću izmjenu. Za WordPress je ovo već odlučeno - pravi podizbornici kroz WP izbornik, vidi `docs/WORDPRESS.md`.
18. O nama v2, "Iskustvo i reference": vlasnikov tekst predlaže drugačiji raspis brojki (XX+ organizacija, XXX+ programa, X.XXX+ sudionika, XX zemalja, razdoblje 2021.-2026.) umjesto postojećeg `.proof`/`stat-row` (9+/2050+/185+/25+) - brojke su placeholderi, čeka se stvaran broj prije zamjene.
19. O nama v2, "Autorski rad": vlasnik spominje "dodati slike moje tri knjige" - trenutno prikazana samo jedna korica (`PoslovnaEtika2023-3D.png`). Čekaju se još dvije.
20. Blog i novosti: tri od šest objava, nazivi kategorija i tri fotografije su izmišljeni (vidi `docs/pages/blog.md` i plan za pravi WP blog u `docs/WORDPRESS.md`). Prije objave treba zamijeniti stvarnim sadržajem sa starog bloga.
21. WordPress obrasci (Elementor Pro Form): treba e-mail primatelja za svaki obrazac (kontakt, prijava na edukaciju, newsletter), tekst poruka uspjeha/greške, GDPR privolu i poveznicu na Politiku privatnosti (stranica još ne postoji), te odluku o zaštiti od spama (captcha/honeypot).
22. SITEMAP: vlasnik je 12. 12. 2026. riješio sva tri dijela - "Usklađenost" je grupa bez stranice, Konferencija ide u strukturu kao potvrđena rubrika, a svih 10 Usklađenost URL-ova (jedini iz `Struktura weba CODUPO.docx`) provjereno uživo i potvrđeno kao match (prijašnja tri "neslaganja" bila su naslijeđeni slugovi, ne stvarno drugačiji sadržaj). Preostaje samo: predloženi slugovi za sve nove stranice (puna tablica u `docs/SITEMAP.md`/`docs/REDIRECTS.md`) čekaju vlasnikov završni pregled prije same izrade stranica.
23. **Završni pregled `docs/REDIRECTS.md` prije migracije** na `codupo.hr` - vlasnik je rekao da će sve stavke sam pregledati na kraju projekta, ne donosimo konačnu odluku o tablici preusmjeravanja prije toga (vidi i `docs/WORDPRESS.md` odjeljak "Migracija" za punu kontrolnu listu).
24. **Rok: prije gašenja `conference.codupo.hr`** treba preuzeti sav sadržaj i sve fotografije prethodnih konferencija (2024./2025./2026./2027.) - ta poddomena se gasi pri migraciji na `codupo.hr` (vidi `docs/WORDPRESS.md` odjeljak "Migracija"), nakon čega taj materijal više neće biti dostupan na izvoru.
