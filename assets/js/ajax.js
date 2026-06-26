jQuery(function ($) {
	$('.blog__catalog').on('click', '.blog__catalog-load', function () {
		const button = $(this)
		const loader = button.siblings('.blog__catalog-loader')

		loader.removeClass('hidden')
		button.addClass('hidden')

		let offset = parseInt(button.data('offset'))
		const posts_per_page = 3
		const cf_total = parseInt(button.data('cf-total'))
		const wp_total = parseInt(button.data('wp-total'))
		let shown = button.data('shown').toString().split(',').map(Number)
		const cf_ids = button.data('cf-count') > 0 ? shown.slice(0, cf_total) : []

		$.ajax({
			url: my_ajax.ajax_url,
			type: 'POST',
			data: {
				action: 'load_more_posts',
				offset: offset,
				posts_per_page: posts_per_page,
				shown: shown.join(','),
				cf_ids: cf_ids.join(','),
			},
			success: function (response) {
				if (response.trim() !== '') {
					$('.blog__posts').append(response)

					let new_ids = $(response)
						.map(function () {
							return parseInt($(this).data('id'))
						})
						.get()

					shown = shown.concat(new_ids)
					button.data('shown', shown.join(','))
					offset += new_ids.length
					button.data('offset', offset)

					const total_posts = cf_total + wp_total

					if (shown.length >= total_posts) {
						loader.addClass('hidden')
						button.addClass('hidden')
					} else {
						loader.addClass('hidden')
						button.removeClass('hidden')
					}
				} else {
					loader.addClass('hidden')
					button.addClass('hidden')
				}
			},
			error: function () {
				loader.addClass('hidden')
				button.removeClass('hidden')
			},
		})
	})

	$('.catalog__wrapper').on('click', '.catalog__load', function () {
		const button = $(this)
		const loader = button.siblings('.catalog__loader')

		loader.removeClass('hidden')
		button.addClass('hidden')

		let offset = parseInt(button.data('offset'))
		const posts_per_page = 10
		const total = parseInt(button.data('total'))

		$.ajax({
			url: my_ajax.ajax_url,
			type: 'POST',
			data: {
				action: 'load_more_blog_posts',
				offset: offset,
				posts_per_page: posts_per_page,
			},
			success: function (response) {
				if (response.trim() !== '') {
					$('.catalog__posts').append(response)

					offset += posts_per_page
					button.data('offset', offset)

					if (offset >= total) {
						loader.addClass('hidden')
						button.addClass('hidden')
					} else {
						loader.addClass('hidden')
						button.removeClass('hidden')
					}
				} else {
					loader.addClass('hidden')
					button.addClass('hidden')
				}
			},

			error: function () {
				loader.addClass('hidden')
				button.removeClass('hidden')
			},
		})
	})
})
