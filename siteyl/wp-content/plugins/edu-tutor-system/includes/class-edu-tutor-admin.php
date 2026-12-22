<?php
/**
 * Административная панель тренажёра.
 *
 * @package edu-tutor-system
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Меню, формы и таблицы администратора.
 */
class Edu_Tutor_Admin {

	/**
	 * Регистрирует хуки.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'admin_post_edu_tutor_save_task', array( __CLASS__, 'handle_save_task' ) );
		add_action( 'admin_post_edu_tutor_delete_task', array( __CLASS__, 'handle_delete_task' ) );
		add_action( 'admin_post_edu_tutor_seed_tasks', array( __CLASS__, 'handle_seed_tasks' ) );
		add_action( 'admin_post_edu_tutor_update_tasks', array( __CLASS__, 'handle_update_tasks' ) );
		add_action( 'admin_post_edu_tutor_export_results', array( __CLASS__, 'handle_export_results' ) );
	}

	/**
	 * Пункты меню.
	 *
	 * @return void
	 */
	public static function menu() {
		add_menu_page(
			'Учебный тренажер',
			'Учебный тренажер',
			'manage_options',
			'edu-tutor',
			array( __CLASS__, 'render_tasks_page' ),
			'dashicons-welcome-learn-more',
			26
		);

		add_submenu_page(
			'edu-tutor',
			'Задания',
			'Задания',
			'manage_options',
			'edu-tutor',
			array( __CLASS__, 'render_tasks_page' )
		);

		add_submenu_page(
			'edu-tutor',
			'Добавить задание',
			'Добавить задание',
			'manage_options',
			'edu-tutor-task-edit',
			array( __CLASS__, 'render_task_form' )
		);

		add_submenu_page(
			'edu-tutor',
			'Результаты студентов',
			'Результаты',
			'manage_options',
			'edu-tutor-results',
			array( __CLASS__, 'render_results_page' )
		);
	}

	/**
	 * Стили и скрипты админки.
	 *
	 * @param string $hook Текущая страница.
	 * @return void
	 */
	public static function assets( $hook ) {
		if ( false === strpos( $hook, 'edu-tutor' ) ) {
			return;
		}

		$path = EDU_TUTOR_PATH;
		$url  = EDU_TUTOR_URL;

		wp_enqueue_style(
			'edu-tutor-admin',
			$url . 'assets/css/admin.css',
			array(),
			file_exists( $path . 'assets/css/admin.css' ) ? filemtime( $path . 'assets/css/admin.css' ) : EDU_TUTOR_VERSION
		);

		wp_enqueue_script(
			'edu-tutor-admin',
			$url . 'assets/js/admin.js',
			array(),
			file_exists( $path . 'assets/js/admin.js' ) ? filemtime( $path . 'assets/js/admin.js' ) : EDU_TUTOR_VERSION,
			true
		);
	}

	/**
	 * Название курса.
	 *
	 * @param string $course html|css.
	 * @return string
	 */
	public static function course_label( $course ) {
		return 'css' === $course ? 'CSS' : 'HTML';
	}

	/**
	 * Название типа задания.
	 *
	 * @param string $type Тип.
	 * @return string
	 */
	public static function type_label( $type ) {
		return 'find_error' === $type ? 'Найди ошибку' : 'Тест';
	}

	/**
	 * Уведомления.
	 *
	 * @return void
	 */
	private static function notice() {
		if ( empty( $_GET['edu_notice'] ) ) {
			return;
		}

		$notice = sanitize_key( wp_unslash( $_GET['edu_notice'] ) );
		$class  = 'notice notice-success is-dismissible';
		$text   = '';

		switch ( $notice ) {
			case 'saved':
				$text = 'Задание сохранено.';
				break;
			case 'updated':
				$text = 'Задание обновлено.';
				break;
			case 'deleted':
				$text = 'Задание удалено.';
				break;
			case 'seeded':
				$count = isset( $_GET['count'] ) ? absint( $_GET['count'] ) : 0;
				$text  = sprintf( 'Демонстрационные задания загружены. Добавлено: %d.', $count );
				break;
			case 'tasks_updated':
				$deleted = isset( $_GET['deleted'] ) ? absint( $_GET['deleted'] ) : 0;
				$count   = isset( $_GET['count'] ) ? absint( $_GET['count'] ) : 0;
				$total   = isset( $_GET['total'] ) ? absint( $_GET['total'] ) : 0;
				$html    = isset( $_GET['html'] ) ? absint( $_GET['html'] ) : 0;
				$css     = isset( $_GET['css'] ) ? absint( $_GET['css'] ) : 0;
				$text    = sprintf(
					'Банк заданий обновлён. Удалено старых заданий: %1$d, добавлено новых: %2$d. Всего в базе: %3$d (HTML: %4$d, CSS: %5$d; по 10 на каждый из 12 уроков каждого курса).',
					$deleted,
					$count,
					$total,
					$html,
					$css
				);
				break;
			case 'update_failed':
				$class = 'notice notice-error';
				$text  = 'Не удалось обновить банк заданий. Старые задания сохранены без изменений. Повторите попытку.';
				break;
			case 'invalid_options':
				$class = 'notice notice-error';
				$text  = 'Для теста необходимо заполнить все четыре варианта ответа.';
				break;
			case 'invalid_line':
				$class = 'notice notice-error';
				$text  = 'Укажите корректный номер строки с ошибкой.';
				break;
			case 'error':
				$class = 'notice notice-error';
				$text  = 'Не удалось сохранить задание. Проверьте обязательные поля.';
				break;
			case 'export_empty':
				$class = 'notice notice-warning';
				$text  = 'По выбранным фильтрам нет результатов для экспорта.';
				break;
		}

		if ( $text ) {
			echo '<div class="' . esc_attr( $class ) . '"><p>' . esc_html( $text ) . '</p></div>';
		}
	}

	/**
	 * Пагинация.
	 *
	 * @param int    $total Всего записей.
	 * @param int    $per_page На странице.
	 * @param int    $paged Текущая страница.
	 * @param string $base_url Базовый URL.
	 * @return void
	 */
	private static function pagination( $total, $per_page, $paged, $base_url ) {
		$pages = (int) ceil( $total / max( 1, $per_page ) );

		if ( $pages <= 1 ) {
			return;
		}

		echo '<div class="tablenav"><div class="tablenav-pages">';
		echo '<span class="displaying-num">' . esc_html( sprintf( 'Записей: %d', $total ) ) . '</span>';

		if ( $paged > 1 ) {
			echo '<a class="prev page-numbers" href="' . esc_url( add_query_arg( 'paged', $paged - 1, $base_url ) ) . '">←</a>';
		}

		$start = max( 1, $paged - 2 );
		$end   = min( $pages, $paged + 2 );

		for ( $i = $start; $i <= $end; $i++ ) {
			if ( $i === $paged ) {
				echo '<span class="page-numbers current">' . esc_html( $i ) . '</span>';
			} else {
				echo '<a class="page-numbers" href="' . esc_url( add_query_arg( 'paged', $i, $base_url ) ) . '">' . esc_html( $i ) . '</a>';
			}
		}

		if ( $paged < $pages ) {
			echo '<a class="next page-numbers" href="' . esc_url( add_query_arg( 'paged', $paged + 1, $base_url ) ) . '">→</a>';
		}

		echo '</div></div>';
	}

	/**
	 * Список заданий.
	 *
	 * @return void
	 */
	public static function render_tasks_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Недостаточно прав.' );
		}

		$course  = isset( $_GET['course'] ) ? sanitize_key( wp_unslash( $_GET['course'] ) ) : '';
		$lesson  = isset( $_GET['lesson'] ) ? absint( $_GET['lesson'] ) : 0;
		$type    = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : '';
		$search  = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
		$paged   = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
		$per_page = 20;

		$args = array(
			'course'   => $course,
			'lesson'   => $lesson,
			'type'     => $type,
			'search'   => $search,
			'page'     => $paged,
			'per_page' => $per_page,
		);

		$tasks = Edu_Tutor_DB::get_admin_tasks( $args );
		$total = Edu_Tutor_DB::count_admin_tasks( $args );

		$base_url = add_query_arg(
			array_filter(
				array(
					'page'   => 'edu-tutor',
					'course' => $course,
					'lesson' => $lesson ? $lesson : '',
					'type'   => $type,
					's'      => $search,
				)
			),
			admin_url( 'admin.php' )
		);
		?>
		<div class="wrap edu-admin">
			<h1 class="wp-heading-inline">Задания тренажера</h1>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=edu-tutor-task-edit' ) ); ?>" class="page-title-action">Добавить задание</a>
			<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=edu_tutor_update_tasks' ), 'edu_tutor_update_tasks' ) ); ?>" class="button button-primary edu-admin__seed" onclick="return confirm('Старые задания HTML и CSS будут удалены и заменены 240 новыми (по 120 на курс, 10 на урок). Продолжить?');">Обновить банк заданий (240)</a>
			<hr class="wp-header-end">

			<?php self::notice(); ?>

			<p class="edu-admin__intro">Управление заданиями для уроков HTML и CSS. Кнопка «Обновить банк заданий (240)» одной транзакцией полностью очищает старые задания обоих курсов и записывает 240 новых: по 120 на курс, то есть по 10 на каждый из 12 уроков (6 тестов и 4 задания «Найди ошибку»). Повторное нажатие не создаёт дубликатов.</p>

			<form method="get" class="edu-admin__filters">
				<input type="hidden" name="page" value="edu-tutor">
				<select name="course" aria-label="Курс">
					<option value="">Все курсы</option>
					<option value="html" <?php selected( $course, 'html' ); ?>>HTML</option>
					<option value="css" <?php selected( $course, 'css' ); ?>>CSS</option>
				</select>
				<select name="lesson" aria-label="Урок">
					<option value="0">Все уроки</option>
					<?php for ( $i = 1; $i <= 12; $i++ ) : ?>
						<option value="<?php echo esc_attr( $i ); ?>" <?php selected( $lesson, $i ); ?>>Урок <?php echo esc_html( $i ); ?></option>
					<?php endfor; ?>
				</select>
				<select name="type" aria-label="Тип задания">
					<option value="">Все типы</option>
					<option value="quiz" <?php selected( $type, 'quiz' ); ?>>Тест</option>
					<option value="find_error" <?php selected( $type, 'find_error' ); ?>>Найди ошибку</option>
				</select>
				<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="Поиск по вопросу">
				<button type="submit" class="button">Фильтровать</button>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=edu-tutor' ) ); ?>" class="button button-link">Сбросить</a>
			</form>

			<table class="widefat striped edu-admin__table">
				<thead>
					<tr>
						<th class="edu-admin__col-id">ID</th>
						<th>Курс</th>
						<th>Урок</th>
						<th>Тип</th>
						<th>Вопрос</th>
						<th>Правильный ответ</th>
						<th class="edu-admin__col-actions">Действия</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $tasks ) ) : ?>
						<tr><td colspan="7">Задания не найдены. Измените фильтры или добавьте новое задание.</td></tr>
					<?php else : ?>
						<?php foreach ( $tasks as $task ) : ?>
							<?php
							$options = json_decode( (string) $task->options_json, true );
							$options = is_array( $options ) ? array_values( $options ) : array();

							if ( 'quiz' === $task->task_type && isset( $options[ (int) $task->correct_answer ] ) ) {
								$correct = chr( 65 + (int) $task->correct_answer ) . '. ' . $options[ (int) $task->correct_answer ];
							} elseif ( 'find_error' === $task->task_type ) {
								$correct = 'Строка ' . (int) $task->correct_answer;
							} else {
								$correct = (string) $task->correct_answer;
							}
							?>
							<tr>
								<td><?php echo esc_html( $task->id ); ?></td>
								<td><span class="edu-badge edu-badge--<?php echo esc_attr( $task->course ); ?>"><?php echo esc_html( self::course_label( $task->course ) ); ?></span></td>
								<td><?php echo esc_html( $task->lesson_num ); ?></td>
								<td><?php echo esc_html( self::type_label( $task->task_type ) ); ?></td>
								<td class="edu-admin__question"><?php echo esc_html( wp_trim_words( $task->question, 14, '…' ) ); ?></td>
								<td><?php echo esc_html( wp_trim_words( $correct, 10, '…' ) ); ?></td>
								<td class="edu-admin__actions">
									<a href="<?php echo esc_url( admin_url( 'admin.php?page=edu-tutor-task-edit&task=' . (int) $task->id ) ); ?>">Изменить</a>
									<span aria-hidden="true">|</span>
									<a class="edu-admin__delete" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=edu_tutor_delete_task&task=' . (int) $task->id ), 'edu_tutor_delete_task_' . (int) $task->id ) ); ?>" onclick="return confirm('Удалить это задание?');">Удалить</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>

			<?php self::pagination( $total, $per_page, $paged, $base_url ); ?>
		</div>
		<?php
	}

	/**
	 * Форма создания и редактирования задания.
	 *
	 * @return void
	 */
	public static function render_task_form() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Недостаточно прав.' );
		}

		$task_id = isset( $_GET['task'] ) ? absint( $_GET['task'] ) : 0;
		$task    = $task_id ? Edu_Tutor_DB::get_task( $task_id ) : null;

		$course = $task ? $task->course : ( isset( $_GET['course'] ) ? sanitize_key( wp_unslash( $_GET['course'] ) ) : 'html' );
		$lesson = $task ? (int) $task->lesson_num : ( isset( $_GET['lesson'] ) ? absint( $_GET['lesson'] ) : 1 );
		$type   = $task ? $task->task_type : 'quiz';

		if ( ! in_array( $course, array( 'html', 'css' ), true ) ) {
			$course = 'html';
		}

		if ( $lesson < 1 || $lesson > 12 ) {
			$lesson = 1;
		}

		$options = array( '', '', '', '' );

		if ( $task && ! empty( $task->options_json ) ) {
			$decoded = json_decode( (string) $task->options_json, true );
			if ( is_array( $decoded ) ) {
				$options = array_pad( array_values( $decoded ), 4, '' );
			}
		}

		$correct_quiz = 1;
		$correct_line = 1;

		if ( $task ) {
			if ( 'quiz' === $task->task_type ) {
				$correct_quiz = (int) $task->correct_answer + 1;
			} else {
				$correct_line = max( 1, (int) $task->correct_answer );
			}
		}
		?>
		<div class="wrap edu-admin">
			<h1><?php echo $task_id ? 'Редактировать задание' : 'Добавить задание'; ?></h1>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=edu-tutor' ) ); ?>" class="page-title-action">← К списку заданий</a>
			<hr class="wp-header-end">

			<?php self::notice(); ?>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="edu-admin__form">
				<input type="hidden" name="action" value="edu_tutor_save_task">
				<input type="hidden" name="task_id" value="<?php echo esc_attr( $task_id ); ?>">
				<?php wp_nonce_field( 'edu_tutor_save_task' ); ?>

				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="edu-course">Курс</label></th>
						<td>
							<select id="edu-course" name="course">
								<option value="html" <?php selected( $course, 'html' ); ?>>HTML</option>
								<option value="css" <?php selected( $course, 'css' ); ?>>CSS</option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="edu-lesson">Урок</label></th>
						<td>
							<select id="edu-lesson" name="lesson_num">
								<?php for ( $i = 1; $i <= 12; $i++ ) : ?>
									<option value="<?php echo esc_attr( $i ); ?>" <?php selected( $lesson, $i ); ?>>Урок <?php echo esc_html( $i ); ?></option>
								<?php endfor; ?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="edu-type">Тип задания</label></th>
						<td>
							<select id="edu-type" name="task_type">
								<option value="quiz" <?php selected( $type, 'quiz' ); ?>>Тест — выбор одного из четырёх вариантов</option>
								<option value="find_error" <?php selected( $type, 'find_error' ); ?>>Найди ошибку — выбор строки кода</option>
							</select>
							<p class="description">Для теста заполняются четыре варианта ответа. Для задания «Найди ошибку» используется фрагмент кода с нумерацией строк.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="edu-question">Вопрос</label></th>
						<td>
							<textarea id="edu-question" name="question" rows="3" class="large-text" required><?php echo esc_textarea( $task ? $task->question : '' ); ?></textarea>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="edu-code">Фрагмент кода</label></th>
						<td>
							<textarea id="edu-code" name="code_block" rows="9" class="large-text code" spellcheck="false"><?php echo esc_textarea( $task ? $task->code_block : '' ); ?></textarea>
							<p class="description">Необязательно для теста. Для задания «Найди ошибку» строки нумеруются автоматически, начиная с 1.</p>
						</td>
					</tr>

					<tr class="edu-admin__quiz-field">
						<th scope="row">Варианты ответа</th>
						<td>
							<div class="edu-admin__options">
								<?php foreach ( $options as $index => $option ) : ?>
									<label class="edu-admin__option-row">
										<span class="edu-admin__option-letter"><?php echo esc_html( chr( 65 + $index ) ); ?></span>
										<input type="text" name="options[]" value="<?php echo esc_attr( $option ); ?>" class="regular-text" placeholder="Вариант <?php echo esc_attr( chr( 65 + $index ) ); ?>">
									</label>
								<?php endforeach; ?>
							</div>
							<p class="description">Заполните все четыре варианта ответа.</p>
						</td>
					</tr>

					<tr class="edu-admin__quiz-field">
						<th scope="row"><label for="edu-correct-quiz">Правильный вариант</label></th>
						<td>
							<select id="edu-correct-quiz" name="correct_quiz">
								<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
									<option value="<?php echo esc_attr( $i ); ?>" <?php selected( $correct_quiz, $i ); ?>><?php echo esc_html( chr( 64 + $i ) ); ?></option>
								<?php endfor; ?>
							</select>
						</td>
					</tr>

					<tr class="edu-admin__error-field">
						<th scope="row"><label for="edu-correct-line">Номер строки с ошибкой</label></th>
						<td>
							<input type="number" id="edu-correct-line" name="correct_line" min="1" value="<?php echo esc_attr( $correct_line ); ?>" class="small-text">
							<p class="description">Укажите номер строки, в которой допущена ошибка. Нумерация начинается с 1.</p>
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="edu-explanation">Пояснение</label></th>
						<td>
							<textarea id="edu-explanation" name="explanation" rows="3" class="large-text"><?php echo esc_textarea( $task ? $task->explanation : '' ); ?></textarea>
							<p class="description">Пояснение показывается студенту после проверки ответа.</p>
						</td>
					</tr>
				</table>

				<p class="submit">
					<button type="submit" class="button button-primary"><?php echo $task_id ? 'Сохранить изменения' : 'Добавить задание'; ?></button>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=edu-tutor' ) ); ?>" class="button">Отмена</a>
				</p>
			</form>
		</div>
		<?php
	}

	/**
	 * Сохранение задания.
	 *
	 * @return void
	 */
	public static function handle_save_task() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Недостаточно прав.' );
		}

		check_admin_referer( 'edu_tutor_save_task' );

		$task_id = isset( $_POST['task_id'] ) ? absint( $_POST['task_id'] ) : 0;
		$course  = isset( $_POST['course'] ) ? sanitize_key( wp_unslash( $_POST['course'] ) ) : 'html';
		$lesson  = isset( $_POST['lesson_num'] ) ? absint( $_POST['lesson_num'] ) : 1;
		$type    = isset( $_POST['task_type'] ) ? sanitize_key( wp_unslash( $_POST['task_type'] ) ) : 'quiz';

		$redirect = add_query_arg(
			array_filter(
				array(
					'page'   => 'edu-tutor-task-edit',
					'task'   => $task_id ? $task_id : '',
					'course' => $course,
					'lesson' => $lesson,
				)
			),
			admin_url( 'admin.php' )
		);

		$question    = isset( $_POST['question'] ) ? Edu_Tutor_DB::clean_text( wp_unslash( $_POST['question'] ) ) : '';
		$code_block  = isset( $_POST['code_block'] ) ? Edu_Tutor_DB::clean_text( wp_unslash( $_POST['code_block'] ) ) : '';
		$explanation = isset( $_POST['explanation'] ) ? Edu_Tutor_DB::clean_text( wp_unslash( $_POST['explanation'] ) ) : '';
		$options     = isset( $_POST['options'] ) ? array_map( array( 'Edu_Tutor_DB', 'clean_text' ), wp_unslash( (array) $_POST['options'] ) ) : array();

		if ( '' === $question ) {
			wp_safe_redirect( add_query_arg( 'edu_notice', 'error', $redirect ) );
			exit;
		}

		if ( 'quiz' === $type ) {
			$options = array_values( $options );

			if ( count( $options ) < 4 || in_array( '', array_map( 'trim', $options ), true ) ) {
				wp_safe_redirect( add_query_arg( 'edu_notice', 'invalid_options', $redirect ) );
				exit;
			}

			$correct_quiz = isset( $_POST['correct_quiz'] ) ? absint( $_POST['correct_quiz'] ) : 1;
			$correct      = max( 0, min( 3, $correct_quiz - 1 ) );
			$correct_raw  = (string) $correct;
		} else {
			$correct_line = isset( $_POST['correct_line'] ) ? absint( $_POST['correct_line'] ) : 0;
			$lines        = '' !== trim( $code_block ) ? preg_split( '/\r\n|\r|\n/', $code_block ) : array();

			if ( empty( $lines ) || $correct_line < 1 || $correct_line > count( $lines ) ) {
				wp_safe_redirect( add_query_arg( 'edu_notice', 'invalid_line', $redirect ) );
				exit;
			}

			$options     = array();
			$correct_raw = (string) $correct_line;
		}

		$saved = Edu_Tutor_DB::save_task(
			array(
				'id'             => $task_id,
				'course'         => $course,
				'lesson_num'     => $lesson,
				'task_type'      => $type,
				'question'       => $question,
				'code_block'     => $code_block,
				'options'        => $options,
				'correct_answer' => $correct_raw,
				'explanation'    => $explanation,
			)
		);

		if ( ! $saved ) {
			wp_safe_redirect( add_query_arg( 'edu_notice', 'error', $redirect ) );
			exit;
		}

		$list_url = add_query_arg(
			array(
				'page'       => 'edu-tutor',
				'course'     => $course,
				'lesson'     => $lesson,
				'edu_notice' => $task_id ? 'updated' : 'saved',
			),
			admin_url( 'admin.php' )
		);

		wp_safe_redirect( $list_url );
		exit;
	}

	/**
	 * Удаление задания.
	 *
	 * @return void
	 */
	public static function handle_delete_task() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Недостаточно прав.' );
		}

		$task_id = isset( $_GET['task'] ) ? absint( $_GET['task'] ) : 0;
		check_admin_referer( 'edu_tutor_delete_task_' . $task_id );

		if ( $task_id ) {
			Edu_Tutor_DB::delete_task( $task_id );
		}

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'       => 'edu-tutor',
					'edu_notice' => 'deleted',
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	/**
	 * Полное обновление банков заданий HTML и CSS.
	 *
	 * Одной транзакцией удаляет старые задания обоих курсов
	 * и записывает 240 новых: по 120 на курс, 10 на урок.
	 *
	 * @return void
	 */
	public static function handle_update_tasks() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Недостаточно прав.' );
		}

		check_admin_referer( 'edu_tutor_update_tasks' );

		$result = Edu_Tutor_DB::replace_all_tasks();

		if ( empty( $result ) || ! empty( $result['error'] ) ) {
			wp_safe_redirect(
				add_query_arg(
					array(
						'page'       => 'edu-tutor',
						'edu_notice' => 'update_failed',
					),
					admin_url( 'admin.php' )
				)
			);
			exit;
		}

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'       => 'edu-tutor',
					'edu_notice' => 'tasks_updated',
					'deleted'    => (int) $result['deleted'],
					'count'      => (int) $result['inserted'],
					'total'      => (int) $result['total'],
					'html'       => (int) $result['html'],
					'css'        => (int) $result['css'],
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	/**
	 * Загрузка демонстрационных заданий.
	 *
	 * @return void
	 */
	public static function handle_seed_tasks() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Недостаточно прав.' );
		}

		check_admin_referer( 'edu_tutor_seed_tasks' );

		$inserted = Edu_Tutor_DB::seed_demo_tasks();

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'       => 'edu-tutor',
					'edu_notice' => 'seeded',
					'count'      => $inserted,
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	/**
	 * Страница результатов.
	 *
	 * @return void
	 */
	public static function render_results_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Недостаточно прав.' );
		}

		$course  = isset( $_GET['course'] ) ? sanitize_key( wp_unslash( $_GET['course'] ) ) : '';
		$group   = isset( $_GET['group'] ) ? sanitize_text_field( wp_unslash( $_GET['group'] ) ) : '';
		$lesson  = isset( $_GET['lesson'] ) ? absint( $_GET['lesson'] ) : 0;
		$student = isset( $_GET['student'] ) ? sanitize_text_field( wp_unslash( $_GET['student'] ) ) : '';
		$paged   = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
		$per_page = 25;

		$args = array(
			'course'   => $course,
			'group'    => $group,
			'lesson'   => $lesson,
			'student'  => $student,
			'page'     => $paged,
			'per_page' => $per_page,
		);

		$results = Edu_Tutor_DB::get_results( $args );
		$total   = Edu_Tutor_DB::count_results( $args );
		$stats   = Edu_Tutor_DB::get_stats( $args );
		$groups  = Edu_Tutor_DB::get_groups();

		$base_url = add_query_arg(
			array_filter(
				array(
					'page'    => 'edu-tutor-results',
					'course'  => $course,
					'group'   => $group,
					'lesson'  => $lesson ? $lesson : '',
					'student' => $student,
				)
			),
			admin_url( 'admin.php' )
		);

		$export_url = wp_nonce_url(
			add_query_arg(
				array_merge(
					array(
						'action' => 'edu_tutor_export_results',
					),
					array_filter(
						array(
							'course'  => $course,
							'group'   => $group,
							'lesson'  => $lesson ? $lesson : '',
							'student' => $student,
						)
					)
				),
				admin_url( 'admin-post.php' )
			),
			'edu_tutor_export_results'
		);
		?>
		<div class="wrap edu-admin">
			<h1 class="wp-heading-inline">Результаты студентов</h1>
			<a href="<?php echo esc_url( $export_url ); ?>" class="page-title-action">Экспорт CSV</a>
			<hr class="wp-header-end">

			<?php self::notice(); ?>

			<div class="edu-admin__stats">
				<div class="edu-admin__stat">
					<span class="edu-admin__stat-value"><?php echo esc_html( $stats['total'] ); ?></span>
					<span class="edu-admin__stat-label">Попыток проверки</span>
				</div>
				<div class="edu-admin__stat">
					<span class="edu-admin__stat-value"><?php echo esc_html( $stats['students'] ); ?></span>
					<span class="edu-admin__stat-label">Студентов</span>
				</div>
				<div class="edu-admin__stat">
					<span class="edu-admin__stat-value"><?php echo esc_html( $stats['avg_percent'] ); ?>%</span>
					<span class="edu-admin__stat-label">Средний результат</span>
				</div>
			</div>

			<form method="get" class="edu-admin__filters">
				<input type="hidden" name="page" value="edu-tutor-results">
				<select name="course" aria-label="Курс">
					<option value="">Все курсы</option>
					<option value="html" <?php selected( $course, 'html' ); ?>>HTML</option>
					<option value="css" <?php selected( $course, 'css' ); ?>>CSS</option>
				</select>
				<select name="lesson" aria-label="Урок">
					<option value="0">Все уроки</option>
					<?php for ( $i = 1; $i <= 12; $i++ ) : ?>
						<option value="<?php echo esc_attr( $i ); ?>" <?php selected( $lesson, $i ); ?>>Урок <?php echo esc_html( $i ); ?></option>
					<?php endfor; ?>
				</select>
				<select name="group" aria-label="Группа">
					<option value="">Все группы</option>
					<?php foreach ( $groups as $group_item ) : ?>
						<option value="<?php echo esc_attr( $group_item ); ?>" <?php selected( $group, $group_item ); ?>><?php echo esc_html( $group_item ); ?></option>
					<?php endforeach; ?>
				</select>
				<input type="search" name="student" value="<?php echo esc_attr( $student ); ?>" placeholder="Поиск по ФИО">
				<button type="submit" class="button">Фильтровать</button>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=edu-tutor-results' ) ); ?>" class="button button-link">Сбросить</a>
			</form>

			<table class="widefat striped edu-admin__table">
				<thead>
					<tr>
						<th class="edu-admin__col-id">ID</th>
						<th>Студент</th>
						<th>Группа</th>
						<th>Курс</th>
						<th>Урок</th>
						<th>Балл</th>
						<th>Результат</th>
						<th>Дата</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $results ) ) : ?>
						<tr><td colspan="8">Результатов пока нет. Пройдите проверку знаний на странице урока.</td></tr>
					<?php else : ?>
						<?php foreach ( $results as $row ) : ?>
							<?php
							$percent = $row->max_score > 0 ? round( ( $row->score / $row->max_score ) * 100 ) : 0;
							$level   = $percent >= 75 ? 'good' : ( $percent >= 60 ? 'middle' : 'low' );
							?>
							<tr>
								<td><?php echo esc_html( $row->id ); ?></td>
								<td><strong><?php echo esc_html( $row->student_name ); ?></strong></td>
								<td><?php echo esc_html( $row->student_group ); ?></td>
								<td><span class="edu-badge edu-badge--<?php echo esc_attr( $row->course ); ?>"><?php echo esc_html( self::course_label( $row->course ) ); ?></span></td>
								<td><?php echo esc_html( $row->lesson_num ); ?></td>
								<td><?php echo esc_html( $row->score . ' / ' . $row->max_score ); ?></td>
								<td><span class="edu-result edu-result--<?php echo esc_attr( $level ); ?>"><?php echo esc_html( $percent ); ?>%</span></td>
								<td><?php echo esc_html( mysql2date( 'd.m.Y H:i', $row->created_at ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>

			<?php self::pagination( $total, $per_page, $paged, $base_url ); ?>
		</div>
		<?php
	}

	/**
	 * Экспорт результатов в CSV.
	 *
	 * @return void
	 */
	public static function handle_export_results() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Недостаточно прав.' );
		}

		check_admin_referer( 'edu_tutor_export_results' );

		$args = array(
			'course'   => isset( $_GET['course'] ) ? sanitize_key( wp_unslash( $_GET['course'] ) ) : '',
			'group'    => isset( $_GET['group'] ) ? sanitize_text_field( wp_unslash( $_GET['group'] ) ) : '',
			'lesson'   => isset( $_GET['lesson'] ) ? absint( $_GET['lesson'] ) : 0,
			'student'  => isset( $_GET['student'] ) ? sanitize_text_field( wp_unslash( $_GET['student'] ) ) : '',
			'page'     => 1,
			'per_page' => 5000,
		);

		$results = Edu_Tutor_DB::get_results( $args );

		if ( empty( $results ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=edu-tutor-results&edu_notice=export_empty' ) );
			exit;
		}

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="edu-tutor-results-' . gmdate( 'Y-m-d' ) . '.csv"' );

		$output = fopen( 'php://output', 'w' );

		// BOM для корректного открытия в Excel.
		fwrite( $output, "\xEF\xBB\xBF" );
		fputcsv( $output, array( 'ID', 'ФИО', 'Группа', 'Курс', 'Урок', 'Балл', 'Макс. балл', 'Процент', 'Дата' ), ';' );

		foreach ( $results as $row ) {
			$percent = $row->max_score > 0 ? round( ( $row->score / $row->max_score ) * 100 ) : 0;

			fputcsv(
				$output,
				array(
					$row->id,
					$row->student_name,
					$row->student_group,
					self::course_label( $row->course ),
					$row->lesson_num,
					$row->score,
					$row->max_score,
					$percent . '%',
					mysql2date( 'd.m.Y H:i', $row->created_at ),
				),
				';'
			);
		}

		fclose( $output );
		exit;
	}
}
