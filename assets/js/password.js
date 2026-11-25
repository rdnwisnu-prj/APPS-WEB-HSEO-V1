document.addEventListener('DOMContentLoaded', function () {
	const changePasswordForm = document.getElementById('changepassword');

	if (changePasswordForm) {
		// Cek apakah form dengan ID 'changepassword' ada di halaman
		changePasswordForm.addEventListener('submit', function (event) {
			event.preventDefault(); // Mencegah submit form sebelum validasi selesai

			// Ambil elemen input
			const currentPassword = document.getElementById('current_password');
			const newPassword = document.getElementById('new_password1');
			const confirmPassword = document.getElementById('new_password2');

			// Ambil elemen kecil untuk menampilkan pesan error menggunakan pendekatan berbeda
			const currentPasswordError = currentPassword
				.closest('.form-password-toggle')
				.querySelector('.form-text.text-danger');
			const newPasswordError = newPassword
				.closest('.form-password-toggle')
				.querySelector('.form-text.text-danger');
			const confirmPasswordError = confirmPassword
				.closest('.form-password-toggle')
				.querySelector('.form-text.text-danger');

			// Bersihkan pesan error
			currentPasswordError.innerHTML = '';
			newPasswordError.innerHTML = '';
			confirmPasswordError.innerHTML = '';

			let isValid = true;

			// Validasi Current Password
			if (currentPassword.value.length < 6) {
				currentPasswordError.innerHTML = 'Password harus lebih dari 8 karakter';
				isValid = false;
			}

			// Validasi New Password
			if (newPassword.value === '') {
				newPasswordError.innerHTML = 'Please enter new password';
				isValid = false;
			} else if (newPassword.value.length < 6) {
				newPasswordError.innerHTML = 'Password harus lebih dari 8 karakter';
				isValid = false;
			}

			// Validasi Confirm New Password
			if (confirmPassword.value === '') {
				confirmPasswordError.innerHTML = 'Please enter new password';
				isValid = false;
			} else if (confirmPassword.value.length < 6) {
				confirmPasswordError.innerHTML = 'Password harus lebih dari 8 karakter';
				isValid = false;
			} else if (confirmPassword.value !== newPassword.value) {
				confirmPasswordError.innerHTML = 'Password tidak sama';
				isValid = false;
			}

			// Jika semua validasi lolos, submit form
			if (isValid) {
				this.submit();
			}
		});
	}
});
