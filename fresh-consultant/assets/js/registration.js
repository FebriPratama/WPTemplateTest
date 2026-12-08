(() => {
	function fieldError(field, messages) {
		const value = field.value.trim();
		if (field.required && !value) {
			return messages.required;
		}
		if (field.name === 'participants' && (field.validity.badInput || (value && !/^[1-9]\d{0,4}$/.test(value)))) {
			return messages.participants;
		}
		if (field.type === 'email' && value && (field.validity.typeMismatch || !/@[^@]+\.[^@.]+$/.test(value))) {
			return messages.email;
		}
		return field.validity.valid ? '' : field.validationMessage;
	}

	function validateField(field, messages) {
		const error = fieldError(field, messages);
		const feedback = field.parentElement.querySelector('.registration-field-error');
		feedback.textContent = error;
		feedback.hidden = !error;
		if (error) {
			field.setAttribute('aria-invalid', 'true');
			field.setAttribute('aria-describedby', feedback.id);
		} else {
			field.removeAttribute('aria-invalid');
			field.removeAttribute('aria-describedby');
		}
		return !error;
	}

	function firstInvalid(fields, messages) {
		return fields.filter((field) => !validateField(field, messages))[0];
	}

	function enhanceWizard(wizard, fields, messages) {
		const steps = Array.from(wizard.querySelectorAll('[data-wizard-step]'));
		const back = wizard.querySelector('[data-wizard-back]');
		const next = wizard.querySelector('[data-wizard-next]');
		const submit = wizard.querySelector('[data-wizard-submit]');
		const progress = wizard.querySelector('[data-wizard-progress]');
		const count = wizard.querySelector('[data-wizard-count]');
		const stepName = wizard.querySelector('[data-wizard-name]');
		const bars = Array.from(wizard.querySelectorAll('.wizard-bars span'));
		const summary = wizard.querySelector('[data-wizard-summary]');
		const lastStep = steps.length - 1;
		let current = 0;

		function renderReview() {
			summary.replaceChildren();
			for (const field of fields) {
				if (!field.value.trim()) {
					continue;
				}
				const row = document.createElement('div');
				const label = document.createElement('dt');
				const value = document.createElement('dd');
				label.textContent = field.labels[0].firstChild.textContent.trim();
				value.textContent = field.value.trim();
				row.append(label, value);
				summary.append(row);
			}
		}

		function showStep(index, moveFocus = true) {
			current = index;
			steps.forEach((step, position) => {
				step.hidden = position !== current;
				step.classList.toggle('wizard-step-enter', moveFocus && position === current);
				bars[position].classList.toggle('is-complete', position <= current);
			});
			count.textContent = count.dataset.format.replace('%1$s', current + 1).replace('%2$s', steps.length);
			stepName.textContent = steps[current].dataset.wizardStep;
			back.hidden = current === 0;
			next.hidden = current === lastStep;
			submit.hidden = current !== lastStep;

			if (current === lastStep) {
				renderReview();
			}
			if (moveFocus) {
				steps[current].querySelector('h3').focus();
			}
		}

		function advance() {
			const activeFields = fields.filter((field) => steps[current].contains(field));
			const invalid = firstInvalid(activeFields, messages);
			if (invalid) {
				invalid.focus();
				return;
			}
			showStep(current + 1);
		}

		back.addEventListener('click', () => showStep(current - 1));
		next.addEventListener('click', advance);
		wizard.addEventListener('submit', (event) => {
			if (current < lastStep) {
				event.preventDefault();
				advance();
				return;
			}
			const invalid = firstInvalid(fields, messages);
			if (invalid) {
				event.preventDefault();
				showStep(steps.indexOf(invalid.closest('[data-wizard-step]')), false);
				invalid.focus();
			}
		});
		progress.hidden = false;
		showStep(0, false);
	}

	for (const form of document.querySelectorAll('.registration-form')) {
		const fields = Array.from(form.querySelectorAll('.registration-field .form-control'));
		const messages = form.querySelector('[data-registration-validation]').dataset;
		form.noValidate = true;
		for (const field of fields) {
			field.addEventListener('blur', () => {
				if (field.value.trim() || field.validity.badInput || field.hasAttribute('aria-invalid')) {
					validateField(field, messages);
				}
			});
			field.addEventListener('input', () => {
				if (field.hasAttribute('aria-invalid')) {
					validateField(field, messages);
				}
			});
		}
		if (form.hasAttribute('data-registration-wizard')) {
			enhanceWizard(form, fields, messages);
			continue;
		}
		form.addEventListener('submit', (event) => {
			const invalid = firstInvalid(fields, messages);
			if (invalid) {
				event.preventDefault();
				invalid.focus();
			}
		});
	}

	const status = document.querySelector('[data-registration-status]');
	if (status) {
		const focusStatus = () => status.focus();
		if (document.documentElement.classList.contains('fresh-skeleton-active')) {
			document.addEventListener('fresh:skeleton-ready', focusStatus, { once: true });
		} else {
			focusStatus();
		}
	}
})();
