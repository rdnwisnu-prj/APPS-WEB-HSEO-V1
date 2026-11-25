document.forms['form_kontak'].addEventListener('submit', function (e) {
	let hasError = false;

	// Reset all error messages
	document
		.querySelectorAll('.form-text.text-danger')
		.forEach(function (errorElement) {
			errorElement.classList.add('d-none');
			errorElement.innerText = '';
		});

	// Check email
	const emailField = this['email_kontak'];
	const emailError = document.querySelector('#email_error');
	if (!emailField.value.trim()) {
		hasError = true;
		emailError.innerText = 'Email harus diisi';
		emailError.classList.remove('d-none');
	}

	// Check phone number
	const phoneField = this['phone_kontak'];
	const phoneError = document.querySelector('#phone_error');
	if (!phoneField.value.trim()) {
		hasError = true;
		phoneError.innerText = 'Nomor telepon harus diisi';
		phoneError.classList.remove('d-none');
	}

	// Check company name
	const companyField = this['perusahaan_kontak'];
	const companyError = document.querySelector('#company_error');
	if (!companyField.value.trim()) {
		hasError = true;
		companyError.innerText = 'Nama perusahaan harus diisi';
		companyError.classList.remove('d-none');
	}

	// Check message
	const messageField = this['pesan_kontak'];
	const messageError = document.querySelector('#pesan_error');
	if (!messageField.value.trim()) {
		hasError = true;
		messageError.innerText = 'Pesan harus diisi';
		messageError.classList.remove('d-none');
	}

	// Prevent form submission if there are errors
	if (hasError) {
		e.preventDefault();
	}
});
