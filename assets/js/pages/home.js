jQuery(function ($) {
	const hero = document.querySelector('.hero__wrapper')
	const categories = document.querySelector('.categories__slider')

	if (hero) {
		new Swiper(hero, {
			loop: true,
			effect: 'fade',
			fadeEffect: {
				crossFade: true,
			},
			navigation: {
				nextEl: '.hero__next',
				prevEl: '.hero__prev',
			},
			pagination: {
				el: '.hero__pagination',
				clickable: true,
			},
			autoplay: {
				delay: 5000,
				disableOnInteraction: false,
			},
			speed: 800,
		})
	}

	if (categories) {
		new Swiper(categories, {
			slidesPerView: 6,
			spaceBetween: 30,
			navigation: {
				nextEl: '.categories__next',
				prevEl: '.categories__prev',
			},
			autoplay: {
				delay: 5000,
				disableOnInteraction: false,
			},
			speed: 800,
			breakpoints: {
				0: {
					slidesPerView: 2,
					spaceBetween: 15,
				},
				501: {
					slidesPerView: 3,
					spaceBetween: 15,
				},
				701: {
					slidesPerView: 4,
					spaceBetween: 15,
				},
				1001: {
					slidesPerView: 5,
					spaceBetween: 15,
				},
				1401: {
					slidesPerView: 6,
					spaceBetween: 30,
				},
			},
		})
	}

	document.querySelectorAll('.products__swiper').forEach(el => {
		const wrap = el.closest('.products__slider')
		const prev = wrap.querySelector('.products__prev')
		const next = wrap.querySelector('.products__next')

		new Swiper(el, {
			slidesPerView: 4,
			spaceBetween: 10,
			navigation: {
				prevEl: prev,
				nextEl: next,
			},
			breakpoints: {
				1: { slidesPerView: 2 },
				401: { slidesPerView: 1 },
				801: { slidesPerView: 2 },
				1101: { slidesPerView: 3 },
				1401: { slidesPerView: 4 },
			},
		})
	})
})
