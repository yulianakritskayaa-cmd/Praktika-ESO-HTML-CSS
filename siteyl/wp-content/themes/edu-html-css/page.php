<?php
/**
 * Шаблон страницы. Используется для уроков и обычных страниц.
 *
 * @package edu-html-css
 */

get_header();

while ( have_posts() ) :
	the_post();

	$context = edu_html_css_get_lesson_context();

	if ( $context && ! is_user_logged_in() ) :
		?>
		<div class="container">
			<?php edu_html_css_breadcrumbs(); ?>
		</div>

		<?php
		echo edu_html_css_get_access_card( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			array(
				'eyebrow'  => sprintf( 'Урок %d из %d', (int) $context['lesson_num'], (int) $context['lesson_count'] ),
				'title'    => get_the_title(),
				'redirect' => get_permalink(),
			)
		);
		?>

	<?php elseif ( $context ) :

	$lessons  = edu_html_css_get_course_lessons( $context['course'] );
	$progress = $context['lesson_count'] > 0 ? round( ( $context['lesson_num'] / $context['lesson_count'] ) * 100 ) : 0;
	?>

	<div class="container">
		<?php edu_html_css_breadcrumbs(); ?>
	</div>

	<div class="container lesson-layout">
		<article class="lesson-article">
			<header class="lesson-header">
				<div class="lesson-header__meta">
					<span class="course-badge course-badge--<?php echo esc_attr( $context['course'] ); ?>"><?php echo esc_html( $context['course_data']['label'] ); ?></span>
					<span class="lesson-header__position">Урок <?php echo esc_html( $context['lesson_num'] ); ?> из <?php echo esc_html( $context['lesson_count'] ); ?></span>
				</div>
				<h1 class="lesson-header__title"><?php echo esc_html( get_the_title() ); ?></h1>
				<p class="lesson-header__lead"><?php echo esc_html( $context['lesson']['description'] ); ?></p>
				<div class="lesson-progress" aria-label="Прогресс курса">
					<div class="lesson-progress__bar">
						<span style="width: <?php echo esc_attr( $progress ); ?>%"></span>
					</div>
					<span class="lesson-progress__label"><?php echo esc_html( $progress ); ?>% курса</span>
				</div>
			</header>

			<div class="entry-content lesson-content">
				<?php the_content(); ?>
			</div>

			<?php edu_html_css_lesson_navigation( $context ); ?>
		</article>

		<aside class="lesson-sidebar" aria-label="Содержание курса">
			<div class="sidebar-card">
				<div class="sidebar-card__head">
					<p class="sidebar-card__label">Содержание курса</p>
					<h2 class="sidebar-card__title"><?php echo esc_html( $context['course_data']['title'] ); ?></h2>
				</div>
				<nav aria-label="Уроки курса">
					<ol class="sidebar-lessons">
						<?php foreach ( $lessons as $lesson ) : ?>
							<li class="sidebar-lessons__item<?php echo (int) $lesson['number'] === (int) $context['lesson_num'] ? ' is-current' : ''; ?>">
								<a href="<?php echo esc_url( $lesson['url'] ); ?>"<?php echo (int) $lesson['number'] === (int) $context['lesson_num'] ? ' aria-current="page"' : ''; ?>>
									<span class="sidebar-lessons__num"><?php echo esc_html( $lesson['number'] ); ?></span>
									<span class="sidebar-lessons__title"><?php echo esc_html( $lesson['title'] ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ol>
				</nav>
				<a class="sidebar-card__back" href="<?php echo esc_url( $context['course_url'] ); ?>">← Все уроки курса</a>
			</div>
		</aside>
	</div>

<?php else : ?>

	<div class="container">
		<?php edu_html_css_breadcrumbs(); ?>
	</div>

	<div class="container page-layout">
		<article class="page-card">
			<header class="page-header">
				<h1 class="page-header__title"><?php echo esc_html( get_the_title() ); ?></h1>
			</header>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
	</div>

<?php endif; ?>

<?php
endwhile;

get_footer();
