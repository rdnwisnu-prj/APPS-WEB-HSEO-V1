// Inisialisasi DataTables untuk semua tabel data di panel admin.
// Kecualikan tabel tertentu dengan menambahkan class "no-dt" pada <table>.
$(document).ready(function () {
	if (!$.fn.DataTable) {
		return;
	}

	$('table.table').not('.no-dt').each(function () {
		var $t = $(this);

		// Lewati jika sudah diinisialisasi atau tidak punya header
		if ($.fn.dataTable.isDataTable(this) || !$t.find('thead th').length) {
			return;
		}

		// Baris placeholder "belum ada data" (colspan) dibuang agar tidak error;
		// DataTables menampilkan pesan kosong sendiri (emptyTable).
		$t.find('tbody tr')
			.filter(function () {
				return $(this).children('td[colspan]').length > 0;
			})
			.remove();

		// Kolom Action/Aksi/kosong tidak ikut dicari
		var noSearch = [];
		$t.find('thead th').each(function (i) {
			var txt = $.trim($(this).text());
			if (/^(action|aksi)$/i.test(txt) || txt === '') {
				noSearch.push(i);
			}
		});

		try {
			$t.DataTable({
				bFilter: true,
				sDom: 'ftlpi',
				responsive: true,
				ordering: false,
				autoWidth: false,
				pageLength: 10,
				columnDefs: [{ searchable: false, targets: noSearch }],
				language: {
					search: 'Cari:',
					lengthMenu: 'Tampilkan _MENU_ data',
					info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
					infoEmpty: 'Tidak ada data',
					infoFiltered: '(disaring dari _MAX_ data)',
					zeroRecords: 'Data tidak ditemukan',
					emptyTable: 'Belum ada data',
					paginate: {
						next: '<i class="ti ti-arrow-right"></i>',
						previous: '<i class="ti ti-arrow-left"></i> ',
					},
				},
			});
		} catch (e) {
			if (window.console) {
				console.error('DataTable gagal untuk', this, e);
			}
		}
	});
});
