'use strict';

document.addEventListener('DOMContentLoaded', function () {
	// Form multi-step navigation
	const form = document.getElementById('multiStepsValidation');
	const steps = document.querySelectorAll('.content');
	const nextBtns = document.querySelectorAll('.btn-next');
	const prevBtns = document.querySelectorAll('.btn-prev');
	const submitBtn = document.querySelector('.btn-submit');
	let currentStep = 0;

	// Function to show the current step
	function showStep(stepIndex) {
		steps.forEach((step, index) => {
			step.style.display = index === stepIndex ? 'block' : 'none';
		});

		// Disable the 'Previous' button on the first step
		prevBtns.forEach((btn) => {
			if (stepIndex === 0) {
				btn.setAttribute('disabled', 'true');
			} else {
				btn.removeAttribute('disabled');
			}
		});

		// Disable the 'Next' button on the last step
		nextBtns.forEach((btn) => {
			if (stepIndex === steps.length - 1) {
				btn.setAttribute('disabled', 'true');
			} else {
				btn.removeAttribute('disabled');
			}
		});

		currentStep = stepIndex;
	}

	// Event listener for "Next" button
	nextBtns.forEach((btn) => {
		btn.addEventListener('click', function (e) {
			e.preventDefault();

			// Disable the next button temporarily to prevent double-clicking
			btn.setAttribute('disabled', 'true');
			setTimeout(() => {
				btn.removeAttribute('disabled');
			}, 500); // 500ms delay to prevent double-click

			// Navigate to the next step
			showStep(currentStep + 1);
		});
	});

	// Event listener for "Previous" button
	prevBtns.forEach((btn) => {
		btn.addEventListener('click', function (e) {
			e.preventDefault();

			// Disable the previous button temporarily to prevent double-clicking
			btn.setAttribute('disabled', 'true');
			setTimeout(() => {
				btn.removeAttribute('disabled');
			}, 500); // 500ms delay to prevent double-click

			// Navigate to the previous step
			showStep(currentStep - 1);
		});
	});

	// Ensure submit button is never disabled
	submitBtn.removeAttribute('disabled');

	// Initialize form and show the first step
	showStep(0);
});
