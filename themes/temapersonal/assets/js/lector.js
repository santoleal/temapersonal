/**
 * Lector (single post): contenido en slides horizontales tipo diario.
 * - Parte el contenido por cantidad de caracteres, en frontera de bloque.
 * - Índice de libro con scrollspy, progreso, contador y navegación.
 * - Móvil: el índice colapsa en el botón "☰ Índice".
 */
(function () {
	'use strict';

	/* ===== Configuración ===== */
	var LIMITE = 1900; // caracteres aproximados por slide (ajustable)

	function init() {
		var lector = document.getElementById('lector');
		var fuente = document.getElementById('lector-fuente');
		var visor = document.getElementById('lector-visor');
		var lista = document.getElementById('lector-indice-lista');
		var indice = document.getElementById('lector-indice');
		var progreso = document.getElementById('lector-progreso');
		var contador = document.getElementById('lector-contador');
		var btnAnt = document.getElementById('lector-ant');
		var btnSig = document.getElementById('lector-sig');
		var nav = document.getElementById('lector-nav');
		var toggle = document.getElementById('lector-toggle');

		if (!lector || !fuente || !visor) {
			return;
		}

		// Sin contenido: oculta el modo lector por completo.
		if (!fuente.children.length) {
			lector.classList.add('lector--vacio');
			return;
		}

		function esEncabezado(el) { return /^H[1-6]$/.test(el.tagName); }

		function slug(texto) {
			return (texto || '')
				.toLowerCase()
				.normalize('NFD')
				.replace(/[\u0300-\u036f]/g, '')
				.replace(/[^a-z0-9]+/g, '-')
				.replace(/^-+|-+$/g, '') || 'seccion';
		}

		/* ===== 1. Partir por cantidad de caracteres =====
		   Corta siempre en frontera de bloque; nunca parte un párrafo.
		   Regla anti-huérfanos: un encabezado no cierra una slide. */
		var bloques = Array.prototype.slice.call(fuente.children);
		var grupos = [];
		var actual = [];
		var chars = 0;

		function cerrarSlide() {
			if (!actual.length) { return; }
			var ultimo = actual[actual.length - 1];
			if (actual.length > 1 && esEncabezado(ultimo)) {
				// Encabezado huérfano al final: pasa al inicio de la próxima slide.
				actual.pop();
				grupos.push(actual);
				actual = [ultimo];
				chars = ultimo.textContent.length;
			} else {
				grupos.push(actual);
				actual = [];
				chars = 0;
			}
		}

		bloques.forEach(function (bloque) {
			var len = (bloque.textContent || '').length;
			var hayContenido = actual.some(function (b) { return !esEncabezado(b); });
			if (actual.length && hayContenido && chars + len > LIMITE) {
				cerrarSlide();
			}
			actual.push(bloque);
			chars += len;
		});
		if (actual.length) { grupos.push(actual); }

		/* ===== 2. Render de slides ===== */
		var slides = grupos.map(function (grupo, i) {
			var seccion = document.createElement('section');
			seccion.className = 'lector__slide';
			seccion.dataset.idx = String(i);
			var contenido = document.createElement('div');
			contenido.className = 'lector__contenido';
			grupo.forEach(function (b) { contenido.appendChild(b); });
			seccion.appendChild(contenido);
			visor.appendChild(seccion);
			return seccion;
		});
		fuente.parentNode.removeChild(fuente);

		/* ===== 3. Encabezados + índice ===== */
		var encabezados = [];
		var usados = {};
		slides.forEach(function (slide, i) {
			Array.prototype.forEach.call(slide.querySelectorAll('h2, h3'), function (h) {
				var base = slug(h.textContent);
				var id = base;
				var n = 2;
				while (usados[id] || document.getElementById(id)) { id = base + '-' + n++; }
				usados[id] = true;
				h.id = id;
				encabezados.push({ el: h, slide: i, nivel: h.tagName.toLowerCase() });
			});
		});

		if (encabezados.length) {
			encabezados.forEach(function (item) {
				var li = document.createElement('li');
				li.className = item.nivel;
				var a = document.createElement('a');
				a.href = '#' + item.el.id;
				a.dataset.slide = String(item.slide);
				a.dataset.target = item.el.id;

				var txt = document.createElement('span');
				txt.className = 'txt';
				txt.textContent = item.el.textContent;

				var puntos = document.createElement('span');
				puntos.className = 'puntos';

				var num = document.createElement('span');
				num.className = 'num';
				num.textContent = String(item.slide + 1);

				a.appendChild(txt);
				a.appendChild(puntos);
				a.appendChild(num);
				li.appendChild(a);
				lista.appendChild(li);
			});
		} else {
			lector.classList.add('lector--sin-indice');
			indice.setAttribute('hidden', '');
			toggle.setAttribute('hidden', '');
		}

		/* ===== 4. Estado: progreso, contador, botones ===== */
		var actualIdx = 0;
		var total = slides.length;

		function activar(i) {
			actualIdx = i;
			contador.textContent = (i + 1) + ' / ' + total;
			progreso.style.width = ((i + 1) / total * 100) + '%';
			btnAnt.disabled = (i === 0);
			btnSig.disabled = (i === total - 1);
		}

		if (total < 2) {
			nav.setAttribute('hidden', '');
			progreso.parentNode.setAttribute('hidden', '');
		}
		activar(0);

		function irA(i) {
			i = Math.max(0, Math.min(i, total - 1));
			visor.scrollTo({ left: i * visor.clientWidth, behavior: 'smooth' });
		}

		/* ===== 5. Observadores ===== */
		if ('IntersectionObserver' in window) {
			// Slide visible → progreso + contador
			var obsSlide = new IntersectionObserver(function (entries) {
				entries.forEach(function (e) {
					if (e.isIntersecting && e.intersectionRatio >= 0.5) {
						activar(Number(e.target.dataset.idx));
					}
				});
			}, { root: visor, threshold: [0.5] });
			slides.forEach(function (s) { obsSlide.observe(s); });

			// Encabezados visibles → primer item en orden de documento.
			// Se mantiene un conjunto de visibles: la banda es ancha porque las
			// slides no hacen scroll vertical salvo que el contenido desborde.
			var visibles = new Set();
			var suprimirHasta = 0;

			function marcarActivo(id) {
				var previo = lista.querySelector('a.is-active');
				if (previo && previo.dataset.target === id) { return; }
				if (previo) { previo.classList.remove('is-active'); }
				var a = lista.querySelector('a[data-target="' + id + '"]');
				if (a) { a.classList.add('is-active'); }
			}

			var obsHead = new IntersectionObserver(function (entries) {
				entries.forEach(function (e) {
					if (e.isIntersecting) {
						visibles.add(e.target);
					} else {
						visibles.delete(e.target);
					}
				});
				if (Date.now() < suprimirHasta) { return; }
				for (var i = 0; i < encabezados.length; i++) {
					if (visibles.has(encabezados[i].el)) {
						marcarActivo(encabezados[i].el.id);
						break;
					}
				}
			}, { root: visor, rootMargin: '-8% 0px -15% 0px' });
			encabezados.forEach(function (item) { obsHead.observe(item.el); });

			// Exponer para el click del índice (suprime la actualización 800ms).
			lector._suprimirToc = function (ms) { suprimirHasta = Date.now() + ms; };
		}

		/* ===== 6. Controles ===== */
		btnAnt.addEventListener('click', function () { irA(actualIdx - 1); });
		btnSig.addEventListener('click', function () { irA(actualIdx + 1); });

		document.addEventListener('keydown', function (e) {
			if (e.altKey || e.ctrlKey || e.metaKey || e.shiftKey) { return; }
			var t = e.target;
			if (t && /^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName)) { return; }
			if (t && t.isContentEditable) { return; }
			if (e.key === 'ArrowRight') { e.preventDefault(); irA(actualIdx + 1); }
			if (e.key === 'ArrowLeft') { e.preventDefault(); irA(actualIdx - 1); }
		});

		lista.addEventListener('click', function (e) {
			var a = e.target.closest('a');
			if (!a) { return; }
			e.preventDefault();
			var idx = Number(a.dataset.slide);
			irA(idx);

			var target = document.getElementById(a.dataset.target);
			if (target) {
				var slide = slides[idx];
				setTimeout(function () {
					var top = target.offsetTop;
					var sTop = slide.scrollTop;
					var sH = slide.clientHeight;
					if (top < sTop + 40 || top > sTop + sH - 90) {
						slide.scrollTo({ top: Math.max(0, top - 28), behavior: 'smooth' });
					}
				}, 350);
			}

			var previo = lista.querySelector('a.is-active');
			if (previo) { previo.classList.remove('is-active'); }
			a.classList.add('is-active');
			if (lector._suprimirToc) { lector._suprimirToc(800); }

			if (window.matchMedia('(max-width: 767.98px)').matches) {
				indice.classList.remove('lector__indice--abierto');
				toggle.setAttribute('aria-expanded', 'false');
			}
		});

		/* ===== 7. Toggle del índice en móvil ===== */
		toggle.addEventListener('click', function () {
			var abierto = indice.classList.toggle('lector__indice--abierto');
			toggle.setAttribute('aria-expanded', abierto ? 'true' : 'false');
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
