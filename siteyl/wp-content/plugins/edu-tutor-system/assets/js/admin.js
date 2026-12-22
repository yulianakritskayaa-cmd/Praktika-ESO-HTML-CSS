/**
 * Скрипты административной панели тренажёра.
 */
(function () {
	'use strict';

	function toggleFields() {
		var type = document.getElementById('edu-type');
		var quizFields = document.querySelectorAll('.edu-admin__quiz-field');
		var errorFields = document.querySelectorAll('.edu-admin__error-field');

		if (!type) {
			return;
		}

		var isQuiz = type.value === 'quiz';

		quizFields.forEach(function (field) {
			field.style.display = isQuiz ? '' : 'none';
		});

		errorFields.forEach(function (field) {
			field.style.display = isQuiz ? 'none' : '';
		});
	}

	function init() {
		var type = document.getElementById('edu-type');

		if (type) {
			toggleFields();
			type.addEventListener('change', toggleFields);
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
