<?php
/**
 * AJAX-обработчик проверки знаний.
 *
 * @package edu-tutor-system
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Проверка ответов и сохранение результата.
 */
class Edu_Tutor_Ajax {

	/**
	 * Регистрирует обработчики.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'wp_ajax_edu_tutor_submit', array( __CLASS__, 'submit' ) );
		add_action( 'wp_ajax_nopriv_edu_tutor_submit', array( __CLASS__, 'submit' ) );
	}

	/**
	 * Ошибка AJAX.
	 *
	 * @param string $message Сообщение.
	 * @param int    $status HTTP-статус.
	 * @return void
	 */
	private static function fail( $message, $status = 400 ) {
		wp_send_json_error(
			array(
				'message' => $message,
			),
			$status
		);
	}

	/**
	 * Обрабатывает отправку ответов.
	 *
	 * @return void
	 */
	public static function submit() {
		check_ajax_referer( 'edu_tutor_submit', 'nonce' );

		if ( 'POST' !== strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) ) {
			self::fail( 'Некорректный метод запроса.' );
		}

		if ( ! is_user_logged_in() ) {
			self::fail( 'Для прохождения проверки знаний войдите в систему или зарегистрируйтесь.', 403 );
		}

		if ( ! empty( $_POST['edu_hp'] ) ) {
			self::fail( 'Запрос отклонён.' );
		}

		$course = isset( $_POST['course'] ) ? sanitize_key( wp_unslash( $_POST['course'] ) ) : '';
		$lesson = isset( $_POST['lesson'] ) ? absint( wp_unslash( $_POST['lesson'] ) ) : 0;

		if ( ! in_array( $course, array( 'html', 'css' ), true ) || $lesson < 1 || $lesson > 12 ) {
			self::fail( 'Не удалось определить курс и урок.' );
		}

		$student_name  = isset( $_POST['student_name'] ) ? sanitize_text_field( wp_unslash( $_POST['student_name'] ) ) : '';
		$student_group = isset( $_POST['student_group'] ) ? sanitize_text_field( wp_unslash( $_POST['student_group'] ) ) : '';

		if ( '' === $student_name || '' === $student_group ) {
			self::fail( 'Укажите ФИО и номер группы.' );
		}

		$name_length  = function_exists( 'mb_strlen' ) ? mb_strlen( $student_name ) : strlen( $student_name );
		$group_length = function_exists( 'mb_strlen' ) ? mb_strlen( $student_group ) : strlen( $student_group );

		if ( $name_length > 190 || $group_length > 100 ) {
			self::fail( 'Слишком длинное значение в поле ФИО или группы.' );
		}

		$answers_raw = isset( $_POST['answers'] ) ? wp_unslash( $_POST['answers'] ) : '';
		$answers     = json_decode( $answers_raw, true );

		if ( ! is_array( $answers ) ) {
			self::fail( 'Не удалось прочитать ответы. Обновите страницу и попробуйте снова.' );
		}

		$tasks = Edu_Tutor_DB::get_tasks( $course, $lesson );

		if ( empty( $tasks ) ) {
			self::fail( 'Для этого урока не найдено заданий.' );
		}

		$score   = 0;
		$max     = count( $tasks );
		$details = array();

		foreach ( $tasks as $task ) {
			$task_id = (int) $task->id;
			$answer  = isset( $answers[ $task_id ] ) ? sanitize_text_field( (string) $answers[ $task_id ] ) : '';
			$options = json_decode( (string) $task->options_json, true );
			$options = is_array( $options ) ? array_values( $options ) : array();

			$is_correct   = false;
			$selected_text = 'Нет ответа';
			$correct_text  = '';
			$correct_line  = '';

			if ( 'quiz' === $task->task_type ) {
				$is_correct = ( '' !== $answer && (string) $task->correct_answer === (string) $answer );

				if ( '' !== $answer && isset( $options[ (int) $answer ] ) ) {
					$selected_text = $options[ (int) $answer ];
				}

				if ( isset( $options[ (int) $task->correct_answer ] ) ) {
					$correct_text = $options[ (int) $task->correct_answer ];
				} else {
					$correct_text = (string) $task->correct_answer;
				}
			} else {
				$is_correct = ( '' !== $answer && (int) $task->correct_answer === (int) $answer );

				if ( '' !== $answer ) {
					$selected_text = 'Строка ' . (int) $answer;
				}

				$correct_text = 'Строка ' . (int) $task->correct_answer;
				$lines        = preg_split( '/\r\n|\r|\n/', (string) $task->code_block );
				$line_index   = (int) $task->correct_answer - 1;

				if ( isset( $lines[ $line_index ] ) ) {
					$correct_line = $lines[ $line_index ];
				}
			}

			if ( $is_correct ) {
				$score++;
			}

			$details[] = array(
				'id'            => $task_id,
				'type'          => $task->task_type,
				'question'      => $task->question,
				'is_correct'    => $is_correct,
				'selected'      => $selected_text,
				'correct'       => $correct_text,
				'correct_line'  => $correct_line,
				'explanation'   => $task->explanation,
			);
		}

		$result_id = Edu_Tutor_DB::insert_result(
			array(
				'student_name'  => $student_name,
				'student_group' => $student_group,
				'course'        => $course,
				'lesson_num'    => $lesson,
				'score'         => $score,
				'max_score'     => $max,
			)
		);

		if ( ! $result_id ) {
			self::fail( 'Не удалось сохранить результат в базе данных. Попробуйте ещё раз.', 500 );
		}

		$percent = $max > 0 ? round( ( $score / $max ) * 100 ) : 0;

		if ( $percent >= 90 ) {
			$grade = 'Отлично';
		} elseif ( $percent >= 75 ) {
			$grade = 'Хорошо';
		} elseif ( $percent >= 60 ) {
			$grade = 'Удовлетворительно';
		} else {
			$grade = 'Требуется повторение';
		}

		wp_send_json_success(
			array(
				'score'      => $score,
				'max_score'  => $max,
				'percent'    => $percent,
				'grade'      => $grade,
				'result_id'  => $result_id,
				'message'    => sprintf( 'Результат сохранён. Правильных ответов: %d из %d.', $score, $max ),
				'details'    => $details,
			)
		);
	}
}
