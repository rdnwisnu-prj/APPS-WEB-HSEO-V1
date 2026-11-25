document.addEventListener('DOMContentLoaded', function () {
	const changePasswordForm = document.getElementById('changepasswordadmin');

	if (changePasswordForm) {
		changePasswordForm.addEventListener('submit', function (event) {
			event.preventDefault();

			const currentPasswordAdmin = document.getElementById(
				'current_passwordadmin'
			);
			const newPasswordAdmin = document.getElementById('new_passwordadmin1');
			const confirmPasswordAdmin =
				document.getElementById('new_passwordadmin2');

			function setError(element, message) {
				const errorElement = element
					.closest('.form-password-toggle')
					.querySelector('.form-text.text-danger');
				errorElement.innerHTML = message || '';
			}

			let isValid = true;

			if (currentPasswordAdmin.value === '') {
				setError(currentPasswordAdmin, 'Password Saat ini tidak boleh kosong');
				isValid = false;
			} else if (currentPasswordAdmin.value.length < 8) {
				setError(currentPasswordAdmin, 'Password harus lebih dari 8 karakter');
				isValid = false;
			}

			if (newPasswordAdmin.value.length < 8) {
				setError(newPasswordAdmin, 'Password baru harus lebih dari 8 karakter');
				isValid = false;
			} else {
				setError(newPasswordAdmin);
			}

			if (confirmPasswordAdmin.value !== newPasswordAdmin.value) {
				setError(confirmPasswordAdmin, 'Password tidak sama');
				isValid = false;
			} else {
				setError(confirmPasswordAdmin);
			}

			if (isValid) {
				changePasswordForm.submit();
			}
		});
	}
});
