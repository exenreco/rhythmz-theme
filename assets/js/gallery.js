function gallery_slider()
{
	var galleryWrap = jQuery('div.galleryWrapper');//check if main gallery element exist
	var numOfGallery = galleryWrap.length;//the length of galley on page

	if( numOfGallery != 0 )
	{
		var pack = jQuery('div.galleryPack');//pack element
		var numOfPacks = pack.length;//number of image packs

		if( numOfPacks != 0 && pack )
		{
			//when mouse enters a gallery pack
			pack.on('mouseenter', function()
			{
				var packOverlay = jQuery('<div class="packDescript animate__animated animate__pulse animate__infinite">'
				+ '<div>'
				+ '<div class="packOvWrap">'
				+ jQuery(this).data('title')
				+ ' <br/> '
				+ jQuery(this).data('date')
				+ '</div>'
				+ '</div>');


				jQuery(this).append(packOverlay);
				return;
			});



			//when mouse leaves a gallery pack
			pack.on('mouseleave', function()
			{
				jQuery(this).children('div.packDescript').remove();
				return;
			});

			//when pack is click
			pack.on('click', function()
			{
				var packTitle = jQuery(this).data('title');//pack title
				var packDate = jQuery(this).data('date');//pack date
				var allPackImages = [];//main images + pack images

				//adding main image to array allPackImages
				var packMainImage = jQuery(this).children('img.mainPackImage').attr('src');//main image
				allPackImages.push(packMainImage);//add main image src to array

				//adding all other images in pack to array allPackImages
				jQuery(this).children('i.packSubImage').each(function()
				{
					var newPackImageSrc = jQuery(this).data('src');
					allPackImages.push(newPackImageSrc);
				});

				const thisPack = new GalleryView(allPackImages, packTitle, packDate);//calling object to creat gallery view
				return;
			});



			//store pack main image | other images in pack | store pack name | store pack date
			function GalleryView(jQuerypackImages, jQuerypackTitle, jQuerypackDate)
			{
				this.jQuerypackImages = jQuerypackImages;
				this.jQuerypackTitle = jQuerypackTitle;
				this.jQuerypackDate = jQuerypackDate;
				
				//create pack view and disable other element before and after
				var galleryView = jQuery('<div class="activeGallery animate__animated animate__bounceInDown animate__fast">'
				+ '<div class="galleryActionBar">'
				+ '<div class="galleryDetails">'
				+ '<span class="galleryTitle"></span>'
				+ '<span class="galleryDate"></span>'
				+ '</div>'
				+ '<span class="closeActiveGallery"><i class="fa fa-times" aria-hidden="true"></i></span>'
				+ '</div>'
				+ '<div class="activeGalleryBody"></div>'
				+ '</div>');
				
				//addingGallery to page
				jQuery('body').append(galleryView);
				jQuery('.activeGallery').prevAll().addClass('hiddenForGal');
				jQuery('.activeGallery').nextAll().addClass('hiddenForGal');

				//output pack title to page
				jQuery('span.galleryTitle').html(jQuerypackTitle);


				//output pack Date
				jQuery('span.galleryDate').html(jQuerypackDate);

				//create and append to swiper layout
				function createSwiperGal(jQueryimagesToPrint, jQuerytheAlt)
				{
					//store swiper gallery layout
					var swiperLayout = jQuery('<div class="swiper-container gallery-top rhyGallery">'
					+ '<div class="swiper-wrapper packActiveSlide">'
  					//+ '<div class="swiper-slide" style="background-image:url(/wp-content/customs/Gallery/VIPs/luxry/1.jpg)"></div>'
					+ '</div>'
					+ '<!-- Add Arrows -->'
					+ '<div class="swiper-button-next galleryBtn"><i class="fa fa-forward"></i></div>'
					+ '<div class="swiper-button-prev galleryBtn"><i class="fa fa-backward"></i></div>'
					+ '<!-- End Add Arrows -->'
						+ '</div>'
						+ '<div class="swiper-container gallery-thumbs rhyGalleryThums">'
					+ '<div class="swiper-wrapper packThubs">'
  					//+ '<div class="swiper-slide" style="background-image:url(/wp-content/customs/Gallery/VIPs/luxry/1.jpg)"></div>'
					+ '</div>'
					+ '</div>');

					//output swiper layout
					jQuery('div.activeGalleryBody').append(swiperLayout);


					//for each i.packSubImage inpack output a slide
					for(var gal = 0; gal <= jQueryimagesToPrint.length - 1; gal++)
					{
						var outputToSlide = jQuery('<div class="swiper-slide">'
						+ '<div class="galBlur" style="background-image:url(\'' + jQueryimagesToPrint[gal] + '\')"></div>'
						+ '<img src="' + jQueryimagesToPrint[gal] +'" alt="' + jQuerytheAlt + '" />'
						+ '</div>');

						var outputToTumb = jQuery('<div class="swiper-slide">'
						+ '<div class="galBlur" style="background-image:url(\'' + jQueryimagesToPrint[gal] + '\')"></div>'
						+ '<img src="' + jQueryimagesToPrint[gal] +'" alt="' + jQuerytheAlt + '" />'
						+ '</div>');

						jQuery('div.swiper-wrapper.packActiveSlide').append(outputToSlide);
						jQuery('div.swiper-wrapper.packThubs').append(outputToTumb);

					}

					//init swiper
					var galleryThumbs = new Swiper('.gallery-thumbs',
					{
			      		spaceBetween: 0,
			      		slidesPerView: 5,
			      		loop: true,
			      		freeMode: true,
			      		loopedSlides: 5, //looped slides should be the same
			      		watchSlidesVisibility: true,
			      		watchSlidesProgress: true,
						lazy: true,
			    	});

			    	var galleryTop = new Swiper('.gallery-top',
					{
			      		spaceBetween: 0,
			      		loop:true,
						lazy: true,
			      		loopedSlides: 5, //looped slides should be the same
						autoplay:
						{
    						delay: 2500,
    						disableOnInteraction: false,
  						},
			     		navigation:
						{
			        		nextEl: '.swiper-button-next',
			        		prevEl: '.swiper-button-prev',
			      		},
			      		thumbs:
						{
			        		swiper: galleryThumbs,
			      		},
			    	});
				}jQuery(createSwiperGal(jQuerypackImages, jQuerypackTitle));


				//wait for pack to be closed
				function closeActiveGallery()
				{
					var closeActiveGal = jQuery('span.closeActiveGallery');
					closeActiveGal.on('click', function()
					{
						jQuery('.activeGallery').addClass('animate__animated animate__bounceOutDown').delay(1200).queue(function(next)
						{
							//removing hidden class from all previous and next elements
							jQuery(this).prevAll().removeClass('hiddenForGal');//elements before
							jQuery(this).nextAll().removeClass('hiddenForGal');//elements after
							jQuery(this).removeClass('animate__animated animate__bounceInDown').remove();//removing animation class for new animation
							next();
						});
						return;
					});
					return;
				}jQuery(closeActiveGallery);
				return;
			}
			return;
		}
		return;
	}
	return;
}
jQuery(document, window, jQuery, Swiper).ready(function($)
{
	$( gallery_slider() );
});