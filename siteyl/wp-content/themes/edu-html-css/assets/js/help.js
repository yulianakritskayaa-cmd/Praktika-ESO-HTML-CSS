/**
 * Быстрый поиск по справочной системе.
 *
 * Фильтрует раскрывающиеся блоки по всем словам запроса и показывает
 * количество найденных вопросов. Работает без внешних библиотек.
 */
(function () {
	'use strict';

	var input = document.getElementById('help-search');
	var clearButton = document.getElementById('help-search-clear');
	var resetButton = document.getElementById('help-reset');
	var emptyReset = document.getElementById('help-empty-reset');
	var status = document.getElementById('help-status');
	var empty = document.getElementById('help-empty');
	var sectionList = document.getElementById('help-sections');

	if (!input || !sectionList) {
		return;
	}

	var items = Array.prototype.slice.call(sectionList.querySelectorAll('.help-item'));
	var sections = Array.prototype.slice.call(sectionList.querySelectorAll('.help-section'));

	/**
	 * Приводит текст к виду, удобному для поиска.
	 *
	 * @param {string} value Исходный текст.
	 * @return {string}
	 */
	function normalize(value) {
		return String(value == null ? '' : value)
			.toLowerCase()
			.replace(/ё/g, 'е')
			.replace(/[.,;:!?()"'«»]/g, ' ')
			.replace(/\s+/g, ' ')
			.trim();
	}

	// Текст вопроса и ключевые слова вычисляются один раз.
	items.forEach(function (item) {
		var keywords = item.getAttribute('data-help-keywords') || '';
		item.helpSearchText = normalize(keywords + ' ' + item.textContent);
	});

	/**
	 * Показывает или скрывает служебные элементы поиска.
	 *
	 * @param {boolean} visible Видимость.
	 * @param {HTMLElement|null} element Элемент.
	 * @return void
	 */
	function toggle(element, visible) {
		if (element) {
			element.hidden = !visible;
		}
	}

	/**
	 * Применяет текущий запрос к списку вопросов.
	 *
	 * @return void
	 */
	function applyFilter() {
		var query = normalize(input.value);
		var terms = query ? query.split(' ') : [];
		var matches = 0;

		items.forEach(function (item) {
			var isMatch = terms.every(function (term) {
				return item.helpSearchText.indexOf(term) !== -1;
			});

			item.hidden = !isMatch;

			if (isMatch) {
				matches++;

				if (terms.length && !item.open) {
					item.dataset.helpAutoOpened = '1';
					item.open = true;
				}
			}
		});

		sections.forEach(function (section) {
			var visibleItems = section.querySelectorAll('.help-item:not([hidden])');
			section.hidden = visibleItems.length === 0;
		});

		var hasQuery = terms.length > 0;

		if (hasQuery) {
			toggle(status, true);
			toggle(clearButton, true);
			toggle(resetButton, true);
			toggle(empty, matches === 0);

			if (status) {
				status.textContent = matches > 0
					? 'Найдено вопросов: ' + matches + ' из ' + items.length
					: 'По запросу «' + input.value.trim() + '» ничего не найдено';
			}
		} else {
			toggle(status, false);
			toggle(clearButton, false);
			toggle(resetButton, false);
			toggle(empty, false);

			// Возвращаем блоки, которые были закрыты до начала поиска.
			items.forEach(function (item) {
				if (item.dataset.helpAutoOpened === '1') {
					item.open = false;
					delete item.dataset.helpAutoOpened;
				}
			});
		}
	}

	/**
	 * Сбрасывает поиск.
	 *
	 * @param {boolean} focusInput Вернуть фокус в поле.
	 * @return void
	 */
	function resetSearch(focusInput) {
		input.value = '';
		applyFilter();

		if (focusInput) {
			input.focus();
		}
	}

	input.addEventListener('input', applyFilter);

	input.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			resetSearch(true);
		}
	});

	if (clearButton) {
		clearButton.addEventListener('click', function () {
			resetSearch(true);
		});
	}

	if (resetButton) {
		resetButton.addEventListener('click', function () {
			resetSearch(true);
		});
	}

	if (emptyReset) {
		emptyReset.addEventListener('click', function () {
			resetSearch(true);
		});
	}

	// При переходе по быстрым ссылкам показываем все разделы.
	document.querySelectorAll('.help-quick__link').forEach(function (link) {
		link.addEventListener('click', function () {
			if (input.value) {
				resetSearch(false);
			}
		});
	});
})();
