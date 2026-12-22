<?php
/**
 * Шорткод и разметка блока проверки знаний.
 *
 * @package edu-tutor-system
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Вывод интерактивного тренажёра.
 */
class Edu_Tutor_Shortcode {

	/**
	 * Регистрирует шорткод.
	 *
	 * @return void
	 */
	public static function init() {
		add_shortcode( 'edu_tutor', array( __CLASS__, 'render' ) );
	}

	/**
	 * Определяет контекст урока по текущей странице.
	 *
	 * @return array
	 */
	private static function get_context() {
		$post_id = get_the_ID();
		$course  = $post_id ? get_post_meta( $post_id, '_edu_course', true ) : '';
		$lesson  = $post_id ? (int) get_post_meta( $post_id, '_edu_lesson_num', true ) : 0;

		return array(
			'course' => in_array( $course, array( 'html', 'css' ), true ) ? $course : '',
			'lesson' => $lesson,
		);
	}

	/**
	 * Название курса.
	 *
	 * @param string $course html|css.
	 * @return string
	 */
	private static function course_label( $course ) {
		if ( function_exists( 'edu_html_css_get_course' ) ) {
			$data = edu_html_css_get_course( $course );
			if ( $data ) {
				return $data['title'];
			}
		}

		return 'html' === $course ? 'Курс HTML' : 'Курс CSS';
	}

	/**
	 * Возвращает профиль текущего ученика.
	 *
	 * @return array
	 */
	private static function student_profile() {
		$profile = array(
			'logged_in' => false,
			'name'      => '',
			'group'     => '',
		);

		if ( ! is_user_logged_in() ) {
			return $profile;
		}

		$user_id = (int) get_current_user_id();

		$profile['logged_in'] = true;

		if ( function_exists( 'edu_html_css_auth_user_name' ) ) {
			$profile['name'] = edu_html_css_auth_user_name( $user_id );
		}

		if ( '' === $profile['name'] ) {
			$profile['name'] = trim( (string) get_user_meta( $user_id, 'edu_student_name', true ) );
		}

		if ( '' === $profile['name'] ) {
			$user = get_userdata( $user_id );

			if ( $user ) {
				$profile['name'] = $user->display_name;
			}
		}

		if ( function_exists( 'edu_html_css_auth_user_group' ) ) {
			$profile['group'] = edu_html_css_auth_user_group( $user_id );
		}

		if ( '' === $profile['group'] ) {
			$profile['group'] = trim( (string) get_user_meta( $user_id, 'edu_student_group', true ) );
		}

		return $profile;
	}

	/**
	 * URL страницы входа и регистрации.
	 *
	 * @return string
	 */
	private static function account_url() {
		if ( function_exists( 'edu_html_css_get_auth_url' ) ) {
			return edu_html_css_get_auth_url( '' );
		}

		$page = get_page_by_path( 'account', OBJECT, 'page' );

		return $page ? get_permalink( $page ) : home_url( '/account/' );
	}

	/**
	 * URL входа или регистрации с возвратом на текущую страницу.
	 *
	 * @param string $mode login|register.
	 * @return string
	 */
	private static function auth_url( $mode ) {
		$redirect = is_singular() ? get_permalink() : home_url( '/' );
		$redirect = $redirect ? $redirect : home_url( '/' );

		if ( function_exists( 'edu_html_css_get_auth_url' ) ) {
			return edu_html_css_get_auth_url( $mode, $redirect );
		}

		return add_query_arg(
			array(
				'auth'        => $mode,
				'redirect_to' => $redirect,
			),
			self::account_url()
		);
	}

	/**
	 * Выводит фрагмент кода.
	 *
	 * @param string $code Код.
	 * @param bool   $numbered Нумеровать строки.
	 * @return string
	 */
	private static function code_markup( $code, $numbered = false ) {
		$lines = preg_split( '/\r\n|\r|\n/', (string) $code );

		if ( $numbered ) {
			$html = '<div class="edu-tutor__code">';
			$html .= '<div class="edu-tutor__code-head"><span class="edu-tutor__code-dots" aria-hidden="true"><i></i><i></i><i></i></span><span>Фрагмент кода</span></div>';
			$html .= '<div class="edu-tutor__code-lines">';

			foreach ( $lines as $index => $line ) {
				$line_num = $index + 1;
				$html    .= '<label class="edu-tutor__line">';
				$html    .= '<input type="radio" name="answers[__TASK_ID__]" value="' . esc_attr( $line_num ) . '">';
				$html    .= '<span class="edu-tutor__line-num" aria-hidden="true">' . esc_html( $line_num ) . '</span>';
				$html    .= '<code>' . esc_html( '' === $line ? ' ' : $line ) . '</code>';
				$html    .= '</label>';
			}

			$html .= '</div></div>';

			return $html;
		}

		$html  = '<div class="edu-tutor__code edu-tutor__code--plain">';
		$html .= '<div class="edu-tutor__code-head"><span class="edu-tutor__code-dots" aria-hidden="true"><i></i><i></i><i></i></span><span>Пример кода</span></div>';
		$html .= '<pre><code>' . esc_html( (string) $code ) . '</code></pre>';
		$html .= '</div>';

		return $html;
	}

	/**
	 * Разметка одного задания.
	 *
	 * @param object $task Задание.
	 * @param int    $index Порядковый номер.
	 * @return string
	 */
	private static function task_markup( $task, $index ) {
		$options   = json_decode( (string) $task->options_json, true );
		$options   = is_array( $options ) ? array_values( $options ) : array();
		$is_quiz   = 'quiz' === $task->task_type;
		$task_id   = (int) $task->id;
		$task_num  = $index + 1;
		$type_text = $is_quiz ? 'Тест' : 'Найди ошибку';

		$html  = '<article class="edu-tutor__task" data-task-id="' . esc_attr( $task_id ) . '" data-task-type="' . esc_attr( $task->task_type ) . '">';
		$html .= '<div class="edu-tutor__task-head">';
		$html .= '<span class="edu-tutor__task-num">Задание ' . esc_html( $task_num ) . '</span>';
		$html .= '<span class="edu-tutor__task-type edu-tutor__task-type--' . esc_attr( $task->task_type ) . '">' . esc_html( $type_text ) . '</span>';
		$html .= '</div>';
		$html .= '<h3 class="edu-tutor__question">' . esc_html( $task->question ) . '</h3>';

		if ( $is_quiz && '' !== trim( (string) $task->code_block ) ) {
			$html .= self::code_markup( $task->code_block, false );
		}

		if ( $is_quiz ) {
			$html .= '<fieldset class="edu-tutor__options">';
			$html .= '<legend class="screen-reader-text">Выберите один вариант ответа</legend>';

			foreach ( $options as $option_index => $option ) {
				$letter = chr( 65 + (int) $option_index );
				$html  .= '<label class="edu-tutor__option">';
				$html  .= '<input type="radio" name="answers[' . esc_attr( $task_id ) . ']" value="' . esc_attr( $option_index ) . '">';
				$html  .= '<span class="edu-tutor__option-mark" aria-hidden="true">' . esc_html( $letter ) . '</span>';
				$html  .= '<span class="edu-tutor__option-text">' . esc_html( $option ) . '</span>';
				$html  .= '</label>';
			}

			$html .= '</fieldset>';
		} else {
			$html .= '<p class="edu-tutor__instruction">Выберите строку, в которой допущена ошибка:</p>';
			$html .= str_replace( '__TASK_ID__', (string) $task_id, self::code_markup( $task->code_block, true ) );
		}

		$html .= '<div class="edu-tutor__feedback" hidden></div>';
		$html .= '</article>';

		return $html;
	}

	/**
	 * Заглушка тренажёра для неавторизованных пользователей.
	 *
	 * @return string
	 */
	private static function login_required_markup() {
		$uid = wp_unique_id( 'edu-tutor-' );

		$html  = '<section class="edu-tutor edu-tutor--locked" id="' . esc_attr( $uid ) . '" aria-labelledby="' . esc_attr( $uid ) . '-title">';
		$html .= '<div class="edu-tutor__header">';
		$html .= '<p class="edu-tutor__eyebrow">Контроль знаний</p>';
		$html .= '<h2 class="edu-tutor__title" id="' . esc_attr( $uid ) . '-title">Проверка знаний</h2>';
		$html .= '</div>';
		$html .= '<div class="edu-tutor__locked">';
		$html .= '<div class="edu-tutor__gate-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 2 3 7l9 5 9-5-9-5Z"/><path d="M5 10v5c0 1.7 3.1 3 7 3s7-1.3 7-3v-5"/></svg></div>';
		$html .= '<h3 class="edu-tutor__gate-title">Доступно после входа</h3>';
		$html .= '<p class="edu-tutor__locked-text">Для изучения уроков и прохождения проверочных заданий необходимо войти в систему или зарегистрироваться</p>';
		$html .= '<div class="edu-tutor__locked-actions">';
		$html .= '<a class="edu-tutor__button edu-tutor__button--primary" href="' . esc_url( self::auth_url( 'login' ) ) . '">Войти</a>';
		$html .= '<a class="edu-tutor__button edu-tutor__button--secondary" href="' . esc_url( self::auth_url( 'register' ) ) . '">Зарегистрироваться</a>';
		$html .= '</div>';
		$html .= '</div>';
		$html .= '</section>';

		return $html;
	}

	/**
	 * Рендер шорткода.
	 *
	 * @param array $atts Атрибуты.
	 * @return string
	 */
	public static function render( $atts ) {
		if ( ! is_user_logged_in() ) {
			return self::login_required_markup();
		}

		$atts = shortcode_atts(
			array(
				'course' => '',
				'lesson' => 0,
			),
			$atts,
			'edu_tutor'
		);

		$context = self::get_context();
		$course  = sanitize_key( $atts['course'] ? $atts['course'] : $context['course'] );
		$lesson  = (int) ( $atts['lesson'] ? $atts['lesson'] : $context['lesson'] );

		if ( ! in_array( $course, array( 'html', 'css' ), true ) || $lesson < 1 ) {
			return '';
		}

		if ( ! Edu_Tutor_DB::tables_exist() ) {
			return '<div class="edu-tutor edu-tutor--notice"><p>Таблицы тренажёра ещё не созданы. Активируйте плагин заново.</p></div>';
		}

		$tasks = Edu_Tutor_DB::get_tasks( $course, $lesson );

		if ( empty( $tasks ) ) {
			$html  = '<section class="edu-tutor edu-tutor--empty">';
			$html .= '<div class="edu-tutor__header">';
			$html .= '<p class="edu-tutor__eyebrow">Контроль знаний</p>';
			$html .= '<h2 class="edu-tutor__title">Проверка знаний</h2>';
			$html .= '</div>';
			$html .= '<p>Практические задания для этого урока пока не добавлены. Материал доступен для изучения, а проверка знаний будет открыта после наполнения базы заданий.</p>';

			if ( current_user_can( 'manage_options' ) ) {
				$url  = admin_url( 'admin.php?page=edu-tutor-task-edit&course=' . $course . '&lesson=' . $lesson );
				$html .= '<p><a class="edu-tutor__admin-link" href="' . esc_url( $url ) . '">Добавить задание в админ-панели</a></p>';
			}

			$html .= '</section>';

			return $html;
		}

		$uid          = wp_unique_id( 'edu-tutor-' );
		$max_score    = count( $tasks );
		$course_label = self::course_label( $course );
		$student      = self::student_profile();

		Edu_Tutor_Plugin::enqueue_frontend_assets();

		$html  = '<section class="edu-tutor" id="' . esc_attr( $uid ) . '" data-course="' . esc_attr( $course ) . '" data-lesson="' . esc_attr( $lesson ) . '" data-nonce="' . esc_attr( wp_create_nonce( 'edu_tutor_submit' ) ) . '" data-logged-in="' . ( $student['logged_in'] ? '1' : '0' ) . '" data-profile-name="' . esc_attr( $student['name'] ) . '" data-profile-group="' . esc_attr( $student['group'] ) . '" aria-labelledby="' . esc_attr( $uid ) . '-title">';
		$html .= '<div class="edu-tutor__header">';
		$html .= '<p class="edu-tutor__eyebrow">Контроль знаний</p>';
		$html .= '<h2 class="edu-tutor__title" id="' . esc_attr( $uid ) . '-title">Проверка знаний</h2>';
		$html .= '<p class="edu-tutor__lead">Ответьте на задания по теме урока. Перед началом проверьте ФИО и номер группы — результат будет сохранён в базе данных.</p>';
		$html .= '<div class="edu-tutor__meta">';
		$html .= '<span class="edu-tutor__chip">' . esc_html( $course_label ) . '</span>';
		$html .= '<span class="edu-tutor__chip">Урок ' . esc_html( $lesson ) . '</span>';
		$html .= '<span class="edu-tutor__chip">Заданий: ' . esc_html( $max_score ) . '</span>';
		$html .= '<span class="edu-tutor__chip">Макс. балл: ' . esc_html( $max_score ) . '</span>';
		$html .= '</div></div>';

		$html .= '<div class="edu-tutor__gate">';
		$html .= '<div class="edu-tutor__gate-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 2 3 7l9 5 9-5-9-5Z"/><path d="M5 10v5c0 1.7 3.1 3 7 3s7-1.3 7-3v-5"/></svg></div>';
		$html .= '<h3 class="edu-tutor__gate-title">Проверьте данные ученика</h3>';
		$html .= '<p class="edu-tutor__gate-text">Данные подставлены из вашего профиля. При необходимости их можно изменить перед началом.</p>';
		$html .= '<div class="edu-tutor__auth edu-tutor__auth--user">';
		$html .= '<p class="edu-tutor__auth-text">Вы вошли как <strong>' . esc_html( $student['name'] ) . '</strong>';

		if ( '' !== $student['group'] ) {
			$html .= ', группа <strong>' . esc_html( $student['group'] ) . '</strong>';
		}

		$html .= '. ФИО и группа подставлены автоматически.</p>';
		$html .= '</div>';

		$html .= '<div class="edu-tutor__student-form">';
		$html .= '<div class="edu-tutor__field"><label for="' . esc_attr( $uid ) . '-name">ФИО студента</label><input type="text" id="' . esc_attr( $uid ) . '-name" name="student_name" value="' . esc_attr( $student['name'] ) . '" autocomplete="name" maxlength="190" placeholder="Иванов Иван Иванович" required></div>';
		$html .= '<div class="edu-tutor__field"><label for="' . esc_attr( $uid ) . '-group">Номер группы</label><input type="text" id="' . esc_attr( $uid ) . '-group" name="student_group" value="' . esc_attr( $student['group'] ) . '" autocomplete="organization" maxlength="100" placeholder="ИС-21" required></div>';
		$html .= '<p class="edu-tutor__error" role="alert" hidden></p>';
		$html .= '<button type="button" class="edu-tutor__button edu-tutor__button--primary edu-tutor__start">Приступить к заданиям</button>';
		$html .= '</div></div>';

		$html .= '<form class="edu-tutor__form" novalidate hidden>';
		$html .= '<div class="edu-tutor__student-bar"><span>Студент: <strong data-student-name></strong></span><span>Группа: <strong data-student-group></strong></span><button type="button" class="edu-tutor__change" data-change-student>Изменить данные</button></div>';
		$html .= '<input type="text" name="edu_hp" class="edu-tutor__hp" tabindex="-1" autocomplete="off" aria-hidden="true">';
		$html .= '<div class="edu-tutor__tasks">';

		foreach ( $tasks as $index => $task ) {
			$html .= self::task_markup( $task, $index );
		}

		$html .= '</div>';
		$html .= '<div class="edu-tutor__submit">';
		$html .= '<p class="edu-tutor__error" role="alert" hidden></p>';
		$html .= '<button type="submit" class="edu-tutor__button edu-tutor__button--primary edu-tutor__submit-button">Завершить и проверить</button>';
		$html .= '<p class="edu-tutor__hint">После проверки будут показаны правильные ответы и пояснения. Итоговый балл автоматически сохранится в базе данных.</p>';
		$html .= '</div>';
		$html .= '</form>';

		$html .= '<div class="edu-tutor__result" hidden aria-live="polite"></div>';
		$html .= '</section>';

		return $html;
	}
}
