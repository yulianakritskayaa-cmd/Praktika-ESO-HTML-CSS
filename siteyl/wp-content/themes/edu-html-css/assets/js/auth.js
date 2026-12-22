/**
 * Переключение вкладок входа/регистрации и показ пароля.
 */
(function () {
	'use strict';

	var tabs = document.querySelectorAll('[data-auth-tab]');
	var panels = document.querySelectorAll('[data-auth-panel]');

	function activate(mode, updateUrl) {
		tabs.forEach(function (tab) {
			var active = tab.getAttribute('data-auth-tab') === mode;
			tab.classList.toggle('is-active', active);
			tab.setAttribute('aria-selected', active ? 'true' : 'false');
		});

		panels.forEach(function (panel) {
			panel.hidden = panel.getAttribute('data-auth-panel') !== mode;
		});

		if (updateUrl && window.history && window.history.replaceState) {
			var url = new URL(window.location.href);
			url.searchParams.set('auth', mode);

			if (url.searchParams.has('edu_auth_error')) {
				url.searchParams.delete('edu_auth_error');
			}

			window.history.replaceState({}, '', url.toString());
		}

		var panel = document.querySelector('[data-auth-panel="' + mode + '"]');

		if (panel) {
			var firstField = panel.querySelector('input:not([type="hidden"]):not(.auth-hp)');

			if (firstField) {
				firstField.focus({ preventScroll: true });
			}
		}
	}

	tabs.forEach(function (tab) {
		tab.addEventListener('click', function (event) {
			var mode = tab.getAttribute('data-auth-tab');

			if (!mode) {
				return;
			}

			event.preventDefault();
			activate(mode, true);
		});
	});

	document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
		button.addEventListener('click', function () {
			var inputId = button.getAttribute('aria-controls');
			var input = inputId ? document.getElementById(inputId) : null;

			if (!input) {
				return;
			}

			var show = input.getAttribute('type') === 'password';
			input.setAttribute('type', show ? 'text' : 'password');
			button.setAttribute('aria-pressed', show ? 'true' : 'false');
			button.textContent = show ? 'Скрыть' : 'Показать';
			input.focus({ preventScroll: true });
		});
	});
})();
