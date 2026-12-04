<?php
/**
 * Title: Header
 * Slug: pediment-website/header
 * Categories: pediment
 * Description: Initial markup for the seeded header template part — the plugin reads this pattern once, when the theme activates; afterwards the header lives in the database.
 * Inserter: no
 */
// phpcs:ignoreFile -- block pattern content
?>
<!-- wp:group {"className":"site-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"},"blockGap":"0"},"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}}},"layout":{"type":"constrained"},"metadata":{"name":"Header"}} -->
<div class="wp-block-group site-header" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"metadata":{"name":"Header row"}} -->
<div class="wp-block-group alignwide">
<!-- wp:site-title {"level":0,"className":"is-style-wordmark"} /-->

<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","orientation":"horizontal","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"},"typography":{"fontWeight":"500"}}} /-->

<!-- wp:buttons {"className":"pw-header-actions","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-buttons pw-header-actions"><!-- wp:button {"className":"is-style-github-link"} -->
<div class="wp-block-button is-style-github-link"><a class="wp-block-button__link wp-element-button" href="https://github.com/Bergert-Digital/pediment">GitHub</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-pill"} -->
<div class="wp-block-button is-style-pill"><a class="wp-block-button__link wp-element-button" href="/#start">Get started</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
