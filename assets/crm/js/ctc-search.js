/* Palette pencarian halaman (Ctrl/Cmd+K) — port dari Marketing-CI3 assets/js/global-search.js; item dari window.CTCSearchItems (menu sesuai role). */
(function () {
	'use strict';

	var overlay = null;
	var input = null;
	var results = null;
	var count = null;
	var activeIndex = 0;
	var filteredItems = [];

	function items() {
		return Array.isArray(window.CTCSearchItems)
			? window.CTCSearchItems
			: [];
	}

	function normalize(value) {
		return String(value || '').toLowerCase();
	}

	function createIcon(iconClass) {
		var wrap = document.createElement('span');
		wrap.className = 'cognix-search-result-icon';

		var icon = document.createElement('i');
		icon.className = iconClass || 'ti ti-file';
		wrap.appendChild(icon);

		return wrap;
	}

	function createResult(item, index) {
		var link = document.createElement('a');
		link.className = 'cognix-search-result' + (index === activeIndex ? ' active' : '');
		link.href = item.url || 'javascript:void(0);';
		link.setAttribute('role', 'option');
		link.setAttribute('aria-selected', index === activeIndex ? 'true' : 'false');
		link.addEventListener('mouseenter', function () {
			setActive(index);
		});

		var body = document.createElement('span');
		body.className = 'cognix-search-result-body';

		var label = document.createElement('span');
		label.className = 'cognix-search-result-label';
		label.textContent = item.label || '-';

		var desc = document.createElement('span');
		desc.className = 'cognix-search-result-desc';
		desc.textContent = item.description || item.category || 'Buka halaman';

		var arrow = document.createElement('i');
		arrow.className = 'ti ti-arrow-right cognix-search-result-arrow';

		body.appendChild(label);
		body.appendChild(desc);
		link.appendChild(createIcon(item.icon));
		link.appendChild(body);
		link.appendChild(arrow);

		return link;
	}

	function render(query) {
		if (!results || !count) {
			return;
		}

		var q = normalize(query).trim();
		filteredItems = items().filter(function (item) {
			if (!q) {
				return true;
			}

			return (
				normalize(item.label).indexOf(q) !== -1 ||
				normalize(item.description).indexOf(q) !== -1 ||
				normalize(item.category).indexOf(q) !== -1
			);
		});

		if (activeIndex >= filteredItems.length) {
			activeIndex = Math.max(filteredItems.length - 1, 0);
		}

		results.innerHTML = '';
		count.textContent = filteredItems.length ? filteredItems.length + ' hasil' : '';

		if (!filteredItems.length) {
			var empty = document.createElement('div');
			empty.className = 'cognix-search-empty';
			empty.innerHTML = '<i class="ti ti-search-off"></i><span>Data tidak ditemukan</span>';
			results.appendChild(empty);
			return;
		}

		var grouped = {};
		filteredItems.forEach(function (item) {
			var category = item.category || 'Menu';
			if (!grouped[category]) {
				grouped[category] = [];
			}
			grouped[category].push(item);
		});

		Object.keys(grouped).forEach(function (category) {
			var title = document.createElement('div');
			title.className = 'cognix-search-section';
			title.textContent = category.toUpperCase();
			results.appendChild(title);

			grouped[category].forEach(function (item) {
				results.appendChild(createResult(item, filteredItems.indexOf(item)));
			});
		});
	}

	function setActive(index) {
		activeIndex = index;
		document.querySelectorAll('.cognix-search-result').forEach(function (item, itemIndex) {
			var active = itemIndex === activeIndex;
			item.classList.toggle('active', active);
			item.setAttribute('aria-selected', active ? 'true' : 'false');
		});
	}

	function scrollActiveIntoView() {
		var active = document.querySelector('.cognix-search-result.active');
		if (active) {
			active.scrollIntoView({ block: 'nearest' });
		}
	}

	function openSearch() {
		if (!overlay || !input) {
			return;
		}

		overlay.classList.add('show');
		overlay.setAttribute('aria-hidden', 'false');
		document.body.classList.add('cognix-search-open');
		activeIndex = 0;
		input.value = '';
		render('');

		window.setTimeout(function () {
			input.focus();
		}, 40);
	}

	function closeSearch() {
		if (!overlay) {
			return;
		}

		overlay.classList.remove('show');
		overlay.setAttribute('aria-hidden', 'true');
		document.body.classList.remove('cognix-search-open');
		activeIndex = 0;
	}

	function handleKeydown(event) {
		var isSearchShortcut = (event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k';
		var isOpen = overlay && overlay.classList.contains('show');

		if (isSearchShortcut) {
			event.preventDefault();
			if (isOpen) {
				closeSearch();
			} else {
				openSearch();
			}
			return;
		}

		if (!isOpen) {
			return;
		}

		if (event.key === 'Escape') {
			event.preventDefault();
			closeSearch();
			return;
		}

		if (!filteredItems.length) {
			return;
		}

		if (event.key === 'ArrowDown') {
			event.preventDefault();
			activeIndex = Math.min(activeIndex + 1, filteredItems.length - 1);
			render(input.value);
			scrollActiveIntoView();
			return;
		}

		if (event.key === 'ArrowUp') {
			event.preventDefault();
			activeIndex = Math.max(activeIndex - 1, 0);
			render(input.value);
			scrollActiveIntoView();
			return;
		}

		if (event.key === 'Enter') {
			event.preventDefault();
			if (filteredItems[activeIndex] && filteredItems[activeIndex].url) {
				window.location.href = filteredItems[activeIndex].url;
			}
		}
	}

	document.addEventListener('DOMContentLoaded', function () {
		overlay = document.getElementById('ctcSearchOverlay');
		input = document.getElementById('ctcSearchInput');
		results = document.getElementById('ctcSearchResults');
		count = document.getElementById('ctcSearchCount');

		document.querySelectorAll('.header-search-trigger').forEach(function (trigger) {
			trigger.addEventListener('click', function (event) {
				event.preventDefault();
				openSearch();
			});
		});

		var closeButton = document.getElementById('ctcSearchClose');
		if (closeButton) {
			closeButton.addEventListener('click', closeSearch);
		}

		if (overlay) {
			overlay.addEventListener('click', function (event) {
				if (event.target === overlay) {
					closeSearch();
				}
			});
		}

		if (input) {
			input.addEventListener('input', function () {
				activeIndex = 0;
				render(input.value);
			});
		}

		document.addEventListener('keydown', handleKeydown);
	});
})();
