(function ($) {
	'use strict';

	$(function () {
		var mediaFrame;
		var selectors = [
			{ button: '.sanghavi-hero-image-select', input: '#sanghavi-hero-image', preview: '#sanghavi-hero-image-preview', title: 'Choose a homepage image' },
			{ button: '.sanghavi-category-image-select', input: '#sanghavi-category-image', preview: '#sanghavi-category-image-preview', title: 'Choose a product category image' }
		];

		selectors.forEach(function (field) {
			$(document).on('click', field.button, function (event) {
				event.preventDefault();
				var $input = $(field.input);
				var $preview = $(field.preview);
				var frame = wp.media({
					title: field.title,
					button: { text: 'Use image' },
					multiple: false,
					library: { type: 'image' }
				});

				frame.on('select', function () {
					var image = frame.state().get('selection').first().toJSON();
					$input.val(image.id);
					$preview.empty().append($('<img>', {
						src: image.url,
						alt: '',
						css: { maxWidth: '360px', height: 'auto' }
					}));
				});

				mediaFrame = frame;
				mediaFrame.open();
			});
		});

		$(document).on('click', '.sanghavi-hero-image-remove, .sanghavi-category-image-remove', function (event) {
			event.preventDefault();
			var isHero = $(this).hasClass('sanghavi-hero-image-remove');
			$(isHero ? '#sanghavi-hero-image' : '#sanghavi-category-image').val('');
			$(isHero ? '#sanghavi-hero-image-preview' : '#sanghavi-category-image-preview').empty();
		});
	});
})(jQuery);
