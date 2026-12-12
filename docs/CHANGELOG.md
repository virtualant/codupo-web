# Changelog

Najnovije na vrhu. Sažeto - što i zašto, bez dnevnika debugiranja. Tehnički nalaz koji vrijedi ubuduće ide u `docs/WORDPRESS.md` ili `docs/STATIC.md`, ne ovdje.

**12. 12. 2026.** - Dokumentacija reorganizirana: `CLAUDE.md` podijeljen u `docs/STATIC.md`, `docs/WORDPRESS.md`, `docs/pages/*.md`, `docs/SITEMAP.md`, `docs/ELEMENTOR-GLOBALS.md`, `docs/OPEN-QUESTIONS.md`, ovaj changelog. Ništa sadržajno nije promijenjeno, samo raspoređeno radi manje potrošnje tokena po sesiji.

**11.-12. 12. 2026.** - Prva stvarna WordPress/Elementor izrada (Novamira MCP). Header i footer izgrađeni kao Theme Builder site parts i objavljeni, kroz više rundi dorade (navigacija u jednom retku, topbar grupiran lijevo/desno, visina trake, sakrivanje stavki na tabletu/mobitelu, hamburger pozicija/centriranje/dropdown preklop bez razvlačenja headera). Naslovna stranica izgrađena kao draft, čeka pregled - poznat jedan preostali layout bug. Detalji, specifikacija i tehnički nalazi u `docs/WORDPRESS.md`.

**18. 11. 2026.** - Adresa uklonjena iz headera (privatnost), "Pročitajte više" accordion za biografije na O nama, uvećana klikabilna kartica knjige na O nama. Sve tri prvo izrađene u Claude Design canvasu pa prenesene na stranicu. Redoslijed hero slajdova ispravljen (Naslovna poruka prva).

**17.-18. 11. 2026.** - Naslovnica dobila rotirajući hero slider s tri najave (Naslovna poruka, Rješenja, Compliance konferencija) umjesto starog jedinstvenog hero-a. Prošao kroz nekoliko rundi ispravki (fade tranzicija umjesto slide-a, nove kontrole - brojač/traka trajanja/strelice, nekoliko stvarnih bugova poput dupliciranog intervala i trake koja se nije punila na automatskoj rotaciji - svi ispravljeni). Claude Design canvas ručno sinkroniziran sa svim ovim izmjenama i prvi put dobio pravu JS interaktivnost, ne samo vizualni prikaz.

**15. 11. 2026.** - Hover efekt na tri kartice "Brzi odabir" na naslovnoj (`.card-spotlight`, PECB stil): fotografija na hover, ikona mijenja boju umjesto da nestane, lift efekt kartice.

**14. 11. 2026.** - Gotove stranice: Blog i novosti (dio sadržaja izmišljen na vlasnikov izričit zahtjev jer stari blog nije bio dostupan - vidi otvoreno pitanje 20), Kontakt, O nama verzija 2 (vlasnikovi gotovi tekstovi). Razmak i Artlist pozadina dodani na blog hero.

**13. 11. 2026.** - Savjetovanje izrađen prema brief dokumentu, šest kartica vodi na buduće podstranice.

**12. 11. 2026.** - VoiceUP i IntegrityLine izrađeni (prvi put stvarne podstranice umjesto sidra), Edukacije verzija 2 (kraća glavna stranica + poveznice na kataloške podstranice), Rješenja verzija 2 (samo VoiceUP/IntegrityLine aktivni, IntegrityUP/ComplianceUP diskretno "U pripremi"). Sitan padding fix na `.inhouse-card`.

**11. 11. 2026.** - Naslovnica verzija 2, potpuno presložena prema vlasnikovom brief dokumentu s gotovim tekstovima i strukturom. `NAV_ITEMS` redoslijed promijenjen (utječe na header na svim stranicama).

**Arhiva:** `index-v1.html`, `o-nama-v1.html`, `edukacije-v1.html` postoje kao arhivirane, nigdje nepovezane verzije prije odgovarajućih v2 redizajna - čuvaju se za referencu, ne brisati.
