<?php
/**
 * Расширенный теоретический материал курса HTML.
 *
 * Данные уроков вынесены в отдельные файлы inc/html-lessons/lesson-XX.php.
 * Каждый файл возвращает массив с полным описанием урока: введение,
 * теоретические разделы, справочник тегов, таблицы значений, примеры кода,
 * частые ошибки и практические советы.
 *
 * @package edu-html-css
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Возвращает 12 уроков курса HTML в расширенном академическом формате.
 *
 * @return array
 */
function edu_html_css_get_html_lessons() {
	$lessons = array();
	$base    = get_template_directory() . '/inc/html-lessons';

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
