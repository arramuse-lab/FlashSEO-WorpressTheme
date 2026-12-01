(function () {
	'use strict';

	var searchToggle = document.getElementById('wp-seo-search-toggle');
	var searchPopover = document.getElementById('wp-seo-search-popover');
	var menuToggle = document.getElementById('wp-seo-menu-toggle');
	var nav = document.getElementById('wp-seo-primary-nav');

	function getFocusable(container) {
		return Array.prototype.slice.call(
			container.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), textarea:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])')
		);
	}

	function setSearch(open, restoreFocus) {
		if (!searchToggle || !searchPopover) {
			return;
		}
		var wasOpen = !searchPopover.hidden;
		searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		searchPopover.hidden = !open;
		if (open) {
			var input = searchPopover.querySelector('input[type="search"]');
			if (input) {
				input.focus();
			}
		} else if (restoreFocus && wasOpen) {
			searchToggle.focus();
		}
	}

	function setMenu(open, restoreFocus) {
		if (!menuToggle || !nav) {
			return;
		}
		var wasOpen = nav.classList.contains('is-open');
		menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		nav.classList.toggle('is-open', open);
		if (open) {
			var links = getFocusable(nav);
			if (links.length > 0) {
				links[0].focus();
			}
		} else if (restoreFocus && wasOpen) {
			menuToggle.focus();
		}
	}

	if (searchToggle && searchPopover) {
		searchToggle.addEventListener('click', function () {
			var isOpen = searchToggle.getAttribute('aria-expanded') === 'true';
			setMenu(false, false);
			setSearch(!isOpen, false);
		});
	}

	if (menuToggle && nav) {
		menuToggle.addEventListener('click', function () {
			var isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
			setSearch(false, false);
			setMenu(!isOpen, false);
		});
	}

	document.addEventListener('click', function (event) {
		if (searchPopover && !searchPopover.hidden && !searchPopover.contains(event.target) && !searchToggle.contains(event.target)) {
			setSearch(false, false);
		}
		if (nav && nav.classList.contains('is-open') && !nav.contains(event.target) && menuToggle && !menuToggle.contains(event.target)) {
			setMenu(false, false);
		}
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			if (searchPopover && !searchPopover.hidden) {
				setSearch(false, true);
			}
			if (nav && nav.classList.contains('is-open')) {
				setMenu(false, true);
			}
			return;
		}

		if (event.key === 'Tab' && nav && nav.classList.contains('is-open') && menuToggle) {
			var items = getFocusable(nav);
			if (items.length === 0) {
				return;
			}
			var first = items[0];
			var last = items[items.length - 1];
			if (event.shiftKey && document.activeElement === first) {
				event.preventDefault();
				menuToggle.focus();
			} else if (!event.shiftKey && document.activeElement === last) {
				event.preventDefault();
				menuToggle.focus();
			} else if (!event.shiftKey && document.activeElement === menuToggle) {
				event.preventDefault();
				first.focus();
			} else if (event.shiftKey && document.activeElement === menuToggle) {
				event.preventDefault();
				last.focus();
			}
		}
	});
})();
