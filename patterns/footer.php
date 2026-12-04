<?php
/**
 * Title: Footer
 * Slug: pediment-website/footer
 * Categories: pediment
 * Description: Initial markup for the seeded footer template part — the plugin reads this pattern once, when the part is created; afterwards the footer lives in the database.
 * Inserter: no
 */
// phpcs:ignoreFile -- block pattern content
?>
<!-- wp:group {"className":"site-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}},"border":{"top":{"color":"var:preset|color|border","width":"1px"}}},"layout":{"type":"constrained"},"metadata":{"name":"Footer"}} -->
<div class="wp-block-group site-footer" style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"},"metadata":{"name":"Footer row"}} -->
<div class="wp-block-group alignwide">
<!-- wp:site-title {"level":0,"className":"is-style-wordmark"} /-->

<!-- wp:paragraph {"className":"is-style-fine"} -->
<p class="is-style-fine">Open source under GPL-2.0-or-later.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"fontSize":"sm","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"metadata":{"name":"Footer links"}} -->
<div class="wp-block-group has-sm-font-size">
<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"horizontal","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"},"typography":{"fontWeight":"400"}},"textColor":"foreground-soft","fontSize":"sm"} -->
<!-- wp:navigation-link {"label":"Docs","url":"https://github.com/Bergert-Digital/pediment/tree/main/docs","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"GitHub","url":"https://github.com/Bergert-Digital/pediment","kind":"custom"} /-->
<!-- /wp:navigation -->

<!-- wp:pediment/legal-links /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
