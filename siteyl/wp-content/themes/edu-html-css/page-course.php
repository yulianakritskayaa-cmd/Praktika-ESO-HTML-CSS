<?php
/**
 * Template Name: Курс (HTML/CSS)
 * Шаблон страницы курса.
 *
 * @package edu-html-css
 */

get_header();

while ( have_posts() ) :
	the_post();

	$course_key = get_post_meta( get_the_ID(), '_edu_course', true );
if ( ! in_array( $course_key, array( 'html', 'css' ), true ) ) {
	$course_key = 'html';
}

$course  = edu_html_css_get_course( $course_key );
$lessons = edu_html_css_get_course_lessons( $course_key );
$first   = ! empty( $lessons ) ? $lessons[0] : null;
?>

<?php if ( ! is_user_logged_in() ) : ?>

	<div class="container">
		<?php edu_html_css_breadcrumbs(); ?>
	</div>

	<?php
	echo edu_html_css_get_access_card( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		array(
			'eyebrow'  => 'Учебный курс',
			'title'    => get_the_title(),
			'redirect' => get_permalink(),
		)
	);
	?>

<?php else : ?>

<div class="container">
	<?php edu_html_css_breadcrumbs(); ?>
</div>

<section class="course-hero">
	<div class="container course-hero__grid">
		<div class="course-hero__content">
			<div class="course-hero__badges">
				<span class="course-badge course-badge--<?php echo esc_attr( $course_key ); ?>"><?php echo esc_html( $course['label'] ); ?></span>
				<span class="course-hero__tagline"><?php echo esc_html( $course['tagline'] ); ?></span>
			</div>
			<h1 class="course-hero__title"><?php echo esc_html( $course['title'] ); ?></h1>
			<p class="course-hero__lead"><?php echo esc_html( $course['description'] ); ?></p>
			<div class="course-hero__actions">
				<?php if ( $first ) : ?>
					<a class="button button--primary" href="<?php echo esc_url( $first['url'] ); ?>">
						Начать с урока 1
						<span class="button__icon" aria-hidden="true"><?php echo edu_html_css_icon( 'arrow' ); ?></span>
					</a>
				<?php endif; ?>
				<a class="button button--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>">На главную</a>
			</div>
		</div>

		<aside class="course-summary" aria-label="Сведения о курсе">
			<h2 class="course-summary__title">Сведения о курсе</h2>
			<ul class="course-summary__list">
				<li>
					<span class="course-summary__label">Объём</span>
					<span class="course-summary__value">12 уроков</span>
				</li>
				<li>
					<span class="course-summary__label">Форматы контроля</span>
					<span class="course-summary__value">Тест и «Найди ошибку»</span>
				</li>
				<li>
					<span class="course-summary__label">Результаты</span>
					<span class="course-summary__value">Сохраняются в БД</span>
				</li>
				<li>
					<span class="course-summary__label">Уровень</span>
					<span class="course-summary__value">Начальный</span>
				</li>
			</ul>
			<div class="course-summary__note">
				<span aria-hidden="true"><?php echo edu_html_css_icon( 'book' ); ?></span>
				<p>Рекомендуемый порядок — последовательное прохождение уроков. В конце каждого урока доступна проверка знаний.</p>
			</div>
		</aside>
	</div>
</section>

<section class="section section--course-program">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow">Программа курса</p>
			<h2 class="section-title">12 уроков</h2>
			<p class="section-lead">Выберите тему для изучения. Каждый урок содержит теоретические сведения, пример кода, практическое задание и блок интерактивной проверки знаний.</p>
		</div>

		<?php if ( trim( get_the_content() ) ) : ?>
			<div class="course-custom-content entry-content">
				<?php the_content(); ?>
			</div>
		<?php endif; ?>

		<div class="lesson-grid">
			<?php foreach ( $lessons as $lesson ) : ?>
				<article class="lesson-card">
					<a class="lesson-card__link" href="<?php echo esc_url( $lesson['url'] ); ?>">
						<span class="lesson-card__num"><?php echo esc_html( str_pad( (string) $lesson['number'], 2, '0', STR_PAD_LEFT ) ); ?></span>
						<span class="lesson-card__body">
							<span class="lesson-card__meta">Урок <?php echo esc_html( $lesson['number'] ); ?></span>
							<span class="lesson-card__title"><?php echo esc_html( $lesson['title'] ); ?></span>
							<span class="lesson-card__text"><?php echo esc_html( $lesson['description'] ); ?></span>
							<span class="lesson-card__cta">Перейти к уроку <span aria-hidden="true">→</span></span>
						</span>
					</a>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="course-method">
			<div class="course-method__icon" aria-hidden="true"><?php echo edu_html_css_icon( 'check' ); ?></div>
			<div>
				<h2>Методические рекомендации</h2>
				<p>Изучайте уроки по порядку, выполняйте практические задания в редакторе кода и проходите проверку знаний после каждого урока. Перед началом проверки укажите ФИО и номер группы — результат будет сохранён для преподавателя.</p>
			</div>
		</div>
	</div>
</section>

<?php endif; ?>

<?php
endwhile;

get_footer();
