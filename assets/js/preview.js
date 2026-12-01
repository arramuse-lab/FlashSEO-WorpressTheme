(function () {
	'use strict';

	var PRESETS = {
		'liquid-glass': {
			radius: 5,
			opacity: 18,
			blur: 18,
			borderless: true,
			ambientGlow: true,
			canvas: '#edf0f5',
			surface: '#ffffff',
			accent: '#007aff',
			accentHover: '#0056cc',
			heading: '#0f172a',
			body: '#334155',
			muted: '#475569'
		},
		'default-white': {
			radius: 12,
			opacity: 100,
			blur: 0,
			borderless: false,
			ambientGlow: false,
			canvas: '#ffffff',
			surface: '#ffffff',
			accent: '#0f62fe',
			accentHover: '#0043ce',
			heading: '#0e1117',
			body: '#3b4454',
			muted: '#667085'
		},
		'flat-box': {
			radius: 0,
			opacity: 100,
			blur: 0,
			borderless: false,
			ambientGlow: false,
			canvas: '#f3f5f8',
			surface: '#ffffff',
			accent: '#0f62fe',
			accentHover: '#0043ce',
			heading: '#0b1220',
			body: '#333d4d',
			muted: '#5b6577'
		},
		'midnight-glass': {
			radius: 14,
			opacity: 14,
			blur: 20,
			borderless: false,
			ambientGlow: true,
			canvas: '#0c111d',
			surface: '#ffffff',
			accent: '#3b82f6',
			accentHover: '#60a5fa',
			heading: '#f8fafc',
			body: '#cbd5e1',
			muted: '#94a3b8'
		}
	};

	var ARTICLES = {
		'post-agentic': {
			category: 'Technical SEO',
			title: 'Preparing WordPress Publications for Agentic Browsing and /llms.txt',
			date: 'December 1, 2026',
			dateIso: '2026-12-01',
			readTime: '3 min read',
			image: 'assets/images/post4.jpg',
			alt: 'Minimal sunset dusk mountain illustration representing agentic search discovery',
			tags: ['Agentic Browsing', 'llms.txt', 'WebMCP', 'Accessibility'],
			body: [
				'Modern search engines and AI browsing agents evaluate more than keywords. Chrome Lighthouse Agentic Browsing checks whether your site exposes clean programmatic labels, zero layout shifts, declarative WebMCP tool metadata, and a concise Markdown index at /llms.txt.',
				'Flash SEO implements all four pillars natively at the theme layer: every interactive button, icon, and search form carries accessible labels, search inputs expose semantic WebMCP attributes, and /llms.txt streams an always-fresh site summary while automatically yielding if a physical file exists.',
				'Because templates use 100% clean wp-seo-* semantic HTML5 without block wrapper bloat, assistive technology and automated agents traverse the DOM in fewer hops with zero ambiguity.'
			]
		},
		'post-schema': {
			category: 'Technical SEO',
			title: 'Connected Schema.org @graph Architecture for Editorial Sites',
			date: 'December 1, 2026',
			dateIso: '2026-12-01',
			readTime: '4 min read',
			image: 'assets/images/post3.jpg',
			alt: 'Geometric optical lens emblem symbolising linked Schema.org entities',
			tags: ['Schema.org', 'JSON-LD', 'WooCommerce', 'SEO'],
			body: [
				'Fragmented structured data snippets leave search engines guessing how your publisher, site search, breadcrumbs, author, and articles relate to one another. Linking entities with stable @id URIs inside a single Schema.org @graph payload establishes unambiguous context.',
				'Flash SEO emits connected Organization, WebSite (with SearchAction), ImageObject, BreadcrumbList, WebPage/CollectionPage/SearchResultsPage, BlogPosting, and Person nodes alongside WooCommerce MerchantReturnPolicy enrichment.',
				'Equally important: Flash SEO detects Yoast SEO, Rank Math, AIOSEO, SEOPress, and The SEO Framework automatically and yields all meta tags and JSON-LD output so you never ship duplicate structured data.'
			]
		},
		'post-cwv': {
			category: 'Core Web Vitals',
			title: 'Achieving Zero Cumulative Layout Shift on Image-Rich Blogs',
			date: 'December 1, 2026',
			dateIso: '2026-12-01',
			readTime: '3 min read',
			image: 'assets/images/post2.jpg',
			alt: 'Modern architectural concrete facade under crisp blue sky',
			tags: ['Core Web Vitals', 'CLS', 'LCP', 'GTmetrix'],
			body: [
				'Unexpected layout shifts frustrate readers and hurt search visibility. The two most common culprits on WordPress blogs are late-swapping third-party web fonts and featured images missing explicit width, height, or CSS aspect-ratio declarations.',
				'Flash SEO bundles Manrope and Inter as self-hosted variable WOFF2 fonts with head preload directives — eliminating external Google Fonts handshakes completely — and preloads the above-the-fold LCP image with fetchpriority="high" and loading="eager".',
				'Combined with a single ~1.6 KB deferred vanilla JavaScript file, zero front-end jQuery, and conditional unloading of unused core block CSS, every route holds steady at 0.000 CLS.'
			]
		},
		'post-workspaces': {
			category: 'Design Systems',
			title: 'Designing Calm Digital Workspaces That Help Readers Focus',
			date: 'December 1, 2026',
			dateIso: '2026-12-01',
			readTime: '3 min read',
			image: 'assets/images/post1.jpg',
			alt: 'Sunlit minimalist timber studio workspace with greenery',
			tags: ['Liquid Glass', 'Typography', 'UI Design', 'WordPress'],
			body: [
				'Translucent Liquid Glass surfaces create depth without heavy chrome. By keeping surface tint ultra-clear (18% opacity) with balanced backdrop blur over a smooth seamless ambient glow — completely free of distracting boxed grid lines — content stays legible and serene.',
				'Through Appearance -> Flash SEO Settings inside the WordPress Dashboard, publishers can switch between Liquid Glass, Default White, Flat Box, and Midnight Glass, move the sidebar left/right/hidden, toggle Non-Border mode, and fine-tune every colour and corner radius.'
			]
		}
	};

	var state = {
		preset: 'liquid-glass',
		sidebar: 'right',
		borderless: true,
		ambientGlow: true,
		radius: 5,
		opacity: 18,
		blur: 18,
		canvas: '#edf0f5',
		surface: '#ffffff',
		accent: '#007aff',
		accentHover: '#0056cc',
		heading: '#0f172a',
		body: '#334155',
		muted: '#475569',
		view: 'home',
		articleId: 'post-agentic'
	};

	function hexToRgb(hex) {
		var clean = String(hex || '').replace('#', '').trim();
		if (clean.length === 3) {
			clean = clean[0] + clean[0] + clean[1] + clean[1] + clean[2] + clean[2];
		}
		if (!/^[0-9a-fA-F]{6}$/.test(clean)) {
			return '255, 255, 255';
		}
		return [
			parseInt(clean.slice(0, 2), 16),
			parseInt(clean.slice(2, 4), 16),
			parseInt(clean.slice(4, 6), 16)
		].join(', ');
	}

	function darkenHex(hex, amount) {
		var clean = String(hex || '').replace('#', '').trim();
		if (!/^[0-9a-fA-F]{6}$/.test(clean)) {
			return '#0056cc';
		}
		var r = Math.max(0, parseInt(clean.slice(0, 2), 16) - amount);
		var g = Math.max(0, parseInt(clean.slice(2, 4), 16) - amount);
		var b = Math.max(0, parseInt(clean.slice(4, 6), 16) - amount);
		return '#' + [r, g, b].map(function (v) {
			return v.toString(16).padStart(2, '0');
		}).join('');
	}

	function applyStyles() {
		var root = document.documentElement;
		var body = document.body;
		var isDark = state.preset === 'midnight-glass';
		var isGlass = state.preset === 'liquid-glass' || isDark;
		var isFlat = state.preset === 'flat-box';
		var borderless = !!state.borderless;

		var radius = Math.max(0, Math.min(24, Number(state.radius)));
		var mediaRadius = isFlat ? 0 : Math.max(0, Math.round(radius * 0.8));
		var thumbRadius = isFlat ? 0 : Math.min(10, Math.max(0, Math.round(radius * 0.8)));
		var ctrlRadius = isFlat ? 0 : Math.min(12, Math.max(0, Math.round(radius * 0.85)));
		var blur = isGlass ? Math.max(0, Math.min(32, Number(state.blur))) : 0;
		var alpha = isGlass ? Math.round((Math.max(5, Math.min(100, Number(state.opacity))) / 100) * 1000) / 1000 : 1;
		var alphaLow = isGlass ? Math.max(0.04, Math.round(alpha * 0.48 * 1000) / 1000) : 1;
		var alphaStrong = isGlass ? Math.min(0.85, Math.round((alpha + (isDark ? 0.14 : 0.2)) * 1000) / 1000) : 1;
		var alphaHeader = isGlass ? Math.min(0.78, Math.round((alpha + 0.1) * 1000) / 1000) : 1;
		var alphaPill = isGlass ? Math.min(0.72, Math.round((alpha + 0.08) * 1000) / 1000) : 1;

		var sRgb = hexToRgb(state.surface);
		var aRgb = hexToRgb(state.accent);

		var tokens = {
			'--wp-seo-canvas': state.canvas,
			'--wp-seo-accent': state.accent,
			'--wp-seo-accent-hover': state.accentHover,
			'--wp-seo-accent-rgb': aRgb,
			'--wp-seo-heading': state.heading,
			'--wp-seo-body': state.body,
			'--wp-seo-muted': state.muted,
			'--wp-seo-on-accent': '#ffffff',
			'--wp-seo-radius': radius + 'px',
			'--wp-seo-radius-media': mediaRadius + 'px',
			'--wp-seo-radius-thumb': thumbRadius + 'px',
			'--wp-seo-radius-control': ctrlRadius + 'px'
		};

		if (isGlass) {
			if (isDark) {
				tokens['--wp-seo-bg'] = 'linear-gradient(145deg, rgba(' + sRgb + ', ' + alpha + ') 0%, rgba(' + sRgb + ', ' + alphaLow + ') 62%, rgba(148, 197, 255, ' + alphaLow + ') 100%)';
				tokens['--wp-seo-bg-strong'] = 'linear-gradient(148deg, rgba(18, 28, 48, ' + Math.min(0.86, alphaStrong + 0.28) + ') 0%, rgba(12, 19, 34, ' + Math.min(0.76, alphaStrong + 0.18) + ') 100%)';
				tokens['--wp-seo-bg-header'] = 'rgba(12, 17, 29, ' + Math.min(0.78, alphaHeader + 0.25) + ')';
				tokens['--wp-seo-bg-footer'] = 'rgba(12, 17, 29, ' + Math.min(0.82, alphaHeader + 0.3) + ')';
				tokens['--wp-seo-bg-panel'] = 'linear-gradient(150deg, rgba(14, 22, 38, 0.66) 0%, rgba(10, 16, 28, 0.50) 100%)';
				tokens['--wp-seo-bg-pill'] = 'rgba(' + sRgb + ', ' + Math.min(0.2, alphaPill) + ')';
				tokens['--wp-seo-border'] = borderless ? 'transparent' : 'rgba(255, 255, 255, 0.20)';
				tokens['--wp-seo-border-subtle'] = 'rgba(255, 255, 255, 0.10)';
				tokens['--wp-seo-highlight'] = borderless ? 'inset 0 0 0 0 transparent' : 'inset 0 1px 1px rgba(255, 255, 255, 0.24), inset 1px 0 1px rgba(255, 255, 255, 0.12), inset 0 -1px 1px rgba(0, 0, 0, 0.32)';
				tokens['--wp-seo-shadow'] = '0 12px 32px rgba(0, 0, 0, 0.36), 0 2px 6px rgba(0, 0, 0, 0.22)';
				tokens['--wp-seo-shadow-hover'] = '0 18px 42px rgba(0, 0, 0, 0.48), 0 4px 12px rgba(' + aRgb + ', 0.22)';
			} else {
				tokens['--wp-seo-bg'] = 'linear-gradient(145deg, rgba(' + sRgb + ', ' + Math.min(0.92, alpha + 0.12) + ') 0%, rgba(' + sRgb + ', ' + alphaLow + ') 58%, rgba(' + sRgb + ', ' + alpha + ') 100%)';
				tokens['--wp-seo-bg-strong'] = 'linear-gradient(148deg, rgba(' + sRgb + ', ' + Math.min(0.95, alphaStrong + 0.14) + ') 0%, rgba(' + sRgb + ', ' + alphaStrong + ') 100%)';
				tokens['--wp-seo-bg-header'] = 'rgba(' + sRgb + ', ' + alphaHeader + ')';
				tokens['--wp-seo-bg-footer'] = 'linear-gradient(180deg, rgba(' + sRgb + ', ' + alpha + ') 0%, rgba(' + sRgb + ', ' + Math.min(0.85, alphaHeader + 0.1) + ') 100%)';
				tokens['--wp-seo-bg-panel'] = 'linear-gradient(150deg, rgba(' + sRgb + ', ' + Math.min(0.92, alpha + 0.44) + ') 0%, rgba(' + sRgb + ', ' + Math.min(0.82, alpha + 0.26) + ') 100%)';
				tokens['--wp-seo-bg-pill'] = 'rgba(' + sRgb + ', ' + alphaPill + ')';
				tokens['--wp-seo-border'] = borderless ? 'transparent' : 'rgba(255, 255, 255, 0.84)';
				tokens['--wp-seo-border-subtle'] = 'rgba(15, 23, 42, 0.08)';
				tokens['--wp-seo-highlight'] = borderless ? 'inset 0 0 0 0 transparent' : 'inset 0 1px 1px rgba(255, 255, 255, 0.96), inset 1px 0 1px rgba(255, 255, 255, 0.68), inset 0 -1px 1.5px rgba(15, 23, 42, 0.07), inset -1px 0 1px rgba(15, 23, 42, 0.04)';
				tokens['--wp-seo-shadow'] = '0 10px 30px rgba(15, 23, 42, 0.06), 0 2px 6px rgba(15, 23, 42, 0.03)';
				tokens['--wp-seo-shadow-hover'] = '0 16px 38px rgba(15, 23, 42, 0.10), 0 3px 10px rgba(' + aRgb + ', 0.10)';
			}
			tokens['--wp-seo-backdrop'] = 'blur(' + blur + 'px) saturate(185%) brightness(' + (isDark ? '1.02' : '1.03') + ')';
			tokens['--wp-seo-backdrop-header'] = 'blur(' + Math.min(34, blur + 4) + 'px) saturate(195%) brightness(' + (isDark ? '1.02' : '1.04') + ')';
			tokens['--wp-seo-btn-sheen'] = 'linear-gradient(180deg, rgba(255, 255, 255, 0.28) 0%, rgba(255, 255, 255, 0) 60%)';
			tokens['--wp-seo-btn-shadow'] = 'inset 0 1px 0 rgba(255, 255, 255, 0.45), 0 6px 18px rgba(' + aRgb + ', 0.25)';
		} else if (isFlat) {
			tokens['--wp-seo-bg'] = 'rgb(' + sRgb + ')';
			tokens['--wp-seo-bg-strong'] = tokens['--wp-seo-bg'];
			tokens['--wp-seo-bg-header'] = tokens['--wp-seo-bg'];
			tokens['--wp-seo-bg-footer'] = '#e9edf2';
			tokens['--wp-seo-bg-panel'] = tokens['--wp-seo-bg'];
			tokens['--wp-seo-bg-pill'] = tokens['--wp-seo-bg'];
			tokens['--wp-seo-border'] = borderless ? 'transparent' : '#cdd5e0';
			tokens['--wp-seo-border-subtle'] = '#dde3ec';
			tokens['--wp-seo-highlight'] = 'inset 0 0 0 0 transparent';
			tokens['--wp-seo-shadow'] = '0 0 0 0 transparent';
			tokens['--wp-seo-shadow-hover'] = '0 0 0 0 transparent';
			tokens['--wp-seo-backdrop'] = 'none';
			tokens['--wp-seo-backdrop-header'] = 'none';
			tokens['--wp-seo-btn-sheen'] = 'none';
			tokens['--wp-seo-btn-shadow'] = '0 0 0 0 transparent';
		} else {
			tokens['--wp-seo-bg'] = 'rgb(' + sRgb + ')';
			tokens['--wp-seo-bg-strong'] = tokens['--wp-seo-bg'];
			tokens['--wp-seo-bg-header'] = tokens['--wp-seo-bg'];
			tokens['--wp-seo-bg-footer'] = '#f6f8fb';
			tokens['--wp-seo-bg-panel'] = 'rgba(255, 255, 255, 0.94)';
			tokens['--wp-seo-bg-pill'] = tokens['--wp-seo-bg'];
			tokens['--wp-seo-border'] = borderless ? 'transparent' : '#e4e8ef';
			tokens['--wp-seo-border-subtle'] = '#eceff4';
			tokens['--wp-seo-highlight'] = 'inset 0 0 0 0 transparent';
			tokens['--wp-seo-shadow'] = borderless ? '0 8px 24px rgba(15, 23, 42, 0.05)' : '0 4px 16px rgba(15, 23, 42, 0.04)';
			tokens['--wp-seo-shadow-hover'] = '0 10px 26px rgba(15, 23, 42, 0.08)';
			tokens['--wp-seo-backdrop'] = 'none';
			tokens['--wp-seo-backdrop-header'] = 'none';
			tokens['--wp-seo-btn-sheen'] = 'none';
			tokens['--wp-seo-btn-shadow'] = '0 0 0 0 transparent';
		}

		Object.keys(tokens).forEach(function (k) {
			root.style.setProperty(k, tokens[k]);
		});

		body.className = [
			'wp-seo-body',
			'wp-seo-preset-' + state.preset,
			'wp-seo-sidebar-' + state.sidebar,
			borderless ? 'wp-seo-borderless' : '',
			(state.ambientGlow && isGlass) ? 'wp-seo-ambient-glow' : ''
		].filter(Boolean).join(' ');

		syncControls();
	}

	function syncControls() {
		document.querySelectorAll('[data-preset]').forEach(function (btn) {
			btn.setAttribute('aria-pressed', btn.getAttribute('data-preset') === state.preset ? 'true' : 'false');
		});
		document.querySelectorAll('[data-sidebar]').forEach(function (btn) {
			btn.setAttribute('aria-pressed', btn.getAttribute('data-sidebar') === state.sidebar ? 'true' : 'false');
		});
		document.querySelectorAll('[data-borderless]').forEach(function (btn) {
			var want = btn.getAttribute('data-borderless') === '1';
			btn.setAttribute('aria-pressed', want === !!state.borderless ? 'true' : 'false');
		});
		document.querySelectorAll('[data-view-switch]').forEach(function (btn) {
			btn.setAttribute('aria-pressed', btn.getAttribute('data-view-switch') === state.view ? 'true' : 'false');
		});

		var glowEl = document.getElementById('demo-ambient-glow');
		if (glowEl) glowEl.checked = !!state.ambientGlow;

		var rEl = document.getElementById('demo-radius');
		var oEl = document.getElementById('demo-opacity');
		var bEl = document.getElementById('demo-blur');
		var cEl = document.getElementById('demo-accent-picker');

		if (rEl) {
			rEl.value = state.radius;
			document.getElementById('demo-radius-val').textContent = state.radius + 'px';
		}
		if (oEl) {
			oEl.value = state.opacity;
			document.getElementById('demo-opacity-val').textContent = state.opacity + '%';
		}
		if (bEl) {
			bEl.value = state.blur;
			document.getElementById('demo-blur-val').textContent = state.blur + 'px';
		}
		if (cEl) {
			cEl.value = state.accent;
		}
	}

	function openArticle(id) {
		var article = ARTICLES[id] || ARTICLES['post-agentic'];
		state.view = 'single';
		state.articleId = id in ARTICLES ? id : 'post-agentic';

		document.getElementById('demo-home-panel').hidden = true;
		document.getElementById('demo-single-panel').hidden = false;

		document.getElementById('demo-crumb-cat').textContent = article.category;
		document.getElementById('demo-crumb-title').textContent = article.title;
		document.getElementById('demo-single-cat').textContent = article.category;
		document.getElementById('demo-single-title').textContent = article.title;
		document.getElementById('demo-single-date').textContent = article.date;
		document.getElementById('demo-single-date').setAttribute('datetime', article.dateIso);
		document.getElementById('demo-single-read').textContent = article.readTime;

		var img = document.getElementById('demo-single-img');
		img.src = article.image;
		img.alt = article.alt;

		var bodyWrap = document.getElementById('demo-single-body');
		bodyWrap.innerHTML = article.body.map(function (p) {
			return '<p>' + p + '</p>';
		}).join('');

		var tagsWrap = document.getElementById('demo-single-tags');
		tagsWrap.innerHTML = article.tags.map(function (t) {
			return '<span class="wp-seo-tag-pill">' + t + '</span>';
		}).join('');

		syncControls();
		window.scrollTo({ top: 0, behavior: 'smooth' });
	}

	function openHome(filterQuery) {
		state.view = 'home';
		document.getElementById('demo-home-panel').hidden = false;
		document.getElementById('demo-single-panel').hidden = true;

		var q = String(filterQuery || '').trim().toLowerCase();
		var cards = document.querySelectorAll('#demo-post-list .wp-seo-card');
		var shown = 0;
		cards.forEach(function (card) {
			var hay = (card.textContent || '').toLowerCase();
			var match = !q || hay.indexOf(q) !== -1;
			card.hidden = !match;
			if (match) shown += 1;
		});

		var emptyMsg = document.getElementById('demo-search-empty');
		if (emptyMsg) {
			emptyMsg.hidden = shown > 0;
		}
		syncControls();
	}

	document.addEventListener('DOMContentLoaded', function () {
		var fab = document.getElementById('demo-customizer-fab');
		var drawer = document.getElementById('demo-customizer-drawer');
		var closeBtn = document.getElementById('demo-customizer-close');

		function toggleDrawer(forceOpen) {
			var open = typeof forceOpen === 'boolean' ? forceOpen : drawer.hidden;
			drawer.hidden = !open;
			fab.setAttribute('aria-expanded', open ? 'true' : 'false');
		}

		if (fab && drawer) {
			fab.addEventListener('click', function () {
				toggleDrawer();
			});
		}
		if (closeBtn) {
			closeBtn.addEventListener('click', function () {
				toggleDrawer(false);
			});
		}

		document.querySelectorAll('[data-preset]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var slug = btn.getAttribute('data-preset');
				var p = PRESETS[slug];
				if (!p) return;
				state.preset = slug;
				state.radius = p.radius;
				state.opacity = p.opacity;
				state.blur = p.blur;
				state.borderless = p.borderless;
				state.ambientGlow = p.ambientGlow;
				state.canvas = p.canvas;
				state.surface = p.surface;
				state.accent = p.accent;
				state.accentHover = p.accentHover;
				state.heading = p.heading;
				state.body = p.body;
				state.muted = p.muted;
				applyStyles();
			});
		});

		document.querySelectorAll('[data-sidebar]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				state.sidebar = btn.getAttribute('data-sidebar');
				applyStyles();
			});
		});

		document.querySelectorAll('[data-borderless]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				state.borderless = btn.getAttribute('data-borderless') === '1';
				applyStyles();
			});
		});

		document.querySelectorAll('[data-view-switch]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				if (btn.getAttribute('data-view-switch') === 'single') {
					openArticle(state.articleId);
				} else {
					openHome('');
				}
			});
		});

		var glowEl = document.getElementById('demo-ambient-glow');
		if (glowEl) {
			glowEl.addEventListener('change', function () {
				state.ambientGlow = glowEl.checked;
				applyStyles();
			});
		}

		var rEl = document.getElementById('demo-radius');
		if (rEl) {
			rEl.addEventListener('input', function () {
				state.radius = Number(rEl.value);
				applyStyles();
			});
		}

		var oEl = document.getElementById('demo-opacity');
		if (oEl) {
			oEl.addEventListener('input', function () {
				state.opacity = Number(oEl.value);
				applyStyles();
			});
		}

		var bEl = document.getElementById('demo-blur');
		if (bEl) {
			bEl.addEventListener('input', function () {
				state.blur = Number(bEl.value);
				applyStyles();
			});
		}

		document.querySelectorAll('[data-accent]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var hex = btn.getAttribute('data-accent');
				state.accent = hex;
				state.accentHover = darkenHex(hex, 28);
				applyStyles();
			});
		});

		var picker = document.getElementById('demo-accent-picker');
		if (picker) {
			picker.addEventListener('input', function () {
				state.accent = picker.value;
				state.accentHover = darkenHex(picker.value, 28);
				applyStyles();
			});
		}

		document.querySelectorAll('[data-open-article]').forEach(function (el) {
			el.addEventListener('click', function (e) {
				e.preventDefault();
				openArticle(el.getAttribute('data-open-article'));
			});
		});

		document.querySelectorAll('[data-open-home]').forEach(function (el) {
			el.addEventListener('click', function (e) {
				e.preventDefault();
				openHome('');
				window.scrollTo({ top: 0, behavior: 'smooth' });
			});
		});

		document.querySelectorAll('[data-filter-cat]').forEach(function (el) {
			el.addEventListener('click', function (e) {
				e.preventDefault();
				openHome(el.getAttribute('data-filter-cat'));
			});
		});

		var searchForm = document.getElementById('demo-search-form');
		if (searchForm) {
			searchForm.addEventListener('submit', function (e) {
				e.preventDefault();
				var input = searchForm.querySelector('input[type="search"]');
				openHome(input ? input.value : '');
				var pop = document.getElementById('wp-seo-search-popover');
				var btn = document.getElementById('wp-seo-search-toggle');
				if (pop) pop.hidden = true;
				if (btn) btn.setAttribute('aria-expanded', 'false');
			});
		}

		var openFromBanner = document.getElementById('demo-open-customizer-btn');
		if (openFromBanner) {
			openFromBanner.addEventListener('click', function () {
				toggleDrawer(true);
			});
		}

		applyStyles();
	});
})();
