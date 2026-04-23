<?php
/**
 * The template for displaying no posts
 *
 * @link https://exereco.com/developer
 *
 * @package Rhythmz Theme
 * @subpackage rhythmz_theme
 * @since 1.0.0
 */
 
 $arg = array(
	'echo'			=> false,
	'aria_label' 	=> 'page-search'
);
?>

	<article id="no-post">
		<div class="no-post-text">
			<?php
				if( is_search() )
				{
					echo '<h1>There were 0 result found for your search - "<span>' . esc_html( get_search_query() ) . '</span>".</h1>';
					
				}
				else if( is_home() )
				{
					echo '<h1>' . get_bloginfo('name') . ' currently has 0 posts active.</h1>';
				}
				else
				{
					echo '<h1>Lost?</h1>';
				}
			?>
		</div>
		
		<div class="in-page-search">
			<?php 
				echo get_search_form( $arg ); 
			?>
		</div>
		
	</article>