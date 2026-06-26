const phoneInput = document.querySelector('input[name="phone"]')

if (phoneInput) {
	const mask = IMask(phoneInput, {
		mask: '+{7} (000) 000-00-00',
	})
}
