jQuery(function ($) {
	const btn = document.querySelector('.header__catalog')
	const headerBottom = document.querySelector('.header__bottom')

	if (!btn || !headerBottom) return

	btn.addEventListener('mouseenter', () => {
		headerBottom.classList.add('opened')
	})

	btn.addEventListener('mouseleave', () => {
		headerBottom.classList.remove('opened')
	})

	headerBottom.addEventListener('mouseenter', () => {
		headerBottom.classList.add('opened')
	})

	headerBottom.addEventListener('mouseleave', () => {
		headerBottom.classList.remove('opened')
	})

	$(document).on('click', '.add_to_cart_button', function () {
		var $btn = $(this)
		var $loader = $btn.siblings('.loader')
		$loader.removeClass('hidden')
		$btn.addClass('hidden')
	})

	$(document.body).on(
		'added_to_cart',
		function (event, fragments, cart_hash, $button) {
			var $btn = $button
			var $loader = $btn.siblings('.loader')
			$loader.toggleClass('hidden')
			$btn.toggleClass('hidden')
		},
	)

	document.querySelectorAll('.lightgallery').forEach(function (gallery) {
		lightGallery(gallery, {
			plugins: [lgZoom, lgThumbnail, lgFullscreen],
			speed: 500,
			thumbnail: true,
			zoom: true,
			fullScreen: true,
			selector: 'a',
		})
	})

	document.querySelectorAll('.product__slider').forEach(function (el) {
		const slides = el.querySelectorAll('.swiper-slide')
		if (slides.length <= 1) return

		const swiper = new Swiper(el, {
			slidesPerView: 1,
			speed: 500,
			pagination: {
				el: el.querySelector('.product__pagination'),
				clickable: true,
			},
		})

		const zones = el.querySelectorAll('.product__zone')

		zones.forEach(zone => {
			zone.addEventListener('mouseenter', () => {
				swiper.slideTo(Number(zone.dataset.index), 300)
			})
		})
	})

	const headerTopSwiper = document.querySelector('.header__top-swiper')

	if (headerTopSwiper) {
		new Swiper(headerTopSwiper, {
			slidesPerView: 'auto',
			spaceBetween: 32,
			navigation: {
				nextEl: '.header__top-next',
				prevEl: '.header__top-prev',
			},
			speed: 400,
			spaceBetween: 32,
			breakpoints: {
				0: {
					spaceBetween: 20,
				},
				601: {
					spaceBetween: 32,
				},
			},
		})
	}

	const footerSwiper = document.querySelector('.footer__swiper')

	if (footerSwiper) {
		new Swiper(footerSwiper, {
			slidesPerView: 4,
			spaceBetween: 50,
			speed: 400,
			pagination: {
				el: '.footer__pagination',
				clickable: true,
			},
			autoplay: {
				delay: 5000,
				disableOnInteraction: false,
			},
			breakpoints: {
				0: {
					slidesPerView: 1,
					spaceBetween: 0,
				},
				601: {
					slidesPerView: 2,
					spaceBetween: 30,
				},
				901: {
					slidesPerView: 3,
					spaceBetween: 30,
				},
				1201: {
					slidesPerView: 4,
					spaceBetween: 50,
				},
			},
		})
	}
})
