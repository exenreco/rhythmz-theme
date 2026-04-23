<?php
/**
 * Title: Hero Diamond
 * Slug: theme/hero-diamond
 * Description: Creates a hero section with a diamond-shaped pattern.
 * Categories: theme, featured
 * Keywords: hero, diamond, section
 */

// 1. Define URL here to ensure it matches EXACTLY in both JSON and HTML
// We use esc_url_raw to prevent encoding issues (like &amp;) inside the JSON
$bg_image = esc_url_raw( get_theme_file_uri( 'assets/img/patterns/maze-black-pattern.png' ) );
?>

<!-- wp:group {"lock":{"move":true,"remove":true},"align":"full","className":"theme-title pattern","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"right":"0","left":"0","top":"0","bottom":"0"},"blockGap":"0"},"dimensions":{"minHeight":"16em"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull theme-title pattern" id="theme-title" style="min-height:16em;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:cover {"url":"<?php echo $bg_image; ?>","isRepeated":true,"isUserOverlayColor":true,"focalPoint":{"x":0.5,"y":0.45},"minHeight":16,"minHeightUnit":"em","gradient":"overlay-bottom","align":"full","style":{"color":{"duotone":"var:preset|duotone|magenta-yellow"},"spacing":{"blockGap":"0"},"elements":{"link":{"color":{"text":"var:preset|color|ui-text-primary"}},"heading":{"color":{"text":"var:preset|color|ui-text-primary"}}}},"textColor":"ui-text-primary","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-repeated has-ui-text-primary-color has-text-color has-link-color" style="min-height:16em"><div class="wp-block-cover__image-background is-repeated" style="background-position:50% 45%;background-image:url(<?php echo $bg_image; ?>)"></div><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-overlay-bottom-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group alignwide"><!-- wp:post-title {"align":"wide"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group alignwide"><!-- wp:separator {"align":"wide","className":"is-style-wide","style":{"layout":{"selfStretch":"fill","flexSize":null}},"backgroundColor":"ui-text-secondary"} -->
<hr class="wp-block-separator alignwide has-text-color has-ui-text-secondary-color has-alpha-channel-opacity has-ui-text-secondary-background-color has-background is-style-wide"/>
<!-- /wp:separator --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->
