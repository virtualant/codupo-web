# Edukacija, Single predložak (dizajn, čeka odobrenje)

Status: prototip na javnom canvasu "CODUPO Compliance web", red 11 (desktop, tablet, mobitel), 18. 12. 2026. Nije u WordPressu ni u statičnoj verziji. Vrijedi za Usklađenost, Compliance akademiju i Certifikacijske programe. In-house dobiva svoj predložak.

Link: https://claude.ai/artifact/SodY8bP2NFejm5f9f5q4GZ (stilovi u `project/edukacija-single.css`, ostalo iz `project/styles.css`). Tamna traka na vrhu služi samo za pregled, ne prenosi se.

Izvor teksta: codupo.hr/iso-37301/, /upravljanje-sukobom-interesa/, /funkcija-pracenja-uskladenosti-2/ (skraćeno), obrazac s /obrazac-za-prijavu/.

## Sekcije

1. **Hero** - što je, kada, koliko traje i košta. Tri varijante: Osnovni, S karticom termina, Datum u prvom planu.
2. **O edukaciji + "Koja je vaša uloga?"** - je li program za mene (chipovi iz ACF ciljane publike).
3. **Termini** - izbor termina i cijena. Izbor mijenja hero, traku i prijavnicu.
4. **Program i ishodi** - što ću naučiti. Bez programa ostaju samo ishodi, u dva stupca.
5. **Certifikacija** - uvjetno, samo Certifikacijski programi.
6. **Predavačica i komentari** - zašto im vjerovati. Komentari samo ako postoje.
7. **Ljepljiva traka** - termin, cijena, "Prijavite se". Od kraja heroja do prijavnice.
8. **Prijavnica** - dva koraka (Polaznik, Tvrtka i ponuda), lijevo živi sažetak s brojačem obveznih polja.

## Prijavnica prema starom obrascu

Sva polja su zadržana. Promjene: edukacija i termin su već odabrani, ostale edukacije dodaju se pretragom istog popisa (32). E-mail za ponudu je zadano isti kao polaznikov, kvačica otvara zasebno polje. OIB se provjerava po kontrolnoj znamenci. Nakon slanja može se prijaviti još jedna osoba bez ponovnog upisa tvrtke.

## Iznimke od "samo atomic" (za odobrenje)

- **Elementor Pro Form widget** (Multi Step) umjesto atomic elemenata.
- **JS u Elementor Custom Code:** izbor termina na svim mjestima, chipovi uloge, živi sažetak i brojač, pretraga dodatnih edukacija, provjera OIB-a, "Prijavite još jednu osobu".
- **Custom CSS:** perforacija i rozeta prijavnice, polja s oznakom unutar okvira, `position: sticky` za traku ako nativna opcija ne pokrije zaustavljanje prije prijavnice.

## Otvoreno

Vidi `docs/OPEN-QUESTIONS.md` #21 i #43.
