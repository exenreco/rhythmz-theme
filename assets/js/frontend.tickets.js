(function tickets_image_popup() {
	jQuery('div.ticket_image_wrapper').each(function() {

		jQuery(this).on('mouseenter', function(e) {
			e.preventDefault();
			e.stopImmediatePropagation();
			enlargement_icon('show', jQuery(this));
		});
		/*jQuery(this).on('mouseleave', function(e)
		{
			e.preventDefault();
			e.stopImmediatePropagation();
			enlargement_icon(false, jQuery(this));
		});*/
		jQuery(this).on('click', function(e) {
			e.preventDefault();
			e.stopImmediatePropagation();
			let the_img_lg_src = jQuery(this).find('i.ticket_hidden_src').attr('data-ticketimagesrc');
			enlarge_image( the_img_lg_src, jQuery(this).parent().parent().parent() );
		});
	});

	

	function enlarge_image(img_src, this_event) {

		let ticket_image = jQuery('<div class="event_image_popup animate__animated animate__bounceIn">'

		+'<div class="ticket_action_bar">X</div>'

		+'<div class="ticket_action_content">'

		+ '<img src="' + img_src + '">'

		+ '</div>'

		+ '</div>'

		);

		this_event.append(ticket_image);
		jQuery('div.ticket_action_bar').on('click', function(e) {
			e.preventDefault();
			e.stopImmediatePropagation();

			

			jQuery(this).parent().removeClass('animate__fadeIn').delay(500).queue(function(next) {
				jQuery(this).addClass('animate__fadeOut').delay(580).queue(function(next) {
					jQuery(this).remove();
					next();
				});
				next();
			});
		});
	}

	function enlargement_icon( icon_state = 'show', the_el) {

		if( icon_state == 'show' ){
			the_el.addClass('animate__animated animate__fadeIn loading').delay(500).queue(function(next) {
				the_el.removeClass('animate__animated animate__fadeIn loading');
				next();
			});
			return;
		}
	}
})();







(function ticket_quantity_checker(){

	if( jQuery(document).find('div.ticket_wrapper >.ticket_option').length !== 0 ) {

		jQuery(document).find('div.ticket_wrapper .ticket_form_wrapper').each(function() {

			var parent_el = jQuery(this);//ticket div parent

			//submit button on click

			parent_el.find('form.event_ticket_engin button.ticket_engin_butn').on('click', function(e) {
				update_submit_btn( parent_el, jQuery(this), e );
			});

			//input field on change
			parent_el.find('form.event_ticket_engin input.input-text.qty.text').on('change', function() {
				var input_el = jQuery(this); //the ticket form input 
				update_stocks( parent_el, input_el);
			});

		});
	} else {
		let no_active_events = jQuery('<div id="no_vip_found"><h4>There are no active events, please check back later, thanks!</h4></div>');
		jQuery(document).find('div.ticket_wrapper').append(no_active_events );
	}
	

	function update_submit_btn(get_parent_el, ticket_btn, event_e) {
		var input_val = get_parent_el.find('form.event_ticket_engin input.input-text.qty.text').val();
		input_val = parseInt(input_val);

		if( isNaN(input_val) ){
			event_e.preventDefault();
		} else {

			if( input_val == '0' || input_val == 0 || input_val == ''  ) {

				event_e.preventDefault();
				var note = 'Please enter a valid number of 1 or greater.';
				get_parent_el.find('div.tickt_notifications').html(note);
			} else {
				get_parent_el.find('div.tickt_notifications').html('');
				ticket_btn.unbind('click').submit();
				ticket_btn.css({'background':'orange'});

				jQuery(document).find('button').on('click', function(d) {
					d.preventDefault();
					d.stopImmediatePropagation();
				});

				jQuery(document).find('a').on('click', function(da){
					da.preventDefault();
					da.stopImmediatePropagation();
				});
			}
		}
	}

	function update_stocks(parent, input_field) {
		parent.find('div.tickt_notifications').html('');//reset notifications

		//stocks the user wants
		let user_socks = input_field.val();
		user_socks = parseInt(user_socks);

		//stocks left in the system
		let sysmtem_stocks = parent.find('form.event_ticket_engin i.hidden_stock_quantity_tickets').attr('data-instock');
		sysmtem_stocks = parseInt(sysmtem_stocks);
		
		//ticket price
		let ticket_cost = parent.find('form.event_ticket_engin i.hidden_stock_quantity_tickets').attr('data-price');
		ticket_cost = parseInt(ticket_cost);

		console.log('system stocks =>' + sysmtem_stocks);
		console.log('stocks user wants =>' + user_socks);
		console.log( check_stocks(sysmtem_stocks, user_socks ) );

		

		

		if( check_stocks(sysmtem_stocks, user_socks)[0] == 'both_stocks_are_ok') {
			parent.find('button.ticket_engin_butn').removeClass('disabled_ticket_button');
			let
			calculate_new_stocks = sysmtem_stocks - user_socks,
			calculate_new_price = user_socks * ticket_cost,
			new_display_price_n_stock = (() =>`
				before tax: ${user_socks}  x $ ${ticket_cost} = $${calculate_new_price}<br/>
				<div class="displayed_stocks">${calculate_new_stocks} left in stock</div>
			`)();
			/*new_display_price_n_stock = 'before tax: ' + user_socks + ' x $' + ticket_cost + ' = $' + calculate_new_price + '<br/>'
			+ '<div class="displayed_stocks">' + calculate_new_stocks + ' left in stock</div>';*/

			parent.find('div.displayed_price').html(new_display_price_n_stock);
			stop_submission( parent, false );
		} else {
			parent.find('button.ticket_engin_butn').addClass('disabled_ticket_button');

			//rest stocks and prices
			let new_display_price_n_stock = 'before tax: 1 x $' + ticket_cost + ' = $' + ticket_cost + '<br/>'
			+ '<div class="displayed_stocks">' + sysmtem_stocks + ' left in stock</div>';
			parent.find('div.displayed_price').html(new_display_price_n_stock);

			let note;

			

			if( check_stocks(sysmtem_stocks, user_socks)[0] == 'both_not_numeric' 
				||  check_stocks(sysmtem_stocks, user_socks)[0] == 'system_not_numeric'
				||  check_stocks(sysmtem_stocks, user_socks)[0] == 'ticket_engin_error'
				||  check_stocks(sysmtem_stocks, user_socks)[0] == 'quantity_error'
			) {
				stop_submission( parent );
				note = 'There is a system error with this ticket, please contact us.';
				parent.find('div.tickt_notifications').html(note);
			} else if( check_stocks(sysmtem_stocks, user_socks)[0] == 'user_not_numeric' || check_stocks(sysmtem_stocks, user_socks)[0] == 'user_stock_is_0' ) {
				stop_submission( parent );
				note = 'Please enter a valid number of 1 or greater.';
				parent.find('div.tickt_notifications').html(note);
			}

			else if( check_stocks(sysmtem_stocks, user_socks)[0] == 'system_stock_is_0' )
			{
				stop_submission( parent );
				note = 'There are no more stocks for this ticket.';
				parent.find('div.tickt_notifications').html(note);
			} else {
				stop_submission( parent );
				note = 'There is a system error with this ticket, please contact us.';
				parent.find('div.tickt_notifications').html(note);
			}
		}
	}

	function check_stocks(get_system_stocks, get_user_stocks) {

		let $stock_return = [];

		if( isNaN(get_system_stocks) || isNaN(get_user_stocks) ) {
			if( isNaN(get_system_stocks) && isNaN(get_user_stocks) ) {
				$stock_return = ['both_not_numeric'];
			} else if( isNaN(get_system_stocks) ) {
				$stock_return = ['system_not_numeric'];
			} else if( isNaN(get_user_stocks) ) {
				$stock_return = ['user_not_numeric'];
			} else {
				$stock_return = ['ticket_engin_error'];
			}
		} else {
			if( get_system_stocks > 0 && get_user_stocks > 0) {
				$stock_return = ['both_stocks_are_ok', get_system_stocks, get_user_stocks];
			} else if( get_system_stocks > 0 && get_user_stocks <= 0 ) {
				$stock_return = ['user_stock_is_0'];
			} else if( get_system_stocks <= 0 && get_user_stocks > 0 ) {
				$stock_return = ['system_stock_is_0'];
			} else {
				$stock_return = ['quantity_error'];
			}
		}
		return $stock_return;
	}

	function stop_submission( get_parent_el, allow_submit = true ) {
		if( allow_submit == true ) {
			get_parent_el.find('button.ticket_engin_butn').on('click', function(e) {
				e.preventDefault();
				e.stopImmediatePropagation();
				return;
			});
		} else if( allow_submit == false ) {
			get_parent_el.find('button.ticket_engin_butn').unbind('click').submit();
		}
	}
})();

