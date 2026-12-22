<?php
/**
 * Расширенный теоретический материал курса CSS.
 *
 * Данные уроков вынесены в отдельные файлы inc/css-lessons/lesson-XX.php.
 *
 * @package edu-html-css
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Возвращает 12 уроков курса CSS в расширенном академическом формате.
 *
 * @return array
 */
function edu_html_css_get_css_lessons() {
	$lessons = array();
	$base    = get_template_directory() . '/inc/css-lessons';

	for ( $lesson_num = 1; $lesson_num <= 12; $lesson_num++ ) {
		$file = $base . '/lesson-' . sprintf( '%02d', $lesson_num ) . '.php';

		if ( ! is_readable( $file ) ) {
			continue;
		}

		$lesson = require $file;

		if ( is_array( $lesson ) && ! empty( $lesson['title'] ) ) {
			$lessons[] = $lesson;
		}
	}

	return $lessons;
}
