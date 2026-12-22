<?php
/**
 * Работа с таблицами базы данных.
 *
 * @package edu-tutor-system
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Слой доступа к данным тренажёра.
 */
class Edu_Tutor_DB {

	/**
	 * Имя таблицы заданий.
	 *
	 * @return string
	 */
	public static function tasks_table() {
		global $wpdb;

		return $wpdb->prefix . 'edu_tasks';
	}

	/**
	 * Имя таблицы результатов.
	 *
	 * @return string
	 */
	public static function results_table() {
		global $wpdb;

		return $wpdb->prefix . 'edu_results';
	}

	/**
	 * Создаёт таблицы при активации.
	 *
	 * @return void
	 */
	public static function create_tables() {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset_collate = $wpdb->get_charset_collate();
		$tasks           = self::tasks_table();
		$results         = self::results_table();

		$sql_tasks = "CREATE TABLE {$tasks} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			course varchar(10) NOT NULL,
			lesson_num tinyint(3) unsigned NOT NULL,
			task_type varchar(20) NOT NULL DEFAULT 'quiz',
			question text NOT NULL,
			code_block text NULL,
			options_json longtext NULL,
			correct_answer varchar(255) NOT NULL,
			explanation text NULL,
			PRIMARY KEY  (id),
			KEY course_lesson (course, lesson_num),
			KEY task_type (task_type)
		) {$charset_collate};";

		$sql_results = "CREATE TABLE {$results} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			student_name varchar(190) NOT NULL,
			student_group varchar(100) NOT NULL,
			course varchar(10) NOT NULL,
			lesson_num tinyint(3) unsigned NOT NULL,
			score smallint(5) unsigned NOT NULL DEFAULT 0,
			max_score smallint(5) unsigned NOT NULL DEFAULT 0,
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY course_lesson (course, lesson_num),
			KEY student_group (student_group),
			KEY created_at (created_at)
		) {$charset_collate};";

		dbDelta( $sql_tasks );
		dbDelta( $sql_results );
	}

	/**
	 * Проверяет существование таблиц.
	 *
	 * @return bool
	 */
	public static function tables_exist() {
		global $wpdb;

		$tasks   = self::tasks_table();
		$results = self::results_table();

		$found_tasks   = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $tasks ) );
		$found_results = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $results ) );

		return ( $tasks === $found_tasks && $results === $found_results );
	}

	/**
	 * Очищает текст, сохраняя угловые скобки и переводы строк.
	 *
	 * Данные выводятся через esc_html(), поэтому литеральные теги в вопросах
	 * и примерах кода безопасны и не должны удаляться санитайзером.
	 *
	 * @param string $value Текст.
	 * @return string
	 */
	public static function clean_text( $value ) {
		$value = wp_check_invalid_utf8( (string) $value );
		$value = preg_replace( '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value );

		return trim( (string) $value );
	}

	/**
	 * Нормализует данные задания.
	 *
	 * @param array $data Входные данные.
	 * @return array
	 */
	private static function normalize_task( $data ) {
		$course = isset( $data['course'] ) ? sanitize_key( $data['course'] ) : 'html';
		$type   = isset( $data['task_type'] ) ? sanitize_key( $data['task_type'] ) : 'quiz';

		if ( ! in_array( $course, array( 'html', 'css' ), true ) ) {
			$course = 'html';
		}

		if ( ! in_array( $type, array( 'quiz', 'find_error' ), true ) ) {
			$type = 'quiz';
		}

		$options = array();

		if ( isset( $data['options'] ) && is_array( $data['options'] ) ) {
			foreach ( $data['options'] as $option ) {
				$option = self::clean_text( $option );
				if ( '' !== $option ) {
					$options[] = $option;
				}
			}
		}

		$options_json = ! empty( $options ) ? wp_json_encode( array_values( $options ), JSON_UNESCAPED_UNICODE ) : '';

		return array(
			'course'         => $course,
			'lesson_num'     => max( 1, min( 12, isset( $data['lesson_num'] ) ? (int) $data['lesson_num'] : 1 ) ),
			'task_type'      => $type,
			'question'       => self::clean_text( isset( $data['question'] ) ? $data['question'] : '' ),
			'code_block'     => self::clean_text( isset( $data['code_block'] ) ? $data['code_block'] : '' ),
			'options_json'   => $options_json,
			'correct_answer' => sanitize_text_field( isset( $data['correct_answer'] ) ? $data['correct_answer'] : '' ),
			'explanation'    => self::clean_text( isset( $data['explanation'] ) ? $data['explanation'] : '' ),
		);
	}

	/**
	 * Сохраняет задание (создание или обновление).
	 *
	 * @param array $data Данные задания.
	 * @return int|false ID задания или false.
	 */
	public static function save_task( $data ) {
		global $wpdb;

		$row = self::normalize_task( $data );

		if ( '' === $row['question'] || '' === $row['correct_answer'] ) {
			return false;
		}

		$id = isset( $data['id'] ) ? (int) $data['id'] : 0;

		if ( $id > 0 ) {
			$result = $wpdb->update(
				self::tasks_table(),
				$row,
				array( 'id' => $id ),
				array( '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s' ),
				array( '%d' )
			);

			return false === $result ? false : $id;
		}

		$result = $wpdb->insert(
			self::tasks_table(),
			$row,
			array( '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s' )
		);

		return $result ? (int) $wpdb->insert_id : false;
	}

	/**
	 * Удаляет задание.
	 *
	 * @param int $id ID задания.
	 * @return bool
	 */
	public static function delete_task( $id ) {
		global $wpdb;

		return (bool) $wpdb->delete( self::tasks_table(), array( 'id' => (int) $id ), array( '%d' ) );
	}

	/**
	 * Возвращает задание по ID.
	 *
	 * @param int $id ID.
	 * @return object|null
	 */
	public static function get_task( $id ) {
		global $wpdb;

		$table = self::tasks_table();

		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", (int) $id ) );
	}

	/**
	 * Возвращает задания урока.
	 *
	 * @param string $course html|css.
	 * @param int    $lesson_num Номер урока.
	 * @return array
	 */
	public static function get_tasks( $course, $lesson_num ) {
		global $wpdb;

		$table = self::tasks_table();

		return $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE course = %s AND lesson_num = %d ORDER BY id ASC",
				sanitize_key( $course ),
				(int) $lesson_num
			)
		);
	}

	/**
	 * Количество заданий урока.
	 *
	 * @param string $course html|css.
	 * @param int    $lesson_num Номер урока.
	 * @return int
	 */
	public static function count_tasks( $course, $lesson_num ) {
		global $wpdb;

		$table = self::tasks_table();

		return (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$table} WHERE course = %s AND lesson_num = %d",
				sanitize_key( $course ),
				(int) $lesson_num
			)
		);
	}

	/**
	 * Формирует WHERE-условие для выборок.
	 *
	 * @param array $args Фильтры.
	 * @return array [where, params]
	 */
	private static function build_where( $args ) {
		$where  = array( '1=1' );
		$params = array();

		if ( ! empty( $args['course'] ) && in_array( $args['course'], array( 'html', 'css' ), true ) ) {
			$where[]  = 'course = %s';
			$params[] = $args['course'];
		}

		if ( ! empty( $args['lesson'] ) ) {
			$where[]  = 'lesson_num = %d';
			$params[] = (int) $args['lesson'];
		}

		if ( ! empty( $args['group'] ) ) {
			$where[]  = 'student_group LIKE %s';
			$params[] = '%' . $GLOBALS['wpdb']->esc_like( $args['group'] ) . '%';
		}

		if ( ! empty( $args['student'] ) ) {
			$where[]  = 'student_name LIKE %s';
			$params[] = '%' . $GLOBALS['wpdb']->esc_like( $args['student'] ) . '%';
		}

		return array( implode( ' AND ', $where ), $params );
	}

	/**
	 * Возвращает результаты с фильтрацией и пагинацией.
	 *
	 * @param array $args Параметры.
	 * @return array
	 */
	public static function get_results( $args = array() ) {
		global $wpdb;

		$args = wp_parse_args(
			$args,
			array(
				'course'   => '',
				'lesson'   => 0,
				'group'    => '',
				'student'  => '',
				'page'     => 1,
				'per_page' => 20,
				'orderby'  => 'created_at',
				'order'    => 'DESC',
			)
		);

		$table             = self::results_table();
		list( $where, $params ) = self::build_where( $args );

		$per_page = max( 1, min( 5000, (int) $args['per_page'] ) );
		$page     = max( 1, (int) $args['page'] );
		$offset   = ( $page - 1 ) * $per_page;

		$allowed_orderby = array( 'created_at', 'score', 'student_name', 'lesson_num' );
		$orderby         = in_array( $args['orderby'], $allowed_orderby, true ) ? $args['orderby'] : 'created_at';
		$order           = 'ASC' === strtoupper( $args['order'] ) ? 'ASC' : 'DESC';

		$sql = "SELECT * FROM {$table} WHERE {$where} ORDER BY {$orderby} {$order} LIMIT %d OFFSET %d";

		$params[] = $per_page;
		$params[] = $offset;

		return $wpdb->get_results( $wpdb->prepare( $sql, $params ) );
	}

	/**
	 * Количество результатов по фильтру.
	 *
	 * @param array $args Фильтры.
	 * @return int
	 */
	public static function count_results( $args = array() ) {
		global $wpdb;

		$table                  = self::results_table();
		list( $where, $params ) = self::build_where( $args );

		$sql = "SELECT COUNT(*) FROM {$table} WHERE {$where}";

		if ( ! empty( $params ) ) {
			return (int) $wpdb->get_var( $wpdb->prepare( $sql, $params ) );
		}

		return (int) $wpdb->get_var( $sql );
	}

	/**
	 * Сводная статистика по результатам.
	 *
	 * @param array $args Фильтры.
	 * @return array
	 */
	public static function get_stats( $args = array() ) {
		global $wpdb;

		$table                  = self::results_table();
		list( $where, $params ) = self::build_where( $args );

		$sql = "SELECT COUNT(*) AS total,
			COUNT(DISTINCT student_name, student_group) AS students,
			AVG(CASE WHEN max_score > 0 THEN (score / max_score) * 100 ELSE 0 END) AS avg_percent
			FROM {$table} WHERE {$where}";

		$row = ! empty( $params )
			? $wpdb->get_row( $wpdb->prepare( $sql, $params ) )
			: $wpdb->get_row( $sql );

		if ( ! $row ) {
			return array(
				'total'       => 0,
				'students'    => 0,
				'avg_percent' => 0,
			);
		}

		return array(
			'total'       => (int) $row->total,
			'students'    => (int) $row->students,
			'avg_percent' => round( (float) $row->avg_percent, 1 ),
		);
	}

	/**
	 * Список учебных групп.
	 *
	 * @return array
	 */
	public static function get_groups() {
		global $wpdb;

		$table = self::results_table();

		return $wpdb->get_col( "SELECT DISTINCT student_group FROM {$table} WHERE student_group <> '' ORDER BY student_group ASC" );
	}

	/**
	 * Записывает результат прохождения.
	 *
	 * @param array $data Данные.
	 * @return int|false
	 */
	public static function insert_result( $data ) {
		global $wpdb;

		$row = array(
			'student_name'  => sanitize_text_field( isset( $data['student_name'] ) ? $data['student_name'] : '' ),
			'student_group' => sanitize_text_field( isset( $data['student_group'] ) ? $data['student_group'] : '' ),
			'course'        => sanitize_key( isset( $data['course'] ) ? $data['course'] : '' ),
			'lesson_num'    => (int) ( isset( $data['lesson_num'] ) ? $data['lesson_num'] : 0 ),
			'score'         => max( 0, (int) ( isset( $data['score'] ) ? $data['score'] : 0 ) ),
			'max_score'     => max( 0, (int) ( isset( $data['max_score'] ) ? $data['max_score'] : 0 ) ),
		);

		if ( '' === $row['student_name'] || '' === $row['student_group'] ) {
			return false;
		}

		if ( ! in_array( $row['course'], array( 'html', 'css' ), true ) ) {
			return false;
		}

		$result = $wpdb->insert(
			self::results_table(),
			$row,
			array( '%s', '%s', '%s', '%d', '%d', '%d' )
		);

		return $result ? (int) $wpdb->insert_id : false;
	}

	/**
	 * Задания для админ-таблицы.
	 *
	 * @param array $args Фильтры.
	 * @return array
	 */
	public static function get_admin_tasks( $args = array() ) {
		global $wpdb;

		$args = wp_parse_args(
			$args,
			array(
				'course'   => '',
				'lesson'   => 0,
				'type'     => '',
				'search'   => '',
				'page'     => 1,
				'per_page' => 20,
			)
		);

		$table  = self::tasks_table();
		$where  = array( '1=1' );
		$params = array();

		if ( ! empty( $args['course'] ) && in_array( $args['course'], array( 'html', 'css' ), true ) ) {
			$where[]  = 'course = %s';
			$params[] = $args['course'];
		}

		if ( ! empty( $args['lesson'] ) ) {
			$where[]  = 'lesson_num = %d';
			$params[] = (int) $args['lesson'];
		}

		if ( ! empty( $args['type'] ) && in_array( $args['type'], array( 'quiz', 'find_error' ), true ) ) {
			$where[]  = 'task_type = %s';
			$params[] = $args['type'];
		}

		if ( ! empty( $args['search'] ) ) {
			$where[]  = 'question LIKE %s';
			$params[] = '%' . $wpdb->esc_like( $args['search'] ) . '%';
		}

		$per_page = max( 1, min( 200, (int) $args['per_page'] ) );
		$page     = max( 1, (int) $args['page'] );
		$offset   = ( $page - 1 ) * $per_page;

		$sql      = "SELECT * FROM {$table} WHERE " . implode( ' AND ', $where ) . ' ORDER BY course ASC, lesson_num ASC, id ASC LIMIT %d OFFSET %d';
		$params[] = $per_page;
		$params[] = $offset;

		return $wpdb->get_results( $wpdb->prepare( $sql, $params ) );
	}

	/**
	 * Количество заданий для админ-таблицы.
	 *
	 * @param array $args Фильтры.
	 * @return int
	 */
	public static function count_admin_tasks( $args = array() ) {
		global $wpdb;

		$args = wp_parse_args(
			$args,
			array(
				'course' => '',
				'lesson' => 0,
				'type'   => '',
				'search' => '',
			)
		);

		$table  = self::tasks_table();
		$where  = array( '1=1' );
		$params = array();

		if ( ! empty( $args['course'] ) && in_array( $args['course'], array( 'html', 'css' ), true ) ) {
			$where[]  = 'course = %s';
			$params[] = $args['course'];
		}

		if ( ! empty( $args['lesson'] ) ) {
			$where[]  = 'lesson_num = %d';
			$params[] = (int) $args['lesson'];
		}

		if ( ! empty( $args['type'] ) && in_array( $args['type'], array( 'quiz', 'find_error' ), true ) ) {
			$where[]  = 'task_type = %s';
			$params[] = $args['type'];
		}

		if ( ! empty( $args['search'] ) ) {
			$where[]  = 'question LIKE %s';
			$params[] = '%' . $wpdb->esc_like( $args['search'] ) . '%';
		}

		$sql = "SELECT COUNT(*) FROM {$table} WHERE " . implode( ' AND ', $where );

		return ! empty( $params )
			? (int) $wpdb->get_var( $wpdb->prepare( $sql, $params ) )
			: (int) $wpdb->get_var( $sql );
	}

	/**
	 * Количество заданий курса.
	 *
	 * @param string $course html|css.
	 * @return int
	 */
	public static function count_course_tasks( $course ) {
		global $wpdb;

		$table = self::tasks_table();

		return (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$table} WHERE course = %s",
				sanitize_key( $course )
			)
		);
	}

	/**
	 * Проверяет, существует ли такое задание.
	 *
	 * @param array $task Данные задания.
	 * @return bool
	 */
	private static function task_exists( $task ) {
		global $wpdb;

		$table = self::tasks_table();

		$id = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT id FROM {$table} WHERE course = %s AND lesson_num = %d AND question = %s LIMIT 1",
				$task['course'],
				(int) $task['lesson_num'],
				$task['question']
			)
		);

		return ! empty( $id );
	}

	/**
	 * Полностью заменяет банк заданий курса HTML.
	 *
	 * Удаляет старые задания HTML и записывает ровно 120 новых
	 * (по 10 на каждый из 12 уроков) в одной транзакции.
	 * Это исключает дубликаты при повторном нажатии кнопки обновления.
	 *
	 * @return array Статистика операции.
	 */
	public static function replace_html_tasks() {
		global $wpdb;

		if ( ! self::tables_exist() ) {
			self::create_tables();
		}

		$table    = self::tasks_table();
		$tasks    = Edu_Tutor_Seeder::get_html_tasks();
		$expected = 120;

		$seen   = array();
		$unique = array();

		foreach ( $tasks as $task ) {
			$key = (int) $task['lesson_num'] . '|' . $task['question'];

			if ( isset( $seen[ $key ] ) ) {
				continue;
			}

			$seen[ $key ] = true;
			$unique[]     = $task;
		}

		if ( count( $unique ) !== $expected ) {
			return array(
				'deleted'  => 0,
				'inserted' => 0,
				'total'    => self::count_course_tasks( 'html' ),
				'error'    => true,
			);
		}

		$wpdb->query( 'START TRANSACTION' );

		$deleted = $wpdb->delete( $table, array( 'course' => 'html' ), array( '%s' ) );

		if ( false === $deleted ) {
			$wpdb->query( 'ROLLBACK' );

			return array(
				'deleted'  => 0,
				'inserted' => 0,
				'total'    => self::count_course_tasks( 'html' ),
				'error'    => true,
			);
		}

		$inserted = 0;

		foreach ( $unique as $task ) {
			if ( self::save_task( $task ) ) {
				$inserted++;
			}
		}

		$total = self::count_course_tasks( 'html' );

		if ( $expected !== $inserted || $expected !== $total ) {
			$wpdb->query( 'ROLLBACK' );

			return array(
				'deleted'  => 0,
				'inserted' => 0,
				'total'    => self::count_course_tasks( 'html' ),
				'error'    => true,
			);
		}

		$wpdb->query( 'COMMIT' );

		return array(
			'deleted'  => (int) $deleted,
			'inserted' => $inserted,
			'total'    => $total,
			'error'    => false,
		);
	}

	/**
	 * Полностью заменяет банк заданий курса CSS.
	 *
	 * Удаляет старые задания CSS и записывает ровно 120 новых
	 * (по 10 на каждый из 12 уроков) в одной транзакции.
	 *
	 * @return array Статистика операции.
	 */
	public static function replace_css_tasks() {
		global $wpdb;

		if ( ! self::tables_exist() ) {
			self::create_tables();
		}

		$table    = self::tasks_table();
		$tasks    = self::unique_tasks( Edu_Tutor_Seeder::get_css_tasks() );
		$expected = 120;

		if ( count( $tasks ) !== $expected ) {
			return self::task_update_error();
		}

		$wpdb->query( 'START TRANSACTION' );

		$deleted = $wpdb->delete( $table, array( 'course' => 'css' ), array( '%s' ) );

		if ( false === $deleted ) {
			$wpdb->query( 'ROLLBACK' );

			return self::task_update_error();
		}

		$inserted = self::insert_task_batch( $tasks );
		$total    = self::count_course_tasks( 'css' );

		if ( $expected !== $inserted || $expected !== $total ) {
			$wpdb->query( 'ROLLBACK' );

			return self::task_update_error();
		}

		$wpdb->query( 'COMMIT' );

		return array(
			'deleted'  => (int) $deleted,
			'inserted' => $inserted,
			'total'    => $total,
			'error'    => false,
		);
	}

	/**
	 * Полностью заменяет банки заданий HTML и CSS одной транзакцией.
	 *
	 * Удаляет старые задания обоих курсов и записывает 240 новых
	 * (по 120 на курс, 10 на урок). При любой ошибке изменения
	 * откатываются, поэтому дубликаты не появляются.
	 *
	 * @return array Статистика операции.
	 */
	public static function replace_all_tasks() {
		global $wpdb;

		if ( ! self::tables_exist() ) {
			self::create_tables();
		}

		$table    = self::tasks_table();
		$html     = self::unique_tasks( Edu_Tutor_Seeder::get_html_tasks() );
		$css      = self::unique_tasks( Edu_Tutor_Seeder::get_css_tasks() );
		$expected = 120;

		if ( $expected !== count( $html ) || $expected !== count( $css ) ) {
			return self::task_update_error();
		}

		$wpdb->query( 'START TRANSACTION' );

		$deleted_html = $wpdb->delete( $table, array( 'course' => 'html' ), array( '%s' ) );
		$deleted_css  = $wpdb->delete( $table, array( 'course' => 'css' ), array( '%s' ) );

		if ( false === $deleted_html || false === $deleted_css ) {
			$wpdb->query( 'ROLLBACK' );

			return self::task_update_error();
		}

		$inserted_html = self::insert_task_batch( $html );
		$inserted_css  = self::insert_task_batch( $css );

		$total_html = self::count_course_tasks( 'html' );
		$total_css  = self::count_course_tasks( 'css' );

		if ( $expected !== $inserted_html || $expected !== $inserted_css || $expected !== $total_html || $expected !== $total_css ) {
			$wpdb->query( 'ROLLBACK' );

			return self::task_update_error();
		}

		$wpdb->query( 'COMMIT' );

		return array(
			'deleted'  => (int) $deleted_html + (int) $deleted_css,
			'inserted' => $inserted_html + $inserted_css,
			'total'    => $total_html + $total_css,
			'html'     => $total_html,
			'css'      => $total_css,
			'error'    => false,
		);
	}

	/**
	 * Удаляет повторы по паре «урок + вопрос».
	 *
	 * @param array $tasks Задания.
	 * @return array
	 */
	private static function unique_tasks( $tasks ) {
		$seen   = array();
		$unique = array();

		foreach ( $tasks as $task ) {
			$key = (int) $task['lesson_num'] . '|' . $task['question'];

			if ( isset( $seen[ $key ] ) ) {
				continue;
			}

			$seen[ $key ] = true;
			$unique[]     = $task;
		}

		return $unique;
	}

	/**
	 * Записывает пакет заданий.
	 *
	 * @param array $tasks Задания.
	 * @return int Количество вставленных записей.
	 */
	private static function insert_task_batch( $tasks ) {
		$inserted = 0;

		foreach ( $tasks as $task ) {
			if ( self::save_task( $task ) ) {
				$inserted++;
			}
		}

		return $inserted;
	}

	/**
	 * Возвращает статистику неудачного обновления.
	 *
	 * @return array
	 */
	private static function task_update_error() {
		$html = self::count_course_tasks( 'html' );
		$css  = self::count_course_tasks( 'css' );

		return array(
			'deleted'  => 0,
			'inserted' => 0,
			'total'    => $html + $css,
			'html'     => $html,
			'css'      => $css,
			'error'    => true,
		);
	}

	/**
	 * Добавляет недостающие демонстрационные задания курса CSS.
	 *
	 * @return int Количество добавленных заданий.
	 */
	public static function seed_css_tasks() {
		if ( ! self::tables_exist() ) {
			self::create_tables();
		}

		$inserted = 0;

		foreach ( Edu_Tutor_Seeder::get_css_tasks() as $task ) {
			if ( self::task_exists( $task ) ) {
				continue;
			}

			if ( self::save_task( $task ) ) {
				$inserted++;
			}
		}

		return $inserted;
	}

	/**
	 * Заполняет базу демонстрационными заданиями без удаления существующих.
	 *
	 * @return int Количество добавленных заданий.
	 */
	public static function seed_demo_tasks() {
		if ( ! self::tables_exist() ) {
			self::create_tables();
		}

		$inserted = 0;

		foreach ( Edu_Tutor_Seeder::get_demo_tasks() as $task ) {
			if ( self::task_exists( $task ) ) {
				continue;
			}

			if ( self::save_task( $task ) ) {
				$inserted++;
			}
		}

		return $inserted;
	}
}
