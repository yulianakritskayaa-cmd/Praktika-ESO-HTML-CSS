<?php
/**
 * Главная страница портала.
 *
 * @package edu-html-css
 */

get_header();

$html_course = edu_html_css_get_course( 'html' );
$css_course  = edu_html_css_get_course( 'css' );
$html_url    = edu_html_css_get_course_url( 'html' );
$css_url     = edu_html_css_get_course_url( 'css' );
?>

<section class="hero">
	<div class="container hero__grid">
		<div class="hero__content">
			<p class="eyebrow">Электронное средство обучения</p>
			<h1 class="hero__title">Электронное учебное пособие по HTML и CSS</h1>
			<p class="hero__lead">Официальный учебный портал для последовательного освоения технологий веб-разметки и стилизации. Теоретические сведения, практические примеры кода и интерактивная проверка знаний с фиксацией результатов в базе данных.</p>

			<div class="hero__actions">
				<a class="button button--primary" href="<?php echo esc_url( $html_url ); ?>">
					Изучить HTML
					<span class="button__icon" aria-hidden="true"><?php echo edu_html_css_icon( 'arrow' ); ?></span>
				</a>
				<a class="button button--secondary" href="<?php echo esc_url( $css_url ); ?>">
					Изучить CSS
					<span class="button__icon" aria-hidden="true"><?php echo edu_html_css_icon( 'arrow' ); ?></span>
				</a>
			</div>

			<dl class="hero__stats">
				<div class="hero-stat">
					<dt>24</dt>
					<dd>учебных урока</dd>
				</div>
				<div class="hero-stat">
					<dt>2</dt>
					<dd>направления</dd>
				</div>
				<div class="hero-stat">
					<dt>2</dt>
					<dd>формата проверки</dd>
				</div>
				<div class="hero-stat">
					<dt>БД</dt>
					<dd>фиксация результатов</dd>
				</div>
			</dl>
		</div>

		<aside class="hero-card" aria-label="Структура обучения">
			<div class="hero-card__head">
				<span class="hero-card__icon" aria-hidden="true"><?php echo edu_html_css_icon( 'book' ); ?></span>
				<div>
					<p class="hero-card__label">Учебный маршрут</p>
					<h2 class="hero-card__title">Как проходит обучение</h2>
				</div>
			</div>
			<ol class="route-list">
				<li class="route-list__item">
					<span class="route-list__num">01</span>
					<div>
						<strong>Теоретический блок</strong>
						<p>Изучите тему урока, ключевые понятия и правила разметки или стилизации.</p>
					</div>
				</li>
				<li class="route-list__item">
					<span class="route-list__num">02</span>
					<div>
						<strong>Примеры кода</strong>
						<p>Разберите готовые фрагменты HTML и CSS с комментариями и пояснениями.</p>
					</div>
				</li>
				<li class="route-list__item">
					<span class="route-list__num">03</span>
					<div>
						<strong>Проверка знаний</strong>
						<p>Выполните тест или задание «Найди ошибку». Результат автоматически сохранится.</p>
					</div>
				</li>
			</ol>
			<div class="hero-card__note">
				<span aria-hidden="true"><?php echo edu_html_css_icon( 'check' ); ?></span>
				<p>Перед проверкой указываются ФИО и номер группы — это позволяет преподавателю видеть результаты каждого студента.</p>
			</div>
		</aside>
	</div>
</section>

<section class="section section--courses" aria-labelledby="courses-title">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow">Направления обучения</p>
			<h2 id="courses-title" class="section-title">Выберите курс</h2>
			<p class="section-lead">Два самостоятельных направления по 12 уроков. Начните с HTML, чтобы освоить структуру страницы, затем перейдите к CSS и научитесь оформлять интерфейсы.</p>
		</div>

		<div class="course-grid">
			<article class="course-card course-card--html">
				<div class="course-card__top">
					<span class="course-badge course-badge--html">HTML</span>
					<span class="course-card__count">12 уроков</span>
				</div>
				<h3 class="course-card__title"><?php echo esc_html( $html_course['title'] ); ?></h3>
				<p class="course-card__text"><?php echo esc_html( $html_course['description'] ); ?></p>
				<ul class="course-card__list">
					<li>Структура документа и семантика</li>
					<li>Ссылки, таблицы, формы и медиа</li>
					<li>Доступность, валидация и итоговый проект</li>
				</ul>
				<a class="button button--primary button--block" href="<?php echo esc_url( $html_url ); ?>">
					Изучить HTML
					<span class="button__icon" aria-hidden="true"><?php echo edu_html_css_icon( 'arrow' ); ?></span>
				</a>
			</article>

			<article class="course-card course-card--css">
				<div class="course-card__top">
					<span class="course-badge course-badge--css">CSS</span>
					<span class="course-card__count">12 уроков</span>
				</div>
				<h3 class="course-card__title"><?php echo esc_html( $css_course['title'] ); ?></h3>
				<p class="course-card__text"><?php echo esc_html( $css_course['description'] ); ?></p>
				<ul class="course-card__list">
					<li>Селекторы, каскад и блочная модель</li>
					<li>Flexbox, Grid и адаптивная вёрстка</li>
					<li>Анимации, переменные и итоговый проект</li>
				</ul>
				<a class="button button--primary button--block" href="<?php echo esc_url( $css_url ); ?>">
					Изучить CSS
					<span class="button__icon" aria-hidden="true"><?php echo edu_html_css_icon( 'arrow' ); ?></span>
				</a>
			</article>
		</div>
	</div>
</section>

<section class="section section--features" aria-labelledby="features-title">
	<div class="container">
		<div class="section-head section-head--center">
			<p class="eyebrow">Структура обучения</p>
			<h2 id="features-title" class="section-title">Теория, практика и контроль</h2>
			<p class="section-lead">Портал объединяет учебные материалы и инструменты проверки знаний в единую образовательную среду.</p>
		</div>

		<div class="feature-grid">
			<article class="feature-card">
				<span class="feature-card__icon" aria-hidden="true"><?php echo edu_html_css_icon( 'book' ); ?></span>
				<h3>Последовательная теория</h3>
				<p>Каждый урок раскрывает одну тему: от базовой структуры документа до итогового проекта. Материал изложен кратко и академично.</p>
			</article>
			<article class="feature-card">
				<span class="feature-card__icon" aria-hidden="true"><?php echo edu_html_css_icon( 'code' ); ?></span>
				<h3>Примеры кода</h3>
				<p>Теоретические положения сопровождаются оформленными фрагментами HTML и CSS, которые можно изучить и скопировать для практики.</p>
			</article>
			<article class="feature-card">
				<span class="feature-card__icon" aria-hidden="true"><?php echo edu_html_css_icon( 'check' ); ?></span>
				<h3>Интерактивная проверка</h3>
				<p>В конце урока доступны тест с четырьмя вариантами ответа и задание «Найди ошибку» с нумерацией строк кода и пояснениями.</p>
			</article>
			<article class="feature-card">
				<span class="feature-card__icon" aria-hidden="true"><?php echo edu_html_css_icon( 'database' ); ?></span>
				<h3>Фиксация результатов</h3>
				<p>После завершения проверки балл, ФИО, группа, курс и номер урока сохраняются в базе данных MySQL для последующего анализа.</p>
			</article>
		</div>
	</div>
</section>

<section class="section section--audience">
	<div class="container audience-grid">
		<div class="audience-card">
			<p class="eyebrow">Для кого предназначен</p>
			<h2 class="section-title">Учебный портал для организованной работы</h2>
			<p>Пособие ориентировано на студентов, изучающих основы веб-разработки, и преподавателей, которым необходим прозрачный контроль результатов. Материал подходит для аудиторных занятий, самостоятельной работы и подготовки к практическим работам.</p>
			<ul class="check-list">
				<li>Студенты колледжей и вузов по направлениям ИТ и веб-разработки.</li>
				<li>Слушатели курсов повышения квалификации и дополнительного образования.</li>
				<li>Начинающие разработчики, которым нужна системная база по HTML и CSS.</li>
				<li>Преподаватели, использующие тестовые и практические формы контроля.</li>
			</ul>
		</div>

		<div class="audience-card audience-card--steps">
			<p class="eyebrow">Порядок работы</p>
			<h2 class="section-title">Как проходить уроки</h2>
			<ol class="steps-list">
				<li>
					<span class="steps-list__num">1</span>
					<div>
						<strong>Выберите курс</strong>
						<p>Откройте направление HTML или CSS на главной странице или в верхнем меню.</p>
					</div>
				</li>
				<li>
					<span class="steps-list__num">2</span>
					<div>
						<strong>Изучите урок</strong>
						<p>Прочитайте теорию, разберите пример кода и выполните практическое задание.</p>
					</div>
				</li>
				<li>
					<span class="steps-list__num">3</span>
					<div>
						<strong>Пройдите проверку</strong>
						<p>Укажите ФИО и группу, ответьте на задания и нажмите «Завершить и проверить».</p>
					</div>
				</li>
				<li>
					<span class="steps-list__num">4</span>
					<div>
						<strong>Получите результат</strong>
						<p>Портал покажет балл, правильные ответы и пояснения. Результат будет сохранён в БД.</p>
					</div>
				</li>
			</ol>
		</div>
	</div>
</section>

<section class="cta-strip">
	<div class="container cta-strip__inner">
		<div>
			<p class="eyebrow">Начало обучения</p>
			<h2>Перейдите к первому уроку</h2>
			<p>Выберите направление и начните с темы «Введение в HTML» или «Введение в CSS».</p>
		</div>
		<div class="cta-strip__actions">
			<a class="button button--primary" href="<?php echo esc_url( edu_html_css_get_lesson_url( 'html', 1 ) ); ?>">Урок HTML №1</a>
			<a class="button button--secondary" href="<?php echo esc_url( edu_html_css_get_lesson_url( 'css', 1 ) ); ?>">Урок CSS №1</a>
		</div>
	</div>
</section>

<?php
get_footer();
