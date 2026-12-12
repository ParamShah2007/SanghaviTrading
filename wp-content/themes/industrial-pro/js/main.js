(function () {
	'use strict';

	var header = document.querySelector('.site-header');
	var toggle = document.querySelector('.menu-toggle');
	var nav = document.querySelector('.site-nav');
	var productsItem = document.querySelector('.menu-item-has-product-mega-menu');
	var productsLink = productsItem && productsItem.querySelector('.product-mega-menu-link');
	var productsTrigger = productsItem && productsItem.querySelector('.product-mega-trigger');
	var productsPanel = productsItem && productsItem.querySelector('.product-mega-menu');
	var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
	var lastPointerType = '';
	var closeMegaTimer;
	var suppressProductsFocus = false;

	if (header) {
		var updateHeader = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 12);
		};
		updateHeader();
		window.addEventListener('scroll', updateHeader, { passive: true });
	}

	if (!toggle || !nav) return;

	var megaIsOpen = function () {
		return !!productsItem && productsItem.classList.contains('mega-is-open');
	};

	var positionMegaMenu = function () {
		if (!productsItem || !productsPanel || window.innerWidth <= 980) return;
		var headerRect = header.getBoundingClientRect();
		var itemRect = productsItem.getBoundingClientRect();
		var panelWidth = productsPanel.getBoundingClientRect().width;
		var viewportWidth = document.documentElement.clientWidth;
		var desiredLeft = itemRect.left + (itemRect.width / 2) - (panelWidth / 2);
		var clampedLeft = Math.max(16, Math.min(desiredLeft, viewportWidth - panelWidth - 16));
		productsPanel.style.left = Math.round(clampedLeft - itemRect.left) + 'px';
		productsPanel.style.top = Math.max(0, Math.round(headerRect.bottom - itemRect.top - 1)) + 'px';
	};

	var setMegaMenu = function (open) {
		if (!productsItem || !productsPanel) return;
		window.clearTimeout(closeMegaTimer);
		productsItem.classList.toggle('mega-is-open', open);
		productsPanel.setAttribute('aria-hidden', String(!open));
		if (productsLink) productsLink.setAttribute('aria-expanded', String(open));
		if (productsTrigger) {
			productsTrigger.setAttribute('aria-expanded', String(open));
			productsTrigger.setAttribute('aria-label', open ? 'Close product categories' : 'Open product categories');
		}
		if (open) positionMegaMenu();
		else {
			productsPanel.style.left = '';
			productsPanel.style.top = '';
		}
	};

	var scheduleMegaClose = function () {
		window.clearTimeout(closeMegaTimer);
		closeMegaTimer = window.setTimeout(function () {
			if (!productsItem.matches(':hover') && !productsItem.contains(document.activeElement)) setMegaMenu(false);
		}, 140);
	};

	var closeMenu = function () {
		setMegaMenu(false);
		toggle.setAttribute('aria-expanded', 'false');
		toggle.setAttribute('aria-label', 'Open menu');
		nav.classList.remove('is-open');
	};

	toggle.addEventListener('click', function () {
		var isOpen = toggle.getAttribute('aria-expanded') === 'true';
		if (isOpen) {
			closeMenu();
			return;
		}
		toggle.setAttribute('aria-expanded', String(!isOpen));
		toggle.setAttribute('aria-label', isOpen ? 'Open menu' : 'Close menu');
		nav.classList.add('is-open');
	});

	if (productsItem && productsPanel) {
		productsItem.addEventListener('pointerenter', function () {
			if (finePointer.matches) setMegaMenu(true);
		});
		productsItem.addEventListener('pointerleave', function () {
			if (finePointer.matches) scheduleMegaClose();
		});
		productsPanel.addEventListener('pointerenter', function () { window.clearTimeout(closeMegaTimer); });
		productsPanel.addEventListener('pointerleave', function () {
			if (finePointer.matches) scheduleMegaClose();
		});
		productsItem.addEventListener('focusin', function () {
			if (!suppressProductsFocus && lastPointerType !== 'touch') setMegaMenu(true);
		});
		productsItem.addEventListener('focusout', function (event) {
			if (!productsItem.contains(event.relatedTarget)) scheduleMegaClose();
		});
		if (productsTrigger) {
			productsTrigger.addEventListener('click', function () { setMegaMenu(!megaIsOpen()); });
		}
		if (productsLink) {
			productsLink.addEventListener('click', function (event) {
				var touchNavigation = window.innerWidth <= 980 || !finePointer.matches;
				if (touchNavigation && !megaIsOpen()) {
					event.preventDefault();
					setMegaMenu(true);
				}
			});
		}
	}

	document.addEventListener('pointerdown', function (event) { lastPointerType = event.pointerType || ''; });
	document.addEventListener('keydown', function (event) {
		lastPointerType = 'keyboard';
		if (event.key === 'Escape' && megaIsOpen()) {
			event.stopPropagation();
			setMegaMenu(false);
			if (productsLink) {
				suppressProductsFocus = true;
				productsLink.focus();
				window.setTimeout(function () { suppressProductsFocus = false; }, 0);
			}
		}
	});

	nav.addEventListener('click', function (event) {
		if (event.target.closest('.product-mega-trigger')) return;
		if (event.target.closest('.product-mega-menu-link') && event.defaultPrevented) return;
		if (event.target.closest('a')) closeMenu();
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && nav.classList.contains('is-open')) {
			closeMenu();
			toggle.focus();
		}
	});

	document.addEventListener('click', function (event) {
		if (megaIsOpen() && !productsItem.contains(event.target)) setMegaMenu(false);
		if (nav.classList.contains('is-open') && !header.contains(event.target)) closeMenu();
	});

	window.addEventListener('resize', function () {
		if (window.innerWidth > 980) closeMenu();
		if (megaIsOpen()) positionMegaMenu();
	});
	window.addEventListener('scroll', function () {
		if (megaIsOpen()) positionMegaMenu();
	}, { passive: true });
})();

(function () {
	'use strict';
	var page = document.querySelector('.catalogue-page');
	var grid = document.getElementById('product-grid');
	var search = document.getElementById('product-search');
	if (!page || !grid || !search) return;

	var cards = Array.prototype.slice.call(grid.querySelectorAll('[data-product-card]'));
	var filters = Array.prototype.slice.call(page.querySelectorAll('[data-category-filter]'));
	var sort = document.getElementById('product-sort');
	var count = document.getElementById('catalogue-results');
	var empty = document.getElementById('catalogue-empty');
	var clearButton = document.getElementById('catalogue-clear');
	var loadMore = document.getElementById('catalogue-load-more');
	var categoryDisclosure = page.querySelector('.product-center');
	var pageSize = parseInt(grid.dataset.pageSize, 10) || 12;
	var visibleLimit = pageSize;
	var activeCategory = 'all';
	var collator = new Intl.Collator(undefined, { numeric: true, sensitivity: 'base' });
	if (categoryDisclosure && window.innerWidth <= 980) categoryDisclosure.open = false;

	var applyFilters = function () {
		var term = search.value.trim().toLocaleLowerCase();
		var order = sort ? sort.value : 'az';
		var matches = cards.filter(function (card) {
			var categorySlugs = (card.dataset.categories || '').split(/\s+/).filter(Boolean);
			var categoryMatch = 'all' === activeCategory || ('uncategorized' === activeCategory ? !categorySlugs.length : categorySlugs.indexOf(activeCategory) !== -1);
			var text = (card.dataset.search || card.dataset.title || '').toLocaleLowerCase();
			return categoryMatch && (!term || text.indexOf(term) !== -1);
		});

		matches.sort(function (first, second) {
			var comparison = collator.compare(first.dataset.title || '', second.dataset.title || '');
			return 'za' === order ? -comparison : comparison;
		});
		matches.forEach(function (card) { grid.appendChild(card); });

		var shown = matches.slice(0, visibleLimit);
		cards.forEach(function (card) { card.hidden = shown.indexOf(card) === -1; });
		if (count) count.textContent = matches.length > shown.length ? 'Showing ' + shown.length + ' of ' + matches.length + ' products' : 'Showing ' + matches.length + (1 === matches.length ? ' product' : ' products');
		if (empty) empty.hidden = matches.length > 0;
		if (loadMore) loadMore.hidden = matches.length <= visibleLimit;
		if (clearButton) clearButton.hidden = 'all' === activeCategory && '' === term && 'az' === order;
	};

	var clearFilters = function () {
		activeCategory = 'all';
		search.value = '';
		if (sort) sort.value = 'az';
		visibleLimit = pageSize;
		filters.forEach(function (button) {
			var active = 'all' === button.dataset.categoryFilter;
			button.classList.toggle('is-active', active);
			button.setAttribute('aria-pressed', String(active));
		});
		applyFilters();
	};

	filters.forEach(function (button) {
		button.addEventListener('click', function () {
			activeCategory = button.dataset.categoryFilter || 'all';
			visibleLimit = pageSize;
			filters.forEach(function (candidate) {
				var active = candidate === button;
				candidate.classList.toggle('is-active', active);
				candidate.setAttribute('aria-pressed', String(active));
			});
			if (categoryDisclosure && window.innerWidth <= 980) categoryDisclosure.open = false;
			applyFilters();
		});
	});

	search.addEventListener('input', function () { visibleLimit = pageSize; applyFilters(); });
	if (sort) sort.addEventListener('change', function () { visibleLimit = pageSize; applyFilters(); });
	if (clearButton) clearButton.addEventListener('click', clearFilters);
	page.querySelectorAll('[data-clear-catalogue]').forEach(function (button) { button.addEventListener('click', clearFilters); });
	if (loadMore) loadMore.addEventListener('click', function () { visibleLimit += pageSize; applyFilters(); });
	applyFilters();
})();

(function () {
	'use strict';
	var form = document.getElementById('quote-form');
	if (!form) return;
	var submit = form.querySelector('[type="submit"]');
	var status = form.querySelector('[data-quote-status]');
	form.addEventListener('submit', function () {
		if (submit) {
			submit.disabled = true;
			submit.classList.add('is-submitting');
		}
		if (status) {
			status.hidden = false;
			status.textContent = 'Sending your enquiry…';
		}
	});
})();

(function () {
	'use strict';
	var rail = document.getElementById('site-contact-rail');
	if (!rail) return;

	var toggle = rail.querySelector('[data-contact-rail-toggle]');
	var mobileLayout = window.matchMedia('(max-width: 650px)');
	var setExpanded = function (expanded) {
		rail.setAttribute('data-expanded', String(expanded));
		if (!toggle) return;
		toggle.setAttribute('aria-expanded', String(expanded));
		toggle.setAttribute('aria-label', expanded ? 'Close contact options' : 'Open contact options');
		toggle.setAttribute('data-tooltip', expanded ? 'Close' : 'Contact');
	};

	if (toggle) {
		setExpanded(false);
		toggle.addEventListener('click', function () {
			setExpanded(toggle.getAttribute('aria-expanded') !== 'true');
		});
		document.addEventListener('click', function (event) {
			if (mobileLayout.matches && rail.getAttribute('data-expanded') === 'true' && !rail.contains(event.target)) setExpanded(false);
		});
		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && rail.getAttribute('data-expanded') === 'true') {
				setExpanded(false);
				toggle.focus();
			}
		});
		window.addEventListener('resize', function () {
			if (!mobileLayout.matches) setExpanded(false);
		});
	}

	rail.querySelectorAll('[data-scroll-to-top]').forEach(function (button) {
		button.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: 'smooth' });
			if (mobileLayout.matches) setExpanded(false);
		});
	});
})();
