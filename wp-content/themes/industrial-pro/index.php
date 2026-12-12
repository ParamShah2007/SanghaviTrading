<?php
/** Fallback for posts and archive views. */
get_header();
?>
<main id="main-content">
	<section class="page-hero"><div class="container"><p class="eyebrow eyebrow--light"><span></span> <?php esc_html_e( 'Sanghavi Trading', 'industrial-pro' ); ?></p><h1><?php echo is_home() ? esc_html__( 'Updates', 'industrial-pro' ) : wp_kses_post( get_the_archive_title() ); ?></h1></div></section>
	<section class="section"><div class="container">
		<?php if ( have_posts() ) : ?><div class="post-list">
			<?php while ( have_posts() ) : the_post(); ?><article <?php post_class( 'post-list__item' ); ?>><?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>" class="post-list__image"><?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?><div><p class="eyebrow"><span></span> <?php echo esc_html( get_the_date() ); ?></p><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?><a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'industrial-pro' ); ?><span aria-hidden="true">↗</span></a></div></article><?php endwhile; ?>
		</div><?php the_posts_pagination(); else : ?><p><?php esc_html_e( 'No posts found.', 'industrial-pro' ); ?></p><?php endif; ?>
	</div></section>
</main>
<?php get_footer(); ?>
