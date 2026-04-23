function admin_choose_image_slider()
{
	var mediaUploader;
	jQuery(document).on('click', 'input.upload_slide', function(e)
	{
		e.preventDefault();
		var slide_img_btn = jQuery(this).attr('id');
		var image_input_id = slide_img_btn.substring(10);
		
		if( mediaUploader )
		{
			mediaUploader.open();
			return;
		}
		mediaUploader = wp.media.frames.file_frame = wp.media(
		{
			title: 'slide image button',
			button:
			{
				text: 'Select'
			},
			multiple: false
		});
		
		mediaUploader.on('select', function()
		{
			attachment = mediaUploader.state().get('selection').first().toJSON();
			jQuery(document).find('input#' + image_input_id).val(attachment.url);
			jQuery(document).find('.rhythmz-slider-form').submit();
		});
		
		mediaUploader.open();
	});
	

	jQuery(document).on('click', 'input.remove_slide', function(e)
	{
		e.preventDefault();
		
		var slide_remove_btn = jQuery(this).attr('id');
		var slide_image_input_id = slide_remove_btn.substring(7);
		
		var answer = confirm("Are you sure you want to remove this slide image?");
		if( answer == true )
		{
			jQuery( 'input#'+ slide_image_input_id ).val('');
			jQuery('.rhythmz-slider-form').submit();
			return;
		}
		else
		{
			return;
		}
		return;
	});
}


var admin_slide_preview_controls = function ()
{
	//admin slide preview
	function Activate_slide_preview( get_active_slide_num )
	{
		var active_slide_num = get_active_slide_num;
			active_slide_num  = parseInt(get_active_slide_num);
		
		var slide_titles 			= [];
		var slide_subtitles 		= [];
		var slide_aditional_info 	= [];
		var slide_images 			= [];
		var slide_video_link 		= [];
		var slide_date 				= [];
		var slide_ticket_btn 		= [];
		var slide_vip_btn		 	= [];
		var slide_cancelled 		= [];
		var slide_live 				= [];
		var slide_types 			= [];
		
		
		for(var i = 1; i <= active_slide_num; i++ )
		{
			slide_titles.push( jQuery('input#slide-' + i + '-title').val() );
			slide_subtitles.push( jQuery('input#slide-' + i + '-subtitle').val() );
			slide_aditional_info.push( jQuery('input#slide-' + i + '-additional-info').val() );
			slide_images.push( jQuery('input#slide-' + i + '-image').val() );
			slide_video_link.push( jQuery('input#slide-' + i + '-video-link').val() );
			slide_date.push( jQuery('input#slide-' + i + '-date').val() );
			slide_ticket_btn.push( jQuery('input#slide-' + i + '-ticket-btn').is(':checked') );
			slide_vip_btn.push( jQuery('input#slide-' + i + '-vip-btn').is(':checked') );
			slide_cancelled.push( jQuery('input#slide-' + i + '-cancelled').is(':checked') );
			slide_live.push( jQuery('input#slide-' + i + '-activate').is(':checked') );
			slide_types.push( jQuery('select#slide-' + i + '-type').val() );
		}
		//console.log('itration count => ' + i + ' \ntitle array => ' + slide_titles + '\n');
		new slide_preview_output(
			active_slide_num, 
			slide_titles, 
			slide_subtitles, 
			slide_aditional_info, 
			slide_images, 
			slide_video_link, 
			slide_date, 
			slide_ticket_btn, 
			slide_vip_btn, 
			slide_cancelled, 
			slide_live, 
			slide_types
		);
		
		function slide_preview_output(
			get_active_slide_num, 
			get_slide_titles, 
			get_slide_subtitles, 
			get_slide_aditional_info, 
			get_slide_images, 
			get_slide_video_link, 
			get_slide_date, 
			get_slide_ticket_btn, 
			get_slide_vip_btn, 
			get_slide_cancelled, 
			get_slide_live, 
			get_slide_types
		)
		{
			this.get_active_slide_num 		= get_active_slide_num;
			this.get_slide_titles 			= get_slide_titles;
			this.get_slide_subtitles 		= get_slide_subtitles;
			this.get_slide_aditional_info 	= get_slide_aditional_info;
			this.get_slide_images  			= get_slide_images  ;
			this.get_slide_video_link 		= get_slide_video_link;
			this.get_slide_date 			= get_slide_date ;
			this.get_slide_ticket_btn 		= get_slide_ticket_btn;
			this.get_slide_vip_btn 			= get_slide_vip_btn;
			this.get_slide_cancelled 		= get_slide_cancelled;
			this.get_slide_live 			= get_slide_live;
			this.get_slide_types 			= get_slide_types ;
			
			
			var swiper_slide_main = jQuery('<div class="swiper-container flyerSlide">'
			+ '<div class="swiper-wrapper swiperSlideNest">'
			+ '</div>'
			+ '<!-- Add Arrows -->'
			+ '<div class="home swiper-button-next"><i class="fa fa-forward" aria-hidden="true"></i></div>'
			+ '<div class="home swiper-button-prev"><i class="fa fa-backward" aria-hidden="true"></i></div>'
			+ '<!-- Add Pagination -->'
			+ '<div class="swiper-pagination"></div>'
			+ '</div>');
			jQuery('div.rhythmz-admin-slide-preview').append( swiper_slide_main );
			
			
			for( var i = 0; i <=  get_active_slide_num - 1; i++ )
			{
				var new_slides_open = '<div class="swiper-slide home-slide-' + i + '">';
				var slide_media_type;
				
				if( get_slide_types[i] == 'video_n_image' )
				{
					slide_media_type = '<div class="rhySlideBg video">' 
					+ '<video muted="true" loop="true" autoplay="true" playsinline>' 
						+ '<source src="' + get_slide_video_link[i] + '" type="video/mp4">'
						+ 'Your browser does not support the video tag.'
					+ '</video>'
					+ '</div>'
					+ '<div class="homeSlideLeft">'
						+ '<img class="homeSlideImage" src="' + get_slide_images[i] + '" alt="' + get_slide_titles[i]  + '" >'
					+ '</div>';
				}
				else if( get_slide_types[i] == 'video_only' )
				{
					slide_media_type = '<div class="rhySlideBg video">' 
					+ '<video muted="true" loop="true" autoplay="true" playsinline>' 
						+ '<source src="' + get_slide_video_link[i] + '" type="video/mp4">'
						+ 'Your browser does not support the video tag.'
					+ '</video>'
					+ '</div>'
					+ '<div class="homeSlideLeft video">'
						+ '<video muted="true" loop="true" autoplay="true" playsinline>'
							+ '<source src="' + get_slide_video_link[i] + '" type="video/mp4">'
							+ 'Your browser does not support the video tag.'
						+ '</video>'
					+ '</div>';
				}
				else if( get_slide_types[i] == 'image_only' )
				{
					slide_media_type = '<div class="rhySlideBg" style="background-image: url(\'' + get_slide_images[i] + '\') !important;"></div>'
					+ '<div class="homeSlideLeft">'
						+ '<img class="homeSlideImage" src="' + get_slide_images[i] + '" alt="' + get_slide_titles[i]  + '" >'
					+ '</div>';
				}
				else
				{
					return;
				}
				

				var new_slides_close = '<div class="homeSlideRight">'
				+ '<div class="slideRightContainer">'
				+ '<h2 class="slideTitle" data-event_title="' + get_slide_titles[i] + '">'
				+ get_slide_titles[i]
				+ '</h2>'
				+ '<h3 class="slideSubtitle">'
				+ get_slide_subtitles[i]
				+ '</h3>'


				+ '<h4 class="slideDate">'
				+ '<a href="/rhythmz/calendar" target="_blank">'
				+ numeric_to_alpha_date( get_slide_date[i] )
				+ '</a>'
				+ '</h4>'
				
				+ '<p class="slideAditionalInfo">'
				+ get_slide_aditional_info[i]
				+ '</p>'

				+ '<a class="slideBtnAlink tickets" href="tickets" target="_blank">'
				+ '<div class="slidenBtn">'
				+ '<div class="slidenBtnIcon">'
				+ '<i class="fas fa-ticket-alt"></i>'
				+ '</div>'
				+ '<span>Tickets</span>'
				+ '</div>'
				+ '</a>'

				+ '<a class="slideBtnAlink vip" href="book-vip" target="_blank">'
				+ '<div class="slidenBtn">'
				+ '<div class="slidenBtnIcon">'
				+ '<i class="fa fa-beer" aria-hidden="true"></i>'
				+ '</div>'
				+ '<span>VIP</span>'
				+ '</div>'
				+ '</a>'

				+ '</div>'
				+ '</div>'
				
				+ '<div class="cancelled_bage hide">THIS EVENT WAS CANCELLED</div>'
				
				+ '</div>';
				
				jQuery(document).find('div.swiper-wrapper.swiperSlideNest').append(new_slides_open + slide_media_type + new_slides_close);
				
				//show or hide slide ticket buttons in preview
				if( get_slide_ticket_btn[i] == true || get_slide_ticket_btn[i] == 'true' )
				{
					jQuery('div.home-slide-' + i).find('a.slideBtnAlink.tickets').hide();
				}
				else
				{
					jQuery('div.home-slide-' + i).find('a.slideBtnAlink.tickets').show();
				}
				
				//show or hide slide vip buttons in preview
				if( get_slide_vip_btn[i] == true || get_slide_vip_btn[i] == 'true' )
				{
					jQuery('div.home-slide-' + i).find('a.slideBtnAlink.vip').hide();
				}
				else
				{
					jQuery('div.home-slide-' + i).find('a.slideBtnAlink.vip').show();
				}
				
				//mark event canclled or not
				if( get_slide_cancelled[i] == true || get_slide_cancelled[i] == 'true' )
				{
					jQuery('div.home-slide-' + i).find('div.cancelled_bage').removeClass('hide').addClass('show');
				}
				else
				{
					jQuery('div.home-slide-' + i).find('div.cancelled_bage').removeClass('show').addClass('hide');
				}
				
				//mark event live or not
				if( get_slide_live[i] == true || get_slide_live[i] == 'true' )
				{
					jQuery(document).find('div.home-slide-' + i + ' div.slide_is_not_live').remove();
					var slide_live = jQuery('<div class="slide_is_live">This slide will be made live on save.</div>');
					jQuery(document).find('div.home-slide-' + i + ' div.cancelled_bage').after(slide_live);
				}
				else
				{
					jQuery(document).find('div.home-slide-' + i + ' div.slide_is_live').remove();
					var slide_not_live = jQuery('<div class="slide_is_not_live">This slide will not be live on save.</div>');
					jQuery(document).find('div.home-slide-' + i +' div.cancelled_bage').after(slide_not_live);
				}
			}
			
			function numeric_to_alpha_date( numeric_date ) //date format [2020-11-20]
			{
				var slide_year = numeric_date;
					slide_year = slide_year.substring(0, slide_year.length-6);
					
				var slide_day = numeric_date;
					slide_day = slide_day.substring(8, slide_day.length-0);
					
				var slide_month = numeric_date;
					slide_month = slide_month.substring(5, slide_month.length-3);
				
				const slide_alpha_date = [
				'January',
				'Feburary',
				'March',
				'April',
				'May',
				'June',
				'July',
				'August',
				'September',
				'October',
				'November',
				'December'
				];
				var constructed_date;
				
				if( slide_month == 01 || slide_month == '01')
				{
					constructed_date = slide_alpha_date[0] + ' ' + slide_day + ', ' + slide_year;
					return constructed_date;
				}
				else if( slide_month == 02 || slide_month == '02')
				{
					constructed_date = slide_alpha_date[1] + ' ' + slide_day + ', ' + slide_year;
					return constructed_date;
				}
				else if( slide_month == 03 || slide_month == '03')
				{
					constructed_date = slide_alpha_date[2] + ' ' + slide_day + ', ' + slide_year;
					return constructed_date;
				}
				else if( slide_month == 04 || slide_month == '04')
				{
					constructed_date = slide_alpha_date[3] + ' ' + slide_day + ', ' + slide_year;
					return constructed_date;
				}
				else if( slide_month == 05 || slide_month == '05')
				{
					constructed_date = slide_alpha_date[4] + ' ' + slide_day + ', ' + slide_year;
					return constructed_date;
				}
				else if( slide_month == 06 || slide_month == '06')
				{
					constructed_date = slide_alpha_date[5] + ' ' + slide_day + ', ' + slide_year;
					return constructed_date;
				}
				else if( slide_month == 07 || slide_month == '07')
				{
					constructed_date = slide_alpha_date[6] + ' ' + slide_day + ', ' + slide_year;
					return constructed_date;
				}
				else if( slide_month == 08 || slide_month == '08')
				{
					constructed_date = slide_alpha_date[7] + ' ' + slide_day + ', ' + slide_year;
					return constructed_date;
				}
				else if( slide_month == 09 || slide_month == '09')
				{
					constructed_date = slide_alpha_date[8] + ' ' + slide_day + ', ' + slide_year;
					return constructed_date;
				}
				else if( slide_month == 10 || slide_month == '10')
				{
					constructed_date = slide_alpha_date[9] + ' ' + slide_day + ', ' + slide_year;
					return constructed_date;
				}
				else if( slide_month == 11 || slide_month == '11')
				{
					constructed_date = slide_alpha_date[10] + ' ' + slide_day + ', ' + slide_year;
					return constructed_date;
				}
				else if( slide_month == 12 || slide_month == '12')
				{
					constructed_date = slide_alpha_date[11] + ' ' + slide_day + ', ' + slide_year;
					return constructed_date;
				}
				else
				{
					return;
				}
			}
		
		}
		function swiper_init()
		{
			var swiperFlyer = new Swiper('div.swiper-container.flyerSlide',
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
			
		}
		swiper_init();
	}
	
	jQuery('input').each(function()
	{
		jQuery(this).on('change', function()
		{
			return jQuery(document).find('p.slide_num_update').removeClass('hide');
		});
	});
	
	new Activate_slide_preview( jQuery('input#number_of_slide').val() );
};

var quick_submit_btn = function()
{
	jQuery(window).resize(function()
	{
		windowSize();
	});
	
	jQuery('input#btnSubmit-2').on('click', function(e)
	{
		e.preventDefault();
		jQuery('form.rhythmz-slider-form').submit();
	});
	
	function windowSize()
	{
		if(window.innerWidth <= 1342 || window.innerHeight <= 1124 )
		{
			jQuery('input#btnSubmit-2').hide();
		}
		else
		{
			jQuery('input#btnSubmit-2').show();
		}
	}
	windowSize();
	
};



jQuery(document, window, jQuery).ready(function($)
{
	$( admin_choose_image_slider() );
	$( admin_slide_preview_controls );
	$( quick_submit_btn );
	
});