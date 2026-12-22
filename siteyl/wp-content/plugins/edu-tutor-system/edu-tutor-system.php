<?php
/**
 * Plugin Name: Edu Tutor System
 * Plugin URI: https://example.edu/edu-tutor-system
 * Description: Интерактивный тренажёр по HTML и CSS: тесты, задания «Найди ошибку», AJAX-проверка и сохранение результатов студентов в базе данных MySQL.
 * Version: 1.2.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Учебный проект
 * Author URI: https://example.edu
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: edu-tutor-system
 * Domain Path: /languages
 *
 * @package edu-tutor-system
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EDU_TUTOR_VERSION', '1.2.0' );
define( 'EDU_TUTOR_FILE', __FILE__ );
define( 'EDU_TUTOR_PATH', plugin_dir_path( __FILE__ ) );
define( 'EDU_TUTOR_URL', plugin_dir_url( __FILE__ ) );

require_once EDU_TUTOR_PATH . 'includes/class-edu-tutor-seeder-html.php';
require_once EDU_TUTOR_PATH . 'includes/class-edu-tutor-seeder-css.php';
require_once EDU_TUTOR_PATH . 'includes/class-edu-tutor-seeder.php';
require_once EDU_TUTOR_PATH . 'includes/class-edu-tutor-db.php';
require_once EDU_TUTOR_PATH . 'includes/class-edu-tutor-shortcode.php';
require_once EDU_TUTOR_PATH . 'includes/class-edu-tutor-ajax.php';
require_once EDU_TUTOR_PATH . 'includes/class-edu-tutor-admin.php';
require_once EDU_TUTOR_PATH . 'includes/class-edu-tutor-plugin.php';

register_activation_hook( __FILE__, array( 'Edu_Tutor_Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'Edu_Tutor_Plugin', 'deactivate' ) );

add_action( 'plugins_loaded', array( 'Edu_Tutor_Plugin', 'init' ) );
