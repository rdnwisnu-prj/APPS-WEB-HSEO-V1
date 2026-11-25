$(document).ready(function () {
	const produkData = window.produkData;
	const itemsPerPage = 20;
	let currentPage = 1;

	// Fungsi untuk menampilkan produk berdasarkan halaman
	function displayProduk(page, filteredData) {
		const startIndex = (page - 1) * itemsPerPage;
		const endIndex = page * itemsPerPage;
		const pageData = filteredData.slice(startIndex, endIndex);

		const produkContainer = $('#produk-container');
		produkContainer.empty();

		pageData.forEach((item) => {
			const imgHtml = `
                <img src="${window.baseUrl}uploads/img/member/produk/${item.foto_produk}" alt="" class="product-image ${!window.isUserLoggedIn ? 'blur' : ''}">
            `;

			produkContainer.append(`
                <div class="col-lg-3">
                    <div class="product-card">
                        <div class="img">
                            ${imgHtml}
                            <div class="btns">
                                <a href="javascript:void(0)" class="butn btn-detail" data-id="${item.id_produk}">
                                    <span> <i class="la la-eye me-2"></i> Detail</span>
                                </a>
                            </div>
                        </div>
                        <div class="info pt-30">
                            <a href="#" class="title">${item.nama_produk}</a>
                            <strong class="price">
                                <h6>${item.nama_perusahaan}</h6>
                            </strong>
                        </div>
                    </div>
                </div>
            `);
		});
	}

	// Fungsi untuk mengatur pagination
	function setupPagination(data) {
		const totalPages = Math.ceil(data.length / itemsPerPage);
		const paginationContainer = $('#pagination-produk');
		paginationContainer.empty();

		const maxVisiblePages = 5; // Jumlah maksimum pagination yang terlihat
		let startPage = currentPage - Math.floor(maxVisiblePages / 2);
		let endPage = currentPage + Math.floor(maxVisiblePages / 2);

		// Pastikan rentang halaman tetap valid
		if (startPage < 1) {
			startPage = 1;
			endPage = Math.min(maxVisiblePages, totalPages);
		}

		if (endPage > totalPages) {
			endPage = totalPages;
			startPage = Math.max(1, totalPages - maxVisiblePages + 1);
		}

		// Tambahkan tombol "Prev" jika halaman > 1
		if (currentPage > 1) {
			paginationContainer.append(`
				<a href="javascript:void(0)" class="page-link" data-page="${currentPage - 1}">
					<span class="text text-uppercase"><i class="la la-angle-left"></i> prev</span>
				</a>
			`);
		}

		// Tambahkan tombol nomor halaman dalam rentang yang telah ditentukan
		for (let i = startPage; i <= endPage; i++) {
			paginationContainer.append(`
				<a href="javascript:void(0)" class="page-link ${i === currentPage ? 'active' : ''}" data-page="${i}">
					<span>${i}</span>
				</a>
			`);
		}

		// Tambahkan tombol "Next" jika halaman < total halaman
		if (currentPage < totalPages) {
			paginationContainer.append(`
				<a href="javascript:void(0)" class="page-link" data-page="${currentPage + 1}">
					<span class="text text-uppercase">next <i class="la la-angle-right"></i></span>
				</a>
			`);
		}
	}

	// Event listener untuk klik tombol pagination
	$(document).on('click', '.page-link', function (e) {
		e.preventDefault();
		const selectedPage = $(this).data('page');
		currentPage = selectedPage;

		// Tampilkan produk sesuai halaman yang dipilih
		displayProduk(currentPage, produkData);
		setupPagination(produkData);
	});

	// Fungsi untuk menonaktifkan form jika pengguna tidak login
	function disableSearchAndCategory() {
		if (!window.isUserLoggedIn) {
			// Menonaktifkan form pencarian dan dropdown kategori
			$('input[name="search_keyword"]').prop('disabled', true);
			$('#category-filter').prop('disabled', true);

			// Menampilkan SweetAlert dengan keterangan
			Swal.fire({
				title: 'Anda belum login!',
				text: 'Silakan login terlebih dahulu untuk menggunakan pencarian dan filter kategori.',
				icon: 'warning',
				customClass: {
					confirmButton: 'btn btn-primary waves-effect waves-light',
				},
				buttonsStyling: false,
			});
		}
	}

	// Event listener untuk perubahan pada select kategori
	$('#category-filter').on('change', function () {
		const selectedCategory = $(this).val();
		filterProduk(selectedCategory);
	});

	// Filter produk berdasarkan kategori
	function filterProduk(categoryId) {
		let filteredData = produkData;

		// Filter berdasarkan kategori yang dipilih
		if (categoryId) {
			filteredData = produkData.filter(
				(item) => item.kategori_produk == categoryId
			);
		}

		// Reset halaman ke halaman pertama ketika kategori berubah
		currentPage = 1;

		// Tampilkan produk yang sudah difilter dan atur pagination
		displayProduk(currentPage, filteredData);
		setupPagination(filteredData);
	}

	// Inisialisasi tampilan dengan produk yang sudah difilter berdasarkan kategori
	filterProduk($('#category-filter').val());

	// Cek apakah pengguna sudah login, dan nonaktifkan form jika belum login
	disableSearchAndCategory();
	// Event handler untuk klik tombol Cari
	$('#produk-search-form').on('submit', function (e) {
		e.preventDefault();
		const searchKeyword = $('#produk-search-form input[name="search_keyword"]')
			.val()
			.trim();

		if (!window.isUserLoggedIn) {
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
					window.location.href = window.baseUrl + 'Auth';
				}
			});
		} else if (searchKeyword !== '') {
			// Lakukan pencarian di halaman produk
			window.location.href =
				window.baseUrl +
				'Produk?search_keyword=' +
				encodeURIComponent(searchKeyword);
		} else {
			Swal.fire({
				title: 'Warning!',
				text: 'Silakan masukkan kata kunci pencarian.',
				icon: 'warning',
				customClass: {
					confirmButton: 'btn btn-primary waves-effect waves-light',
				},
				buttonsStyling: false,
			});
		}
	});

	$('#home-search-form').on('submit', function (e) {
		e.preventDefault();
		const searchKeyword = $('#home-search-form input[name="search_keyword"]')
			.val()
			.trim();

		if (!window.isUserLoggedIn) {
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
					window.location.href = window.baseUrl + 'Auth';
				}
			});
		} else if (searchKeyword !== '') {
			// Lakukan pencarian di halaman home
			window.location.href =
				window.baseUrl +
				'Produk?search_keyword=' +
				encodeURIComponent(searchKeyword);
		} else {
			Swal.fire({
				title: 'Warning!',
				text: 'Silakan masukkan kata kunci pencarian.',
				icon: 'warning',
				customClass: {
					confirmButton: 'btn btn-primary waves-effect waves-light',
				},
				buttonsStyling: false,
			});
		}
	});

	// Event handler untuk klik tombol Detail
	$(document).on('click', '.btn-detail', function (e) {
		e.preventDefault();

		if (!window.isUserLoggedIn) {
			// Jika user tidak login, tampilkan SweetAlert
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
					// Arahkan ke halaman login setelah konfirmasi
					window.location.href = window.baseUrl + 'Auth';
				}
			});
		} else {
			// Jika user sudah login, redirect ke halaman detail produk
			const productId = $(this).data('id');
			window.location.href = window.baseUrl + 'Produk/Details/' + productId;
		}
	});
});
