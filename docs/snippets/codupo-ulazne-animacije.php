<?php
/**
 * CODUPO: ulazne animacije (anim-up / anim-right)
 *
 * Code Snippets: novi PHP snippet, "Run snippet everywhere", aktivirati.
 * Upisuje vlasnik ručno (WP admin → Snippets → Add New), ne AI.
 *
 * Što radi: elementima s globalnom klasom `anim-up` ili `anim-right`
 * postavi `--anim-hide: 1` (skriveni, pomaknuti), a kad element uđe u
 * ekran makne tu oznaku, pa ga klasa glatko prikaže. Svaki element se
 * animira samo jednom po učitavanju (unobserve nakon prvog prikaza).
 *
 * Skripta ne zna nijednu vrijednost animacije. Trajanje, easing, pomak i
 * stagger su globalne Elementor varijable (anim-duration, anim-ease,
 * anim-shift-up, anim-shift-right, anim-stagger), a izgled je u globalnim
 * klasama anim-up, anim-right i anim-delay-1 do anim-delay-6.
 * Vidi docs/ELEMENTOR-GLOBALS.md, odjeljak "Ulazne animacije".
 *
 * Sigurnost prikaza: ako se skripta ne učita ili korisnik ima uključeno
 * "smanji kretanje", ništa se ne skriva i sadržaj je odmah vidljiv.
 * U Elementor editoru skripta ne radi, da elementi ne nestaju pri uređivanju.
 */

add_action( 'wp_footer', function () {
	if ( is_admin() ) {
		return;
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->preview ) && \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
		return;
	}
	?>
<script id="codupo-ulazne-animacije">
(function () {
	var els = document.querySelectorAll('.anim-up, .anim-right');
	if (!els.length || !('IntersectionObserver' in window)) { return; }
	if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }

	// Sakrij bez prijelaza (inače bi se element vidljivo "odanimirao").
	els.forEach(function (el) {
		el.style.transition = 'none';
		el.style.setProperty('--anim-hide', '1');
	});
	void document.body.offsetHeight;
	els.forEach(function (el) { el.style.transition = ''; });

	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (!entry.isIntersecting) { return; }
			entry.target.style.removeProperty('--anim-hide');
			io.unobserve(entry.target);
		});
	}, { rootMargin: '0px 0px -10% 0px', threshold: 0 });

	els.forEach(function (el) { io.observe(el); });
})();
</script>
	<?php
}, 100 );
