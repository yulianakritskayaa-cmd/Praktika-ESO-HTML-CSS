/**
 * Интерактивный тренажёр Edu Tutor System.
 */
(function () {
	'use strict';

	var config = window.EduTutorData || {};

	function escapeHtml(value) {
		return String(value == null ? '' : value).replace(/[&<>"']/g, function (character) {
			return {
				'&': '&amp;',
				'<': '&lt;',
				'>': '&gt;',
				'"': '&quot;',
				"'": '&#39;'
			}[character];
		});
	}

	function showError(element, message) {
		if (!element) {
			return;
		}

		element.textContent = message;
		element.hidden = false;
	}

	function hideError(element) {
		if (!element) {
			return;
		}

		element.textContent = '';
		element.hidden = true;
	}

	function loadStudent() {
		try {
			var raw = window.localStorage.getItem('eduTutorStudent');
			if (!raw) {
				return null;
			}

			var parsed = JSON.parse(raw);
			if (parsed && parsed.name && parsed.group) {
				return parsed;
			}
		} catch (error) {
			return null;
		}

		return null;
	}

	function saveStudent(name, group) {
		try {
			window.localStorage.setItem('eduTutorStudent', JSON.stringify({ name: name, group: group }));
		} catch (error) {
			// localStorage может быть недоступен — это не критично.
		}
	}

	function renderResult(root, payload) {
		var form = root.querySelector('.edu-tutor__form');
		var result = root.querySelector('.edu-tutor__result');
		var details = Array.isArray(payload.details) ? payload.details : [];
		var percent = Math.max(0, Math.min(100, parseInt(payload.percent, 10) || 0));
		var level = percent >= 75 ? 'good' : (percent >= 60 ? 'middle' : 'low');

		if (!result) {
			return;
		}

		var review = '';

		details.forEach(function (detail, index) {
			var correctLine = detail.correct_line
				? '<p class="edu-tutor__review-code"><strong>Строка ' + escapeHtml(String(detail.correct).replace(/[^0-9]/g, '')) + ':</strong> <code>' + escapeHtml(detail.correct_line) + '</code></p>'
				: '';

			review += '<article class="edu-tutor__review-item ' + (detail.is_correct ? 'is-correct' : 'is-wrong') + '">';
			review += '<div class="edu-tutor__review-head">';
			review += '<span class="edu-tutor__review-num">Задание ' + (index + 1) + '</span>';
			review += '<span class="edu-tutor__review-status">' + (detail.is_correct ? 'Верно' : 'Ошибка') + '</span>';
			review += '</div>';
			review += '<p class="edu-tutor__review-question">' + escapeHtml(detail.question) + '</p>';
			review += '<dl class="edu-tutor__review-answers">';
			review += '<div><dt>Ваш ответ</dt><dd>' + escapeHtml(detail.selected) + '</dd></div>';
			review += '<div><dt>Правильный ответ</dt><dd>' + escapeHtml(detail.correct) + '</dd></div>';
			review += '</dl>';
			review += correctLine;
			review += '<p class="edu-tutor__review-explanation"><strong>Пояснение:</strong> ' + escapeHtml(detail.explanation) + '</p>';
			review += '</article>';
		});

		result.innerHTML =
			'<div class="edu-tutor__summary">' +
				'<div class="edu-tutor__score edu-tutor__score--' + level + '" style="--edu-score:' + percent + '">' +
					'<span class="edu-tutor__score-value">' + escapeHtml(payload.score) + '</span>' +
					'<span class="edu-tutor__score-total">из ' + escapeHtml(payload.max_score) + '</span>' +
				'</div>' +
				'<div class="edu-tutor__summary-body">' +
					'<p class="edu-tutor__eyebrow">Результат проверки</p>' +
					'<h3 class="edu-tutor__summary-title">' + escapeHtml(payload.grade) + '</h3>' +
					'<p class="edu-tutor__summary-text">' + escapeHtml(payload.message) + '</p>' +
					'<p class="edu-tutor__saved"><span aria-hidden="true">✓</span> Результат №' + escapeHtml(payload.result_id) + ' сохранён в базе данных.</p>' +
				'</div>' +
			'</div>' +
			'<div class="edu-tutor__review">' +
				'<h3 class="edu-tutor__review-title">Разбор заданий</h3>' +
				review +
			'</div>' +
			'<div class="edu-tutor__result-actions">' +
				'<button type="button" class="edu-tutor__button edu-tutor__button--secondary" data-retry>Пройти заново</button>' +
			'</div>';

		if (form) {
			form.hidden = true;
		}

		result.hidden = false;
		result.scrollIntoView({ behavior: 'smooth', block: 'start' });
	}

	function resetTutor(root) {
		var gate = root.querySelector('.edu-tutor__gate');
		var form = root.querySelector('.edu-tutor__form');
		var result = root.querySelector('.edu-tutor__result');
		var gateError = gate ? gate.querySelector('.edu-tutor__error') : null;

		if (form) {
			form.reset();
			form.hidden = true;
		}

		if (result) {
			result.hidden = true;
			result.innerHTML = '';
		}

		if (gate) {
			gate.hidden = false;
		}

		hideError(gateError);

		if (gate) {
			gate.scrollIntoView({ behavior: 'smooth', block: 'start' });
			var nameInput = gate.querySelector('input[name="student_name"]');
			if (nameInput) {
				nameInput.focus({ preventScroll: true });
			}
		}
	}

	function initTutor(root) {
		if (!root || root.dataset.initialized === '1') {
			return;
		}

		root.dataset.initialized = '1';

		var gate = root.querySelector('.edu-tutor__gate');
		var form = root.querySelector('.edu-tutor__form');
		var result = root.querySelector('.edu-tutor__result');
		var startButton = root.querySelector('.edu-tutor__start');
		var nameInput = root.querySelector('input[name="student_name"]');
		var groupInput = root.querySelector('input[name="student_group"]');
		var gateError = gate ? gate.querySelector('.edu-tutor__error') : null;
		var submitError = form ? form.querySelector('.edu-tutor__error') : null;
		var changeButton = root.querySelector('[data-change-student]');
		var stored = loadStudent();
		var isLoggedIn = root.getAttribute('data-logged-in') === '1';
		var profileName = (root.getAttribute('data-profile-name') || '').trim();
		var profileGroup = (root.getAttribute('data-profile-group') || '').trim();

		if (isLoggedIn) {
			if (nameInput && profileName) {
				nameInput.value = profileName;
			}

			if (groupInput && profileGroup) {
				groupInput.value = profileGroup;
			}
		} else if (stored && nameInput && groupInput) {
			nameInput.value = stored.name;
			groupInput.value = stored.group;
		}

		if (nameInput && gateError) {
			nameInput.addEventListener('input', function () {
				hideError(gateError);
			});
		}

		if (groupInput && gateError) {
			groupInput.addEventListener('input', function () {
				hideError(gateError);
			});
		}

		if (startButton) {
			startButton.addEventListener('click', function () {
				var name = nameInput ? nameInput.value.trim() : '';
				var group = groupInput ? groupInput.value.trim() : '';

				if (!name || !group) {
					showError(gateError, (config.strings && config.strings.required) || 'Заполните ФИО и номер группы.');
					if (!name && nameInput) {
						nameInput.focus();
					} else if (groupInput) {
						groupInput.focus();
					}
					return;
				}

				if (!isLoggedIn) {
					saveStudent(name, group);
				}

				if (gate) {
					gate.hidden = true;
				}

				if (form) {
					form.hidden = false;
					var nameTarget = form.querySelector('[data-student-name]');
					var groupTarget = form.querySelector('[data-student-group]');
					if (nameTarget) {
						nameTarget.textContent = name;
					}
					if (groupTarget) {
						groupTarget.textContent = group;
					}
					form.scrollIntoView({ behavior: 'smooth', block: 'start' });
				}
			});
		}

		if (changeButton) {
			changeButton.addEventListener('click', function () {
				if (form) {
					form.hidden = true;
				}
				if (gate) {
					gate.hidden = false;
					gate.scrollIntoView({ behavior: 'smooth', block: 'start' });
				}
			});
		}

		if (form) {
			form.addEventListener('submit', function (event) {
				event.preventDefault();

				hideError(submitError);

				var answers = {};
				var tasks = root.querySelectorAll('.edu-tutor__task');
				var unanswered = [];

				tasks.forEach(function (task) {
					task.classList.remove('is-unanswered');
					var checked = task.querySelector('input[type="radio"]:checked');
					var taskId = task.getAttribute('data-task-id');

					if (!checked) {
						unanswered.push(task);
					} else if (taskId) {
						answers[taskId] = checked.value;
					}
				});

				if (unanswered.length > 0) {
					showError(
						submitError,
						((config.strings && config.strings.unanswered) || 'Ответьте на все задания перед проверкой.') +
						' Не отвечено: ' + unanswered.length + '.'
					);
					unanswered.forEach(function (task) {
						task.classList.add('is-unanswered');
					});
					unanswered[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
					return;
				}

				var submitButton = form.querySelector('.edu-tutor__submit-button');
				var originalText = submitButton ? submitButton.textContent : '';

				if (submitButton) {
					submitButton.disabled = true;
					submitButton.textContent = (config.strings && config.strings.submitting) || 'Проверяем ответы…';
				}

				var body = new FormData();
				body.append('action', 'edu_tutor_submit');
				body.append('nonce', root.getAttribute('data-nonce') || config.nonce || '');
				body.append('course', root.getAttribute('data-course') || '');
				body.append('lesson', root.getAttribute('data-lesson') || '');
				body.append('student_name', nameInput ? nameInput.value.trim() : '');
				body.append('student_group', groupInput ? groupInput.value.trim() : '');
				body.append('answers', JSON.stringify(answers));

				var honeypot = form.querySelector('.edu-tutor__hp');
				body.append('edu_hp', honeypot ? honeypot.value : '');

				window.fetch(config.ajaxUrl, {
					method: 'POST',
					credentials: 'same-origin',
					body: body
				})
					.then(function (response) {
						return response.json().catch(function () {
							throw new Error((config.strings && config.strings.error) || 'Не удалось отправить ответы.');
						});
					})
					.then(function (response) {
						if (!response || !response.success) {
							var message = response && response.data && response.data.message
								? response.data.message
								: ((config.strings && config.strings.error) || 'Не удалось отправить ответы.');
							throw new Error(message);
						}

						renderResult(root, response.data);
					})
					.catch(function (error) {
						showError(submitError, error.message || ((config.strings && config.strings.networkError) || 'Ошибка сети.'));
					})
					.finally(function () {
						if (submitButton) {
							submitButton.disabled = false;
							submitButton.textContent = originalText;
						}
					});
			});
		}

		if (result) {
			result.addEventListener('click', function (event) {
				if (event.target.closest('[data-retry]')) {
					resetTutor(root);
				}
			});
		}
	}

	function boot() {
		document.querySelectorAll('.edu-tutor').forEach(initTutor);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
