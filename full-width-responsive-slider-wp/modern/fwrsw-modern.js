/*!
 * Full Width Slider – Modern engine (no dependencies)
 * Slide/fade effects, endless loop, swipe, keyboard, autoplay with pause on hover/focus/off-screen.
 */
(function () {
	'use strict';

	var reduceMotion = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

	function wrap(i, n) {
		return ((i % n) + n) % n;
	}

	function Slider(root) {
		this.root = root;
		this.vp = root.querySelector('.fwrsw-m__viewport');
		this.slides = Array.prototype.filter.call(this.vp.children, function (el) {
			return el.classList.contains('fwrsw-m__slide');
		});
		this.n = this.slides.length;
		this.i = 0;
		this.effect = root.getAttribute('data-effect') === 'fade' ? 'fade' : 'slide';
		this.speed = reduceMotion ? 0 : (parseInt(root.getAttribute('data-speed'), 10) || 0);
		this.ease = (window.getComputedStyle(root).getPropertyValue('--fwrsw-ease') || '').trim() || 'ease-out';
		this.autoplay = root.getAttribute('data-autoplay') === '1' && !reduceMotion;
		this.interval = Math.max(1000, parseInt(root.getAttribute('data-interval'), 10) || 5000);
		this.dragEnabled = root.getAttribute('data-drag') === '1';
		this.pauseHover = root.getAttribute('data-pause-hover') === '1';
		this.dots = Array.prototype.slice.call(root.querySelectorAll('.fwrsw-m__dot'));
		this.stripes = reduceMotion ? null : root.querySelector('.fwrsw-m__stripes');
		this.anim = null;
		this.timer = null;
		this.paused = { hover: false, focus: false, hidden: false, offscreen: false, drag: false };

		if (reduceMotion) {
			root.style.setProperty('--fwrsw-speed', '0ms');
		}

		this.slides.forEach(function (slide) {
			var img = slide.querySelector('img');
			if (img) {
				img.draggable = false;
			}
		});

		if (this.n < 2) {
			this.warm(0);
			return;
		}

		this.bind();
		this.warmNeighbours();
		this.schedule();
	}

	Slider.prototype.slideImg = function (idx) {
		var s = this.slides[wrap(idx, this.n)];
		return s ? s.querySelector('img') : null;
	};

	/* Swap deferred sources in. Slides after the first carry data-src so they never compete with the hero image. */
	Slider.prototype.warm = function (idx) {
		var img = this.slideImg(idx);
		if (!img) {
			return;
		}
		// Phone image (<picture><source data-srcset>) is swapped in together with the main image.
		var pic = img.parentNode && img.parentNode.tagName === 'PICTURE' ? img.parentNode : null;
		if (pic) {
			Array.prototype.forEach.call(pic.querySelectorAll('source[data-srcset]'), function (src) {
				src.setAttribute('srcset', src.getAttribute('data-srcset'));
				src.removeAttribute('data-srcset');
			});
		}
		if (img.getAttribute('data-srcset')) {
			img.setAttribute('srcset', img.getAttribute('data-srcset'));
			img.removeAttribute('data-srcset');
		}
		if (img.getAttribute('data-src')) {
			img.setAttribute('src', img.getAttribute('data-src'));
			img.removeAttribute('data-src');
		}
		if (img.loading === 'lazy') {
			img.loading = 'eager';
		}
	};

	Slider.prototype.warmNeighbours = function () {
		var self = this;
		var go = function () {
			self.warm(self.i + 1);
			self.warm(self.i - 1);
		};
		if (document.readyState === 'complete') {
			go();
		} else {
			window.addEventListener('load', go, { once: true });
		}
	};

	Slider.prototype.bind = function () {
		var self = this;
		var root = this.root;

		var prev = root.querySelector('.fwrsw-m__arrow--prev');
		var next = root.querySelector('.fwrsw-m__arrow--next');
		if (prev) {
			prev.addEventListener('click', function () { self.go(self.i - 1, -1); });
		}
		if (next) {
			next.addEventListener('click', function () { self.go(self.i + 1, 1); });
		}

		this.dots.forEach(function (dot) {
			dot.addEventListener('click', function () {
				var t = parseInt(dot.getAttribute('data-index'), 10) || 0;
				if (t !== self.i) {
					self.go(t, t > self.i ? 1 : -1);
				}
			});
		});

		var dotsWrap = root.querySelector('.fwrsw-m__dots.has-preview');
		if (dotsWrap) {
			var loadThumbs = function () {
				Array.prototype.forEach.call(dotsWrap.querySelectorAll('.fwrsw-m__thumb[data-bg]'), function (t) {
					t.style.backgroundImage = 'url("' + t.getAttribute('data-bg').replace(/"/g, '%22') + '")';
					t.removeAttribute('data-bg');
				});
				dotsWrap.removeEventListener('pointerenter', loadThumbs);
				dotsWrap.removeEventListener('focusin', loadThumbs);
			};
			dotsWrap.addEventListener('pointerenter', loadThumbs);
			dotsWrap.addEventListener('focusin', loadThumbs);
		}

		root.addEventListener('keydown', function (e) {
			var tag = (e.target && e.target.tagName) || '';
			if (/INPUT|TEXTAREA|SELECT/.test(tag)) {
				return;
			}
			if (e.key === 'ArrowLeft') {
				e.preventDefault();
				self.go(self.i - 1, -1);
			} else if (e.key === 'ArrowRight') {
				e.preventDefault();
				self.go(self.i + 1, 1);
			}
		});

		if (this.autoplay) {
			if (this.pauseHover) {
				root.addEventListener('mouseenter', function () { self.pause('hover', true); });
				root.addEventListener('mouseleave', function () { self.pause('hover', false); });
			}
			root.addEventListener('focusin', function () { self.pause('focus', true); });
			root.addEventListener('focusout', function (e) {
				if (!root.contains(e.relatedTarget)) {
					self.pause('focus', false);
				}
			});
			document.addEventListener('visibilitychange', function () {
				self.pause('hidden', document.hidden);
			});
			if ('IntersectionObserver' in window) {
				new IntersectionObserver(function (entries) {
					self.pause('offscreen', !entries[0].isIntersecting);
				}, { threshold: 0.2 }).observe(root);
			}
		}

		if (this.dragEnabled) {
			this.bindDrag();
		}
	};

	Slider.prototype.pause = function (reason, on) {
		this.paused[reason] = on;
		this.schedule();
	};

	Slider.prototype.schedule = function () {
		var self = this;
		clearTimeout(this.timer);
		this.timer = null;
		this.root.classList.remove('is-running');
		if (!this.autoplay) {
			return;
		}
		for (var k in this.paused) {
			if (this.paused[k]) {
				return;
			}
		}
		// Restart the pager's progress bar so it fills in step with the autoplay timer.
		void this.root.offsetWidth;
		this.root.classList.add('is-running');
		this.timer = setTimeout(function () {
			self.go(self.i + 1, 1);
		}, this.interval);
	};

	Slider.prototype.setAnim = function (el, on) {
		el.classList.toggle('fwrsw-anim', !!on);
		// Also set inline with !important: theme and page-builder rules (Divi, for one) can then never replace
		// the slider's own speed and easing.
		if (on && this.speed > 0) {
			el.style.setProperty('transition', this.effect === 'fade' ? 'opacity ' + this.speed + 'ms ease' : 'transform ' + this.speed + 'ms ' + this.ease, 'important');
		} else {
			// Positioning without animation (start positions, dragging) must be instant whatever the theme says.
			el.style.setProperty('transition', 'none', 'important');
		}
	};

	/* Jump any running transition to its end state so rapid clicks are never dropped. */
	Slider.prototype.finish = function () {
		if (!this.anim) {
			return;
		}
		var a = this.anim;
		clearTimeout(a.timer);
		this.anim = null;

		a.from.classList.remove('is-leaving', 'is-entering');
		[a.from, a.to].forEach(function (el) {
			el.classList.remove('fwrsw-anim');
			el.style.setProperty('transition', 'none', 'important');
			el.style.transform = '';
			el.style.opacity = '';
		});
		a.to.classList.remove('is-entering');
	};

	Slider.prototype.updateState = function (target) {
		var self = this;
		this.i = target;
		this.slides.forEach(function (s, idx) {
			var focusables = s.querySelectorAll('a.fwrsw-m__link, a.fwrsw-m__btn');
			if (idx === target) {
				s.removeAttribute('aria-hidden');
			} else {
				s.setAttribute('aria-hidden', 'true');
			}
			Array.prototype.forEach.call(focusables, function (el) {
				if (idx === target) {
					el.removeAttribute('tabindex');
				} else {
					el.setAttribute('tabindex', '-1');
				}
			});
		});
		this.dots.forEach(function (d, idx) {
			if (idx === target) {
				d.setAttribute('aria-current', 'true');
			} else {
				d.removeAttribute('aria-current');
			}
		});
		this.warm(target);
		setTimeout(function () {
			self.warm(target + 1);
			self.warm(target - 1);
		}, 50);
	};

	/* from/to are already positioned (either freshly prepared or mid-drag); animate to the end state. */
	Slider.prototype.run = function (from, to, dir) {
		var self = this;

		if (this.stripes) {
			this.playStripes();
		}

		this.setAnim(from, true);
		this.setAnim(to, true);

		from.classList.remove('is-active');
		from.classList.add('is-leaving');
		to.classList.remove('is-entering');
		to.classList.add('is-active');

		if (this.effect === 'fade') {
			to.style.opacity = '1';
		} else {
			to.style.transform = 'translate3d(0,0,0)';
			from.style.transform = 'translate3d(' + (-dir * 100) + '%,0,0)';
		}

		this.anim = {
			from: from,
			to: to,
			timer: setTimeout(function () { self.finish(); }, this.speed + 60)
		};
	};

	/* Black stripes. The animation is also set inline with !important so theme and page-builder rules
	   (Divi, for one) can never remove or retime it. */
	Slider.prototype.playStripes = function () {
		var st = this.stripes, dur = this.speed + 400;
		var bars = st.querySelectorAll('i');
		st.classList.remove('is-play');
		Array.prototype.forEach.call(bars, function (b) { b.style.removeProperty('animation'); });
		void st.offsetWidth;
		st.classList.add('is-play');
		Array.prototype.forEach.call(bars, function (b, k) {
			b.style.setProperty('background', 'rgba(0, 0, 0, 0.5)', 'important');
			b.style.setProperty('transform-origin', k % 2 ? 'bottom center' : 'top center', 'important');
			b.style.setProperty('animation', 'fwrsw-stripe ' + dur + 'ms ease-in-out ' + (k * 30) + 'ms both', 'important');
		});
	};

	Slider.prototype.prepare = function (el, dir) {
		this.setAnim(el, false);
		el.classList.add('is-entering');
		if (this.effect === 'fade') {
			el.style.opacity = '0';
		} else {
			el.style.transform = 'translate3d(' + (dir * 100) + '%,0,0)';
		}
		void el.offsetWidth; // commit start position before transitioning
	};

	Slider.prototype.go = function (target, dir) {
		if (this.n < 2) {
			return;
		}
		target = wrap(target, this.n);
		if (target === this.i) {
			return;
		}
		this.finish();

		dir = dir || (target > this.i ? 1 : -1);
		var from = this.slides[this.i];
		var to = this.slides[target];

		this.warm(target);
		this.prepare(to, dir);
		this.run(from, to, dir);
		this.updateState(target);
		this.schedule();
	};

	Slider.prototype.bindDrag = function () {
		var self = this;
		var vp = this.vp;
		var st = null;

		function neighbourFor(dx) {
			return self.slides[wrap(self.i + (dx < 0 ? 1 : -1), self.n)];
		}

		function resetPeek(el) {
			if (el && el !== self.slides[self.i]) {
				el.classList.remove('is-entering');
				el.style.transform = '';
			}
		}

		// A drag must never also count as a click on a slide link.
		vp.addEventListener('click', function (e) {
			if (self.suppressClick) {
				e.preventDefault();
				e.stopPropagation();
				self.suppressClick = false;
			}
		}, true);

		vp.addEventListener('pointerdown', function (e) {
			if (e.pointerType === 'mouse' && e.button !== 0) {
				return;
			}
			self.finish();
			st = { x: e.clientX, y: e.clientY, t: Date.now(), id: e.pointerId, dragging: false, dx: 0, peek: null };
		});

		vp.addEventListener('pointermove', function (e) {
			if (!st || e.pointerId !== st.id) {
				return;
			}
			var dx = e.clientX - st.x;
			var dy = e.clientY - st.y;

			if (!st.dragging) {
				if (Math.abs(dx) < 8 || Math.abs(dx) < Math.abs(dy)) {
					if (Math.abs(dy) > 12) {
						st = null; // vertical scroll wins
					}
					return;
				}
				st.dragging = true;
				self.pause('drag', true);
				try { vp.setPointerCapture(e.pointerId); } catch (err) {}
			}

			st.dx = dx;
			if (self.effect === 'fade' || !self.dragEnabled) {
				return;
			}

			var w = vp.offsetWidth || 1;
			var cur = self.slides[self.i];
			var peek = neighbourFor(dx);
			if (peek !== st.peek) {
				resetPeek(st.peek);
				st.peek = peek;
				self.setAnim(peek, false);
				peek.classList.add('is-entering');
			}
			self.setAnim(cur, false);
			cur.style.transform = 'translate3d(' + dx + 'px,0,0)';
			peek.style.transform = 'translate3d(' + ((dx < 0 ? w : -w) + dx) + 'px,0,0)';
			e.preventDefault();
		});

		function end(e) {
			if (!st || (e && e.pointerId !== st.id)) {
				return;
			}
			var s = st;
			st = null;
			if (!s.dragging) {
				return;
			}
			self.suppressClick = true;
			setTimeout(function () { self.suppressClick = false; }, 400);
			self.pause('drag', false);

			var w = vp.offsetWidth || 1;
			var dt = Math.max(1, Date.now() - s.t);
			var fast = Math.abs(s.dx) / dt > 0.5 && Math.abs(s.dx) > 30;
			var pass = Math.abs(s.dx) > w * 0.2 || fast;
			var dir = s.dx < 0 ? 1 : -1;

			if (self.effect === 'fade' || !self.dragEnabled) {
				if (Math.abs(s.dx) > 50 || fast) {
					self.go(self.i + dir, dir);
				}
				return;
			}

			var cur = self.slides[self.i];
			var peek = s.peek;
			if (!peek) {
				return;
			}

			if (pass) {
				var target = wrap(self.i + dir, self.n);
				self.warm(target);
				self.run(cur, peek, dir);
				self.updateState(target);
				self.schedule();
			} else {
				// Snap back: current returns to 0, the peeking slide slides back out and is then hidden.
				self.setAnim(cur, true);
				self.setAnim(peek, true);
				cur.style.transform = 'translate3d(0,0,0)';
				peek.style.transform = 'translate3d(' + (-dir * 100) + '%,0,0)';
				self.anim = {
					from: peek,
					to: cur,
					timer: setTimeout(function () { self.finish(); }, self.speed + 60)
				};
			}
		}

		vp.addEventListener('pointerup', end);
		vp.addEventListener('pointercancel', end);
		vp.addEventListener('lostpointercapture', end);
	};

	function init(scope) {
		var nodes = (scope || document).querySelectorAll('.fwrsw-m:not([data-fwrsw-ready])');
		Array.prototype.forEach.call(nodes, function (root) {
			root.setAttribute('data-fwrsw-ready', '1');
			root.fwrswSlider = new Slider(root);
		});
	}

	window.fwrswInit = init;

	/* Page builders (e.g. the Divi Visual Builder) insert sliders after the page has loaded.
	   Only inside a builder, watch for new sliders and start them; normal pages never pay for this. */
	function watchBuilder() {
		var b = document.body;
		if (!b || !('MutationObserver' in window)) {
			return;
		}
		var inBuilder = b.classList.contains('et-fb') || b.classList.contains('et-db') && document.querySelector('#et-fb-app') || /[?&](et_fb|elementor-preview)=/.test(location.search);
		if (!inBuilder) {
			return;
		}
		var queued = false;
		new MutationObserver(function () {
			if (queued) {
				return;
			}
			queued = true;
			setTimeout(function () {
				queued = false;
				init();
			}, 50);
		}).observe(b, { childList: true, subtree: true });
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () { init(); watchBuilder(); });
	} else {
		init();
		watchBuilder();
	}
})();
