"use strict";



//===============================================
// GLOBAL VARIABLES
//===============================================
const doc 				= jQuery(document);
const html 				= doc.find('html');
const body 				= doc.find('body');
const __site_page 		= doc.find('main#page');//check
const __site_header 	= doc.find('header#site_header');
const __site_content	= doc.find('main#page_contents'); //check
const __site_footer 	= doc.find('footer#site_footer');//check

//animation controls
const loading 			= 'loading';
const open 				= 'open';
const close 			= 'close';


jQuery(document, window, jQuery).ready(function()
{
	//////////////////////////////////////////
	// remove cart open and close on mouse events
	//////////////////////////////////////////
	if( doc.find('div.woocommerce').length >= 1 )
	{
		return;
	}
	else
	{
		doc.on('mouseenter', 'li.cart-lists *',  function()
		{
			jQuery(this).find('div.cart-preview').css({'visibility':'visible', 'display':'block'});
			remove_cart_item();
			
			return;
		});
		
		doc.on('mouseleave', 'li.cart-lists', function()
		{
			jQuery(this).find('div.cart-preview').removeAttr('style');
			return;
		});
	}
	
	
	
	//////////////////////////////////////////
	// remove cart item woo
	//////////////////////////////////////////
	function remove_cart_item()
	{
		doc.find('div.remove-item').each(function()
		{
			var curent_item = jQuery(this);
			var url_host = location.hostname;
			var url_protocol = location.protocol;
				
				
			jQuery(this).on('click', function(e)
			{
				e.preventDefault();
				e.stopPropagation();
				
				var product_id = jQuery(this).data('product-id');
				var product_name = jQuery(this).data('product-title');
				
				jQuery.ajax(
				{
					type: "POST",
					url: url_protocol + '//' + url_host + '/wp-admin/admin-ajax.php',
					data: { action: 'remove_item_from_cart', 'product_id': '' + product_id + '' },
					success: function (res)
					{
						if (res)
						{
							alert(product_name + ' was removed Successfully', product_removed());
						}
					}
				},  product_removed() );
				
				function product_removed()
				{
					curent_item.parent().parent().remove();
					
					if( doc.find('div.cart-preview div.name-by-image').length <= 0 )
					{
						doc.find('div.cart_total').remove();
					}
				}
			});
		});
		
	}
	
});




//////////////////////////////////////////
// Mobile Menu
//////////////////////////////////////////
(function mobile_menu()
{
	const hambuger_trigger = doc.find('div#hamburger');
	const hambuger_content	= doc.find('div.hamburger-overlay');
	const animation_speed 	= 'fast';
	const animation_type 	= 'slideInDown';
	
	doc.on('click', 'div#hamburger', function(e)
	{
		e.preventDefault();
		e.stopPropagation();
		
		var hambuger_state = jQuery(this);
		
		if( hambuger_state.hasClass(open) && hambuger_content.hasClass(open) )
		{
			//close sidebar
			body.removeClass('rm_overflow');
			html.removeClass('rm_overflow');
			
			hambuger_close_helper();
		}
		else if( hambuger_state.hasClass(close) && hambuger_content.hasClass(close) )
		{
			//open sideba
			body.addClass('rm_overflow');
			html.addClass('rm_overflow');
			
			hambuger_open_helper();
		}
		else
		{
			//reset sidebar
			hambuger_state.removeClass(close);
			hambuger_state.removeClass(open);
			hambuger_state.addClass(close);
			
			hambuger_content.removeClass(close);
			hambuger_content.removeClass(open);
			hambuger_content.addClass(close);
			return;
		}
	});
	
	function hambuger_open_helper()
	{
		if( hambuger_trigger.hasClass(loading) || hambuger_content.hasClass(loading) )
		{
			return;
		}
		else
		{
			if( determin_speed(animation_speed) === false )
			{
				//no animation
				hambuger_content.removeClass(close + ' ' + loading).addClass(open);
				hambuger_trigger.removeClass(close + ' ' + loading).addClass(open);
			}
			else
			{
				hambuger_content.addClass(open + ' ' + loading).queue(function(next)
				{
					hambuger_content.addClass( 'animate__animated animate__' 
					+ animation_type + ' animate__' + animation_speed ).delay(determin_speed(animation_speed)).queue(function(next)
					{
						hambuger_content.removeClass( 'animate__animated animate__' + animation_type + ' animate__' + animation_speed );
						hambuger_content.removeClass(loading);
						next();
					});
					
					hambuger_content.removeClass(close);
					hambuger_trigger.removeClass(close);
					hambuger_trigger.addClass(open + ' fixed');
					next();
				});
			}
		}
	}
	function hambuger_close_helper()
	{
		if( hambuger_trigger.hasClass(loading) || hambuger_content.hasClass(loading) )
		{
			return;
		}
		else
		{
			if( determin_speed(animation_speed) === false )
			{
				//no animation
				hambuger_content.removeClass(open + ' ' + loading).addClass(close);
				hambuger_trigger.removeClass(open + ' ' + loading).addClass(close);
			}
			else
			{
				hambuger_content.addClass(loading).queue(function(next)
				{
					hambuger_content.addClass( 'animate__animated animate__' 
					+ determin_out_animation( animation_type ) + ' animate__' + animation_speed ).delay(determin_speed(animation_speed)).queue(function(next)
					{
						hambuger_content.removeClass( 'animate__animated animate__' + determin_out_animation( animation_type )
						+ ' animate__' + animation_speed );
						hambuger_content.removeClass(open + ' ' + loading).addClass(close);
						next();
					});
					
					hambuger_content.removeClass(open);
					hambuger_trigger.removeClass(open);
					hambuger_trigger.removeClass('fixed');
					hambuger_trigger.addClass(close);
					
					next();
				});
			}
		}
	}
	//animation speed to int
	function determin_speed( alpha_speed )
	{
		var numeric_speed;
		
		if( alpha_speed === 'faster' )
		{
			numeric_speed = 500;
		}
		else if( alpha_speed === 'fast' )
		{
			numeric_speed = 800;
		}
		else if( alpha_speed === 'slow' )
		{
			numeric_speed = 2000;
		}
		else if( alpha_speed === 'slower' )
		{
			numeric_speed = 3000;
		}
		else
		{
			numeric_speed = false;
		}
		return numeric_speed;
	}
	function oposite_animations( active_animation, in_or_out = 'In' )
	{
		var oposite;
		

		if( active_animation === 'slide'+ in_or_out + 'Left' )
		{
			oposite = 'slide'+ in_or_out + 'Right';
		}
		else if( active_animation === 'Zoom'+ in_or_out + 'Left' )
		{
			oposite = 'zoom'+ in_or_out + 'Right';
		}
		else if( active_animation === 'back'+ in_or_out + 'Left' )
		{
			oposite = 'back'+ in_or_out + 'Right';
		}
		else if( active_animation === 'bounce'+ in_or_out + 'Left' )
		{
			oposite = 'bounce'+ in_or_out + 'Right';
		}
		else if( active_animation === 'fade'+ in_or_out + 'Left' )
		{
			oposite = 'fade'+ in_or_out + 'Right';
		}
		else if( active_animation === 'lightSpeed'+ in_or_out + 'Left' )
		{
			oposite = 'lightSpeed'+ in_or_out + 'Right';
		}
		else if( active_animation === 'slideInDown' )
		{
			oposite = 'slideOutUp';
		}
		return oposite;
	}
	function determin_out_animation( in_animation )
	{
		var out_animation;
		
		if(in_animation == 'slideInLeft' )
		{
			out_animation = 'slideOutLeft';
		}
		else if(in_animation == 'ZoomInLeft' )
		{
			out_animation = 'ZoomOutLeft';
		}
		else if(in_animation == 'backInLeft' )
		{
			out_animation = 'backOutLeft';
		}
		else if(in_animation == 'bounceInLeft' )
		{
			out_animation = 'bounceOutLeft';
		}
		else if(in_animation == 'fadeInLeft' )
		{
			out_animation = 'fadeOutLeft';
		}
		else if(in_animation == 'lightSpeedInLeft' )
		{
			out_animation = 'lightSpeedOutLeft';
		}
		else if(in_animation == 'slideInDown' )
		{
			out_animation = 'slideOutUp';
		}
		return out_animation;
	}
})();


//////////////////////////////////////////
// Sticky header
//////////////////////////////////////////
(function header_fixed_on_scrol()
{
	if( __site_header.hasClass('top') && __site_header.hasClass('fixed_on_scrol') )
	{
		var header = doc.find('header#site_header.top.fixed_on_scrol');
		var sticky = header.innerHeight();

		jQuery(document).on('scroll', function()
		{
			fixed_to_top();
		});
		
		function fixed_to_top()
		{
			if (window.pageYOffset > sticky )
			{
				header.addClass('sticky');
			}
			else
			{
				header.removeClass('sticky');
			}
			return;
		}
	}
	
})();


//////////////////////////////////////////
// Paralax footer
//////////////////////////////////////////
(function paralax_footer()
{
	var $footer_paralax = 'paralax';
	var $header_paralax = 'paralax-footer';
	
	
	
	function add_margins()
	{
		if( __site_header.hasClass( $header_paralax ) && __site_footer.hasClass( $footer_paralax ) )
		{
			/////////////////////////////////////////////////
			//the site header is at the -> left or right
			/////////////////////////////////////////////////
			if(	body.hasClass('home') && ! __site_content.hasClass('other_pages') )
			{
				//get the footer height
				var footer_height = __site_footer.outerHeight() + 280;
				
				//add the footer height to the main element before
				__site_content.css(
				{
					'margin-bottom' : footer_height + 'px'
				});
			}
			else
			{
				//get the footer height
				var footer_height = __site_footer.outerHeight();
				
				//add the footer height to the main element before
				__site_content.css(
				{
					'margin-bottom' : footer_height + 'px'
				});
			}
			
			return;
		}
		else
		{
			return;
		}
	}
	add_margins()
	
	
	window.addEventListener('resize', function ()
	{
		__site_content.removeAttr('style').delay(50).queue(function(next)
		{
			add_margins();
			
			next();
		});
	});
	
	
	
})();


//////////////////////////////////////////
// Employment Slider
//////////////////////////////////////////
function employment_slide_init()
{
	var initialize_swiper = new Swiper('div.swiper-container.employment',
	{
		autoplay:
		{
			delay: 4000,
		},
		speed: 1000,
		spaceBetween: 0,
		loop: true,
		disableOnInteraction: false,
		pagination:
		{
			el: '.swiper-pagination',
			type: 'bullets',
		},
		navigation:
		{
			nextEl: '.swiper-button-next',
			prevEl: '.swiper-button-prev',
		},
	});
	return;
}
jQuery(document,window,jQuery, Swiper).ready(function($)
{
	var emploment_slide_layout = $('<div class="swiper-container employment">'
	+ '<div class="swiper-wrapper emploment_slide_nest">'
		+ '<div class="swiper-slide models">'
			+ '<div class="employmet_image">'
				+ '<img src="https://www.rhythmzlounge.com/wp-content/uploads/2020/06/models-480x480.jpg" >'
			+ '</div>'
			+ '<div class="caption">Models</div>'
		+ '</div>'


		+ '<div class="swiper-slide security">'
			+ '<div class="employmet_image">'
				+ '<img src="https://www.rhythmzlounge.com/wp-content/uploads/2020/06/security-480x480.jpg" >'
			+ '</div>'
			+ '<div class="caption">Security</div>'
		+ '</div>'


		+ '<div class="swiper-slide waitress">'
			+ '<div class="employmet_image">'
				+ '<img src="https://www.rhythmzlounge.com/wp-content/uploads/2020/06/cocktail-waitress.jpg" >'
			+ '</div>'
			+ '<div class="caption">Cocktail Waitress</div>'
		+ '</div>'


		+ '<div class="swiper-slide chef">'
			+ '<div class="employmet_image">'
				+ '<img src="https://www.rhythmzlounge.com/wp-content/uploads/2020/06/chef-480x480.jpg" >'
			+ '</div>'
			+ '<div class="caption">Chef</div>'
		+ '</div>'


		+ '<div class="swiper-slide bar-back">'
			+ '<div class="employmet_image">'
				+ '<img src="https://www.rhythmzlounge.com/wp-content/uploads/2020/06/barback-480x480.jpg" >'
			+ '</div>'
			+ '<div class="caption">Bar-back</div>'
		+ '</div>'

		

		+ '<div class="swiper-slide bartender">'
			+ '<div class="employmet_image">'
				+ '<img src="https://www.rhythmzlounge.com/wp-content/uploads/2020/06/bartender-480x480.jpg" >'
			+ '</div>'
			+ '<div class="caption">Bartender</div>'
		+ '</div>'

		

		+ '<div class="swiper-slide promoters">'
			+ '<div class="employmet_image">'
				+ '<img src="https://www.rhythmzlounge.com/wp-content/uploads/2020/06/promoters-480x480.jpg" >'
			+ '</div>'
			+ '<div class="caption">Promoters</div>'
		+ '</div>'
		
	+ '</div>'
	+ '</div>');

	$(document).find('div#employmet_slider').append( emploment_slide_layout );

	return $( employment_slide_init() );

});