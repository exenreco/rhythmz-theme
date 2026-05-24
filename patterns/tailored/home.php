<?php
/**
 * Title: Home Page
 * Slug: tailored/home
 * Description: Creates the content for rhythmz homepage.
 * Categories: tailored
 * Keywords: home, index, frontpage
 */
?>

<!-- wp:group {"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:rhythmz/events-block {"align":"full","blockClassName":"events-block-1469a778-9fc3-43a8-aa07-ef928187bcf5","events":{"styles":{"borderColor":"#333333"},"colors":{"bgColor":"#333333","bgGradient":"","textColor":"#333333","headingColor":"#333333","borderColor":"#333333","borderGradient":""},"show_vip_btn":true,"post_per_page":10,"show_ticket_btn":true,"layout":"carousel","display":false,"blog":{"id":"","styles":[],"ticket":true,"bookBtn":true,"limiter":10,"gridOptions":[]},"carousel":{"id":"","styles":{"bgColor":"red","textColor":"blue","accentColor":"yellow","buttonColor":"orange","paginationColor":"green","ageBgColor":"purple"},"limiter":5,"swiperOptions":[]}}} -->
<style type="text/css" rel="stylesheet">
          .events-block.events-block-1469a778-9fc3-43a8-aa07-ef928187bcf5 {
            
              /*
              ** SLIDER
              **=========================================================*/
              /* Slider */
              --EB-slider-min-height: 100vh;

              /* Autoplay colors */
              --EB-autoplay-bg: rgb(100, 149, 237);
              --EB-autoplay-color: #fffffff;

              /* pagination colors */
              --EB-pagination-color: #ffffff;
              --EB-pagination-bg: #111111;
              --EB-pagination-hover-bg: cornflowerblue;
              --EB-pagination-active-bg: cornflowerblue;

              /* navigation colors */
              --EB-nav-color: #ffffff;
              --EB-nav-hover-color: #ffffff;
              --EB-nav-bg: #111111;
              --EB-nav-hover-bg: #111111;
              --EB-nav-iconSize: 1.8rem;

              /* slides template colors */
              --EB-text-color: #ffffff;
              --EB-title-color: #ffffff;
              --EB-accent-color: #ffffff;

              --EB-meta-tag-color: #444444;
              --EB-meta-text-color: white;

              --EB-template-bg: #222222;
              --EB-template-fader-bg: #222222;
              --EB-template-overlay-bg: #ffffff;
            
          }
          
          /* SLIDER */
          .events-block.events-block-1469a778-9fc3-43a8-aa07-ef928187bcf5 .__eb_inst_tar .swiper {
            border-top: 
              none
              solid
              #333333;
            border-left: 
              none
              solid
              #333333;
            border-right: 
              none
              solid
              #333333;
            border-bottom: 
              none
              solid
              #333333;
            border-top-left-radius: none;
            border-top-right-radius: none;
            border-bottom-left-radius: none;
            border-bottom-right-radius: none;
            font-size: 12px;
            color: #ffffff;
            background-color: #111111;
          }

          /* SLIDER NAVIGATION */
          .events-block.events-block-1469a778-9fc3-43a8-aa07-ef928187bcf5 .__eb_inst_tar .swiper .swiper-button-next,
          .events-block.events-block-1469a778-9fc3-43a8-aa07-ef928187bcf5 .__eb_inst_tar .swiper .swiper-button-prev {
            display: flex;
            visibility: visible;
            padding-top: 0px;
            padding-left: 0px;
            padding-right: 0px;
            padding-bottom: 0px;
            border-top: 
              3px
              solid
              #333333;
            border-left: 
              3px
              solid
              #333333;
            border-right: 
              3px
              solid
              #333333;
            border-bottom: 
              3px
              solid
              #333333;
            border-top-left-radius: 100px;
            border-top-right-radius: 100px;
            border-bottom-left-radius: 100px;
            border-bottom-right-radius: 100px;
          }

          /* SLIDER PAGINATION */
          .events-block.events-block-1469a778-9fc3-43a8-aa07-ef928187bcf5 .__eb_inst_tar .swiper-pagination {
            display: flex;
            visibility: visible;
          }
          .events-block.events-block-1469a778-9fc3-43a8-aa07-ef928187bcf5 .__eb_inst_tar .swiper-pagination .markers {
            display: flex;
            visibility: visible;
          }
          .events-block.events-block-1469a778-9fc3-43a8-aa07-ef928187bcf5 .__eb_inst_tar .swiper-pagination .markers .marker-item {
            border-top: 
              none
              solid
              #333333;
            border-left: 
              none
              solid
              #333333;
            border-right: 
              none
              solid
              #333333;
            border-bottom: 
              none
              solid
              #333333;
            border-top-left-radius: 999px;
            border-top-right-radius: 999px;
            border-bottom-left-radius: 999px;
            border-bottom-right-radius: 999px;
            padding-top: 0px;
            padding-left: 0px;
            padding-right: 0px;
            padding-bottom: 0px;
          }
          .events-block.events-block-1469a778-9fc3-43a8-aa07-ef928187bcf5 .__eb_inst_tar .swiper-pagination .fractions {
            display: flex;
            visibility: visible;
          }
          .events-block.events-block-1469a778-9fc3-43a8-aa07-ef928187bcf5 .__eb_inst_tar .swiper-pagination .fractions .separator {
            color: #ffffff;
          }
          
          /* SLIDER AUTOPLAY */
          .events-block.events-block-1469a778-9fc3-43a8-aa07-ef928187bcf5 .__eb_inst_tar .swiper .autoplay-progress {
            display: flex;
            visibility: flex;
            border-top: 
              none
              solid
              #333333;
            border-left: 
              none
              solid
              #333333;
            border-right: 
              none
              solid
              #333333;
            border-bottom: 
              none
              solid
              #333333;
            border-top-left-radius: 999px;
            border-top-right-radius: 999px;
            border-bottom-left-radius: 999px;
            border-bottom-right-radius: 999px;
            padding-top: 0px;
            padding-left: 0px;
            padding-right: 0px;
            padding-bottom: 0px;
          }

          /* Slide Template &amp; links */
          .events-block .swiper .content .__template .__meta_tag.__date {
            display: flex; visibility: visible;
          }
          .events-block .swiper .content .__template .__meta_tag.__time {
            display: flex; visibility: visible;
          }
          .events-block .swiper .content .__template .__meta_tag.__age {
            display: flex; visibility: visible;
          }
          .events-block .swiper .content .__template .__meta_tag.__price {
            display: flex; visibility: visible;
          }
          .events-block .swiper .content .__template .__excerpt {
            display: flex; visibility: visible;
          }
          .events-block .swiper .content .__template .__left {
            display: flex; visibility: visible;
          }
          
              .events-block .swiper .content .__template .__left {
                display: flex;
                visibility: visible;
              }
            
          .events-block .swiper .content .__template .__title {
            display: flex; visibility: visible;
          }
          .events-block .swiper .content .__template .__excerpt a,
          .events-block .swiper .content .__template .__excerpt a:link,
          .events-block .swiper .content .__template .__excerpt a:visited,
          .events-block .swiper .content .__template .__excerpt a:active,
          .events-block .swiper .content .__template .__excerpt a:focus {
            color: #ffffff;
            background: initial;
          }
          .events-block .swiper .content .__template .__excerpt a:hover {
            color: #ffffff;
            background: #ffffff;
          }
          .events-block .swiper .content .__template .__actions .__btn,
          .events-block .swiper .content .__template .__actions .__btn.__ticket,
          .events-block .swiper .content .__template .__actions .__btn.__vip {
            padding-top: 5px;
            padding-left: 18px;
            padding-right: 18px;
            padding-bottom: 5px;
            border-top: 
              1px
              solid
              #ffffff;
            border-left: 
              1px
              solid
              #ffffff;
            border-right: 
              1px
              solid
              #ffffff;
            border-bottom: 
              1px
              solid
              #ffffff;
            border-top-left-radius: 999px;
            border-top-right-radius: 999px;
            border-bottom-left-radius: 999px;
            border-bottom-right-radius: 999px;
          }

          .events-block .swiper .content .__template .__actions .__btn.__ticket {
            display: flex; visibility: visible;
            color: initial;
            background: cornflowerblue;
          }
          .events-block .swiper .content .__template .__actions .__btn.__ticket:hover {
            color: initial;
            background: initial;
          }
          .events-block .swiper .content .__template .__actions .__btn.__vip {
            display: flex; visibility: visible;
            color: initial;
            background: initial;
          }
          .events-block .swiper .content .__template .__actions .__btn.__vip:hover {
            color: initial;
            background: initial;
          }
          
              .events-block .swiper .content .__template.custom.custom-item-0 .__overlay {
                background: #000000;
                background-color: #000000;
              }
            
        </style><div class="wp-block-rhythmz-events-block alignfull events-block events-block-1469a778-9fc3-43a8-aa07-ef928187bcf5 align-full justify-left" data-events="{&quot;styles&quot;:{&quot;borderColor&quot;:&quot;#333333&quot;},&quot;colors&quot;:{&quot;bgColor&quot;:&quot;#333333&quot;,&quot;bgGradient&quot;:&quot;&quot;,&quot;textColor&quot;:&quot;#333333&quot;,&quot;headingColor&quot;:&quot;#333333&quot;,&quot;borderColor&quot;:&quot;#333333&quot;,&quot;borderGradient&quot;:&quot;&quot;},&quot;show_vip_btn&quot;:true,&quot;post_per_page&quot;:10,&quot;show_ticket_btn&quot;:true,&quot;layout&quot;:&quot;carousel&quot;,&quot;display&quot;:false,&quot;blog&quot;:{&quot;id&quot;:&quot;&quot;,&quot;styles&quot;:[],&quot;ticket&quot;:true,&quot;bookBtn&quot;:true,&quot;limiter&quot;:10,&quot;gridOptions&quot;:[]},&quot;carousel&quot;:{&quot;id&quot;:&quot;&quot;,&quot;styles&quot;:{&quot;bgColor&quot;:&quot;red&quot;,&quot;textColor&quot;:&quot;blue&quot;,&quot;accentColor&quot;:&quot;yellow&quot;,&quot;buttonColor&quot;:&quot;orange&quot;,&quot;paginationColor&quot;:&quot;green&quot;,&quot;ageBgColor&quot;:&quot;purple&quot;},&quot;limiter&quot;:5,&quot;swiperOptions&quot;:[]}}" data-slider="{&quot;display&quot;:true,&quot;fontSize&quot;:&quot;12px&quot;,&quot;minHeight&quot;:&quot;100vh&quot;,&quot;swiper&quot;:{&quot;loop&quot;:true,&quot;speed&quot;:500,&quot;effect&quot;:&quot;slide&quot;,&quot;parallax&quot;:false,&quot;duration&quot;:2,&quot;autoplay&quot;:true,&quot;autoplayDelay&quot;:4200,&quot;autoplayOnInteractions&quot;:false},&quot;colors&quot;:{&quot;sliderColor&quot;:&quot;#ffffff&quot;,&quot;sliderBackground&quot;:&quot;#111111&quot;},&quot;navigation&quot;:{&quot;size&quot;:&quot;1.8rem&quot;,&quot;display&quot;:true,&quot;colors&quot;:{&quot;navBg&quot;:&quot;#111111&quot;,&quot;navBgHover&quot;:&quot;#111111&quot;,&quot;navBgGradient&quot;:&quot;&quot;,&quot;navBgGradientHover&quot;:&quot;&quot;,&quot;navColor&quot;:&quot;#ffffff&quot;,&quot;navColorHover&quot;:&quot;#ffffff&quot;},&quot;borders&quot;:{&quot;linked&quot;:true,&quot;top&quot;:{&quot;width&quot;:&quot;3px&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;left&quot;:{&quot;width&quot;:&quot;3px&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;right&quot;:{&quot;width&quot;:&quot;3px&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;bottom&quot;:{&quot;width&quot;:&quot;3px&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;}},&quot;radius&quot;:{&quot;linked&quot;:true,&quot;topLeft&quot;:&quot;100px&quot;,&quot;topRight&quot;:&quot;100px&quot;,&quot;bottomLeft&quot;:&quot;100px&quot;,&quot;bottomRight&quot;:&quot;100px&quot;},&quot;padding&quot;:{&quot;linked&quot;:true,&quot;top&quot;:&quot;0px&quot;,&quot;left&quot;:&quot;0px&quot;,&quot;right&quot;:&quot;0px&quot;,&quot;bottom&quot;:&quot;0px&quot;}},&quot;pagination&quot;:{&quot;display&quot;:true,&quot;markers&quot;:true,&quot;fractions&quot;:true,&quot;colors&quot;:{&quot;separatorColor&quot;:&quot;#ffffff&quot;,&quot;pagColor&quot;:&quot;#ffffff&quot;,&quot;pagBg&quot;:&quot;#111111&quot;,&quot;pagHoverBg&quot;:&quot;#111111&quot;,&quot;pagActiveBg&quot;:&quot;#32936F&quot;},&quot;borders&quot;:{&quot;linked&quot;:true,&quot;top&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;left&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;right&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;bottom&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;}},&quot;radius&quot;:{&quot;linked&quot;:true,&quot;topLeft&quot;:&quot;999px&quot;,&quot;topRight&quot;:&quot;999px&quot;,&quot;bottomLeft&quot;:&quot;999px&quot;,&quot;bottomRight&quot;:&quot;999px&quot;},&quot;padding&quot;:{&quot;linked&quot;:true,&quot;top&quot;:&quot;0px&quot;,&quot;left&quot;:&quot;0px&quot;,&quot;right&quot;:&quot;0px&quot;,&quot;bottom&quot;:&quot;0px&quot;}},&quot;autoplay&quot;:{&quot;colors&quot;:{&quot;autoplayBg&quot;:&quot;rgb(100, 149, 237)&quot;,&quot;autoplayColor&quot;:&quot;#fffffff&quot;},&quot;borders&quot;:{&quot;linked&quot;:true,&quot;top&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;left&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;right&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;bottom&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;}},&quot;radius&quot;:{&quot;linked&quot;:true,&quot;topLeft&quot;:&quot;999px&quot;,&quot;topRight&quot;:&quot;999px&quot;,&quot;bottomLeft&quot;:&quot;999px&quot;,&quot;bottomRight&quot;:&quot;999px&quot;},&quot;padding&quot;:{&quot;linked&quot;:true,&quot;top&quot;:&quot;0px&quot;,&quot;left&quot;:&quot;0px&quot;,&quot;right&quot;:&quot;0px&quot;,&quot;bottom&quot;:&quot;0px&quot;}},&quot;borders&quot;:{&quot;linked&quot;:true,&quot;top&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;left&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;right&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;bottom&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;}},&quot;radius&quot;:{&quot;linked&quot;:true,&quot;topLeft&quot;:&quot;none&quot;,&quot;topRight&quot;:&quot;none&quot;,&quot;bottomLeft&quot;:&quot;none&quot;,&quot;bottomRight&quot;:&quot;none&quot;}}" data-slides="{&quot;age&quot;:true,&quot;date&quot;:true,&quot;time&quot;:true,&quot;title&quot;:true,&quot;price&quot;:true,&quot;poster&quot;:true,&quot;excerpt&quot;:true,&quot;layout&quot;:&quot;centered&quot;,&quot;display&quot;:false,&quot;buttonOne&quot;:{&quot;url&quot;:&quot;rhythmzlounge.com/upcoming-events&quot;,&quot;label&quot;:&quot;Get Tickets&quot;,&quot;display&quot;:true},&quot;buttonTwo&quot;:{&quot;url&quot;:&quot;rhythmzlounge.com/reservations&quot;,&quot;label&quot;:&quot;The VIP Experience&quot;,&quot;display&quot;:true},&quot;otherSlides&quot;:[{&quot;title&quot;:&quot;Rhythmz&quot;,&quot;tagline&quot;:&quot;Omaha, NE&quot;,&quot;excerpt&quot;:&quot;&quot;,&quot;mediaId&quot;:&quot;&quot;,&quot;mimeType&quot;:&quot;video&quot;,&quot;mediaSrc&quot;:&quot;http://localhost/rhythmzlounge.com/wp-content/customs/video/home.mp4&quot;,&quot;slideType&quot;:&quot;other-slide&quot;,&quot;buttonOne&quot;:{&quot;url&quot;:&quot;rhythmzlounge.com/upcoming-events&quot;,&quot;label&quot;:&quot;Get Tickets&quot;,&quot;display&quot;:true},&quot;buttonTwo&quot;:{&quot;url&quot;:&quot;rhythmzlounge.com/reservations&quot;,&quot;label&quot;:&quot;The VIP Experience&quot;,&quot;display&quot;:true}}],&quot;colors&quot;:{&quot;slideText&quot;:&quot;#ffffff&quot;,&quot;slideBackground&quot;:&quot;#222222&quot;,&quot;metaColor&quot;:&quot;#444444&quot;,&quot;overlayColor&quot;:&quot;#ffffff&quot;,&quot;accentColor&quot;:&quot;#ffffff&quot;,&quot;linkColor&quot;:&quot;#ffffff&quot;,&quot;linkBackground&quot;:&quot;&quot;,&quot;linkGradient&quot;:&quot;&quot;,&quot;linkColorHover&quot;:&quot;#ffffff&quot;,&quot;linkBackgroundHover&quot;:&quot;#ffffff&quot;,&quot;linkGradientHover&quot;:&quot;&quot;},&quot;button&quot;:{&quot;padding&quot;:{&quot;linked&quot;:false,&quot;top&quot;:&quot;5px&quot;,&quot;left&quot;:&quot;18px&quot;,&quot;right&quot;:&quot;18px&quot;,&quot;bottom&quot;:&quot;5px&quot;},&quot;borders&quot;:{&quot;linked&quot;:true,&quot;top&quot;:{&quot;width&quot;:&quot;1px&quot;,&quot;color&quot;:&quot;#ffffff&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;left&quot;:{&quot;width&quot;:&quot;1px&quot;,&quot;color&quot;:&quot;#ffffff&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;right&quot;:{&quot;width&quot;:&quot;1px&quot;,&quot;color&quot;:&quot;#ffffff&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;bottom&quot;:{&quot;width&quot;:&quot;1px&quot;,&quot;color&quot;:&quot;#ffffff&quot;,&quot;style&quot;:&quot;solid&quot;}},&quot;radius&quot;:{&quot;linked&quot;:true,&quot;topLeft&quot;:&quot;999px&quot;,&quot;topRight&quot;:&quot;999px&quot;,&quot;bottomLeft&quot;:&quot;999px&quot;,&quot;bottomRight&quot;:&quot;999px&quot;}},&quot;radius&quot;:{&quot;linked&quot;:true},&quot;padding&quot;:{&quot;linked&quot;:true},&quot;borders&quot;:{&quot;linked&quot;:true}}" data-booking="{}"><div class="__eb_inst_tar"></div></div>
<!-- /wp:rhythmz/events-block -->

<!-- wp:group {"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide"><!-- wp:spacer {"height":"32px"} -->
<div style="height:32px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"padding":{"right":"var:preset|spacing|small","left":"var:preset|spacing|small"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center" style="padding-right:var(--wp--preset--spacing--small);padding-left:var(--wp--preset--spacing--small)"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size">Upcoming Events</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","className":"view-all-col"} -->
<div class="wp-block-column is-vertically-aligned-center view-all-col" id="view-all-col"><!-- wp:buttons {"className":"view-all-events","layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons view-all-events" id="view-all-events"><!-- wp:button {"style":{"border":{"radius":{"topLeft":"3px","topRight":"3px","bottomLeft":"3px","bottomRight":"3px"}},"spacing":{"padding":{"left":"var:preset|spacing|extra-large","right":"var:preset|spacing|extra-large"}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" style="border-top-left-radius:3px;border-top-right-radius:3px;border-bottom-left-radius:3px;border-bottom-right-radius:3px;padding-right:var(--wp--preset--spacing--extra-large);padding-left:var(--wp--preset--spacing--extra-large)">View All Events</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:spacer {"height":"var:preset|spacing|small"} -->
<div style="height:var(--wp--preset--spacing--small)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:separator {"align":"wide","className":"is-style-wide"} -->
<hr class="wp-block-separator alignwide has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:spacer {"height":"var:preset|spacing|small"} -->
<div style="height:var(--wp--preset--spacing--small)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:rhythmz/events-block {"align":"wide","blockClassName":"events-block-51496fac-2a98-4618-a1fe-9ffa6f9b725e","events":{"styles":{"borderColor":"#333333"},"colors":{"bgColor":"#333333","bgGradient":"","textColor":"#333333","headingColor":"#333333","borderColor":"#333333","borderGradient":""},"show_vip_btn":true,"post_per_page":10,"show_ticket_btn":true,"layout":"carousel","display":true,"blog":{"id":"","styles":[],"ticket":true,"bookBtn":true,"limiter":10,"gridOptions":[]},"carousel":{"id":"","styles":{"bgColor":"red","textColor":"blue","accentColor":"yellow","buttonColor":"orange","paginationColor":"green","ageBgColor":"purple"},"limiter":5,"swiperOptions":[]}},"slider":{"display":false,"fontSize":"12px","minHeight":"100vh","swiper":{"loop":true,"speed":500,"effect":"slide","parallax":false,"duration":2,"autoplay":true,"autoplayDelay":4200,"autoplayOnInteractions":false},"colors":{"sliderColor":"#ffffff","sliderBackground":"#111111"},"navigation":{"size":"1.8rem","display":true,"colors":{"navBg":"#111111","navBgHover":"#111111","navBgGradient":"","navBgGradientHover":"","navColor":"#ffffff","navColorHover":"#ffffff"},"borders":{"linked":true,"top":{"width":"3px","color":"#333333","style":"solid"},"left":{"width":"3px","color":"#333333","style":"solid"},"right":{"width":"3px","color":"#333333","style":"solid"},"bottom":{"width":"3px","color":"#333333","style":"solid"}},"radius":{"linked":true,"topLeft":"100px","topRight":"100px","bottomLeft":"100px","bottomRight":"100px"},"padding":{"linked":true,"top":"0px","left":"0px","right":"0px","bottom":"0px"}},"pagination":{"display":true,"markers":true,"fractions":true,"colors":{"separatorColor":"#ffffff","pagColor":"#ffffff","pagBg":"#111111","pagHoverBg":"#111111","pagActiveBg":"#32936F"},"borders":{"linked":true,"top":{"width":"none","color":"#333333","style":"solid"},"left":{"width":"none","color":"#333333","style":"solid"},"right":{"width":"none","color":"#333333","style":"solid"},"bottom":{"width":"none","color":"#333333","style":"solid"}},"radius":{"linked":true,"topLeft":"999px","topRight":"999px","bottomLeft":"999px","bottomRight":"999px"},"padding":{"linked":true,"top":"0px","left":"0px","right":"0px","bottom":"0px"}},"autoplay":{"colors":{"autoplayBg":"rgb(100, 149, 237)","autoplayColor":"#fffffff"},"borders":{"linked":true,"top":{"width":"none","color":"#333333","style":"solid"},"left":{"width":"none","color":"#333333","style":"solid"},"right":{"width":"none","color":"#333333","style":"solid"},"bottom":{"width":"none","color":"#333333","style":"solid"}},"radius":{"linked":true,"topLeft":"999px","topRight":"999px","bottomLeft":"999px","bottomRight":"999px"},"padding":{"linked":true,"top":"0px","left":"0px","right":"0px","bottom":"0px"}},"borders":{"linked":true,"top":{"width":"none","color":"#333333","style":"solid"},"left":{"width":"none","color":"#333333","style":"solid"},"right":{"width":"none","color":"#333333","style":"solid"},"bottom":{"width":"none","color":"#333333","style":"solid"}},"radius":{"linked":true,"topLeft":"none","topRight":"none","bottomLeft":"none","bottomRight":"none"}}} -->
<style type="text/css" rel="stylesheet">
          .events-block.events-block-51496fac-2a98-4618-a1fe-9ffa6f9b725e {
            
          }
          
          /* SLIDER */
          .events-block.events-block-51496fac-2a98-4618-a1fe-9ffa6f9b725e .__eb_inst_tar .swiper {
            border-top: 
              none
              solid
              #333333;
            border-left: 
              none
              solid
              #333333;
            border-right: 
              none
              solid
              #333333;
            border-bottom: 
              none
              solid
              #333333;
            border-top-left-radius: none;
            border-top-right-radius: none;
            border-bottom-left-radius: none;
            border-bottom-right-radius: none;
            font-size: 12px;
            color: #ffffff;
            background-color: #111111;
          }

          /* SLIDER NAVIGATION */
          .events-block.events-block-51496fac-2a98-4618-a1fe-9ffa6f9b725e .__eb_inst_tar .swiper .swiper-button-next,
          .events-block.events-block-51496fac-2a98-4618-a1fe-9ffa6f9b725e .__eb_inst_tar .swiper .swiper-button-prev {
            display: flex;
            visibility: visible;
            padding-top: 0px;
            padding-left: 0px;
            padding-right: 0px;
            padding-bottom: 0px;
            border-top: 
              3px
              solid
              #333333;
            border-left: 
              3px
              solid
              #333333;
            border-right: 
              3px
              solid
              #333333;
            border-bottom: 
              3px
              solid
              #333333;
            border-top-left-radius: 100px;
            border-top-right-radius: 100px;
            border-bottom-left-radius: 100px;
            border-bottom-right-radius: 100px;
          }

          /* SLIDER PAGINATION */
          .events-block.events-block-51496fac-2a98-4618-a1fe-9ffa6f9b725e .__eb_inst_tar .swiper-pagination {
            display: flex;
            visibility: visible;
          }
          .events-block.events-block-51496fac-2a98-4618-a1fe-9ffa6f9b725e .__eb_inst_tar .swiper-pagination .markers {
            display: flex;
            visibility: visible;
          }
          .events-block.events-block-51496fac-2a98-4618-a1fe-9ffa6f9b725e .__eb_inst_tar .swiper-pagination .markers .marker-item {
            border-top: 
              none
              solid
              #333333;
            border-left: 
              none
              solid
              #333333;
            border-right: 
              none
              solid
              #333333;
            border-bottom: 
              none
              solid
              #333333;
            border-top-left-radius: 999px;
            border-top-right-radius: 999px;
            border-bottom-left-radius: 999px;
            border-bottom-right-radius: 999px;
            padding-top: 0px;
            padding-left: 0px;
            padding-right: 0px;
            padding-bottom: 0px;
          }
          .events-block.events-block-51496fac-2a98-4618-a1fe-9ffa6f9b725e .__eb_inst_tar .swiper-pagination .fractions {
            display: flex;
            visibility: visible;
          }
          .events-block.events-block-51496fac-2a98-4618-a1fe-9ffa6f9b725e .__eb_inst_tar .swiper-pagination .fractions .separator {
            color: #ffffff;
          }
          
          /* SLIDER AUTOPLAY */
          .events-block.events-block-51496fac-2a98-4618-a1fe-9ffa6f9b725e .__eb_inst_tar .swiper .autoplay-progress {
            display: flex;
            visibility: flex;
            border-top: 
              none
              solid
              #333333;
            border-left: 
              none
              solid
              #333333;
            border-right: 
              none
              solid
              #333333;
            border-bottom: 
              none
              solid
              #333333;
            border-top-left-radius: 999px;
            border-top-right-radius: 999px;
            border-bottom-left-radius: 999px;
            border-bottom-right-radius: 999px;
            padding-top: 0px;
            padding-left: 0px;
            padding-right: 0px;
            padding-bottom: 0px;
          }

          /* Slide Template &amp; links */
          .events-block .swiper .content .__template .__meta_tag.__date {
            display: flex; visibility: visible;
          }
          .events-block .swiper .content .__template .__meta_tag.__time {
            display: flex; visibility: visible;
          }
          .events-block .swiper .content .__template .__meta_tag.__age {
            display: flex; visibility: visible;
          }
          .events-block .swiper .content .__template .__meta_tag.__price {
            display: flex; visibility: visible;
          }
          .events-block .swiper .content .__template .__excerpt {
            display: flex; visibility: visible;
          }
          .events-block .swiper .content .__template .__left {
            display: flex; visibility: visible;
          }
          
              .events-block .swiper .content .__template .__left {
                display: flex;
                visibility: visible;
              }
            
          .events-block .swiper .content .__template .__title {
            display: flex; visibility: visible;
          }
          .events-block .swiper .content .__template .__excerpt a,
          .events-block .swiper .content .__template .__excerpt a:link,
          .events-block .swiper .content .__template .__excerpt a:visited,
          .events-block .swiper .content .__template .__excerpt a:active,
          .events-block .swiper .content .__template .__excerpt a:focus {
            color: #ffffff;
            background: initial;
          }
          .events-block .swiper .content .__template .__excerpt a:hover {
            color: #ffffff;
            background: #ffffff;
          }
          .events-block .swiper .content .__template .__actions .__btn,
          .events-block .swiper .content .__template .__actions .__btn.__ticket,
          .events-block .swiper .content .__template .__actions .__btn.__vip {
            padding-top: 5px;
            padding-left: 18px;
            padding-right: 18px;
            padding-bottom: 5px;
            border-top: 
              1px
              solid
              #ffffff;
            border-left: 
              1px
              solid
              #ffffff;
            border-right: 
              1px
              solid
              #ffffff;
            border-bottom: 
              1px
              solid
              #ffffff;
            border-top-left-radius: 999px;
            border-top-right-radius: 999px;
            border-bottom-left-radius: 999px;
            border-bottom-right-radius: 999px;
          }

          .events-block .swiper .content .__template .__actions .__btn.__ticket {
            display: flex; visibility: visible;
            color: initial;
            background: cornflowerblue;
          }
          .events-block .swiper .content .__template .__actions .__btn.__ticket:hover {
            color: initial;
            background: initial;
          }
          .events-block .swiper .content .__template .__actions .__btn.__vip {
            display: flex; visibility: visible;
            color: initial;
            background: initial;
          }
          .events-block .swiper .content .__template .__actions .__btn.__vip:hover {
            color: initial;
            background: initial;
          }
          
              .events-block .swiper .content .__template.custom.custom-item-0 .__overlay {
                background: #000000;
                background-color: #000000;
              }
            
        </style><div class="wp-block-rhythmz-events-block alignwide events-block events-block-51496fac-2a98-4618-a1fe-9ffa6f9b725e align-wide justify-left" data-events="{&quot;styles&quot;:{&quot;borderColor&quot;:&quot;#333333&quot;},&quot;colors&quot;:{&quot;bgColor&quot;:&quot;#333333&quot;,&quot;bgGradient&quot;:&quot;&quot;,&quot;textColor&quot;:&quot;#333333&quot;,&quot;headingColor&quot;:&quot;#333333&quot;,&quot;borderColor&quot;:&quot;#333333&quot;,&quot;borderGradient&quot;:&quot;&quot;},&quot;show_vip_btn&quot;:true,&quot;post_per_page&quot;:10,&quot;show_ticket_btn&quot;:true,&quot;layout&quot;:&quot;carousel&quot;,&quot;display&quot;:true,&quot;blog&quot;:{&quot;id&quot;:&quot;&quot;,&quot;styles&quot;:[],&quot;ticket&quot;:true,&quot;bookBtn&quot;:true,&quot;limiter&quot;:10,&quot;gridOptions&quot;:[]},&quot;carousel&quot;:{&quot;id&quot;:&quot;&quot;,&quot;styles&quot;:{&quot;bgColor&quot;:&quot;red&quot;,&quot;textColor&quot;:&quot;blue&quot;,&quot;accentColor&quot;:&quot;yellow&quot;,&quot;buttonColor&quot;:&quot;orange&quot;,&quot;paginationColor&quot;:&quot;green&quot;,&quot;ageBgColor&quot;:&quot;purple&quot;},&quot;limiter&quot;:5,&quot;swiperOptions&quot;:[]}}" data-slider="{&quot;display&quot;:false,&quot;fontSize&quot;:&quot;12px&quot;,&quot;minHeight&quot;:&quot;100vh&quot;,&quot;swiper&quot;:{&quot;loop&quot;:true,&quot;speed&quot;:500,&quot;effect&quot;:&quot;slide&quot;,&quot;parallax&quot;:false,&quot;duration&quot;:2,&quot;autoplay&quot;:true,&quot;autoplayDelay&quot;:4200,&quot;autoplayOnInteractions&quot;:false},&quot;colors&quot;:{&quot;sliderColor&quot;:&quot;#ffffff&quot;,&quot;sliderBackground&quot;:&quot;#111111&quot;},&quot;navigation&quot;:{&quot;size&quot;:&quot;1.8rem&quot;,&quot;display&quot;:true,&quot;colors&quot;:{&quot;navBg&quot;:&quot;#111111&quot;,&quot;navBgHover&quot;:&quot;#111111&quot;,&quot;navBgGradient&quot;:&quot;&quot;,&quot;navBgGradientHover&quot;:&quot;&quot;,&quot;navColor&quot;:&quot;#ffffff&quot;,&quot;navColorHover&quot;:&quot;#ffffff&quot;},&quot;borders&quot;:{&quot;linked&quot;:true,&quot;top&quot;:{&quot;width&quot;:&quot;3px&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;left&quot;:{&quot;width&quot;:&quot;3px&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;right&quot;:{&quot;width&quot;:&quot;3px&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;bottom&quot;:{&quot;width&quot;:&quot;3px&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;}},&quot;radius&quot;:{&quot;linked&quot;:true,&quot;topLeft&quot;:&quot;100px&quot;,&quot;topRight&quot;:&quot;100px&quot;,&quot;bottomLeft&quot;:&quot;100px&quot;,&quot;bottomRight&quot;:&quot;100px&quot;},&quot;padding&quot;:{&quot;linked&quot;:true,&quot;top&quot;:&quot;0px&quot;,&quot;left&quot;:&quot;0px&quot;,&quot;right&quot;:&quot;0px&quot;,&quot;bottom&quot;:&quot;0px&quot;}},&quot;pagination&quot;:{&quot;display&quot;:true,&quot;markers&quot;:true,&quot;fractions&quot;:true,&quot;colors&quot;:{&quot;separatorColor&quot;:&quot;#ffffff&quot;,&quot;pagColor&quot;:&quot;#ffffff&quot;,&quot;pagBg&quot;:&quot;#111111&quot;,&quot;pagHoverBg&quot;:&quot;#111111&quot;,&quot;pagActiveBg&quot;:&quot;#32936F&quot;},&quot;borders&quot;:{&quot;linked&quot;:true,&quot;top&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;left&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;right&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;bottom&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;}},&quot;radius&quot;:{&quot;linked&quot;:true,&quot;topLeft&quot;:&quot;999px&quot;,&quot;topRight&quot;:&quot;999px&quot;,&quot;bottomLeft&quot;:&quot;999px&quot;,&quot;bottomRight&quot;:&quot;999px&quot;},&quot;padding&quot;:{&quot;linked&quot;:true,&quot;top&quot;:&quot;0px&quot;,&quot;left&quot;:&quot;0px&quot;,&quot;right&quot;:&quot;0px&quot;,&quot;bottom&quot;:&quot;0px&quot;}},&quot;autoplay&quot;:{&quot;colors&quot;:{&quot;autoplayBg&quot;:&quot;rgb(100, 149, 237)&quot;,&quot;autoplayColor&quot;:&quot;#fffffff&quot;},&quot;borders&quot;:{&quot;linked&quot;:true,&quot;top&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;left&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;right&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;bottom&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;}},&quot;radius&quot;:{&quot;linked&quot;:true,&quot;topLeft&quot;:&quot;999px&quot;,&quot;topRight&quot;:&quot;999px&quot;,&quot;bottomLeft&quot;:&quot;999px&quot;,&quot;bottomRight&quot;:&quot;999px&quot;},&quot;padding&quot;:{&quot;linked&quot;:true,&quot;top&quot;:&quot;0px&quot;,&quot;left&quot;:&quot;0px&quot;,&quot;right&quot;:&quot;0px&quot;,&quot;bottom&quot;:&quot;0px&quot;}},&quot;borders&quot;:{&quot;linked&quot;:true,&quot;top&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;left&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;right&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;bottom&quot;:{&quot;width&quot;:&quot;none&quot;,&quot;color&quot;:&quot;#333333&quot;,&quot;style&quot;:&quot;solid&quot;}},&quot;radius&quot;:{&quot;linked&quot;:true,&quot;topLeft&quot;:&quot;none&quot;,&quot;topRight&quot;:&quot;none&quot;,&quot;bottomLeft&quot;:&quot;none&quot;,&quot;bottomRight&quot;:&quot;none&quot;}}" data-slides="{&quot;age&quot;:true,&quot;date&quot;:true,&quot;time&quot;:true,&quot;title&quot;:true,&quot;price&quot;:true,&quot;poster&quot;:true,&quot;excerpt&quot;:true,&quot;layout&quot;:&quot;centered&quot;,&quot;display&quot;:false,&quot;buttonOne&quot;:{&quot;url&quot;:&quot;rhythmzlounge.com/upcoming-events&quot;,&quot;label&quot;:&quot;Get Tickets&quot;,&quot;display&quot;:true},&quot;buttonTwo&quot;:{&quot;url&quot;:&quot;rhythmzlounge.com/reservations&quot;,&quot;label&quot;:&quot;The VIP Experience&quot;,&quot;display&quot;:true},&quot;otherSlides&quot;:[{&quot;title&quot;:&quot;Rhythmz&quot;,&quot;tagline&quot;:&quot;Omaha, NE&quot;,&quot;excerpt&quot;:&quot;&quot;,&quot;mediaId&quot;:&quot;&quot;,&quot;mimeType&quot;:&quot;video&quot;,&quot;mediaSrc&quot;:&quot;http://localhost/rhythmzlounge.com/wp-content/customs/video/home.mp4&quot;,&quot;slideType&quot;:&quot;other-slide&quot;,&quot;buttonOne&quot;:{&quot;url&quot;:&quot;rhythmzlounge.com/upcoming-events&quot;,&quot;label&quot;:&quot;Get Tickets&quot;,&quot;display&quot;:true},&quot;buttonTwo&quot;:{&quot;url&quot;:&quot;rhythmzlounge.com/reservations&quot;,&quot;label&quot;:&quot;The VIP Experience&quot;,&quot;display&quot;:true}}],&quot;colors&quot;:{&quot;slideText&quot;:&quot;#ffffff&quot;,&quot;slideBackground&quot;:&quot;#222222&quot;,&quot;metaColor&quot;:&quot;#444444&quot;,&quot;overlayColor&quot;:&quot;#ffffff&quot;,&quot;accentColor&quot;:&quot;#ffffff&quot;,&quot;linkColor&quot;:&quot;#ffffff&quot;,&quot;linkBackground&quot;:&quot;&quot;,&quot;linkGradient&quot;:&quot;&quot;,&quot;linkColorHover&quot;:&quot;#ffffff&quot;,&quot;linkBackgroundHover&quot;:&quot;#ffffff&quot;,&quot;linkGradientHover&quot;:&quot;&quot;},&quot;button&quot;:{&quot;padding&quot;:{&quot;linked&quot;:false,&quot;top&quot;:&quot;5px&quot;,&quot;left&quot;:&quot;18px&quot;,&quot;right&quot;:&quot;18px&quot;,&quot;bottom&quot;:&quot;5px&quot;},&quot;borders&quot;:{&quot;linked&quot;:true,&quot;top&quot;:{&quot;width&quot;:&quot;1px&quot;,&quot;color&quot;:&quot;#ffffff&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;left&quot;:{&quot;width&quot;:&quot;1px&quot;,&quot;color&quot;:&quot;#ffffff&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;right&quot;:{&quot;width&quot;:&quot;1px&quot;,&quot;color&quot;:&quot;#ffffff&quot;,&quot;style&quot;:&quot;solid&quot;},&quot;bottom&quot;:{&quot;width&quot;:&quot;1px&quot;,&quot;color&quot;:&quot;#ffffff&quot;,&quot;style&quot;:&quot;solid&quot;}},&quot;radius&quot;:{&quot;linked&quot;:true,&quot;topLeft&quot;:&quot;999px&quot;,&quot;topRight&quot;:&quot;999px&quot;,&quot;bottomLeft&quot;:&quot;999px&quot;,&quot;bottomRight&quot;:&quot;999px&quot;}},&quot;radius&quot;:{&quot;linked&quot;:true},&quot;padding&quot;:{&quot;linked&quot;:true},&quot;borders&quot;:{&quot;linked&quot;:true}}" data-booking="{}"><div class="__eb_inst_tar"></div></div>
<!-- /wp:rhythmz/events-block --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:cover {"url":"http://localhost/rhythmzlounge.com/wp-content/uploads/2020/06/maze-black.png","id":1069,"alt":"Rhythmz Maze Black","isRepeated":true,"dimRatio":50,"customOverlayColor":"#3b3b3b","isUserOverlayColor":false,"minHeightUnit":"em","sizeSlug":"full","align":"full","style":{"color":{"duotone":"var:preset|duotone|grayscale"},"spacing":{"padding":{"top":"var:preset|spacing|small","bottom":"var:preset|spacing|small","left":"var:preset|spacing|small","right":"var:preset|spacing|small"},"blockGap":"0","margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-repeated" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--small);padding-right:var(--wp--preset--spacing--small);padding-bottom:var(--wp--preset--spacing--small);padding-left:var(--wp--preset--spacing--small)"><div role="img" aria-label="Rhythmz Maze Black" class="wp-block-cover__image-background wp-image-1069 size-full is-repeated" style="background-position:50% 50%;background-image:url(http://localhost/rhythmzlounge.com/wp-content/uploads/2020/06/maze-black.png)"></div><span aria-hidden="true" class="wp-block-cover__background has-background-dim" style="background-color:#3b3b3b"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide"><!-- wp:spacer {"height":"42px"} -->
<div style="height:42px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","level":3,"align":"wide","className":"zapfino","style":{"typography":{"lineHeight":"1.1"},"spacing":{"margin":{"top":"var:preset|spacing|small","bottom":"var:preset|spacing|small"}}},"fontSize":"large"} -->
<h3 class="wp-block-heading alignwide has-text-align-center zapfino has-large-font-size" style="margin-top:var(--wp--preset--spacing--small);margin-bottom:var(--wp--preset--spacing--small);line-height:1.1">Rhythmz</h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"align":"left"} -->
<p class="has-text-align-left">Consistently ranked one of the top nightlife venues in Omaha, restructured and remodeled after a $1 million renovation to kick off the nightclub’s TWELVE seasons. Rhythmz Lounge offers its guests the definitive omaha nightlife experience. The quintessential nightspot fusses the appeals of an ultra-exclusive lounge and a high-energy nightclub. Rhythmz is home to celebrities…</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"align":"wide","layout":{"type":"flex","justifyContent":"right","verticalAlignment":"center"}} -->
<div class="wp-block-buttons alignwide"><!-- wp:button {"style":{"spacing":{"padding":{"left":"var:preset|spacing|extra-large","right":"var:preset|spacing|extra-large","top":"0","bottom":"0"}},"border":{"radius":{"topLeft":"3px","topRight":"3px","bottomLeft":"3px","bottomRight":"3px"}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" style="border-top-left-radius:3px;border-top-right-radius:3px;border-bottom-left-radius:3px;border-bottom-right-radius:3px;padding-top:0;padding-right:var(--wp--preset--spacing--extra-large);padding-bottom:0;padding-left:var(--wp--preset--spacing--extra-large)">Learn More</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"align":"full","className":"insta-feed-container","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull insta-feed-container" id="insta-feed-container"><!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide"><!-- wp:shortcode -->
[instagram-feed]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->