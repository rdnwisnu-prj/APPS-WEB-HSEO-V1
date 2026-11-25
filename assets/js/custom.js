(function () {
	'use strict';
	$('.select2form').select2();

	$('.select2Kategori').select2({
		dropdownParent: $('#editUser'),
	});

	$('.select2Provinsi').select2({
		dropdownParent: $('#editUser'),
	});

	$('.select2Kota').select2({
		dropdownParent: $('#editUser'),
	});
})();

$(document).ready(function () {
	// Ambil kota perusahaan yang sudah tersimpan saat halaman dimuat
	let selectedKota = $('#kota_perusahaan').data('selected-kota');

	loadKota($('#provinsi_perusahaan').val(), selectedKota);

	// Ketika provinsi berubah, muat ulang kota yang sesuai
	$('#provinsi_perusahaan').change(function () {
		let provinsiId = $(this).val();
		loadKota(provinsiId);
	});

	function loadKota(provinsiId, selectedKota = '') {
		$('#kota_perusahaan').empty(); // Kosongkan daftar kota
		$.ajax({
			url: base_url + 'Auth/getKotabyProvinsi', // URL ke controller
			method: 'POST',
			data: { provinsi_id: provinsiId },
			dataType: 'json',
			success: function (data) {
				$('#kota_perusahaan').append('<option value=""></option>'); // Tambahkan opsi kosong
				$.each(data, function (index, kota) {
					let selected = kota.id_kota == selectedKota ? 'selected' : '';
					$('#kota_perusahaan').append(
						'<option value="' +
							kota.id_kota +
							'" ' +
							selected +
							'>' +
							kota.nama_kota +
							'</option>'
					);
				});
			},
		});
	}
});
