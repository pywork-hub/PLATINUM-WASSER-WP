jQuery(function ($) {
	const main = new Swiper('.card__gallery', {
		slidesPerView: 1,
		grabCursor: true,
		speed: 800,
		effect: 'fade',
		fadeEffect: {
			crossFade: true,
		},
		autoplay: {
			delay: 5000,
			disableOnInteraction: false,
		},
		navigation: {
			nextEl: '.card__gallery-next',
			prevEl: '.card__gallery-prev',
		},
		pagination: {
			el: '.card__gallery-dots',
			clickable: true,
		},
	})

	const tabs = document.querySelectorAll('.card__info-tab')
	const blocks = {
		description: document.querySelector('.card__info-description'),
		characteristics: document.querySelector('.card__info-characteristics'),
	}

	tabs.forEach((tab, index) => {
		tab.addEventListener('click', function () {
			tabs.forEach(t => t.classList.remove('picked'))

			this.classList.add('picked')

			Object.values(blocks).forEach(el => {
				if (el) el.classList.remove('picked')
			})

			if (index === 0) {
				blocks.description?.classList.add('picked')
			} else {
				blocks.characteristics?.classList.add('picked')
			}
		})
	})

	document.addEventListener('click', function (e) {
		const minus = e.target.closest('.card__qty-minus')
		const plus = e.target.closest('.card__qty-plus')

		if (!minus && !plus) return

		const wrapper = e.target.closest('.card__qty')
		const input = wrapper.querySelector('.card__qty-input')

		const max = parseInt(input.getAttribute('max')) || 9999
		let value = parseInt(input.value || 1)

		if (minus) value = Math.max(1, value - 1)
		if (plus) value = Math.min(max, value + 1)

		input.value = value

		const addBtn = document.querySelector('.add_to_cart_button')

		if (addBtn) {
			addBtn.setAttribute('data-quantity', value)
		}
	})

	document.addEventListener('input', function (e) {
		const input = e.target.closest('.card__qty-input')
		if (!input) return

		const wrapper = input.closest('.card__qty')
		const btn = wrapper
			.closest('.card__foot')
			.querySelector('.add_to_cart_button')

		const max = parseInt(input.getAttribute('max')) || 9999
		let value = parseInt(input.value || 1)

		if (value > max) value = max
		if (value < 1) value = 1

		input.value = value

		if (btn) {
			btn.setAttribute('data-quantity', value)

			const url = new URL(btn.href, window.location.origin)
			url.searchParams.set('quantity', value)
			btn.href = url.toString()
		}
	})
})
