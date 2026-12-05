// Inisialisasi DataTables v2+ untuk semua tabel data di panel admin (tampilan template Sales-CRM).
// - Kecualikan tabel dengan class "no-dt" pada <table>. Tabel ".datatable" diinisialisasi oleh script.js template.
// - Filter dropdown otomatis untuk kolom berjudul Status/Tipe/Kategori/Role/Jenis/Level/
//   Departemen/Industri, atau kolom mana pun yang <th>-nya diberi atribut data-filter.
// - Matikan sort per kolom dengan atribut data-nosort pada <th>.
$(document).ready(function () {
	if (!$.fn.DataTable) {
		return;
	}

	var FILTER_RE = /^(status|tipe|kategori|role|jenis|level|departemen|industri)$/i;
	var ACTION_RE = /^(action|aksi|lihat data)$/i;

	function esc(s) {
		return String(s).replace(/[&<>"']/g, function (c) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
		});
	}
	function regEsc(s) {
		return String(s).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
	}
	function cellText(node) {
		return $.trim($(node).text()).replace(/\s+/g, ' ');
	}

	$('table.table').not('.no-dt, .datatable').each(function () {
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

		// Klasifikasi kolom: aksi (tidak dicari/sort/export) & kandidat filter
		var actionCols = [], filterCols = [], noSort = [];
		$t.find('thead th').each(function (i) {
			var txt = $.trim($(this).text());
			if (ACTION_RE.test(txt) || txt === '') {
				actionCols.push(i);
			} else if ($(this).is('[data-filter]') || FILTER_RE.test(txt)) {
				filterCols.push({ idx: i, label: txt });
			}
			if ($(this).is('[data-nosort]') || /^no\.?$/i.test(txt)) {
				noSort.push(i);
			}
		});

		var api;
		try {
			api = $t.DataTable({
				layout: {
					topStart: 'search',
					topEnd: null,
					bottomStart: ['pageLength', 'info'],
					bottomEnd: 'paging',
				},
				pagingType: 'simple_numbers',
				lengthMenu: [10, 25, 50, 100],
				ordering: true,
				order: [], // pertahankan urutan dari server sampai user klik header
				autoWidth: false,
				pageLength: 10,
				columnDefs: [
					{ searchable: false, orderable: false, targets: actionCols },
					{ orderable: false, targets: noSort },
				],
				language: {
					search: '',
					searchPlaceholder: 'Cari data…',
					lengthMenu: '_MENU_ / hal',
					info: 'Menampilkan _START_–_END_ dari _TOTAL_',
					infoEmpty: 'Tidak ada data',
					infoFiltered: '(disaring dari _MAX_)',
					zeroRecords: 'Data tidak ditemukan',
					emptyTable: 'Belum ada data',
					paginate: {
						previous: '<i class="ti ti-arrow-left"></i>',
						next: '<i class="ti ti-arrow-right"></i>',
					},
				},
			});
		} catch (e) {
			if (window.console) {
				console.error('DataTable gagal untuk', this, e);
			}
			return;
		}

		var $wrap = $(api.table().container());

		// Ikon cari pada kolom pencarian bawaan
		var $search = $wrap.find('.dt-search').first();
		var $input = $search.find('input[type="search"]');
		$input.attr('aria-label', 'Cari data');
		$input.wrap('<div class="input-group input-group-flat"></div>')
			.after('<span class="input-group-text"><i class="ti ti-search" aria-hidden="true"></i></span>');

		// ---------- Filter + Export CSV (sebelah kanan baris atas) ----------
		var $tools = $('<div class="d-flex align-items-center flex-wrap gap-2 ms-md-auto"></div>');

		filterCols.forEach(function (f) {
			var seen = {}, opts = [];
			api.column(f.idx).nodes().each(function (n) {
				var v = cellText(n);
				if (v && !seen[v]) {
					seen[v] = 1;
					opts.push(v);
				}
			});
			if (opts.length < 2 || opts.length > 30) {
				return;
			}
			opts.sort(function (a, b) {
				return a.localeCompare(b, 'id', { numeric: true });
			});
			var html = '<option value="">' + esc(f.label) + ': Semua</option>';
			opts.forEach(function (o) {
				html += '<option value="' + esc(o) + '">' + esc(o) + '</option>';
			});
			$('<select class="form-select form-select-sm w-auto" aria-label="Filter ' + esc(f.label) + '"></select>')
				.html(html)
				.on('change', function () {
					var v = this.value;
					api.column(f.idx).search(v ? '^\\s*' + regEsc(v) + '\\s*$' : '', true, false).draw();
				})
				.appendTo($tools);
		});

		var $csv = $('<button type="button" class="btn btn-sm btn-outline-light shadow"><i class="ti ti-download me-1" aria-hidden="true"></i>Export CSV</button>');
		$csv.on('click', function () {
			var head = [], keep = [];
			$t.find('thead th').each(function (i) {
				if (actionCols.indexOf(i) === -1) {
					keep.push(i);
					head.push(cellText(this));
				}
			});
			var lines = [head];
			api.rows({ search: 'applied', order: 'applied' }).every(function () {
				var tds = $(this.node()).children('td');
				lines.push(keep.map(function (i) {
					return cellText(tds[i]);
				}));
			});
			var csv = lines.map(function (r) {
				return r.map(function (v) {
					v = String(v == null ? '' : v);
					if (/^[=+\-@\t\r]/.test(v)) v = "'" + v; // cegah CSV formula injection
					return /[",\n;]/.test(v) ? '"' + v.replace(/"/g, '""') + '"' : v;
				}).join(',');
			}).join('\r\n');
			var name = ($.trim($('h1, h4, .page-title').first().text()) || 'export')
				.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'export';
			var blob = new Blob(['﻿' + csv], { type: 'text/csv;charset=utf-8' });
			var a = document.createElement('a');
			a.href = URL.createObjectURL(blob);
			a.download = name + '-' + new Date().toISOString().slice(0, 10) + '.csv';
			document.body.appendChild(a);
			a.click();
			setTimeout(function () {
				URL.revokeObjectURL(a.href);
				a.remove();
			}, 0);
		});
		$tools.append($csv);

		// Letakkan sejajar dengan kolom pencarian pada baris yang sama
		// (search kiri, filter + export kanan, satu baris; turun rapi di layar kecil)
		// DataTables 3 + Bootstrap 5 tidak memberi class "dt-layout-cell"; sel berclass dt-layout-start/full.
		var $cell = $search.closest('.dt-layout-cell, .dt-layout-start, .dt-layout-full');
		if ($cell.length) {
			$cell.removeClass('col-md-auto me-auto').addClass('d-flex flex-wrap align-items-center gap-2 w-100').append($tools);
			$input.addClass('ms-0');
			$search.addClass('mb-0');
		} else {
			$wrap.prepend($tools);
		}
	});
});
