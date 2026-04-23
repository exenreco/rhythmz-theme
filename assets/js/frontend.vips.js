jQuery(document, window, jQuery).ready(function($)
{
	$(book_vip());
	$( vip_page_n_vip_checkout() );
});

function book_vip()

{

	//prints the calendar to the page

	function create_calendar()

	{

		

		//all events on booking page

		function get_page_events()

		{

			if( jQuery(document).find('main#page_contents div.events_vip_data') 
			&& jQuery(document).find('main#page_contents div.events_vip_data').length !== 0 
			|| jQuery(document).find('main#page_contents div.events_vip_data').length >= 1 )
			{

				//get all events on booking page
				var site_events_data = [];

				//event_count = 1;

				jQuery(document).find('main#page_contents div.events_vip_data').each(function(event_count)

				{

					var event_title = jQuery(this).find('i.vip_event_title').attr('data-eventtitle'),

						event_start_date = jQuery(this).find('i.vip_event_start_date').attr('data-startdate'),

						event_start_date_js = jQuery(this).find('i.vip_event_start_date').attr('data-datenumericjs').toString(),

						event_end_date = jQuery(this).find('i.vip_event_end_date').attr('data-enddate'),

						event_start_time = jQuery(this).find('i.vip_event_start_time').attr('data-starttime'),

						event_end_time = jQuery(this).find('i.vip_event_end_time').attr('data-endtime'),

						event_image_thumb = jQuery(this).find('i.vip_event_end_image img').attr('src'),

						event_image_large = jQuery(this).find('i.vip_event_end_image_url').attr('data-imagelarge');

						

					//vip values per event [luxury]

					var luxury_vip_stocks = jQuery(this).find('i.luxury_vip').attr('data-stocks'),

						luxury_vip_price = jQuery(this).find('i.luxury_vip').attr('data-price'),

						luxury_vip_id = jQuery(this).find('i.luxury_vip').attr('data-id'),

						luxury_vip_name = jQuery(this).find('i.luxury_vip').attr('data-name');

						

					//vip values per event [diamond]

					var diamond_vip_stocks = jQuery(this).find('i.diamond_vip').attr('data-stocks'),

						diamond_vip_price = jQuery(this).find('i.diamond_vip').attr('data-price'),

						diamond_vip_id = jQuery(this).find('i.diamond_vip').attr('data-id'),

						diamond_vip_name = jQuery(this).find('i.diamond_vip').attr('data-name');

						

					//vip values per event [platinum]

					var platinum_vip_stocks = jQuery(this).find('i.platinum_vip').attr('data-stocks'),

						platinum_vip_price = jQuery(this).find('i.platinum_vip').attr('data-price'),

						platinum_vip_id = jQuery(this).find('i.platinum_vip').attr('data-id'),

						platinum_vip_name = jQuery(this).find('i.platinum_vip').attr('data-name');

						

					//vip values per event [silver]

					var silver_vip_stocks = jQuery(this).find('i.silver_vip').attr('data-stocks'),

						silver_vip_price = jQuery(this).find('i.silver_vip').attr('data-price'),

						silver_vip_id = jQuery(this).find('i.silver_vip').attr('data-id'),

						silver_vip_name = jQuery(this).find('i.silver_vip').attr('data-name');

						

						

					//vip values per event [owners]

					var owners_vip_stocks = jQuery(this).find('i.owners_table_vip').attr('data-stocks'),

						owners_vip_price = jQuery(this).find('i.owners_table_vip').attr('data-price'),

						owners_vip_id = jQuery(this).find('i.owners_table_vip').attr('data-id'),

						owners_vip_name = jQuery(this).find('i.owners_table_vip').attr('data-name');

						

					//vip values per event [gold]

					var gold_vip_stocks = jQuery(this).find('i.gold_vip').attr('data-stocks'),

						gold_vip_price = jQuery(this).find('i.gold_vip').attr('data-price'),

						gold_vip_id = jQuery(this).find('i.gold_vip').attr('data-id'),

						gold_vip_name = jQuery(this).find('i.gold_vip').attr('data-name');

						

					//vip values per event [dancefloor small]

					var dancefloor_sm_vip_stocks = jQuery(this).find('i.dancefloor_sm_vip').attr('data-stocks'),

						dancefloor_sm_vip_price = jQuery(this).find('i.dancefloor_sm_vip').attr('data-price'),

						dancefloor_sm_vip_id = jQuery(this).find('i.dancefloor_sm_vip').attr('data-id'),

						dancefloor_sm_vip_name = jQuery(this).find('i.dancefloor_sm_vip').attr('data-name');

						

						

					//vip values per event [dancefloor large]

					var dancefloor_lg_vip_stocks = jQuery(this).find('i.dancefloor_lg_vip').attr('data-stocks'),

						dancefloor_lg_vip_price = jQuery(this).find('i.dancefloor_lg_vip').attr('data-price'),

						dancefloor_lg_vip_id = jQuery(this).find('i.dancefloor_lg_vip').attr('data-id'),

						dancefloor_lg_vip_name = jQuery(this).find('i.dancefloor_lg_vip').attr('data-name');

						

					//var site_events_data.concat(_new_event);
					var _new_event = 

					{

						event_id: 'event_' + event_count + '',

						Title: event_title,

						CurentDate: event_start_date_js,

						start_date: event_start_date,

						end_date: event_end_date,

						start_time:  event_start_time,

						end_time: event_end_time,

						thumbnil: event_image_thumb,

						large_image: event_image_large,

						luxury:{

							stock : luxury_vip_stocks,

							cost: luxury_vip_price,

							ticket_id: luxury_vip_id,

							vip_name: luxury_vip_name

						},

						diamond:{

							stock : diamond_vip_stocks,

							cost: diamond_vip_price,

							ticket_id: diamond_vip_id,

							vip_name: diamond_vip_name

						},

						platinum:{

							stock : platinum_vip_stocks,

							cost: platinum_vip_price,

							ticket_id: platinum_vip_id,

							vip_name: platinum_vip_name

						},

						silver:{

							stock : silver_vip_stocks,

							cost: silver_vip_price,

							ticket_id: silver_vip_id,

							vip_name: silver_vip_name

						},

						owners_table:{

							stock : owners_vip_stocks,

							cost: owners_vip_price,

							ticket_id: owners_vip_id,

							vip_name: owners_vip_name

						},

						gold:{

							stock : gold_vip_stocks,

							cost: gold_vip_price,

							ticket_id: gold_vip_id,

							vip_name: gold_vip_name

						},

						dancefloor_sm:{

							stock : dancefloor_sm_vip_stocks,

							cost: dancefloor_sm_vip_price,

							ticket_id: dancefloor_sm_vip_id,

							vip_name: dancefloor_sm_vip_name

						},

						dancefloor_lg:{

							stock : dancefloor_lg_vip_stocks,

							cost: dancefloor_lg_vip_price,

							ticket_id: dancefloor_lg_vip_id,

							vip_name: dancefloor_lg_vip_name

						}

					};
					//site_events_data.concat(_new_event);

					site_events_data.push(_new_event);

					event_count++;

				});

				return site_events_data;

			}

			else

			{

				return 'empty';

			}

		}

		function active_event_dates(get_all_events)
		{
			var marked_days = [];

			if( get_all_events == 'empty' )
			{
				marked_days = 'empty';
			}
			else
			{
				for(var ae = 0; ae <= get_all_events.length-1; ae++)
				{
					var _days_to_mark = "" + get_all_events[ae].CurentDate +"";
					marked_days.push(_days_to_mark);
				}
			}

			return marked_days;
		}

		//console.log( get_page_events() );
		//console.log( active_event_dates( get_page_events() ) );
		

		//start creating calendar

		function events_to_calendar( receive_page_events, receive_active_dates )
		{
			if( receive_page_events !== 'empty' && receive_active_dates !== 'empty' )
			{
				//events exists
				new Create_rhythmz_calendar( true, receive_page_events, receive_active_dates);
				
				console.log(receive_page_events);
				console.log(receive_active_dates);
			}
		}

		events_to_calendar( get_page_events(), active_event_dates( get_page_events() ) );

		

		//if the page has events are not

		function Create_rhythmz_calendar( calendar_has_events, get_events, get_days_marker )
		{
			var version = jQuery.ui ? jQuery.ui.version || "pre 1.6" : 'jQuery-UI not detected';
			console.log('jQuery version => ' + jQuery.fn.jquery);
			console.log('jQuery version => ' + version);
			
			//has events
			if( calendar_has_events === true && get_events !== null || get_events.length === 0 )
			{
				//add the calendar wrapper to vip booking page
				var booking_calendar = jQuery('<div id="rhythmz_booking_calendar" class="vip_caledar_booking animate__animated animate__zoomIn loading"></div>');
				booking_calendar.datepicker(
				{
					dateFormat: "mm/dd/yy",
					beforeShowDay: function(date)
					{
						//console.log(get_days_marker);
						//console.log( date );
						var m = date.getMonth(),
							d = date.getDate(),
							y = date.getFullYear();

			            for (i = 0; i <= get_days_marker.length -1; i++)
			            {
							
							if( (m+1) <= 9 )
							{
								 if(jQuery.inArray('0'+(m+1) + '/' + d + '/' + y,get_days_marker) != -1)
								{
									//return [false];
									return [true, 'highlight', ''];
								}
							}
							else
							{
								if(jQuery.inArray((m+1) + '/' + d + '/' + y,get_days_marker) != -1)
								{
									//return [false];
									return [true, 'highlight', ''];
								}
							}
			                
			            }
						return [true, '', ''];
					},
					onSelect: function(dateText, inst)
					{
						var date;
						var selectedDate = dateText;
						var i = 0;
						var ticket_event = null;

						while( i < get_events.length && !ticket_event)
						{
							date = get_events[i].CurentDate;

							if( selectedDate == date )
							{
								ticket_event = get_events[i];
							}
							i++;
						}

						if (ticket_event)
						{
							//alert(event.Title);
							new Checkout_3d_map( ticket_event );//calls the checkout map

						}
					},
					firstDay: 1,
					inline: true,
					showOtherMonths: true,
					todayHighlight : true,
					//dateFormat: "DD",
					dayNamesMin: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']
				});

				jQuery('div.vipPageWrapper').after(booking_calendar).delay(880).queue(function(next)
				{
					jQuery(document).find('div#rhythmz_booking_calendar').removeClass('animate__animated animate__zoomIn loading');
					next();
				});
			}
			//no events
			else
			{
				var no_active_events = jQuery('<div id="no_vip_found"><h4>There are no active events, please check back later, thanks!</h4></div>');
				jQuery(document).find('div.vip_page_header').append(no_active_events );
			}
		}

		function Checkout_3d_map( selected_event )

		{

			this.selected_event = selected_event;

			

			var map_layout = jQuery('<div id="map_grid_system" class="map_grid_system animate__animated animate__zoomIn">'

			+ '<div class="instructions">Now select the vip area of interest.</div>'

			+ '<div id="event_info_area">'
				+ '<div class="events_wrapper">'

					+ '<div class="change_date">'

					+ '<i class="fa fa-calendar" aria-hidden="true"></i> Select a new date?'

					+ '</div>'

					+ '<div class="event_image">'

					+ '<div class="blur" style="background-image: url(' + selected_event.large_image + ');"></div>'

					+ '<img src="' + selected_event.large_image + '"></div>'

					+ '<div class="event_title"><h3>' +  selected_event.Title + '</h3></div>'

					+ '<div class="event_starts"><span>Starts</span>' +  selected_event.start_date + ' - ' + selected_event.start_time + '</div>'

					+ '<div class="event_ends"><span>Ends</span>' +  selected_event.end_date + ' - ' + selected_event.end_time + '</div>'

				+ '</div>'
			+ '</div>'

			+ '<div id="map_area">'
				+ '<div class="map_wrapper">'
				+ '</div>'
			+ '</div>'
			
			+ '<div class="clear-float"></div>'

			+ '</div>');

			

			jQuery('div#rhythmz_booking_calendar').addClass('animate__animated animate__zoomOut loading').delay(880).queue(function(next)

			{

				jQuery('div#rhythmz_booking_calendar').after(map_layout);

				jQuery(document).find('div#map_area div.map_wrapper').append(rhythmzMap);

				jQuery('div#rhythmz_booking_calendar').remove();

				

				change_date();

				map_exists();

			});

			function change_date()

			{

				jQuery(document).find('div.change_date').on('click', function(e)

				{

					e.preventDefault();

					e.stopPropagation();

					jQuery(document).find('a').unbind('click');

					location.reload();

				});

			}

			function map_exists()

			{

				if( jQuery(document).find('div#map_area div.map_wrapper').children().hasClass('rhythmz_map') )

				{

					jQuery(document).find('div#map_area div.map_wrapper svg.rhythmz_map a').on('click', function(e)

					{

						e.preventDefault();

						e.stopImmediatePropagation();

						

						var selected_vip_id = jQuery(this).attr('id'),

							luxury_cost = selected_event.luxury.cost,

							luxury_name = selected_event.luxury.vip_name,

							luxury_stock = selected_event.luxury.stock,

							luxury_id = selected_event.luxury.ticket_id,

							

							diamond_cost = selected_event.diamond.cost,

							diamond_name = selected_event.diamond.vip_name,

							diamond_stock = selected_event.diamond.stock,

							diamond_id = selected_event.diamond.ticket_id,

							

							platinum_cost = selected_event.platinum.cost,

							platinum_name = selected_event.platinum.vip_name,

							platinum_stock = selected_event.platinum.stock,

							platinum_id = selected_event.platinum.ticket_id,

							

							silver_cost = selected_event.silver.cost,

							silver_name = selected_event.silver.vip_name,

							silver_stock = selected_event.silver.stock,

							silver_id = selected_event.silver.ticket_id,

							

							owners_cost = selected_event.owners_table.cost,

							owners_name = selected_event.owners_table.vip_name,

							owners_stock = selected_event.owners_table.stock,

							owners_id = selected_event.owners_table.ticket_id,

							

							gold_cost = selected_event.gold.cost,

							gold_name = selected_event.gold.vip_name,

							gold_stock = selected_event.gold.stock,

							gold_id = selected_event.gold.ticket_id,

							

							dancefloor_sm_cost = selected_event.dancefloor_sm.cost,

							dancefloor_sm_name = selected_event.dancefloor_sm.vip_name,

							dancefloor_sm_stock = selected_event.dancefloor_sm.stock,

							dancefloor_sm_id = selected_event.dancefloor_sm.ticket_id,

							

							dancefloor_lg_cost = selected_event.dancefloor_lg.cost,

							dancefloor_lg_name = selected_event.dancefloor_lg.vip_name,

							dancefloor_lg_stock = selected_event.dancefloor_lg.stock,

							dancefloor_lg_id = selected_event.dancefloor_lg.ticket_id;

							

						for(var v = 0; v <= __vips.length-1; v++ )

						{

							if( __vips[v].Id == selected_vip_id && __vips[v].Name == luxury_name )

							{

								if( check_stock_n_cost(luxury_stock, luxury_cost) == 'values_are_ok' )

								{

									return vip_available( __vips[v], luxury_id );

								}

								else

								{

									return vip_not_available( __vips[v].Name );

								}

							}

							else if( __vips[v].Id == selected_vip_id && __vips[v].Name == diamond_name )

							{

								if( check_stock_n_cost(diamond_stock, diamond_cost) == 'values_are_ok' )

								{

									return vip_available( __vips[v], diamond_id );

								}

								else

								{

									return vip_not_available( __vips[v].Name );

								}

							}

							else if( __vips[v].Id == selected_vip_id && __vips[v].Name == platinum_name )

							{

								if( check_stock_n_cost(platinum_stock, platinum_cost) == 'values_are_ok' )

								{

									return vip_available( __vips[v], platinum_id );

								}

								else

								{

									return vip_not_available( __vips[v].Name );

								}

							}

							else if( __vips[v].Id == selected_vip_id && __vips[v].Name == silver_name )

							{

								if( check_stock_n_cost(silver_stock, silver_cost) == 'values_are_ok' )

								{

									return vip_available( __vips[v], silver_id );

								}

								else

								{

									return vip_not_available( __vips[v].Name );

								}

							}

							else if( __vips[v].Id == selected_vip_id && __vips[v].Name == owners_name )

							{

								if( check_stock_n_cost(owners_stock, owners_cost) == 'values_are_ok' )

								{

									return vip_available( __vips[v], owners_id );

								}

								else

								{

									return vip_not_available( __vips[v].Name );

								}

							}

							else if( __vips[v].Id == selected_vip_id && __vips[v].Name == gold_name )

							{

								if( check_stock_n_cost(gold_stock, gold_cost) == 'values_are_ok' )

								{

									return vip_available( __vips[v], gold_id );

								}

								else

								{

									return vip_not_available( __vips[v].Name );

								}

							}

							else if( __vips[v].Id == selected_vip_id && __vips[v].Name == dancefloor_sm_name )

							{

								if( check_stock_n_cost(dancefloor_sm_stock, dancefloor_sm_cost) == 'values_are_ok' )

								{

									return vip_available( __vips[v], dancefloor_sm_id );

								}

								else

								{

									return vip_not_available( __vips[v].Name );

								}

							}

							else if( __vips[v].Id == selected_vip_id && __vips[v].Name == dancefloor_lg_name )

							{

								if( check_stock_n_cost(dancefloor_lg_stock, dancefloor_lg_cost) == 'values_are_ok' )

								{

									return vip_available( __vips[v], dancefloor_lg_id );

								}

								else

								{

									return vip_not_available( __vips[v].Name );

								}

							}

							else

							{

								//vip_not_available( selected_vip_id, 'not_found' );

							}

						}

						

						

						function vip_available(get_vip_data, get_produt_id)

						{

							function checkout_popup(get_vip_info)

							{

								var site_origin_url = jQuery(document).find('div#vip_data').attr('data-siteorigin');

								var overlay = jQuery('<div class="map_checkout animate__animated animate__slideInUp">'

								+ '<div class="map_action_bar">'

									+ '<div class="close"><div><i class="fa fa-times" aria-hidden="true"></i></div></div>'

								+ '</div>'

								+ '<div class="content_block">'

									+ '<div class="user_note">'

										+ '<div class="text">You have selected: "<span>' + get_vip_info.Name + '</span>" for "<span>' + selected_event.start_date + '</span>"</div>'

									+ '</div>'

									+ '<div class="vip_block">'

										+ '<div class="left">'

											+ '<div class="image"><img src="' + get_vip_info.Image + '"></div>'

										+ '</div>'

										+ '<div class="right">'

											+ '<div class="name"><h4>' + get_vip_info.Name + '</h4><hr/></div>'

											+ '<div class="description">' + get_vip_info.Description + '</div>'

										+ '</div>'
										
										+ '<div class="clear-float"></div>'

									+ '</div>'

									+ '<div class="event_block">'

										+ '<div class="left">'

											+ '<div class="image"><img src="' + selected_event.large_image + '"></div>'

										+ '</div>'

										+ '<div class="right">'

											+ '<div class="name"><h4>' + selected_event.Title + '</h4><hr/></div>'

											+ '<div class="description">'

												+ '<div class="start"><span class="starts">Starts: </span>' + selected_event.start_date + ' - ' + selected_event.start_time + '</div>'

												+ '<div class="end"><span class="Ends">Ends: </span>' + selected_event.end_date + ' - ' + selected_event.end_time + '</div>'

											+ '</div>'

										+ '</div>'
										
										+ '<div class="clear-float"></div>'

									+ '</div>'

									+ '<div class="cart_block">'

										+ '<form action="' + site_origin_url + '" class="event_ticket_engin" method="post" enctype="multipart/form-data" '

										+ 'data-provider="Tribe__Tickets_Plus__Commerce__WooCommerce__Main" '

										+ 'autocomplete="off" data-provider-id="woo" novalidate >'

											+ '<input class="vip_hidden_input" type="number" id="vip_checkout" class="input-text qty text" '

											+ 'step="0" min="1" max="1" name="quantity" value="1" title="Qty" '

											+ 'size="4" placeholder="" inputmode="numeric">'

											+ '<button type="submit" name="add-to-cart" value="' + get_produt_id + '" >'

												+ 'ADD TO CART <i class="fa fa-cart-plus" aria-hidden="true"></i>'

											+ '</button>'

										+ '</form>'

									+ '</div>'

								+ '</div>'

								+ '</div>');

								

								function open_map_checkout()

								{

									jQuery('body').append(overlay).delay(890).queue(function(next)

									{

										jQuery(document).find('div.map_checkout').removeClass('animate__animated animate__slideInUp');

										

										close_map_checkout();

										next();

									});

									jQuery(document).find('div.map_checkout').prevAll().addClass('no_over_flow');

									jQuery(document).find('div.map_checkout').nextAll().addClass('no_over_flow');

								}

								function close_map_checkout()

								{

									jQuery(document).find('div.map_action_bar div.close').on('click', function()

									{

										jQuery(document).find('div.map_checkout').addClass('animate__animated animate__slideOutDown').delay(890).queue(function(next)

										{

											jQuery(document).find('div.map_checkout').prevAll().removeClass('no_over_flow');

											jQuery(document).find('div.map_checkout').nextAll().removeClass('no_over_flow');

											jQuery(document).find('div.map_checkout').remove();

										

											next();

										});

									});

								}

								open_map_checkout();

								

							}

							new checkout_popup(get_vip_data);

						}

						function vip_not_available( get_vip_name, vip_not_defined )

						{

							jQuery(document).find('div.vipMessageBox').remove();

							var theMsg = '';

							if( vip_not_defined == 'not_found' )

							{

								var new_vip_name = jQuery(document).find('a#' + get_vip_name).attr('title');

								theMsg = 'we are truely sorry but ' + new_vip_name + ' is no longer available.';

							}

							else

							{

								theMsg = 'we are truely sorry but ' + get_vip_name + ' is no longer available.';

							}

							

							

							var vipErrorMessages = jQuery('<div class="vipMessageBox  animate__animated animate__flipInX">'

							+ '<div class="closeMapMsg">X</div>' 

							+ theMsg

							+ '</div>');

							

							jQuery(document).find('div#map_grid_system').prepend(vipErrorMessages);



							function closeVipMsgBox()

							{

								//when message close button is clicked

								jQuery(document).find('div.closeMapMsg').on('click', function()

								{

									jQuery(this).parent().remove();

									return;

								});

							}jQuery(closeVipMsgBox);

						}

			

					});

					

					//map tool tips on hover and mouse leave

					jQuery(document).find('div#map_area div.map_wrapper svg.rhythmz_map a').on('mouseenter', function(e)

					{

						e.preventDefault();

						e.stopImmediatePropagation();

						

						var selected_vip_id = jQuery(this).attr('id');

						for(var v = 0; v <= __vips.length-1; v++ )

						{

							if( __vips[v].Id == selected_vip_id )

							{

								new map_tooltip( __vips[v] );

							}

						}

						

						function map_tooltip(get_vip)

						{

							var cost = '',

								name = '',

								stock ='',

								id = '';

							

							//luxury vip							

							if(get_vip.Name == selected_event.luxury.vip_name)

							{

								//event data

								cost = selected_event.luxury.cost;

								name = selected_event.luxury.vip_name;

								stock = selected_event.luxury.stock;

								id = selected_event.luxury.ticket_id;

								

								

								stock = parseInt(stock);//converts stocks to intiger

								cost = parseInt(cost); //converts cost to intiger

								

								if( check_stock_n_cost(stock, cost) == 'values_are_ok' )

								{

									var tooltip_event_data = 

									{

										the_availability: 'Avilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

								else

								{

									var tooltip_event_data = 

									{

										the_availability: 'Unavilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

							}

							//diamond vip

							else if(get_vip.Name == selected_event.diamond.vip_name)

							{

								//event data

								cost = selected_event.diamond.cost;

								name = selected_event.diamond.vip_name;

								stock = selected_event.diamond.stock;

								id = selected_event.diamond.ticket_id;

								

								

								stock = parseInt(stock);//converts stocks to intiger

								cost = parseInt(cost); //converts cost to intiger

								

								if( check_stock_n_cost(stock, cost) == 'values_are_ok' )

								{

									var tooltip_event_data = 

									{

										the_availability: 'Avilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

								else

								{

									var tooltip_event_data = 

									{

										the_availability: 'Unavilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

							}

							//platinum vip

							else if(get_vip.Name == selected_event.platinum.vip_name)

							{

								//event data

								cost = selected_event.platinum.cost;

								name = selected_event.platinum.vip_name;

								stock = selected_event.platinum.stock;

								id = selected_event.platinum.ticket_id;

								

								

								stock = parseInt(stock);//converts stocks to intiger

								cost = parseInt(cost); //converts cost to intiger

								

								if( check_stock_n_cost(stock, cost) == 'values_are_ok' )

								{

									var tooltip_event_data = 

									{

										the_availability: 'Avilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

								else

								{

									var tooltip_event_data = 

									{

										the_availability: 'Unavilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

							}

							//silver vip

							else if(get_vip.Name == selected_event.silver.vip_name)

							{

								//event data

								cost = selected_event.silver.cost;

								name = selected_event.silver.vip_name;

								stock = selected_event.silver.stock;

								id = selected_event.silver.ticket_id;

								

								

								stock = parseInt(stock);//converts stocks to intiger

								cost = parseInt(cost); //converts cost to intiger

								

								if( check_stock_n_cost(stock, cost) == 'values_are_ok' )

								{

									var tooltip_event_data = 

									{

										the_availability: 'Avilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

								else

								{

									var tooltip_event_data = 

									{

										the_availability: 'Unavilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

							}

							//owners table vip

							else if(get_vip.Name == selected_event.owners_table.vip_name)

							{

								//event data

								cost = selected_event.owners_table.cost;

								name = selected_event.owners_table.vip_name;

								stock = selected_event.owners_table.stock;

								id = selected_event.owners_table.ticket_id;

								

								

								stock = parseInt(stock);//converts stocks to intiger

								cost = parseInt(cost); //converts cost to intiger

								

								if( check_stock_n_cost(stock, cost) == 'values_are_ok' )

								{

									var tooltip_event_data = 

									{

										the_availability: 'Avilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

								else

								{

									var tooltip_event_data = 

									{

										the_availability: 'Unavilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

							}

							//gold vip

							else if(get_vip.Name == selected_event.gold.vip_name)

							{

								//event data

								cost = selected_event.gold.cost;

								name = selected_event.gold.vip_name;

								stock = selected_event.gold.stock;

								id = selected_event.gold.ticket_id;

								

								

								stock = parseInt(stock);//converts stocks to intiger

								cost = parseInt(cost); //converts cost to intiger

								

								if( check_stock_n_cost(stock, cost) == 'values_are_ok' )

								{

									var tooltip_event_data = 

									{

										the_availability: 'Avilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

								else

								{

									var tooltip_event_data = 

									{

										the_availability: 'Unavilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

							}

							//dancefloor small vip

							else if(get_vip.Name == selected_event.dancefloor_sm.vip_name)

							{

								//event data

								cost = selected_event.dancefloor_sm.cost;

								name = selected_event.dancefloor_sm.vip_name;

								stock = selected_event.dancefloor_sm.stock;

								id = selected_event.dancefloor_sm.ticket_id;

								

								

								stock = parseInt(stock);//converts stocks to intiger

								cost = parseInt(cost); //converts cost to intiger

								

								if( check_stock_n_cost(stock, cost) == 'values_are_ok' )

								{

									var tooltip_event_data = 

									{

										the_availability: 'Avilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

								else

								{

									var tooltip_event_data = 

									{

										the_availability: 'Unavilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

							}

							//dancefloor large vip

							else if(get_vip.Name == selected_event.dancefloor_lg.vip_name)

							{

								//event data

								cost = selected_event.dancefloor_lg.cost;

								name = selected_event.dancefloor_lg.vip_name;

								stock = selected_event.dancefloor_lg.stock;

								id = selected_event.dancefloor_lg.ticket_id;

								

								

								stock = parseInt(stock);//converts stocks to intiger

								cost = parseInt(cost); //converts cost to intiger

								

								if( check_stock_n_cost(stock, cost) == 'values_are_ok' )

								{

									var tooltip_event_data = 

									{

										the_availability: 'Avilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

								else

								{

									var tooltip_event_data = 

									{

										the_availability: 'Unavilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

								}

							}

							else

							{

								var tooltip_event_data = 

									{

										the_availability: 'Unavilable',

										the_stock: stock,

										the_cost: cost,

										the_name: name,

										the_id: id

									};

									the_tooltip( tooltip_event_data );//calls the tool tip

							}

							

							function the_tooltip( get_tooltip_data )

							{

								var __the_tooltip = '';

								

								if( get_tooltip_data.the_availability == 'Avilable' )

								{

									__the_tooltip = jQuery('<div id="mapTooltip">'

									+ '<div class="tooltip_vip_name">'

										+ get_tooltip_data.the_name

									+ '</div>'

									+ '<div class="tooltip_cost_n_avalability">'

										+ '<span id="vip_cost">'

											+ 'Cost: $' + get_tooltip_data.the_cost

										+ '</span>'

										+ '<span id="vip_availability" class="avilableTooltip">'

											+ ' (<i>' + get_tooltip_data.the_availability+ '</i>)'

										+ '</span>'

									+ '</div>'

									+ '</div>');

								}

								else

								{

									__the_tooltip = jQuery('<div id="mapTooltip">'

									+ '<div class="tooltip_vip_name">'

										+ get_vip.Name

									+ '</div>'

									+ '<div class="tooltip_cost_n_avalability">'

										+ '<span id="vip_availability" class="notAvilableTooltip">'

											+ ' (<i>' + get_tooltip_data.the_availability + '</i>)'

										+ '</span>'

									+ '</div>'

									+ '</div>');

								}

								

								jQuery(document).find('div#map_area div.map_wrapper').prepend(__the_tooltip);

								

								jQuery(document).find('#' + get_vip.Id).bind('mousemove', function(e)

								{

									 var x = e.clientX;

									 var y = e.clientY;



									jQuery(document).find('div#mapTooltip').css(

									{

									   left: x / 4,

									   top: y / 4

									});

								});

							}

							

						}

					});

					

					jQuery(document).find('div#map_area div.map_wrapper svg.rhythmz_map a').on('mouseleave', function(e)

					{

						e.stopImmediatePropagation();

						jQuery('#mapTooltip').remove();

					});

				}

				else

				{

					return;

				}

			}

			function check_stock_n_cost(get_stock, get_cost)

			{

				if( isNaN(get_stock) && isNaN(get_cost) )

				{

					return 'cost&stock_error';

				}

				else if( isNaN(get_stock) && !isNaN(get_cost) )

				{

					return 'stock_error';

				}

				else if( !isNaN(get_cost)  && isNaN(get_cost) )

				{

					return 'cost_error';

				}

				else

				{

					if( get_stock <= 0 && get_cost <= 0 )

					{

						return 'lowstock&lowcost';

					}

					else if( get_stock <= 0 && get_cost >= 1 )

					{

						return 'lowstock';

					}

					else if( get_stock >= 1 && get_cost <= 0 )

					{

						return 'lowcost';

					}

					else

					{

						return 'values_are_ok';

					}

				}

			}

			

			console.log( selected_event );

		}

	}

	create_calendar();

	

	

	

	/*//add events to the calendar

	function add_calendar_events()

	{

		 

	}

	add_calendar_events();

	

	

	//when user selects a date

	function calendar_on_change()

	{

		jQuery('div#rhythmz_booking_calendar').on('change', function(e)

		{

			e.preventDefault();

			e.stopImmediatePropagation();

		});

	}

	calendar_on_change();*/

}

























/*

* ================================================================================

* Constants used through out script

* ================================================================================

*/

/*const vipList = ['a871', 'a876', 'a881', 'a886', 'a891', 'a896', 'a903', 'a908'];

const vipNames = [

'Luxury VIP', 

'Diamond VIP', 

'Platinum VIP', 

'Silver VIP', 

'Owners Table VIP', 

'Gold VIP', 

'Dancefloor VIP (SM)', 

'Dancefloor VIP (LG)'];*/



const __vips =

[

	{

		Name: 'Luxury VIP',

		Description: 'Located at a slight distance from the entrance. The Red Carpet runway is sure to get you all pumped for a great night to come. This Table requires $350 minimum spent at the venue. Guess quantity may add extra Fees.',

		Image: 'https://www.rhythmzlounge.com/wp-content/uploads/rhythmz-gallery/VIPs/luxry/1.jpg',

		Id: 'a871',

	},

	{

		Name: 'Diamond VIP',

		Description: 'Supplying seating and standing room for 6 – 22 guests. This booth place you in a prime position for everything that we have to offer. This Table requires $750 minimum spent at the venue. Guess quantity may add extra Fees.',

		Image: 'https://www.rhythmzlounge.com/wp-content/uploads/rhythmz-gallery/VIPs/diamond/1.jpg',

		Id: 'a876',

	},

	{

		Name: 'Platinum VIP',

		Description: 'Supplying seating and standing room 6 – 22 guests, take it all in from our spacious elevated VIP booth. Ringing the main floor perimeter of the nightclub.This booth offer an unimpeded glimpse of the entire venue. This Table requires $750 minimum spent at the venue. Guess quantity may add extra Fees.',

		Image: 'https://www.rhythmzlounge.com/wp-content/uploads/rhythmz-gallery/VIPs/platinum/1.jpg',

		Id: 'a881',

	},

	{

		Name: 'Silver VIP',

		Description: 'Command center of Rhythmz Lounge. With a direct line of sight of the DJ booth, light shows and cage dancing. (Most Popular). This Table requires $400 minimum spend at the venue. Guess quantity may add extra Fees.',

		Image: 'https://www.rhythmzlounge.com/wp-content/uploads/rhythmz-gallery/VIPs/silver/1.jpg',

		Id: 'a886',

	},

	{

		Name: 'Owners Table VIP',

		Description: 'Our stage VIP provide you with a surreal birds eye view of the venue. Enjoy your evening in the privacy of this exclusive space overlooking the entire venue. PRICE | INQUIRY ONLY – +1 (402) 955-9269',

		Image: 'https://www.rhythmzlounge.com/wp-content/uploads/rhythmz-gallery/VIPs/owners/1.jpg',

		Id: 'a891',

	},

	{

		Name: 'Gold VIP',

		Description: 'This both provide opportunities for the privacy and intimacy many venues lack. From this area, Rhythmz elegant landscape of Premeir Design becomes unmistakable!. This table requires $350 minimum spend at the venue. Guess quantity may add extra Fees.',

		Image: 'https://www.rhythmzlounge.com/wp-content/uploads/rhythmz-gallery/VIPs/gold/1.jpg',

		Id: 'a896',

	},

	{

		Name: 'Dancefloor VIP (SM)',

		Description: 'Place yourself at the epicenter of action with our dance floor VIP. This Table requires $250 minimum spend at the venue. Guest quantity may add extra Fees.',

		Image: 'https://www.rhythmzlounge.com/wp-content/uploads/rhythmz-gallery/VIPs/dancefloor/1.jpg',

		Id: 'a903',

	},

	{

		Name: 'Dancefloor VIP (LG)',

		Description: 'Place yourself at the epicenter of action with our dance floor VIP. This table requires $350 minimum spend at the venue. Guest quantity we add extra fees.',

		Image: 'https://www.rhythmzlounge.com/wp-content/uploads/rhythmz-gallery/VIPs/dancefloorLg/1.jpg',

		Id: 'a908',

	}

];



//vip map and shapes

const rhythmzMap = jQuery('<svg class="rhythmz_map" '

+ 'version="1.1" '

+ 'id="rhythMapSVG" '

+ 'xmlns="https://www.w3.org/2000/svg" '

+ 'xmlns:xlink="https://www.w3.org/1999/xlink" '

+ 'xmlns:a="https://ns.adobe.com/AdobeSVGViewerExtensions/3.0/" '

+ 'width="1920" '

+ 'height="1080" '

+ 'viewBox="0 0 1920 1080">'



//svg image

+ '<image href="https://www.rhythmzlounge.com/wp-content/uploads/2020/07/rhythmzMapFinal.svg" preserveAspectRatio="none" height="1080" width="1920"></image>'



//svg objects

+ '<a tabindex="0" id="a871" title="Luxury VIP" href="#" class="rhythmz-map-open" status="resinquiry"><g>'

+ '<path class="rhythmz-map-open" style="opacity:0;fill:#66ff63;fill-opacity:0.638554;stroke:#00d100;stroke'

+ '-width:1px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1" d="m 1884.6459,369.85836 h 17.2238 '

+ 'l 3.6261,89.74504 -12.6913,4.53258 1.8131,37.16714 h 5.4391 l 5.4391,168.61189 -5.4391,1.81304 1.813,36.26062 '

+ '9.9717,0.90651 2.7195,89.74505 -10.8782,0.90651 2.7196,112.40793 -9.0652,-2.71954 -226.6289,-303.68272 '

+ '-2.7195,-127.8187 179.4901,-107.87535 z" id="path869" onmouseover="this.style.opacity=1" '

+ 'onmouseout="this.style.opacity=0" label="#luxury" status="resinquiry"></path> </g></a>'





+ '<a tabindex="0" id="a876" href="#" title="Diamond VIP" class="rhythmz-map-open" status="resinquiry"><g>'

+ '<path class="rhythmz-map-open" style="opacity:0;fill:#66ff63;fill-opacity:0.638554;stroke:#00f100;stroke'

+ '-width:1px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:0.192771" d="m 943.68272,698.92351 v '

+ '212.12465 l 589.23508,-0.90652 -5.439,-201.24646 -96.9972,-0.90651 v -8.15864 z" id="path837" '

+ 'onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0" '

+ 'label="#diamond" status="resinquiry"></path></g></a>'





+ '<a tabindex="0" id="a881" title="Platinum Balcony VIP" href="#" class="rhythmz-map-open" status="resinquiry"><g>'

+ '<path class="rhythmz-map-open" style="opacity:0;fill:#66ff63;fill-opacity:0.638554;stroke:#00da00;stroke-width:'

+ '1px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1" d="m 397.96034,659.03683 94.27762,1.81303 '

+ '-2.71955,41.69972 443.28612,-1.81304 0.90652,161.35978 7.25212,-6.34561 4.53258,0.90651 -1.81303,54.39094 '

+ '-539.37677,-0.90652 5.43909,-217.56374 -13.59773,-5.43909 z" id="path841" onmouseover="this.style.opacity=1" '

+ 'onmouseout="this.style.opacity=0" label="#platinum" '

+ 'status="resinquiry"></path></g></a>'





+ '<a tabindex="0" id="a886" href="#" title="Silver VIP" class="rhythmz-map-open" status="resinquiry"><g>'

+ '<path class="rhythmz-map-open" style="opacity:0;fill:#66ff63;fill-opacity:0.638554;stroke:#00c400;stroke'

+ '-width:1px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1" d="m 146.85552,579.26346 206.68556,'

+ '-2.71955 0.90651,73.42776 30.82153,0.90652 -2.71954,39.88668 -257.45043,-1.81303 4.53258,-112.40793 z" '

+ 'id="path843" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0" label="#silver" '

+ 'status="resinquiry"></path></g></a>'





+ '<a tabindex="0" id="a891" href="#" title="Owners Table VIP" class="rhythmz-map-open" status="resinquiry"><g>'

+ '<path class="rhythmz-map-open" style="opacity:0;fill:#66ff63;fill-opacity:0.638554;stroke:#00db00;stroke-'

+ 'width:1px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1" d="m 91.558074,220.28329 96.997166,'

+ '-0.90652 -0.90651,28.10198 34.44759,-3.62606 -8.15864,279.2068 H 78.866856 v -13.59773 l -15.410765,'

+ '-4.53258 0.906515,-6.34561 8.15864,-1.81303 6.34561,3.62606 0.906515,-33.54108 -6.345609,-1.81303 '

+ '6.345609,-186.74221 7.252125,1.81303 z" id="path845" onmouseover="this.style.opacity=1"  '

+ 'onmouseout="this.style.opacity=0" label="#owners" status="resinquiry"></path></g></a>'





+ '<a tabindex="0" id="a896" href="#" title="Gold VIP" class="rhythmz-map-open" status="resinquiry"><g>'

+ '<path class="rhythmz-map-open" style="display:inline;opacity:0;fill:#66ff63;fill-opacity:0.638554;'

+ 'stroke:#00e800;stroke-width:1px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1" d="m '

+ '81.586402,55.29745 228.441928,-2.719546 20.84986,22.662889 -7.25213,160.453257 h -46.23229 l '

+ '-17.2238,-15.41076 7.25213,-8.15864 -2.71955,-5.4391 -161.35977,1.81303 -7.252128,-5.43909 1.'

+ '813031,-6.34561 -22.66289,-10.87819 z" id="path847" onmouseover="this.style.opacity=1" '

+ 'onmouseout="this.style.opacity=0" label="#gold" status="resinquiry"></path></g></a>'





+ '<a tabindex="0" id="a903" href="#" title="Dancefloor VIP (SMALL)" class="rhythmz-map-open" status="resinquiry"><g>'

+ '<path class="rhythmz-map-open" style="opacity:0;fill:#66ff63;fill-opacity:0.638554;stroke:#00df00;stroke'

+ '-width:1px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1" d="m 336.31728,157.73371 h 174.'

+ '05099 l 19.94335,22.66289 -3.62607,68.89518 -173.14447,0.90652 -6.34561,-7.25212 v -57.11049 l -9.'

+ '97167,-13.59773 z" id="path849" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0" '

+ 'label="#dancefloorSm" status="resinquiry"></path></g></a>'





+ '<a tabindex="0" id="a908" href="#" title="Dancefloor VIP (Large)" class="rhythmz-map-open" status="resinquiry"><g>'

+ '<path class="rhythmz-map-open" style="opacity:0;fill:#66ff63;fill-opacity:0.638554;stroke:#00e700;stroke-width:'

+ '1px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1" d="m 547.53541,157.73371 342.66289,-2.71955 '

+ '3.62606,30.82153 0.90652,66.17564 -334.50425,-2.71955 -4.53258,-7.25212 v -60.73654 l -6.34561,-11.78471 z" '

+ 'id="path851" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0" label="#dancefloorLg" '

+ 'status="resinquiry"></path></g></a>'



+ '</svg>');



function vip_page_n_vip_checkout()

{

	//vip terms button

	jQuery(document).find('div.vipTerms').on('click', function()

	{

		var _terms_info = jQuery(document).find('div.vipPageWrapper.reservip_info'); 

		if( _terms_info.hasClass('hidden') )

		{

			jQuery(this).addClass('activeBtn');

			_terms_info.removeClass('hidden').addClass('show animate__animated animate__fadeIn').delay(560).queue(function(next)

			{

				jQuery(this).removeClass('animate__animated animate__fadeIn');

				next();

			});

		}

		else if( _terms_info.hasClass('show') )

		{

			jQuery(this).removeClass('activeBtn');

			_terms_info.removeClass('show').addClass('animate__animated animate__fadeOut').delay(560).queue(function(next)

			{

				jQuery(this).addClass('hidden');

				jQuery(this).removeClass('animate__animated animate__fadeOut');

				next();

			});

		}

	});
}