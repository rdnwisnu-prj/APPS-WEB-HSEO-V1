/*
 * Perekat aplikasi Cakra Training Center untuk template Sales-CRM (assets/crm).
 * Navigasi, mode gelap, layar penuh, sidebar ciut ditangani assets/crm/js/script.js + theme-script.js (bawaan template).
 * File ini hanya: filter menu sidebar, Choices.js untuk <select class="select2|select2form|js-select">,
 * locale flatpickr, dan tooltip untuk elemen yang dirender setelah script.js.
 */
(function () {
	'use strict';

	function filterNav(q) {
		q = q.trim().toLowerCase();
		document.querySelectorAll('#sidebar-menu li[data-sec-body]').forEach(function (body) {
			var any = false;
			body.querySelectorAll('li[data-leaf]').forEach(function (li) {
				var ok = !q || li.textContent.toLowerCase().indexOf(q) !== -1;
				li.hidden = !ok;
				if (ok) any = true;
			});
			body.querySelectorAll('li[data-group]').forEach(function (g) {
				var vis = g.querySelectorAll('li[data-leaf]:not([hidden])').length > 0;
				g.hidden = !!q && !vis;
				var ul = g.querySelector(':scope > ul');
				if (ul && q && vis) ul.style.display = 'block';
			});
			body.hidden = !!q && !any;
			var title = body.previousElementSibling;
			if (title && title.hasAttribute('data-sec')) title.hidden = body.hidden;
		});
	}

	function initWidgets(root) {
		root = root || document;
		if (window.Choices) {
			root.querySelectorAll('select.select2, select.select2form, select.js-select').forEach(function (el) {
				if (el.dataset.choicesInit || el.getAttribute('data-choice') === 'active' || el.closest('.choices')) return;
				el.dataset.choicesInit = '1';
				new Choices(el, {
					searchEnabled: true,
					shouldSort: false,
					itemSelectText: '',
					allowHTML: false,
					removeItemButton: el.multiple,
					noResultsText: 'Tidak ada hasil',
					noChoicesText: 'Tidak ada pilihan',
					searchPlaceholderValue: 'Cari…'
				});
			});
		}
		if (window.bootstrap) {
			root.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
				bootstrap.Tooltip.getOrCreateInstance(el);
			});
		}
	}

	function init() {
		var nf = document.getElementById('navFilter');
		if (nf) nf.addEventListener('input', function (e) { filterNav(e.target.value); });
		if (window.flatpickr && window.flatpickr.l10ns && window.flatpickr.l10ns.id) {
			window.flatpickr.localize(window.flatpickr.l10ns.id);
		}
		initWidgets(document);
		var act = document.querySelector('#sidebar-menu a.active');
		if (act && act.scrollIntoView) act.scrollIntoView({ block: 'center' });
	}

	window.CTCAdmin = { initWidgets: initWidgets };

	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
	else init();
})();
