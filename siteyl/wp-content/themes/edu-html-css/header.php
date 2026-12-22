<?php
/**
 * Шапка сайта.
 *
 * @package edu-html-css
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main">Перейти к содержимому</a>

<div class="topbar">
	<div class="container topbar__inner">
		<span class="topbar__label">Электронное средство обучения</span>
		<span class="topbar__meta">Учебный портал по HTML и CSS</span>
	</div>
</div>

<header class="site-header">
	<div class="container site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<span class="brand__mark" aria-hidden="true"><?php echo edu_html_css_icon( 'graduation' ); ?></span>
			<span class="brand__text">
				<span class="brand__title"><?php bloginfo( 'name' ); ?></span>
				<span class="brand__subtitle">Учебный портал по веб-технологиям</span>
			</span>
		</a>

		<button class="nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false">
			<span class="nav-toggle__icon nav-toggle__icon--open" aria-hidden="true"><?php echo edu_html_css_icon( 'menu' ); ?></span>
			<span class="nav-toggle__icon nav-toggle__icon--close" aria-hidden="true"><?php echo edu_html_css_icon( 'close' ); ?></span>
			<span class="screen-reader-text">Открыть меню</span>
		</button>

		<nav class="site-nav" id="site-nav" aria-label="Основное меню">
			<?php
			// Пункт «Справка» добавляется в это меню автоматически (inc/help.php),
			// а кнопки «Войти», «Регистрация» или данные пользователя и «Выйти» —
			// через inc/auth.php. Они доступны и в шапке, и в мобильном бургер-меню.
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'site-nav__list',
					'fallback_cb'    => 'edu_html_css_default_menu',
					'depth'          => 1,
				)
			);
			?>
		</nav>
	</div>
</header>

<main id="main" class="site-main">
