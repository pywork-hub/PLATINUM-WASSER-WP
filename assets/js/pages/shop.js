jQuery(function ($) {
	$(document).on('click', '.catalog__toggle', function () {
		$('.catalog__filters').addClass('active')
	})
	$(document).on('click', '.catalog__close', function () {
		$('.catalog__filters').removeClass('active')
	})
})
