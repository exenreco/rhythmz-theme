(function rCounter()
{
	var user_count_num = jQuery('div.rcounter').attr('data-time');
		user_count_num = parseInt(user_count_num);
		
	var user_input_id = jQuery('div.rcounter');
	
	if( jQuery(document).find('div.rcounter') && jQuery(document).find('div#rcounter').attr("data-state") == "true" )
	{
		if( jQuery.isNumeric(user_count_num) && user_count_num > 0)
		{
			jQuery( count_down( true, user_count_num ) );
		}
		else
		{
			jQuery( count_down( false, '' ) );
		}
	}
	else
	{
		return;
	}
	
	
	function count_down( user_val = false, count_val )
	{
		if( user_val == false )
		{
			var counter = 120;
			var before_cont = 120;
	
			var interval = setInterval(function() {
				counter--;
				// Display 'counter' wherever you want to display it.
				jQuery(document).find('div.rcounter div.rcounter-timer').text(counter);
				
				if( counter <= (before_cont / 2) )
				{
					jQuery(document).find('div.rcounter div.rcounter-timer').css({'color':'#fa286e'});
					if( counter == 0 )
					{
						//reset page
						jQuery(document).on('click', function(e)
						{
							e.preventDefault();
							e.stopImmediatePropagation();
						});
						
						clearInterval(interval);
						window.location.reload(true)
					}
				}
			}, 1000);
		}
		else if( user_val == true )
		{
			var counter = count_val;
			var before_cont = count_val;
	
			var interval = setInterval(function() {
				counter--;
				// Display 'counter' wherever you want to display it.
				jQuery(document).find('div.rcounter div.rcounter-timer').text(counter);
				
				if( counter <= (before_cont / 2) )
				{
					jQuery(document).find('div.rcounter div.rcounter-timer').css({'color':'#fa286e'});
					if( counter == 0 )
					{
						//reset page
						jQuery(document).on('click', function(e)
						{
							e.preventDefault();
							e.stopImmediatePropagation();
						});
						
						clearInterval(interval);
						window.location.reload(true)
					}
				}
			}, 1000);
		}
		else
		{
			return;
		}
		console.warn('This page is timed.');
	}
})();