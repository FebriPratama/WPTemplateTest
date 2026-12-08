(() => {
	function startCatalogMotion() {
		const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
		const animate = window.FreshAnime?.animate;
		if (reducedMotion.matches || !animate) {
			return;
		}

		const running = new Map();
		function play(target, properties) {
			if (reducedMotion.matches) {
				return;
			}
			const animation = animate(target, {
				...properties,
				ease: 'out(3)',
				onComplete: (completed) => {
					running.delete(target);
					completed.revert();
				},
			});
			running.set(target, animation);
		}

		const image = document.querySelector('.catalog-hero-image');
		if (image) {
			play(image, { scale: [1.035, 1], opacity: [.86, 1], duration: 880 });
		}
		const eyebrow = document.querySelector('.catalog-hero-content > p');
		if (eyebrow) {
			play(eyebrow, { y: [-11, 0], opacity: [.32, 1], duration: 400 });
		}
		const title = document.querySelector('#catalog-title');
		if (title) {
			play(title, { y: [24, 0], opacity: [.25, 1], delay: eyebrow ? 155 : 0, duration: 570 });
		}

		const catalog = document.querySelector('#primary-content');
		const cardSelector = '.catalog-section .catalog-grid > .col';
		const cards = [...catalog.querySelectorAll(cardSelector)];
		const clearPending = (card) => card.removeAttribute('data-card-reveal-pending');
		let observer;

		if ('IntersectionObserver' in window) {
			const cardOrder = new Map(cards.map((card, index) => [card, index]));
			observer = new IntersectionObserver((entries) => {
				const arrivingCards = [];
				for (const entry of entries) {
					if (!entry.isIntersecting) {
						continue;
					}
					const target = entry.target;
					observer.unobserve(target);
					if (cardOrder.has(target)) {
						arrivingCards.push(target);
					} else if (!target.contains(document.activeElement)) {
						play(target, { y: [22, 0], duration: 470 });
					}
				}

				arrivingCards.sort((first, second) => cardOrder.get(first) - cardOrder.get(second));
				arrivingCards.forEach((card, index) => {
					clearPending(card);
					if (!card.contains(document.activeElement)) {
						play(card, { y: [28, 0], opacity: [0, 1], delay: Math.min(index, 5) * 115, duration: 520 });
					}
				});
			}, { rootMargin: '0px 0px -32px' });

			for (const heading of catalog.querySelectorAll('.catalog-controls, .catalog-section h2')) {
				observer.observe(heading);
			}
			// Only stage cards below the fold so already visible content stays readable at load.
			const offscreenCards = cards.filter((card) => card.getBoundingClientRect().top >= window.innerHeight);
			for (const card of offscreenCards) {
				if (card.contains(document.activeElement)) {
					continue;
				}
				card.setAttribute('data-card-reveal-pending', '');
				observer.observe(card);
			}

			catalog.addEventListener('focusin', ({ target }) => {
				const card = target.closest(cardSelector);
				if (card) {
					clearPending(card);
					observer.unobserve(card);
					running.get(card)?.revert();
					running.delete(card);
				}
			});
		}

		reducedMotion.addEventListener('change', ({ matches }) => {
			if (matches) {
				observer?.disconnect();
				cards.forEach(clearPending);
				for (const animation of running.values()) {
					animation.revert();
				}
				running.clear();
			}
		});
	}

	if (document.documentElement.classList.contains('fresh-skeleton-active')) {
		document.addEventListener('fresh:skeleton-ready', startCatalogMotion, { once: true });
	} else {
		startCatalogMotion();
	}
})();
