(function () {
	'use strict';

	var searchToggle = document.getElementById('wp-seo-search-toggle');
	var searchPopover = document.getElementById('wp-seo-search-popover');
	var menuToggle = document.getElementById('wp-seo-menu-toggle');
	var nav = document.getElementById('wp-seo-primary-nav');

	function setSearch(open) {
		if (!searchToggle || !searchPopover) {
			return;
		}
		searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		searchPopover.hidden = !open;
		if (open) {
			var input = searchPopover.querySelector('input[type="search"]');
			if (input) {
				input.focus();
			}
		}
	}

	function setMenu(open) {
		if (!menuToggle || !nav) {
			return;
		}
		menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		nav.classList.toggle('is-open', open);
	}

	if (searchToggle && searchPopover) {
		searchToggle.addEventListener('click', function () {
			var isOpen = searchToggle.getAttribute('aria-expanded') === 'true';
			setMenu(false);
			setSearch(!isOpen);
		});
	}

	if (menuToggle && nav) {
		menuToggle.addEventListener('click', function () {
			var isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
			setSearch(false);
			setMenu(!isOpen);
		});
	}

	document.addEventListener('click', function (event) {
		if (searchPopover && !searchPopover.hidden && !searchPopover.contains(event.target) && !searchToggle.contains(event.target)) {
			setSearch(false);
		}
		if (nav && nav.classList.contains('is-open') && !nav.contains(event.target) && menuToggle && !menuToggle.contains(event.target)) {
			setMenu(false);
		}
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			setSearch(false);
			setMenu(false);
		}
	});
})();
