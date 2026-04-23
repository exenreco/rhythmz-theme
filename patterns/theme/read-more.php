<?php
/**
 * Title: Read More
 * Slug: theme/read-more
 * Description: Creates an overlay when the read more button is clicked.
 * Categories: theme, featured
 * Keywords: read-more, section, pop-up
 */
?>
<!-- wp:group {"metadata":{"categories":["rhythmz"],"patternName":"floating-header","name":"Read More"},"className":"read-more-pattern","style":{"color":{"gradient":"linear-gradient(265deg,rgb(106,92,45) 0%,rgb(252,220,126) 100%)"},"spacing":{"padding":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|10","left":"var:preset|spacing|10","right":"var:preset|spacing|10"}}},"layout":{"type":"constrained","contentSize":"100%"}} -->
<div id="read-more-pattern" class="wp-block-group read-more-pattern has-background" style="background:linear-gradient(265deg,rgb(106,92,45) 0%,rgb(252,220,126) 100%);padding-top:var(--wp--preset--spacing--10);padding-right:var(--wp--preset--spacing--10);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--10)"><!-- wp:group {"className":"wrapper","style":{"elements":{"link":{"color":{"text":"var:preset|color|ui-text-primary"}}}},"backgroundColor":"ui-bg","textColor":"ui-text-primary","layout":{"type":"constrained","contentSize":"100%"}} -->
<div id="wrapper" class="wp-block-group wrapper has-ui-text-primary-color has-ui-bg-background-color has-text-color has-background has-link-color"><!-- wp:group {"className":"heading","style":{"spacing":{"padding":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|10","left":"var:preset|spacing|10","right":"var:preset|spacing|10"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"100%","justifyContent":"left"}} -->
<div id="heading" class="wp-block-group heading" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--10);padding-right:var(--wp--preset--spacing--10);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--10)"><!-- wp:heading -->
<h2 class="wp-block-heading">Section Title</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"excerpt","layout":{"type":"constrained","contentSize":"100%"}} -->
<div id="excerpt" class="wp-block-group excerpt"><!-- wp:paragraph {"className":"read-more-excerpt"} -->
<p class="read-more-excerpt">The post excerpt goes here...</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"overlay-content","layout":{"type":"constrained","justifyContent":"left"}} -->
<div id="overlay-content" class="wp-block-group overlay-content"><!-- wp:paragraph {"className":"read-more-overlay-contnets"} -->
<p class="read-more-overlay-contnets">The overlay content goes here...</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"trigger-wrapper","layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons trigger-wrapper" id="trigger-wrapper"><!-- wp:button {"className":"trigger"} -->
<div class="wp-block-button trigger" id="trigger"><a class="wp-block-button__link wp-element-button">Read More</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->