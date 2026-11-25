$(document).ready(function () {
	const galeriData = window.galeriData; // Mengambil data galeri dari variabel global
	const itemsPerPage = 9;
	let currentPage = 1;

	function filterGaleri(keyword) {
		if (!keyword) return galeriData;
		return galeriData.filter((item) =>
			item.nama_galeri.toLowerCase().includes(keyword.toLowerCase())
		);
	}

	function displayGaleri(page, filteredData) {
		const startIndex = (page - 1) * itemsPerPage;
		const endIndex = page * itemsPerPage;
		const pageData = filteredData.slice(startIndex, endIndex);

		const galeriContainer = $('#galeri-container');
		galeriContainer.empty();

		pageData.forEach((item) => {
			galeriContainer.append(`
				<div class="col-lg-4">
					<div class="card mt-50">
						<a href="${window.baseUrl}Galeri/Detail/${item.id}">
							<div class="img img-cover th-330">
								<img src="${window.baseUrl}uploads/img/galeri/banner/${item.banner_galeri}" alt="">
							</div>
							<div class="card-body">
								<h6 class="card-text mb-3">${item.nama_galeri}</h6>
								<div class="row">
									<div class="col-lg-6">
										<small>${item.tgl_galeri}</small>
									</div>
									<div class="col-lg-6 text-end">
									<small><i class="la la-image me-2"></i>${item.total_foto}</small>
									</div>
								</div>
							</div>
						</a>
					</div>
				</div>
			`);
		});
	}

	function setupPagination(filteredData) {
		const totalPages = Math.ceil(filteredData.length / itemsPerPage);
		const paginationContainer = $('#pagination-galeri');
		paginationContainer.empty();

		if (currentPage > 1) {
			paginationContainer.append(`
				<a href="javascript:void(0)" class="page-link" data-page="${currentPage - 1}">
					<span class="text text-uppercase"><i class="la la-angle-left"></i> prev</span>
				</a>
			`);
		}

		for (let i = 1; i <= totalPages; i++) {
			paginationContainer.append(`
				<a href="javascript:void(0)" class="page-link ${i === currentPage ? 'active' : ''}" data-page="${i}">
					<span>${i}</span>
				</a>
			`);
		}

		if (currentPage < totalPages) {
			paginationContainer.append(`
				<a href="javascript:void(0)" class="page-link" data-page="${currentPage + 1}">
					<span class="text text-uppercase">next <i class="la la-angle-right"></i></span>
				</a>
			`);
		}
	}

	$('#pagination-galeri').on('click', '.page-link', function () {
		const page = $(this).data('page');
		if (page) {
			currentPage = page;
			const filteredData = filterGaleri($('input[name="keyword"]').val());
			displayGaleri(currentPage, filteredData);
			setupPagination(filteredData);
		}
	});

	$('form[name="search-galeri"]').submit(function (e) {
		e.preventDefault();
		const keyword = $('input[name="keyword"]').val();
		const filteredData = filterGaleri(keyword);
		currentPage = 1;
		displayGaleri(currentPage, filteredData);
		setupPagination(filteredData);
	});

	displayGaleri(currentPage, galeriData);
	setupPagination(galeriData);
});
