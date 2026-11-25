$(document).ready(function () {
	// Tangani pengiriman komentar
	$('#btn-submit-comment').on('click', function (e) {
		e.preventDefault();

		if (!isUserLoggedIn) {
			Swal.fire({
				title: 'Warning!',
				text: 'Anda harus login terlebih dahulu!',
				icon: 'warning',
				customClass: {
					confirmButton: 'btn btn-primary waves-effect waves-light',
				},
				buttonsStyling: false,
			}).then((result) => {
				if (result.isConfirmed) {
					window.location.href = baseUrl + 'Auth';
				}
			});
		} else {
			// Submit form jika user sudah login
			$('#comment').submit();
		}
	});
});
