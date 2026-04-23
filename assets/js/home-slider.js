//initialize swiperJs






//////////////////////////////////////////
// home page slider
//////////////////////////////////////////
(function initialize_swiperJs()
{
	var initialize_swiper = new Swiper('div.swiper-container.flyerSlide',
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
})();

//////////////////////////////////////////
// home page readmore
//////////////////////////////////////////
(function homePageReadMore()
{
	const popupTitle = "<h3 style='padding-left: 0.5em; text-transform: uppercase; font-weight: bolder;'>"
	+ "About Rhythmz</h3>";
	const aboutRhythmz = "<img style='background:transparent; height: auto;' class='aboutLogo' "
	+ " src='https://www.rhythmzlounge.com/wp-content/uploads/2020/05/gold-logo2.png' alt='rhthmz Logo' />"
	+ "<p style='text-align: left !important;'>Consistently ranked one of the top nightlife venues in Omaha, restructured and "
	+ "remodeled after a $1 million dollars renovation to kick off the nightclub's "
	+ "12th seasons.</p>"

	+ "<p style='text-align: left !important;'>Rhythmz Lounge offers its guests the definitive Omaha nightlife experience. The "
	+ "quintessential nightspot fusses the appeals of an ultra exclusive lounge and a "
	+ "high-energy nightclub. Rhythmz is home to celebrities, VIP’s and Omaha’s local "
	+ "party crowd.</p>"

	+ "<p style='text-align: left !important;'>Diego Deyron Bell, retained acclaimed experiential designs to "
	+ "oversee the transformation, with over 15,000 square feet of striking architectural "
	+ "design and décor, the stage is set for the ultimate experience in high-end "
	+ "entertaining, vibrant lighting, top of the line sound system and exclusive "
	+ "elevated VIP sections.</p>"

	+ "<p style='text-align: left !important;'>Rhythmz will continue to set the stage for the ultimate nightlife experience. "
	+ "A voyeuristic design throughout the nightclub gives guests a bird’s eye view "
	+ "from every position in the room. Melding the allure of the historical Roxbury "
	+ "plaza and contemporary hospitality. Rhythmz redefines nightlife in Omaha.</p>"

	+ "<p style='text-align: left !important;'>Rhythmz has been updated to reflect the latest in technology and design in the "
	+ "nightlife industry. The physical and technological upgrades incorporate the latest "
	+ "and greatest available. Rhythmz has become an even more immersive and energetic "
	+ "nightclub environment. This, along with a general refresh of the look and materials, "
	+ "and the introduction of projection mapping in the space, have further cemented "
	+ "Rhythmz as the go-to club in Omaha and beyond. A must experience nightlife "
	+ "destination.</p>";

	jQuery('span#byAbout').on('click', function(e)
	{
		e.preventDefault();
		e.stopImmediatePropagation();
		new createReadMoreOverlay(popupTitle, aboutRhythmz);
	});

	function createReadMoreOverlay(readMoreTitle, readMoreContent)
	{
		var theOverlay = jQuery('<div class="vipMapOverLay animate__animated animate__bounceInDown animate__slow">'
	    + '<div class="mapOvContent">'
	    + '<div class="rhthmzPopupTitle">'
	    	+ '<div class="closeMapOv">'
	    		+ '<i class="far fa-times-circle"></i>'
	    	+ '</div>'
	    + '</div>'
	    + '<div class="mapOvBody">'
	    + '</div>'
	    + '</div>'
	    + '</div>');


		jQuery('body').append(theOverlay);
		jQuery('div.vipMapOverLay').prevAll().addClass('hideForVIPmap');
		jQuery('div.vipMapOverLay').nextAll().addClass('hideForVIPmap');

		jQuery('div.rhthmzPopupTitle').prepend( readMoreTitle );
		jQuery('.mapOvBody').prepend( readMoreContent );//the id of the the overlay ^

		jQuery(document).on('click', 'div.closeMapOv', function()
		{
			jQuery('div.vipMapOverLay').addClass('animate__animated animate__bounceOutUp').removeClass('wait').delay(1500).queue(function(next)
		  	{
		  		jQuery(this).prevAll().removeClass('hideForVIPmap');
		  		jQuery(this).nextAll().removeClass('hideForVIPmap');
		  		jQuery(this).remove();
		  		jQuery('html, body').removeClass('removeOverFlow');

		  		next();
		  		return;
		  	});

		  	return;
		});
	}
})();

