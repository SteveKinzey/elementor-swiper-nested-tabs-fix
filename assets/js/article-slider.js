(() => {
	'use strict';

	const labels = window.skArticleSliderLabels;
	const selector = '.sk-article-slider .elementor-posts-container, .elementor-element-257c9ab .elementor-posts-container';

	function initialize(track, index) {
		const cards = [...track.children].filter(card => card.matches('.elementor-post'));
		if (cards.length < 2 || track.previousElementSibling?.matches('.sk-related-controls, .sk-article-slider-controls')) return;

		track.id ||= 'sk-article-slider-' + (index + 1);
		track.classList.add('sk-article-slider-track');

		const controls = document.createElement('div');
		controls.className = 'sk-article-slider-controls';
		controls.setAttribute('role', 'group');
		controls.setAttribute('aria-label', labels.group);

		const rtl = getComputedStyle(track).direction === 'rtl';
		const direction = rtl ? -1 : 1;
		const buttons = [labels.previous, labels.next].map((label, position) => {
			const button = document.createElement('button');
			button.type = 'button';
			button.textContent = position === 0 ? `‹ ${label}` : `${label} ›`;
			button.setAttribute('aria-controls', track.id);
			button.addEventListener('click', () => {
				if (button.getAttribute('aria-disabled') === 'true') return;

				const stride = Math.abs(cards[1].offsetLeft - cards[0].offsetLeft);
				const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
				track.scrollBy({
					left: direction * (position === 0 ? -stride : stride),
					behavior: reducedMotion ? 'instant' : 'smooth',
				});
			});
			controls.append(button);
			return button;
		});

		function update() {
			const limit = track.scrollWidth - track.clientWidth;
			const offset = Math.abs(track.scrollLeft);
			controls.hidden = limit <= 1;
			buttons[0].setAttribute('aria-disabled', offset <= 1);
			buttons[1].setAttribute('aria-disabled', offset >= limit - 1);
		}

		track.before(controls);
		track.addEventListener('scroll', update, { passive: true });
		window.addEventListener('resize', update);
		update();
	}

	function boot() {
		document.querySelectorAll(selector).forEach(initialize);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot, { once: true });
	} else {
		boot();
	}
})();
