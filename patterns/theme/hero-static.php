<?php
/**
 * Title: Hero Static
 * Slug: theme/hero-static
 * Description: Creates a static hero section.
 * Categories: theme, featured
 * Keywords: hero, static, section
 */

// 1. Define URL here to ensure it matches EXACTLY in both JSON and HTML
// We use esc_url_raw to prevent encoding issues (like &amp;) inside the JSON
$hero_image_id = get_theme_mod('hero-image', '');
$hero_image_url = wp_get_attachment_image_url($hero_image_id, 'full');
?>

<!-- wp:group {"templateLock":"all","lock":{"move":true,"remove":true},"metadata":{"categories":["theme"],"patternName":"theme/hero-diamond","name":"Hero Diamond"},"align":"full","className":"theme-title pattern","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"right":"0","left":"0","top":"0","bottom":"0"},"blockGap":"0"},"dimensions":{"minHeight":"4em"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull theme-title pattern" id="theme-title" style="min-height:4em;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:cover {"url":"<?php echo $hero_image_url; ?>","isRepeated":true,"isUserOverlayColor":true,"focalPoint":{"x":0.5,"y":0.45},"minHeight":10,"minHeightUnit":"em","gradient":"overlay-bottom","align":"full","style":{"color":{"duotone":"var:preset|duotone|gold-to-gold"},"spacing":{"blockGap":"0"},"elements":{"link":{"color":{"text":"var:preset|color|ui-text-primary"}},"heading":{"color":{"text":"var:preset|color|ui-text-primary"}}}},"textColor":"ui-text-primary","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-repeated has-ui-text-primary-color has-text-color has-link-color" style="min-height:10em"><div class="wp-block-cover__image-background is-repeated" style="background-position:50% 45%;background-image:url(<?php echo $hero_image_url; ?>)"></div><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-overlay-bottom-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Enter static Title Here</h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group alignwide"><!-- wp:separator {"align":"wide","className":"is-style-wide","style":{"layout":{"selfStretch":"fill","flexSize":null}},"backgroundColor":"ui-text-secondary"} -->
<hr class="wp-block-separator alignwide has-text-color has-ui-text-secondary-color has-alpha-channel-opacity has-ui-text-secondary-background-color has-background is-style-wide"/>
<!-- /wp:separator --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->