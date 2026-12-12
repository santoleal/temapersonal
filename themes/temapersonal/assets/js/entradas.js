/**
 * Entradas (single post):
 * - Índice automático desde h2/h3 del contenido (si hay ≥3), con scrollspy.
 * - Botón "Copiar" en los bloques <pre>.
 * - Resaltado de sintaxis si highlight.js está cargado.
 */
(function () {
	'use strict';

	function initToc() {
		var toc = document.querySelector('.entradas__toc');
		var contenido = document.querySelector('.entradas');
		if (!toc || !contenido) {
			return;
		}

		var headings = Array.prototype.filter.call(
			contenido.querySelectorAll('h2, h3'),
			function (h) {
				return !h.classList.contains('screen-reader-text');
			}
		);
		if (headings.length < 3) {
			return;
		}

		// Ids únicos para las anclas.
		var usados = {};
		headings.forEach(function (h) {
			var base = (h.textContent || '')
				.toLowerCase()
				.normalize('NFD')
				.replace(/[\u0300-\u036f]/g, '')
				.replace(/[^a-z0-9]+/g, '-')
				.replace(/^-+|-+$/g, '') || 'seccion';
			var id = base;
			var n = 2;
			while (usados[id] || document.getElementById(id)) {
				id = base + '-' + n++;
			}
			usados[id] = true;
			h.id = id;
		});

		var lista = document.createElement('ol');
		headings.forEach(function (h) {
			var li = document.createElement('li');
			li.className = 'entradas__toc-item entradas__toc-item--' + h.tagName.toLowerCase();
			var a = document.createElement('a');
			a.href = '#' + h.id;
			a.textContent = h.textContent;
			li.appendChild(a);
			lista.appendChild(li);
		});

		var titulo = document.createElement('span');
		titulo.className = 'entradas__toc-titulo';
		titulo.textContent = 'Índice';
		toc.appendChild(titulo);
		toc.appendChild(lista);
		toc.removeAttribute('hidden');

		// Scrollspy: resalta el enlace de la sección visible.
		if ('IntersectionObserver' in window) {
			var actual = null;
			var observer = new IntersectionObserver(
				function (entries) {
					entries.forEach(function (e) {
						if (!e.isIntersecting) {
							return;
						}
						if (actual) {
							actual.classList.remove('is-active');
						}
						actual = toc.querySelector('a[href="#' + e.target.id + '"]');
						if (actual) {
							actual.classList.add('is-active');
						}
					});
				},
				{ rootMargin: '-20% 0px -70% 0px' }
			);
			headings.forEach(function (h) {
				observer.observe(h);
			});
		}
	}

	function textoDelPre(pre) {
		// Clona para no incluir el texto del botón Copiar.
		var clone = pre.cloneNode(true);
		var btn = clone.querySelector('.entradas__copiar');
		if (btn && btn.parentNode) {
			btn.parentNode.removeChild(btn);
		}
		return clone.textContent;
	}

	function initCopiar() {
		var bloques = document.querySelectorAll('.entradas pre');
		Array.prototype.forEach.call(bloques, function (pre) {
			var boton = document.createElement('button');
			boton.type = 'button';
			boton.className = 'entradas__copiar';
			boton.textContent = 'Copiar';
			boton.addEventListener('click', function () {
				var texto = textoDelPre(pre);
				var listo = function () {
					boton.textContent = '¡Copiado!';
					setTimeout(function () {
						boton.textContent = 'Copiar';
					}, 2000);
				};
				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(texto).then(listo);
				} else {
					var ta = document.createElement('textarea');
					ta.value = texto;
					document.body.appendChild(ta);
					ta.select();
					document.execCommand('copy');
					document.body.removeChild(ta);
					listo();
				}
			});
			pre.appendChild(boton);
		});
	}

	function initResaltado() {
		if (window.hljs && typeof window.hljs.highlightAll === 'function') {
			window.hljs.highlightAll();
		}
	}

	function init() {
		initToc();
		initCopiar();
		initResaltado();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
