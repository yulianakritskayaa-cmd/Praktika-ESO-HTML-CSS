<?php
/**
 * Основной класс плагина.
 *
 * @package edu-tutor-system
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Инициализация и жизненный цикл плагина.
 */
class Edu_Tutor_Plugin {

	/**
	 * Признак подключения фронтенд-ресурсов.
	 *
	 * @var bool
	 */
	private static $assets_enqueued = false;

	/**
	 * Запуск плагина.
	 *
	 * @return void
	 */
	public static function init() {
		load_plugin_textdomain( 'edu-tutor-system', false, dirname( plugin_basename( EDU_TUTOR_FILE ) ) . '/languages' );

		Edu_Tutor_Shortcode::init();
		Edu_Tutor_Ajax::init();

		if ( is_admin() ) {
			Edu_Tutor_Admin::init();
		}

		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue_assets' ) );
		add_action( 'admin_init', array( __CLASS__, 'maybe_upgrade' ) );
	}

	/**
	 * Активация плагина.
	 *
	 * @return void
	 */
	public static function activate() {
		Edu_Tutor_DB::create_tables();
		Edu_Tutor_DB::replace_all_tasks();
		update_option( 'edu_tutor_db_version', EDU_TUTOR_VERSION );
		update_option( 'edu_tutor_activated_at', current_time( 'mysql' ) );
	}

	/**
	 * Деактивация плагина.
	 *
	 * @return void
	 */
	public static function deactivate() {
		// Данные сохраняются намеренно: результаты студентов не должны теряться.
	}

	/**
	 * Проверяет актуальность структуры БД.
	 *
	 * @return void
	 */
	public static function maybe_upgrade() {
		if ( get_option( 'edu_tutor_db_version' ) !== EDU_TUTOR_VERSION ) {
			Edu_Tutor_DB::create_tables();
			Edu_Tutor_DB::replace_all_tasks();
			update_option( 'edu_tutor_db_version', EDU_TUTOR_VERSION );
		}
	}

	/**
	 * Подключает ресурсы на страницах с тренажёром.
	 *
	 * @return void
	 */
	public static function maybe_enqueue_assets() {
		if ( is_singular() ) {
			$post = get_post();

			if ( $post ) {
				$has_shortcode = has_shortcode( (string) $post->post_content, 'edu_tutor' );
				$is_lesson     = (bool) get_post_meta( $post->ID, '_edu_lesson_num', true );

				if ( $has_shortcode || $is_lesson ) {
					self::enqueue_frontend_assets();
				}
			}
		}
	}

	/**
	 * Подключает CSS и JS тренажёра.
	 *
	 * @return void
	 */
	public static function enqueue_frontend_assets() {
		if ( self::$assets_enqueued ) {
			return;
		}

		self::$assets_enqueued = true;

		$path = EDU_TUTOR_PATH;
		$url  = EDU_TUTOR_URL;

		wp_enqueue_style(
			'edu-tutor',
			$url . 'assets/css/tutor.css',
			array(),
			file_exists( $path . 'assets/css/tutor.css' ) ? filemtime( $path . 'assets/css/tutor.css' ) : EDU_TUTOR_VERSION
		);

		wp_enqueue_script(
			'edu-tutor',
			$url . 'assets/js/tutor.js',
			array(),
			file_exists( $path . 'assets/js/tutor.js' ) ? filemtime( $path . 'assets/js/tutor.js' ) : EDU_TUTOR_VERSION,
			true
		);

		wp_localize_script(
			'edu-tutor',
			'EduTutorData',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'edu_tutor_submit' ),
				'strings' => array(
					'required'     => 'Заполните ФИО и номер группы.',
					'unanswered'   => 'Ответьте на все задания перед проверкой.',
					'submitting'   => 'Проверяем ответы…',
					'error'        => 'Не удалось отправить ответы. Попробуйте ещё раз.',
					'networkError' => 'Ошибка сети. Проверьте подключение и повторите попытку.',
					'copied'       => 'Скопировано',
				),
			)
		);
	}
}
