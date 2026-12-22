<?php
/**
 * Основной шаблон списка записей.
 *
 * @package edu-html-css
 */

get_header();
?>

<div class="container">
	<?php edu_html_css_breadcrumbs(); ?>
</div>

<div class="container page-layout">
	<div class="page-card">
		<header class="page-header">
			<p class="eyebrow">Материалы портала</p>
			<h1 class="page-header__title">
				<?php
				if ( is_search() ) {
					echo 'Результаты поиска';
				} elseif ( is_archive() ) {
					echo esc_html( get_the_archive_title() );
				} else {
					echo 'Материалы портала';
				}
				?>
			</h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="post-list">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'post-list__item' ); ?>>
						<h2 class="post-list__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="post-list__excerpt"><?php the_excerpt(); ?></div>
						<a class="text-link" href="<?php the_permalink(); ?>">Читать далее <span aria-hidden="true">→</span></a>
					</article>
				<?php endwhile; ?>
			</div>

			<div class="pagination">
				<?php
				the_posts_pagination(
					array(
						'prev_text' => '← Назад',
						'next_text' => 'Вперёд →',
					)
				);
				?>
			</div>
		<?php else : ?>
			<div class="empty-state">
				<h2>Материалы не найдены</h2>
				<p>Воспользуйтесь навигацией по курсам или вернитесь на главную страницу.</p>
				<a class="button button--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">На главную</a>
			</div>
		<?php endif; ?>
	</div>
</div>

<?php
get_footer();
