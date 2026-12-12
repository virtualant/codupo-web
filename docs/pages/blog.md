# Blog i novosti (`blog.html`)

Status: gotovo, ali **sadržaj djelomično izmišljen** (`docs/OPEN-QUESTIONS.md` #20) - jedino mjesto na cijeloj statičnoj stranici gdje je sadržaj izmišljen umjesto preuzet/potvrđen, izričito odobreno jer stari blog (codupo.hr/blog) nije bio dohvatljiv iz ovog okruženja u trenutku izrade. Pravi WordPress blog ima zaseban plan koji NE koristi ovaj izmišljeni sadržaj - vidi `docs/WORDPRESS.md`.

Nema brief dokumenta - vlasnik je tražio izravno u chatu: popis objava + filtar po kategoriji, 6 objava.

## Sekcije

1. Page hero: obična tamna `.page-hero` prvotno, kasnije dobila Artlist mesh pozadinu (`.page-hero-blog`) s ikonama olovke/dokumenta/govornog oblačića/megafona.
2. "Pregledajte objave po temi" - `.tag-row` od 6 `.tag` gumba (Sve objave + 5 kategorija), **stvarno filtrira** (JS na dnu `blog.html`, izvan `js/components.js`, prebacuje `.is-hidden` prema `data-category`).
3. `.card-row` od 6 `.card-post` - **tri stvarne** (preuzete sa starog weba, iste slike kao `index.html`): Pravilnik o funkciji usklađenosti (18. 8. 2026.), EU Direktiva o antikorupciji (11. 5. 2026.), KPI/KRI članak (21. 1. 2026.). **Tri izmišljene** (naslovi, datumi, kategorije, Artlist fotografije): "Zaštita prijavitelja nepravilnosti..." (3. 12. 2025., Regulativa), "Kako izgraditi kulturu integriteta..." (15. 10. 2025., Poslovna etika), "Zašto jednom godišnje nije dovoljno..." (2. 9. 2025., Edukacija).
4. CTA: "Imate pitanje ili prijedlog teme za sljedeći članak?"

Kategorije (također izmišljene, trebaju potvrdu): Sve objave / Regulativa / Antikorupcija / Stručni članci / Poslovna etika / Edukacija.

Izostavljeno naspram ranijeg nacrta (nije traženo): istaknuti članak, IntegrityTalk blok, newsletter poziv (već u footeru), paginacija. `clanak.html` predložak čeka dopuštenje.

## Otvoreno

Prije objave treba: zamijeniti tri izmišljene objave stvarnim sadržajem sa starog bloga, potvrditi broj/nazive kategorija, odlučiti ostaju li Artlist fotografije ili se zamjenjuju stvarnim slikama. Pokušati ponovno dohvatiti codupo.hr/blog kad bude dostupan iz ovog okruženja.
