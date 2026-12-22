/**
 * Интерактивные элементы темы учебного портала.
 */
(function () {
	'use strict';

	var header = document.querySelector('.site-header');
	var toggle = document.querySelector('.nav-toggle');
	var nav = document.getElementById('site-nav');

	if (toggle && nav) {
		var closeNav = function () {
			nav.classList.remove('is-open');
			toggle.setAttribute('aria-expanded', 'false');
			document.body.classList.remove('nav-is-open');
		};

		toggle.addEventListener('click', function () {
			var isOpen = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
			document.body.classList.toggle('nav-is-open', isOpen);
		});

		nav.addEventListener('click', function (event) {
			if (event.target.closest('a')) {
				closeNav();
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && nav.classList.contains('is-open')) {
				closeNav();
				toggle.focus();
			}
		});

		document.addEventListener('click', function (event) {
			if (nav.classList.contains('is-open') && !event.target.closest('.site-header')) {
				closeNav();
			}
		});

		window.addEventListener('resize', function () {
			if (window.innerWidth > 960 && nav.classList.contains('is-open')) {
				closeNav();
			}
		});
	}

	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 8);
		};

		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}

	document.querySelectorAll('[data-copy]').forEach(function (button) {
		button.addEventListener('click', function () {
			var block = button.closest('.code-example');
			var code = block ? block.querySelector('pre code') : null;

			if (!code) {
				return;
			}

			var text = code.textContent || '';
			var original = button.textContent;

			var done = function () {
				button.textContent = 'Скопировано';
				button.classList.add('is-copied');
				window.setTimeout(function () {
					button.textContent = original;
					button.classList.remove('is-copied');
				}, 1800);
			};

			if (navigator.clipboard && window.isSecureContext) {
				navigator.clipboard.writeText(text).then(done).catch(function () {
					button.textContent = 'Не удалось';
				});
				return;
			}

			var area = document.createElement('textarea');
			area.value = text;
			area.setAttribute('readonly', 'readonly');
			area.style.position = 'fixed';
			area.style.opacity = '0';
			document.body.appendChild(area);
			area.select();

			try {
				document.execCommand('copy');
				done();
			} catch (error) {
				button.textContent = 'Не удалось';
			}

			document.body.removeChild(area);
		});
	});

	/**
	 * Экранирование текста для вставки в HTML.
	 *
	 * @param {string} value Текст.
	 * @return {string}
	 */
	function escapeHTML(value) {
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

	/**
	 * Подсветка одного тега.
	 *
	 * @param {string} tag Фрагмент от < до >.
	 * @return {string}
	 */
	function highlightTag(tag) {
		if (/^<!\s*doctype/i.test(tag)) {
			return '<span class="tok-doctype">' + escapeHTML(tag) + '</span>';
		}

		var match = tag.match(/^(<\s*\/?\s*)([a-zA-Z][\w:-]*)/);

		if (!match) {
			return '<span class="tok-punct">' + escapeHTML(tag) + '</span>';
		}

		var output = '<span class="tok-punct">' + escapeHTML(match[1]) + '</span>';
		output += '<span class="tok-tag">' + escapeHTML(match[2]) + '</span>';

		var rest = tag.slice(match[0].length);
		var attributePattern = /([^\s=\/>]+)(\s*=\s*)("[^"]*"|'[^']*'|[^\s>]+)?/g;
		var lastIndex = 0;
		var attribute;

		while ((attribute = attributePattern.exec(rest))) {
			output += escapeHTML(rest.slice(lastIndex, attribute.index));
			output += '<span class="tok-attr">' + escapeHTML(attribute[1]) + '</span>';

			if (attribute[2]) {
				output += '<span class="tok-punct">' + escapeHTML(attribute[2]) + '</span>';
			}

			if (attribute[3]) {
				output += '<span class="tok-string">' + escapeHTML(attribute[3]) + '</span>';
			}

			lastIndex = attribute.index + attribute[0].length;
		}

		output += escapeHTML(rest.slice(lastIndex));

		return output;
	}

	/**
	 * Подсветка HTML-кода.
	 *
	 * @param {string} source Исходный текст.
	 * @return {string}
	 */
	function highlightHTML(source) {
		var output = '';
		var index = 0;

		while (index < source.length) {
			var tagStart = source.indexOf('<', index);

			if (tagStart === -1) {
				output += escapeHTML(source.slice(index));
				break;
			}

			output += escapeHTML(source.slice(index, tagStart));

			if (source.slice(tagStart, tagStart + 4) === '<!--') {
				var commentEnd = source.indexOf('-->', tagStart + 4);
				var end = commentEnd === -1 ? source.length : commentEnd + 3;
				output += '<span class="tok-comment">' + escapeHTML(source.slice(tagStart, end)) + '</span>';
				index = end;
				continue;
			}

			var quote = null;
			var position = tagStart + 1;
			var tagEnd = -1;

			for (; position < source.length; position++) {
				var character = source.charAt(position);

				if (quote) {
					if (character === quote) {
						quote = null;
					}
				} else if (character === '"' || character === "'") {
					quote = character;
				} else if (character === '>') {
					tagEnd = position;
					break;
				}
			}

			if (tagEnd === -1) {
				output += escapeHTML(source.slice(tagStart));
				break;
			}

			output += highlightTag(source.slice(tagStart, tagEnd + 1));
			index = tagEnd + 1;
		}

		return output;
	}

	/**
	 * Подсветка фрагмента CSS без комментариев и строк.
	 *
	 * @param {string} chunk Фрагмент.
	 * @return {string}
	 */
	function highlightCSSChunk(chunk) {
		var html = escapeHTML(chunk);

		html = html.replace(/(^|[;{}]\s*)([a-zA-Z-]+)(\s*:)/g, function (all, before, property, colon) {
			return before + '<span class="tok-prop">' + property + '</span>' + colon;
		});

		html = html.replace(/(#[0-9a-fA-F]{3,8})\b/g, '<span class="tok-value">$1</span>');

		return html;
	}

	/**
	 * Подсветка CSS-кода.
	 *
	 * @param {string} source Исходный текст.
	 * @return {string}
	 */
	function highlightCSS(source) {
		var output = '';
		var index = 0;

		while (index < source.length) {
			if (source.slice(index, index + 2) === '/*') {
				var commentEnd = source.indexOf('*/', index + 2);
				var end = commentEnd === -1 ? source.length : commentEnd + 2;
				output += '<span class="tok-comment">' + escapeHTML(source.slice(index, end)) + '</span>';
				index = end;
				continue;
			}

			var character = source.charAt(index);

			if (character === '"' || character === "'") {
				var quote = character;
				var position = index + 1;

				while (position < source.length) {
					if (source.charAt(position) === '\\') {
						position += 2;
						continue;
					}

					if (source.charAt(position) === quote) {
						position++;
						break;
					}

					position++;
				}

				output += '<span class="tok-string">' + escapeHTML(source.slice(index, position)) + '</span>';
				index = position;
				continue;
			}

			var next = index;

			while (next < source.length) {
				if (source.slice(next, next + 2) === '/*' || source.charAt(next) === '"' || source.charAt(next) === "'") {
					break;
				}

				next++;
			}

			output += highlightCSSChunk(source.slice(index, next));
			index = next;
		}

		return output;
	}

	/**
	 * Применяет подсветку ко всем примерам кода.
	 *
	 * @return void
	 */
	function highlightCodeExamples() {
		document.querySelectorAll('.code-example pre code').forEach(function (code) {
			if (code.dataset.highlighted === '1') {
				return;
			}

			var block = code.closest('.code-example');
			var language = block ? (block.getAttribute('data-lang') || 'html') : 'html';
			var source = code.textContent || '';
			var highlighted;

			if (language === 'css') {
				highlighted = highlightCSS(source);
			} else if (language === 'text') {
				highlighted = escapeHTML(source);
			} else {
				highlighted = highlightHTML(source);
			}

			code.innerHTML = highlighted;
			code.dataset.highlighted = '1';
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', highlightCodeExamples);
	} else {
		highlightCodeExamples();
	}
})();
