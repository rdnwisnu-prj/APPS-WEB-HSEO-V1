$(document).ready(function () {
	// Menangani pengiriman form pencarian
	$('#cari-produk').on('submit', function (e) {
		e.preventDefault();

		const searchKeyword = $('#search-keyword').val(); // Ambil keyword pencarian

		if (window.isUserLoggedIn) {
			// Jika pengguna sudah login, kirim pencarian ke controller Produk
			window.location.href =
				window.baseUrl +
				'Produk?search_keyword=' +
				encodeURIComponent(searchKeyword);
		} else {
			// Jika pengguna belum login, tampilkan SweetAlert
			Swal.fire({
				title: 'Warning!',
				text: 'Anda harus login terlebih dahulu untuk melakukan pencarian!',
				icon: 'warning',
				customClass: {
					confirmButton: 'btn btn-primary waves-effect waves-light',
				},
				buttonsStyling: false,
			}).then((result) => {
				if (result.isConfirmed) {
					// Arahkan ke halaman login setelah konfirmasi
					window.location.href = window.baseUrl + 'Auth';
				}
			});
		}
	});

	// Cek status login hanya untuk tombol pencarian
	if (!window.isUserLoggedIn) {
		// Menonaktifkan form pencarian jika pengguna belum login
		$('#cari-produk input').prop('disabled', true);
	}
});
