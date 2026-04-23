<?php
/**
 * Title: Popup
 * Slug: theme/popup
 * Description: Creates an overlay when the read more button is clicked.
 * Categories: theme, featured
 * Keywords: pop-up, read-more, section
 */
?>

<!-- wp:group {"tagName":"main","align":"full","className":"popup-pattern","layout":{"type":"constrained"}} -->
<main class="wp-block-group alignfull popup-pattern" id="popup-pattern"><!-- wp:group {"tagName":"article","align":"wide","className":"popup-wrapper","layout":{"type":"constrained"}} -->
<article class="wp-block-group alignwide popup-wrapper" id="popup-wrapper"><!-- wp:group {"align":"full","className":"popup-excerpt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull popup-excerpt" id="popup-excerpt"><!-- wp:heading {"align":"full"} -->
<h2 class="wp-block-heading alignfull">Section title area</h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"full","layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignfull"><!-- wp:paragraph -->
<p>The Excerpt of the pop goes here, Replace this text with your excerpt...</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"align":"full","layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons alignfull"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Read More</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:separator {"align":"full","className":"is-style-wide"} -->
<hr class="wp-block-separator alignfull has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:group {"align":"full","className":"popup-content","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull popup-content" id="popup-content"><!-- wp:heading {"align":"full"} -->
<h2 class="wp-block-heading alignfull">Popup title area</h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"full","layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignfull"><!-- wp:paragraph -->
<p>The contents of the popup go here; replace this text with block or text you want to display when the read more button is clicked...</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></article>
<!-- /wp:group --></main>
<!-- /wp:group -->