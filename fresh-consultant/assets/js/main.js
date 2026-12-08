(() => {
	const headerSearch = document.querySelector('#fresh-header-search');
	headerSearch?.addEventListener('shown.bs.collapse', () => {
		headerSearch.querySelector('input[type="search"]')?.focus();
	});

	const searchToggle = document.querySelector('[aria-controls="fresh-header-search"]');
	headerSearch?.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape') {
			return;
		}
		const collapse = window.bootstrap?.Collapse.getInstance(headerSearch);
		if (collapse && headerSearch.classList.contains('show')) {
			event.preventDefault();
			headerSearch.addEventListener('hidden.bs.collapse', () => searchToggle?.focus(), { once: true });
			collapse.hide();
		}
	});
	document.querySelector('#fresh-primary-nav')?.addEventListener('hide.bs.collapse', () => {
		window.bootstrap?.Collapse.getInstance(headerSearch)?.hide();
	});

	const sectionLinks = Array.from(document.querySelectorAll('.training-section-nav .nav-link'));
	if (sectionLinks.length === 0) {
		return;
	}
	function updateLocation() {
		const current = sectionLinks.find((link) => link.hash === window.location.hash) || sectionLinks[0];
		for (const link of sectionLinks) {
			if (link === current) {
				link.setAttribute('aria-current', 'location');
			} else {
				link.removeAttribute('aria-current');
			}
		}
	}
	window.addEventListener('hashchange', updateLocation);
	updateLocation();
})();
