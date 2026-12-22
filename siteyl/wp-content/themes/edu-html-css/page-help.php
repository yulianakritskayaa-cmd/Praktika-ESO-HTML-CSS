<?php
/**
 * Template Name: Справка
 * Шаблон встроенной справочной системы портала.
 *
 * @package edu-html-css
 */

get_header();

$help_lessons = '12 уроков';
?>
<div class="help-hero">
	<div class="container help-hero__inner">
		<nav class="breadcrumbs" aria-label="Хлебные крошки">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Главная</a>
			<span class="breadcrumbs__sep" aria-hidden="true">/</span>
			<span aria-current="page">Справка</span>
		</nav>

		<p class="eyebrow">Центр поддержки</p>
		<h1 class="help-hero__title">Справка</h1>
		<p class="help-hero__lead">Короткие ответы на вопросы о работе с порталом: как выбрать курс, изучить урок, пройти проверку знаний и посмотреть результаты. Начните с поиска или откройте нужный раздел ниже.</p>

		<div class="help-search" role="search">
			<span class="help-search__icon" aria-hidden="true">
				<svg viewBox="0 0 24 24" focusable="false"><circle cx="11" cy="11" r="7"></circle><line x1="16.5" y1="16.5" x2="21" y2="21"></line></svg>
			</span>
			<label class="screen-reader-text" for="help-search">Поиск по справке</label>
			<input class="help-search__input" id="help-search" type="search" placeholder="Например: ФИО, тест, результаты, телефон" autocomplete="off" spellcheck="false">
			<button class="help-search__clear" id="help-search-clear" type="button" hidden>
				<span aria-hidden="true">×</span>
				<span class="screen-reader-text">Очистить поиск</span>
			</button>
		</div>

		<div class="help-quick" aria-label="Быстрый переход к разделам справки">
			<a class="help-quick__link" href="#help-start">Начало работы</a>
			<a class="help-quick__link" href="#help-lesson">Изучение урока</a>
			<a class="help-quick__link" href="#help-quiz">Проверка знаний</a>
			<a class="help-quick__link" href="#help-admin">Администратору</a>
			<a class="help-quick__link" href="#help-faq">Частые вопросы</a>
			<a class="help-quick__link" href="#help-requirements">Требования</a>
		</div>

		<noscript>
			<p class="help-noscript">Поиск работает при включённом JavaScript. Все разделы справки доступны ниже — раскрывайте вопросы нажатием на заголовок.</p>
		</noscript>
	</div>
</div>

<div class="container help-page">
	<div class="help-toolbar">
		<p class="help-status" id="help-status" role="status" aria-live="polite"></p>
		<button class="help-toolbar__reset" id="help-reset" type="button" hidden>Сбросить поиск</button>
	</div>

	<div class="help-sections" id="help-sections">
		<section class="help-section" id="help-start">
			<div class="help-section__head">
				<span class="help-section__num" aria-hidden="true">01</span>
				<div class="help-section__intro">
					<h2 class="help-section__title">Начало работы и выбор курса</h2>
					<p class="help-section__text">Портал содержит два самостоятельных курса — HTML и CSS. В каждом по <?php echo esc_html( $help_lessons ); ?>: от базовой разметки до оформления страниц.</p>
				</div>
			</div>

			<div class="help-list">
				<details class="help-item" data-help-keywords="старт начало регистрация вход аккаунт курс html css">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">С чего начать и нужна ли регистрация?</span>
					</summary>
					<div class="help-item__body">
						<p>Откройте главную страницу портала и выберите один из двух курсов: <strong>HTML</strong> или <strong>CSS</strong>. Главная страница и справка доступны всем без входа. Для изучения уроков и прохождения проверочных заданий необходимо войти в систему или зарегистрироваться: на странице курса и урока гостю показывается карточка с кнопками «Войти» и «Зарегистрироваться».</p>
						<ol>
							<li>Нажмите «Войти» или «Зарегистрироваться» в шапке сайта либо на карточке доступа.</li>
							<li>После входа откройте нужный курс в меню и выберите урок.</li>
							<li>Изучите теорию, примеры кода и выполните практическое задание.</li>
							<li>В конце урока пройдите проверку знаний: ФИО и группа подставятся из профиля.</li>
						</ol>
						<p>Рекомендуемый порядок — последовательное прохождение уроков: материал следующих тем опирается на предыдущие.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="выбрать курс какой курс html css новичок разница">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Какой курс выбрать: HTML или CSS?</span>
					</summary>
					<div class="help-item__body">
						<p><strong>Начните с HTML</strong>, если вы ранее не работали с веб-разметкой. Курс HTML объясняет структуру страницы: теги, атрибуты, списки, таблицы, формы и семантические блоки.</p>
						<p><strong>Выберите CSS</strong>, если уже понимаете, что такое тег и атрибут, и хотите научиться оформлять страницы: цвета, шрифты, отступы, сетки, адаптивность и анимации.</p>
						<p>Курсы можно проходить параллельно, но для первого знакомства удобнее сначала освоить HTML, а затем перейти к CSS. Это не обязательное условие: каждый курс завершается собственной проверкой знаний.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="сколько уроков 12 длительность время сколько занимает">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Сколько уроков в курсе и сколько времени это займёт?</span>
					</summary>
					<div class="help-item__body">
						<p>В каждом курсе <?php echo esc_html( $help_lessons ); ?>. На один урок обычно требуется от 20 до 40 минут вместе с практикой и проверкой знаний. Полный курс занимает примерно 6–8 академических часов.</p>
						<p>Темп можно выбрать самостоятельно: портал не ограничивает время на изучение материала и не закрывает доступ к предыдущим урокам.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="навигация меню главная программа уроки справка">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Как устроена навигация портала?</span>
					</summary>
					<div class="help-item__body">
						<p>В верхнем меню доступны главная страница, курсы HTML и CSS и эта справка. На телефоне меню открывается кнопкой с тремя линиями (бургер-меню).</p>
						<ul>
							<li><strong>Главная</strong> — краткое описание портала и карточки курсов.</li>
							<li><strong>Курс HTML / Курс CSS</strong> — программа из 12 уроков.</li>
							<li><strong>Справка</strong> — инструкции и ответы на частые вопросы.</li>
						</ul>
						<p>Внутри урока слева расположено содержание курса, а внизу — кнопки перехода к предыдущему и следующему уроку.</p>
					</div>
				</details>
			</div>
		</section>

		<section class="help-section" id="help-lesson">
			<div class="help-section__head">
				<span class="help-section__num" aria-hidden="true">02</span>
				<div class="help-section__intro">
					<h2 class="help-section__title">Изучение урока</h2>
					<p class="help-section__text">Каждый урок построен по единой схеме: теория, справочные таблицы, примеры кода и практическое задание.</p>
				</div>
			</div>

			<div class="help-list">
				<details class="help-item" data-help-keywords="структура урока теория таблица атрибуты свойства примеры код практика">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Что содержит страница урока?</span>
					</summary>
					<div class="help-item__body">
						<p>Страница урока включает:</p>
						<ul>
							<li><strong>Заголовок и прогресс</strong> — название темы, номер урока и процент прохождения курса.</li>
							<li><strong>Теорию</strong> — объяснение темы простым языком с примерами использования.</li>
							<li><strong>Таблицы</strong> — атрибуты HTML-тегов или свойства CSS с описанием и допустимыми значениями.</li>
							<li><strong>Примеры кода</strong> — готовые фрагменты HTML и CSS с кнопкой копирования.</li>
							<li><strong>Практику</strong> — задание для самостоятельной работы.</li>
							<li><strong>Проверку знаний</strong> — тест и задание «Найди ошибку в коде» в конце урока.</li>
						</ul>
					</div>
				</details>

				<details class="help-item" data-help-keywords="таблица атрибуты свойства прокрутка телефон читать">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Как читать таблицы атрибутов и свойств?</span>
					</summary>
					<div class="help-item__body">
						<p>В таблицах собраны краткие справочные сведения. Обычно столбцы означают: название, назначение, возможные значения и пример. Не нужно заучивать всю таблицу — используйте её как справочник во время практики.</p>
						<p>На узком экране таблица прокручивается <em>внутри своего блока</em> по горизонтали. Страница при этом не смещается: проведите пальцем по таблице, чтобы увидеть правые столбцы.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="копировать код пример кнопка скопировано запустить редактор браузер">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Как скопировать пример кода и проверить его?</span>
					</summary>
					<div class="help-item__body">
						<p>Нажмите кнопку <strong>«Копировать»</strong> в правом верхнем углу блока с кодом. После успешного копирования кнопка ненадолго изменит подпись на «Скопировано».</p>
						<p>Затем вставьте код в любой редактор: Visual Studio Code, Notepad++, онлайн-песочницу или обычный текстовый файл. Сохраните HTML-файл с расширением <code>.html</code> и откройте его в браузере.</p>
						<p>Примеры на портале предназначены для чтения и копирования. Они не выполняются прямо на странице урока, поэтому результат удобнее смотреть в отдельном окне браузера.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="переход следующий предыдущий урок содержание sidebar">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Как перейти к другому уроку?</span>
					</summary>
					<div class="help-item__body">
						<p>Используйте один из способов:</p>
						<ul>
							<li>кнопки <strong>«← Предыдущий урок»</strong> и <strong>«Следующий урок →»</strong> внизу страницы;</li>
							<li>блок <strong>«Содержание курса»</strong> — список всех 12 уроков;</li>
							<li>ссылку <strong>«Все уроки курса»</strong>, чтобы вернуться к программе.</li>
						</ul>
						<p>Порядок уроков рекомендуется не нарушать, но при повторении темы можно открыть любую страницу напрямую.</p>
					</div>
				</details>
			</div>
		</section>

		<section class="help-section" id="help-quiz">
			<div class="help-section__head">
				<span class="help-section__num" aria-hidden="true">03</span>
				<div class="help-section__intro">
					<h2 class="help-section__title">Прохождение проверки знаний</h2>
					<p class="help-section__text">Проверка находится в конце каждого урока. Перед началом нужно указать ФИО и номер группы — результат сохранится для преподавателя.</p>
				</div>
			</div>

			<div class="help-list">
				<details class="help-item" data-help-keywords="фио группа имя студент начать проверку форма">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Как указать ФИО и группу?</span>
					</summary>
					<div class="help-item__body">
						<p>Прокрутите урок до блока <strong>«Проверка знаний»</strong>. В полях «ФИО студента» и «Номер группы» укажите данные в формате:</p>
						<ul>
							<li><strong>ФИО:</strong> Иванов Иван Иванович (полностью, в именительном падеже);</li>
							<li><strong>Группа:</strong> ИС-21 (так, как она записана в учебном журнале).</li>
						</ul>
						<p>После нажатия кнопки <strong>«Приступить к заданиям»</strong> откроется форма проверки. Если данные введены неверно, нажмите <strong>«Изменить данные»</strong> до отправки ответов.</p>
						<p>ФИО и группа используются только для фиксации результата проверки.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="тест варианты ответа один выбор найти ошибку код строка">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Какие задания встречаются в проверке?</span>
					</summary>
					<div class="help-item__body">
						<p>В проверке используются два типа заданий:</p>
						<ul>
							<li><strong>Тест</strong> — вопрос и четыре варианта ответа. Нужно выбрать один правильный вариант.</li>
							<li><strong>«Найди ошибку в коде»</strong> — фрагмент кода с нумерацией строк. Нужно выбрать строку, в которой допущена ошибка.</li>
						</ul>
						<p>Количество заданий зависит от урока: обычно это несколько тестов и несколько заданий «Найди ошибку». Максимальный балл равен количеству заданий и указан в начале блока.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="завершить проверить балл оценка результат разбор ответы пояснения">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Как завершить проверку и увидеть разбор?</span>
					</summary>
					<div class="help-item__body">
						<p>Ответьте на все задания и нажмите <strong>«Завершить и проверить»</strong>. Портал покажет итоговый балл, процент выполнения и разбор каждого задания:</p>
						<ul>
							<li>ваш ответ и правильный ответ;</li>
							<li>пометку «Верно» или «Ошибка»;</li>
							<li>пояснение к заданию;</li>
							<li>для задания «Найди ошибку» — номер и текст строки с ошибкой.</li>
						</ul>
						<p>Итоговый результат автоматически сохраняется в базе данных. Кнопка <strong>«Пройти заново»</strong> позволяет повторить проверку; каждая попытка фиксируется отдельно.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="повторно пройти заново попытка несколько раз результат">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Можно ли пройти проверку повторно?</span>
					</summary>
					<div class="help-item__body">
						<p>Да. После завершения проверки нажмите <strong>«Пройти заново»</strong>. Форма очистится, и задания можно будет выполнить снова. Каждая попытка сохраняется как отдельный результат с датой и временем.</p>
						<p>Если нужно изменить ФИО или группу, нажмите «Изменить данные» до повторного прохождения.</p>
					</div>
				</details>
			</div>
		</section>

		<section class="help-section" id="help-admin">
			<div class="help-section__head">
				<span class="help-section__num" aria-hidden="true">04</span>
				<div class="help-section__intro">
					<h2 class="help-section__title">Работа администратора</h2>
					<p class="help-section__text">Управление уроками, банком заданий и результатами выполняется в стандартной панели WordPress.</p>
				</div>
			</div>

			<div class="help-list">
				<details class="help-item" data-help-keywords="вход админка wp-admin логин пароль администратор">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Как войти в панель управления?</span>
					</summary>
					<div class="help-item__body">
						<p>Откройте адрес <code><?php echo esc_html( home_url( '/wp-admin/' ) ); ?></code> и войдите под учётной записью с ролью <strong>администратора</strong>. После входа откроется консоль WordPress.</p>
						<p>Для управления порталом используются разделы:</p>
						<div class="help-table-wrap">
							<table>
								<thead>
									<tr>
										<th scope="col">Раздел</th>
										<th scope="col">Назначение</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><strong>Страницы</strong></td>
										<td>Редактирование текста уроков и страниц курсов.</td>
									</tr>
									<tr>
										<td><strong>Учебный тренажер → Задания</strong></td>
										<td>Банк тестов и заданий «Найди ошибку».</td>
									</tr>
									<tr>
										<td><strong>Учебный тренажер → Результаты</strong></td>
										<td>Результаты студентов и экспорт в CSV.</td>
									</tr>
									<tr>
										<td><strong>Инструменты → Обновление контента</strong></td>
										<td>Пересборка 24 уроков из файлов темы.</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</details>

				<details class="help-item" data-help-keywords="редактировать урок страницы контент обновить тему">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Как отредактировать урок?</span>
					</summary>
					<div class="help-item__body">
						<ol>
							<li>В панели WordPress откройте <strong>«Страницы» → «Все страницы»</strong>.</li>
							<li>Выберите нужный курс (<em>Курс HTML</em> или <em>Курс CSS</em>), затем урок внутри него.</li>
							<li>Измените текст в редакторе и нажмите <strong>«Обновить»</strong>.</li>
						</ol>
						<p>Уроки создаются темой автоматически. Если файлы уроков в теме были обновлены, используйте <strong>«Инструменты → Обновление контента»</strong> и кнопку <strong>«Обновить контент уроков»</strong>. Эта операция заново записывает теоретический материал 24 уроков в базу WordPress.</p>
						<p>Будьте внимательны: обновление контента заменяет текст страниц уроков. Индивидуальные правки, внесённые вручную, могут быть перезаписаны.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="банк заданий обновить 240 тесты добавить задание вопрос варианты">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Как обновить банк заданий?</span>
					</summary>
					<div class="help-item__body">
						<p>Откройте <strong>«Учебный тренажер» → «Задания»</strong>. На этой странице доступны фильтры по курсу, уроку и типу задания, а также кнопки управления.</p>
						<p><strong>Полное обновление.</strong> Кнопка <strong>«Обновить банк заданий (240)»</strong> удаляет старые задания HTML и CSS и записывает 240 новых: по 120 на курс, то есть по 10 на каждый из 12 уроков (6 тестов и 4 задания «Найди ошибку»). Операция выполняется одной транзакцией и не создаёт дубликатов при повторном нажатии.</p>
						<p><strong>Точечное изменение.</strong> Нажмите «Добавить задание» или «Изменить» в строке задания. Заполните курс, урок, тип, вопрос и пояснение. Для теста нужны четыре варианта ответа и правильный вариант; для задания «Найди ошибку» — фрагмент кода и номер строки с ошибкой.</p>
						<p>После сохранения задание сразу появляется в проверке знаний соответствующего урока.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="результаты студентов посмотреть фильтр экспорт csv группа фио">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Как посмотреть результаты студентов?</span>
					</summary>
					<div class="help-item__body">
						<p>Откройте <strong>«Учебный тренажер» → «Результаты»</strong>. Вверху показаны сводные показатели: количество попыток, число студентов и средний процент выполнения.</p>
						<p>Список можно отфильтровать по курсу, уроку, группе и ФИО. В таблице отображаются студент, группа, курс, номер урока, балл, процент и дата попытки.</p>
						<p>Кнопка <strong>«Экспорт CSV»</strong> выгружает результаты с учётом выбранных фильтров. Файл открывается в Excel и содержит ФИО, группу, курс, урок, балл, максимальный балл, процент и дату.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="база данных wp_edu_tasks wp_edu_results таблицы не редактировать">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Нужно ли редактировать таблицы базы данных вручную?</span>
					</summary>
					<div class="help-item__body">
						<p>Нет. Задания и результаты хранятся в таблицах <code>wp_edu_tasks</code> и <code>wp_edu_results</code>, но все операции выполняются через интерфейс WordPress и плагин «Учебный тренажер».</p>
						<p>Ручное изменение таблиц может нарушить связи между курсом, уроком и заданием, а также повредить результаты студентов. Для обновления заданий используйте кнопку обновления банка, для результатов — фильтры и экспорт.</p>
					</div>
				</details>
			</div>
		</section>

		<section class="help-section" id="help-faq">
			<div class="help-section__head">
				<span class="help-section__num" aria-hidden="true">05</span>
				<div class="help-section__intro">
					<h2 class="help-section__title">Частые вопросы</h2>
					<p class="help-section__text">Короткие ответы на вопросы, которые возникают чаще всего.</p>
				</div>
			</div>

			<div class="help-list">
				<details class="help-item" data-help-keywords="сохраняется прогресс аккаунт личный кабинет">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Сохраняется ли мой прогресс обучения?</span>
					</summary>
					<div class="help-item__body">
						<p>Ученик может открыть личный кабинет (кнопка с именем в шапке), чтобы посмотреть ФИО, учебную группу и роль. Накопительного прогресса по урокам нет: сохраняются только результаты проверок — ФИО, группа, курс, урок, балл и дата. Преподаватель видит их в административной панели.</p>
						<p>Пройденные уроки не отмечаются автоматически, поэтому ориентируйтесь на название урока и список содержания курса.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="результат не сохранился ошибка проверка отправить">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Результат не сохранился. Что делать?</span>
					</summary>
					<div class="help-item__body">
						<p>Проверьте, что заполнены ФИО и группа, выбраны ответы на все задания и нажата кнопка «Завершить и проверить». После успешной отправки появляется сообщение о сохранении с номером результата.</p>
						<p>Если сообщение не появилось, обновите страницу и пройдите проверку ещё раз. При повторяющейся ошибке сообщите преподавателю: возможно, временно недоступна база данных или отключён плагин «Учебный тренажер».</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="нет заданий проверка недоступна плагин банк">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Почему в уроке нет заданий?</span>
					</summary>
					<div class="help-item__body">
						<p>Скорее всего, банк заданий для этого курса или урока ещё не заполнен. Администратору нужно открыть <strong>«Учебный тренажер» → «Задания»</strong> и нажать «Обновить банк заданий (240)».</p>
						<p>Если кнопки нет или раздел не отображается, проверьте, что плагин <strong>Edu Tutor System</strong> активирован в разделе «Плагины».</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="телефон планшет мобильный адаптив 390 768">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Можно ли пользоваться порталом с телефона или планшета?</span>
					</summary>
					<div class="help-item__body">
						<p>Да. Интерфейс адаптирован для экранов шириной 390 и 768 пикселей: меню превращается в бургер-меню, карточки выстраиваются в одну колонку, кнопки становятся удобными для нажатия пальцем.</p>
						<p>Широкие таблицы и блоки кода прокручиваются внутри своих контейнеров, поэтому горизонтальная прокрутка всей страницы не появляется.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="оценка балл процент хорошо отлично сколько набрать">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Как считается оценка за проверку?</span>
					</summary>
					<div class="help-item__body">
						<p>Каждое задание приносит один балл. Итоговый процент равен отношению набранных баллов к максимальному количеству заданий. В результатах используется цветовая шкала: высокий, средний и низкий уровень выполнения.</p>
						<p>Точные правила выставления оценки в журнал определяет преподаватель. Портал показывает объективный балл и процент, а также разбор ответов.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="изменить фио группу ошибка данные">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Я ошибся в ФИО или группе. Как исправить?</span>
					</summary>
					<div class="help-item__body">
						<p>Если проверка ещё не отправлена, нажмите <strong>«Изменить данные»</strong> над заданиями и введите корректные значения. После отправки исправить запись самостоятельно нельзя — обратитесь к преподавателю, чтобы он учёл правильные данные.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="поиск справка как найти вопрос помощь">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Как быстро найти нужный ответ в справке?</span>
					</summary>
					<div class="help-item__body">
						<p>Начните вводить слово в поле поиска вверху страницы, например «группа», «тест», «результаты» или «телефон». Список вопросов отфильтруется автоматически, а подходящие ответы раскроются.</p>
						<p>Кнопка «Сбросить поиск» возвращает полный список. Все вопросы также можно раскрывать вручную.</p>
					</div>
				</details>
			</div>
		</section>

		<section class="help-section" id="help-requirements">
			<div class="help-section__head">
				<span class="help-section__num" aria-hidden="true">06</span>
				<div class="help-section__intro">
					<h2 class="help-section__title">Системные требования</h2>
					<p class="help-section__text">Портал работает в современном браузере на компьютере, планшете и телефоне. Специальное программное обеспечение не требуется.</p>
				</div>
			</div>

			<div class="help-list">
				<details class="help-item" data-help-keywords="браузер chrome firefox edge safari opera версия">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Какие браузеры поддерживаются?</span>
					</summary>
					<div class="help-item__body">
						<p>Рекомендуются актуальные версии:</p>
						<ul>
							<li>Google Chrome и Microsoft Edge (версии не старше двух лет);</li>
							<li>Mozilla Firefox;</li>
							<li>Safari на macOS и iOS;</li>
							<li>Opera и Яндекс Браузер на движке Chromium.</li>
						</ul>
						<p>Устаревший Internet Explorer не поддерживается. Для корректной работы проверки знаний должен быть включён JavaScript.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="экран разрешение телефон планшет 390 768 адаптив">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Как портал выглядит на телефоне и планшете?</span>
					</summary>
					<div class="help-item__body">
						<p>Интерфейс проверен на ширине <strong>390 px</strong> (типичный смартфон) и <strong>768 px</strong> (планшет):</p>
						<ul>
							<li>верхнее меню заменяется бургер-кнопкой;</li>
							<li>карточки и разделы выстраиваются в одну колонку;</li>
							<li>кнопки и поля увеличиваются для удобного нажатия;</li>
							<li>таблицы и код прокручиваются внутри блоков, без горизонтальной прокрутки страницы.</li>
						</ul>
					</div>
				</details>

				<details class="help-item" data-help-keywords="интернет скорость офлайн подключение">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Нужно ли постоянное подключение к интернету?</span>
					</summary>
					<div class="help-item__body">
						<p>Да, для загрузки страниц и сохранения результатов проверки требуется подключение к сети. Теоретический материал можно распечатать или сохранить средствами браузера, но отправка результата без связи с сервером невозможна.</p>
					</div>
				</details>

				<details class="help-item" data-help-keywords="javascript отключен поиск проверка не работает">
					<summary>
						<span class="help-item__marker" aria-hidden="true"></span>
						<span class="help-item__title">Что будет, если JavaScript отключён?</span>
					</summary>
					<div class="help-item__body">
						<p>Текст уроков и раскрывающиеся блоки справки останутся доступны, но быстрый поиск по вопросам и интерактивная проверка знаний работать не будут. Включите JavaScript в настройках браузера или используйте другой современный браузер.</p>
					</div>
				</details>
			</div>
		</section>
	</div>

	<p class="help-empty" id="help-empty" hidden>По вашему запросу ничего не найдено. Попробуйте другое слово или <button type="button" id="help-empty-reset">сбросьте поиск</button>.</p>

	<div class="help-callout">
		<span class="help-callout__icon" aria-hidden="true">?</span>
		<div>
			<h2 class="help-callout__title">Не нашли ответ?</h2>
			<p>Обратитесь к преподавателю или администратору портала. Укажите курс, номер урока и кратко опишите ситуацию — так проблему получится решить быстрее.</p>
		</div>
	</div>
</div>

<?php
get_footer();
