<?php
/**
 * The template for displaying posts
 *
 * @link https://exereco.com/developer
 *
 * @package Rhythmz Theme
 * @subpackage rhythmz_theme
 * @since 1.0.0
 */
	$helpers = new Rhythmz_Helpers;
?>
	<article id="post-<?php the_ID(); ?>" <?php post_class('post-list'); ?>>
		<header class="enty-header">
			<?php
				the_title('<h1 class="entry-title">', '</h1>');
			?>
			<div class="entry-meta">
				<?php
					echo $helpers->rhythmz_post_meta();
				?>
			</div>
		</header>
		<main class="entry-content" role="main">
			<?php
				$post_thumb;
				
				if( has_post_thumbnail() )
				{
					$post_thumb = '<div class="post-image">';
						$post_thumb .= '<div class="post-image-blur" style="background-image: url(' . get_the_post_thumbnail_url() . ');"></div>';
						$post_thumb .= get_the_post_thumbnail();
					$post_thumb .= '</div>';
					
					echo $post_thumb;
				}
				else
				{
					$post_thumb = '<div class="post-image">';
						$post_thumb .= '<div class="null-featured-img">';
							$post_thumb .= '<i class="fas fa-file-image"></i>';
						$post_thumb .= '</div>';
					$post_thumb .= '</div>';
					
					echo $post_thumb;
				}
			?>
			<div class="post-details">
				<div class="entry-excerpt"><?php the_excerpt(); ?></div>
			</div>
			<div class="clear-float"></div>
			<div class="entry-read-more">
				<a href="<?php the_permalink(); ?>" class="post-read-more-btn btn"><?php _e('Read More'); ?></a>
			</div>
		</main>
		<footer class="entry-footer">
			<?php
				echo $helpers->rhythmz_post_footer();
			?>
		</footer>
	</article>
	<br/>