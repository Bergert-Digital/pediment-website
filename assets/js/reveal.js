/**
 * Scroll reveal for the homepage cards and illustrations. It changes opacity and
 * transform only, so nothing moves the layout. functions.php adds `pw-anim` to
 * <html> before the first paint; without it, everything is simply visible.
 */
( function () {
	var root = document.documentElement;
	if ( ! root.classList.contains( 'pw-anim' ) ) {
		return;
	}
	var targets = document.querySelectorAll(
		'.is-style-principle, .is-style-step-card, .wp-block-pediment-website-visual:not(.pwv-hero):not(.pwv-logo)'
	);
	var io = new IntersectionObserver(
		function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'pw-in' );
					io.unobserve( entry.target );
				}
			} );
		},
		{ rootMargin: '0px 0px -8% 0px' }
	);
	targets.forEach( function ( el, i ) {
		var siblings = el.parentElement ? Array.prototype.indexOf.call( el.parentElement.children, el ) : 0;
		el.style.setProperty( '--pw-delay', Math.min( siblings, 4 ) * 0.08 + 's' );
		el.classList.add( 'pw-reveal' );
		io.observe( el );
	} );
} )();
