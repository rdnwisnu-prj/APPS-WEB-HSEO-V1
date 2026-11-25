$(document).ready(function () {
	const memberData = window.memberData; // Data member dari variabel global
	let filteredData = memberData; // Data yang difilter, default-nya sama dengan memberData
	const itemsPerPage = 12; // Jumlah item per halaman
	let currentPage = 1;

	// Fungsi untuk menampilkan data pada halaman tertentu
	function displayAgenda(page) {
		const startIndex = (page - 1) * itemsPerPage;
		const endIndex = page * itemsPerPage;
		const pageData = filteredData.slice(startIndex, endIndex);

		const memberContainer = $('#member-container');
		memberContainer.empty();

		pageData.forEach((item) => {
			memberContainer.append(`
                <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12 mb-30">
					<div class="card card-member h-100">
						<div class="d-flex flex-column justify-content-center align-items-center mb-20">
							<div class="card-img">
								<img src="${window.baseUrl}uploads/img/member/logo/${item.logo_perusahaan}" class="card-img-top"
									alt="...">
							</div>
						</div>
						<div class="card-body text-center">
							<h5 class="card-title">${item.nama_perusahaan}</h5>
							<p class="card-text">${item.nama_kota}</p>
						</div>
						<div class="card-footer">
							<a href="${window.baseUrl}Anggota/Detail/${item.id_member}"> <small class="text-body-secondary">Detail selengkapnya</small></a>
						</div>
					</div>
                </div>
            `);
		});
	}

	// Fungsi untuk men-setup pagination
	function setupPagination() {
		const totalPages = Math.ceil(filteredData.length / itemsPerPage);
		const paginationContainer = $('#pagination-member');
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

	// Fungsi untuk memfilter data anggota berdasarkan keyword pencarian
	function filterMemberData(keyword) {
		if (!keyword) {
			filteredData = memberData; // Jika tidak ada keyword, tampilkan semua data
		} else {
			const lowerKeyword = keyword.toLowerCase();
			filteredData = memberData.filter((item) =>
				item.nama_perusahaan.toLowerCase().includes(lowerKeyword)
			);
		}
		currentPage = 1; // Reset ke halaman pertama
		displayAgenda(currentPage);
		setupPagination();
	}

	// Event handler untuk pencarian
	$('#search-keyword').on('input', function () {
		const keyword = $(this).val();
		filterMemberData(keyword);
	});

	// Event handler untuk klik pada pagination
	$('#pagination-member').on('click', '.page-link', function () {
		const page = $(this).data('page');
		if (page) {
			currentPage = page;
			displayAgenda(currentPage);
			setupPagination();
		}
	});

	// Load awal
	displayAgenda(currentPage);
	setupPagination();
});
