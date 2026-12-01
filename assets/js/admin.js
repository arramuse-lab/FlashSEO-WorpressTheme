(function ($) {
	'use strict';

	$(function () {
		$('.wp-seo-color-picker').wpColorPicker();

		$('.wp-seo-range').on('input change', function () {
			var unit = $(this).data('unit') || '';
			$(this).next('.wp-seo-range-val').text($(this).val() + unit);
		});

		$('.wp-seo-preset-radio').on('change', function () {
			var slug = $(this).val();
			$('.wp-seo-preset-tile').removeClass('is-selected');
			$(this).closest('.wp-seo-preset-tile').addClass('is-selected');

			if (!window.flashSeoAdmin || !window.flashSeoAdmin.presets || !window.flashSeoAdmin.presets[slug]) {
				return;
			}

			var p = window.flashSeoAdmin.presets[slug];
			$('#wp_seo_box_radius').val(p.box_radius).trigger('input');
			$('#wp_seo_glass_opacity').val(p.glass_opacity).trigger('input');
			$('#wp_seo_glass_blur').val(p.glass_blur).trigger('input');
			$('input[name="flash_seo_options[borderless]"][value="' + (p.borderless ? '1' : '0') + '"]').prop('checked', true);
			$('#wp_seo_ambient_glow').prop('checked', !!p.ambient_glow);

			var colors = [
				'color_canvas',
				'color_surface',
				'color_accent',
				'color_accent_hover',
				'color_heading',
				'color_body',
				'color_muted'
			];
			colors.forEach(function (key) {
				if (p[key]) {
					$('#wp_seo_' + key).wpColorPicker('color', p[key]);
				}
			});
		});

		$('.wp-seo-upload-btn').on('click', function (e) {
			e.preventDefault();
			if (!window.wp || !window.wp.media) {
				return;
			}
			var targetSelector = $(this).data('target');
			var frame = wp.media({
				title: (window.flashSeoAdmin && window.flashSeoAdmin.mediaTitle) || 'Select Image',
				button: { text: (window.flashSeoAdmin && window.flashSeoAdmin.mediaButton) || 'Use Image' },
				multiple: false
			});

			frame.on('select', function () {
				var attachment = frame.state().get('selection').first().toJSON();
				if (attachment && attachment.url) {
					$(targetSelector).val(attachment.url);
				}
			});

			frame.open();
		});
	});
})(jQuery);
