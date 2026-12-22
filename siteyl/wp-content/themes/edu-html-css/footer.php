<?php
/**
 * Подвал сайта.
 *
 * @package edu-html-css
 */
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-brand">
				<a class="brand brand--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="brand__mark" aria-hidden="true"><?php echo edu_html_css_icon( 'graduation' ); ?></span>
					<span class="brand__text">
						<span class="brand__title">Электронное учебное пособие по HTML и CSS</span>
						<span class="brand__subtitle">Учебный портал по веб-технологиям</span>
					</span>
				</a>
				<p class="footer-brand__text">Электронное средство обучения для изучения основ гипертекстовой разметки и каскадных таблиц стилей. Теоретический материал, примеры кода и интерактивная проверка знаний с сохранением результатов.</p>
			</div>

			<div class="footer-column">
				<h2 class="footer-title">Разделы портала</h2>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Главная</a></li>
					<li><a href="<?php echo esc_url( edu_html_css_get_course_url( 'html' ) ); ?>">Курс HTML</a></li>
					<li><a href="<?php echo esc_url( edu_html_css_get_course_url( 'css' ) ); ?>">Курс CSS</a></li>
					<li><a href="<?php echo esc_url( edu_html_css_get_help_url() ); ?>">Справка</a></li>
				</ul>
			</div>

			<div class="footer-column">
				<h2 class="footer-title">Об учебном проекте</h2>
				<ul class="footer-info">
					<li><strong>Формат:</strong> 24 урока, 2 направления</li>
					<li><strong>Контроль:</strong> тесты и поиск ошибок</li>
					<li><strong>Результаты:</strong> фиксация в базе данных</li>
					<li><strong>Назначение:</strong> учебная практика</li>
				</ul>
			</div>
		</div>

		<div class="footer-bottom">
			<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Электронное учебное пособие по HTML и CSS. Учебный проект.</p>
			<p>Материалы предназначены для образовательных целей.</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
