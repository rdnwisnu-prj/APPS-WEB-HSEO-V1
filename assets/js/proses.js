$(function () {
	var SweetAlert = function () {};

	SweetAlert.prototype.init = function () {
		// Panel admin (flag di templates/footer.php) memakai gaya toast halaman login.
		const isAdmin = window.HX_ADMIN_TOAST === true;
		const TOAST_TIMER = isAdmin ? 2000 : 1500;
		// Kelas tombol dialog: admin memakai komponen template Sales-CRM, publik/peserta tetap gaya lama.
		const BTN_CANCEL = isAdmin ? 'btn btn-light' : 'btn btn-label-secondary waves-effect waves-light';
		const btnOk = function (variant, gap) {
			return isAdmin ? 'btn btn-' + variant + (gap ? ' me-2' : '') : 'btn btn-' + variant + (gap ? ' me-3' : '') + ' waves-effect waves-light';
		};
		const Toast = Swal.mixin(
			isAdmin
				? {
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timerProgressBar: true,
					}
				: {
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timerProgressBar: false,
						customClass: {
							popup: 'colored-toast', // Menggunakan custom class untuk mengatur ukuran font title
						},
					}
		);

		// Cek apakah elemen .flash-data ada
		const flashDataElem = document.querySelector('.flash-data');
		if (flashDataElem) {
			const flashData = flashDataElem.dataset.flashdata;
			if (flashData) {
				Toast.fire({
					icon: 'success',
					title: flashData,
					timer: TOAST_TIMER, // Mengatur durasi Toast untuk pesan sukses
				});
			}
		}

		const flashSuccessElem = document.querySelector('.flash-success');
		if (flashSuccessElem) {
			const flashSuccessData = flashSuccessElem.dataset.flashdata;
			if (flashSuccessData) {
				Toast.fire({
					icon: 'success',
					title: flashSuccessData,
					timer: TOAST_TIMER, // Mengatur durasi Toast untuk pesan sukses
				});
			}
		}

		const flashErrorElem = document.querySelector('.flash-error');
		if (flashErrorElem) {
			const flashErrorData = flashErrorElem.dataset.flashdata;
			if (flashErrorData) {
				Toast.fire({
					icon: 'error',
					title: flashErrorData,
					timer: TOAST_TIMER, // Mengatur durasi Toast untuk pesan sukses
				});
			}
		}

		// Cek apakah elemen .flash-login ada
		const flashLoginElem = document.querySelector('.flash-login');
		if (flashLoginElem) {
			const flashLoginData = flashLoginElem.dataset.flashdata;
			if (flashLoginData) {
				Toast.fire({
					icon: 'success',
					position: 'top-end',
					title: 'Anda ' + flashLoginData,
					timer: TOAST_TIMER, // Mengatur durasi Toast untuk pesan sukses
				});
			}
		}

		// Cek apakah elemen .flash-failed ada
		const flashFailedElem = document.querySelector('.flash-failed');
		if (flashFailedElem) {
			const flashFailedProses = flashFailedElem.dataset.flashdata;
			if (flashFailedProses) {
				Toast.fire({
					icon: 'error',
					title: flashFailedProses,
					timer: TOAST_TIMER, // Mengatur durasi Toast untuk pesan sukses
				});
			}
		}

		// Cek apakah elemen .flash-logout ada
		const flashLogoutElem = document.querySelector('.flash-logout');
		if (flashLogoutElem) {
			const flashLogoutProses = flashLogoutElem.dataset.flashdata;
			if (flashLogoutProses) {
				Swal.fire({
					icon: 'success',
					title: flashLogoutProses,
					timer: 1500, // Mengatur durasi Toast untuk pesan sukses
				});
			}
		}

		$(document).on('click', '.btn-logout', function (e) {
			e.preventDefault();
			const href = $(this).attr('href');

			Swal.fire({
				title: 'Apakah Anda yakin ingin logout?',
				text: 'Anda akan keluar dari sistem!',
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Logout',
				customClass: {
					confirmButton: btnOk('danger', true),
					cancelButton: BTN_CANCEL,
				},
				buttonsStyling: false,
			}).then((result) => {
				if (result.isConfirmed) {
					document.location.href = href;
				}
			});
		});

		$(document).on('click', '.btn-destroy', function (e) {
			e.preventDefault();
			const href = $(this).attr('href');

			Swal.fire({
				title: 'Apakah anda yakin?',
				text: 'Data akan dihapus',
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Hapus Data !',
				customClass: {
					confirmButton: btnOk('primary', true),
					cancelButton: BTN_CANCEL,
				},
				buttonsStyling: false,
			}).then((result) => {
				if (result.isConfirmed) {
					$.post(href, function (response) {
						Toast.fire({
							icon: 'success',
							title: 'Data berhasil dihapus',
							timer: TOAST_TIMER,
						});
						setTimeout(function () {
							location.reload();
						}, 2000);
					}).fail(function () {
						Toast.fire({
							icon: 'error',
							title: 'Terjadi kesalahan saat menghapus data.',
							timer: TOAST_TIMER,
						});
					});
				}
			});
		});

		$(document).on('click', '.btn-register-member', function (e) {
			e.preventDefault();

			Swal.fire({
				title: 'Apakah Anda yakin ingin mendaftar?',
				text: 'Anda akan terdaftar di agenda ini.',
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Ya, Daftar!',
				customClass: {
					confirmButton: btnOk('success', true),
					cancelButton: BTN_CANCEL,
				},
				buttonsStyling: false,
			}).then((result) => {
				if (result.isConfirmed) {
					// AJAX untuk menambahkan data ke tab_agenda_list
					$.ajax({
						url: base_url + 'Agenda/registerAgenda',
						type: 'POST',
						data: { agenda_id: $('#agenda_id').val() },
						success: function (response) {
							Swal.fire({
								icon: 'success',
								title: 'Anda telah terdaftar di agenda ini.',
								timer: 1500,
								showConfirmButton: false,
							}).then(() => {
								// Refresh halaman setelah sukses
								window.location.reload();
							});
						},
						error: function () {
							Swal.fire({
								icon: 'error',
								title: 'Gagal mendaftar. Silakan coba lagi.',
								timer: 1500,
							});
						},
					});
				}
			});
		});

		// Fungsi SweetAlert untuk pengguna yang belum login
		$(document).on('click', '.btn-register-guest', function (e) {
			e.preventDefault();

			Swal.fire({
				title: 'Warning!',
				text: 'Anda harus login terlebih dahulu!',
				icon: 'warning',
				customClass: {
					confirmButton: btnOk('primary', false),
				},
				buttonsStyling: false,
			}).then((result) => {
				if (result.isConfirmed) {
					window.location.href = base_url + 'Auth';
				}
			});
		});

		// Menangani perubahan status checkbox dengan AJAX
		$(document).on('change', '.toggle-status', function (e) {
			e.preventDefault();

			const isChecked = $(this).is(':checked') ? 1 : 0;
			const memberId = $(this).data('id');
			const updateUrl = $(this).data('url'); // URL dari controller update_status

			Swal.fire({
				title: 'Apakah Anda yakin?',
				text: isChecked
					? 'Mengaktifkan status member ini.'
					: 'Menonaktifkan status member ini.',
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Ya, Ubah Status!',
				customClass: {
					confirmButton: btnOk('primary', true),
					cancelButton: BTN_CANCEL,
				},
				buttonsStyling: false,
			}).then((result) => {
				if (result.isConfirmed) {
					$.ajax({
						url: updateUrl,
						type: 'POST',
						dataType: 'json',
						data: {
							id_member: memberId,
							is_member: isChecked,
						},
						success: function (response) {
							if (response.status === 'success') {
								Swal.fire({
									icon: 'success',
									title: 'Status berhasil diperbarui!',
									timer: 1500,
								});
							} else {
								Swal.fire({
									icon: 'error',
									title: 'Gagal memperbarui status.',
									timer: 1500,
								});
							}
						},
						error: function () {
							Swal.fire({
								icon: 'error',
								title: 'Terjadi kesalahan pada server.',
								timer: 1500,
							});
						},
					});
				} else {
					// Kembalikan ke status awal jika user membatalkan
					$(this).prop('checked', !isChecked);
				}
			});
		});
	};
	var sweetAlert = new SweetAlert();
	sweetAlert.init();
});
