<?php
/**
 * Демонстрационные задания тренажёра.
 *
 * @package edu-tutor-system
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-edu-tutor-seeder-html.php';
require_once __DIR__ . '/class-edu-tutor-seeder-css.php';

/**
 * Набор заданий для первоначального заполнения базы.
 */
class Edu_Tutor_Seeder {

	/**
	 * Возвращает все демонстрационные задания.
	 *
	 * @return array
	 */
	public static function get_demo_tasks() {
		return array_merge( self::get_html_tasks(), self::get_css_tasks() );
	}

	/**
	 * Возвращает банк заданий курса HTML.
	 *
	 * @return array
	 */
	public static function get_html_tasks() {
		return Edu_Tutor_Seeder_HTML::get_tasks();
	}

	/**
	 * Возвращает банк заданий курса CSS.
	 *
	 * @return array
	 */
	public static function get_css_tasks() {
		return Edu_Tutor_Seeder_CSS::get_tasks();
	}
}
