<?php
/**
 * Шаблон отдельной записи.
 *
 * @package edu-html-css
 */

get_header();
?>

<div class="container">
	<?php edu_html_css_breadcrumbs(); ?>
</div>

<div class="container page-layout">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'page-card' ); ?>>
			<header class="page-header">
				<p class="eyebrow">Материалы портала</p>
				<h1 class="page-header__title"><?php the_title(); ?></h1>
				<div class="post-meta">
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span aria-hidden="true">•</span>
					<span><?php echo esc_html( get_the_author() ); ?></span>
				</div>
			</header>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</div>

<?php
get_footer();
