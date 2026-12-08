(() => {
	const root = document.documentElement;
	const delay = Number(root.dataset.freshSkeletonDelay);
	if (!Number.isFinite(delay) || delay <= 0) {
		return;
	}

	root.classList.add('fresh-skeleton-active');
	let timer = window.setTimeout(finish, delay + 2200);
	let skeleton;
	let busyContent;

	function finish() {
		if (!root.classList.contains('fresh-skeleton-active')) {
			return;
		}
		window.clearTimeout(timer);
		if (skeleton) {
			skeleton.hidden = true;
		}
		busyContent?.removeAttribute('aria-busy');
		root.classList.remove('fresh-skeleton-active');
		document.dispatchEvent(new Event('fresh:skeleton-ready'));
	}

	function startTimer() {
		if (!root.classList.contains('fresh-skeleton-active')) {
			return;
		}

		skeleton = document.getElementById('fresh-page-skeleton');
		if (!skeleton) {
			finish();
			return;
		}

		skeleton.hidden = false;
		const main = document.getElementById('primary-content');
		if (main && !main.hasAttribute('aria-busy')) {
			main.setAttribute('aria-busy', 'true');
			busyContent = main;
		}

		window.clearTimeout(timer);
		timer = window.setTimeout(finish, delay);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', startTimer, { once: true });
	} else {
		startTimer();
	}

	document.addEventListener('click', (event) => {
		if (event.target instanceof Element && event.target.closest('.skip-link')) {
			finish();
		}
	});
	window.addEventListener('pageshow', (event) => {
		if (event.persisted) {
			finish();
		}
	});
})();
