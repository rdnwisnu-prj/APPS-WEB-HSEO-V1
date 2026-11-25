$(document).ready(function () {
	const artikelData = window.artikelData; // Mengambil data artikel dari variabel global
	const itemsPerPage = 5;
	let currentPage = 1;

	function displayArticles(page) {
		const startIndex = (page - 1) * itemsPerPage;
		const endIndex = page * itemsPerPage;
		const pageData = artikelData.slice(startIndex, endIndex);

		const artikelContainer = $('#artikel-container');
		artikelContainer.empty();

		pageData.forEach((item) => {
			artikelContainer.append(`
                <div class="item">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="img img-cover th-250 radius-5 overflow-hidden">
                                <img src="${window.baseUrl}uploads/img/artikel/banner/${item.banner_artikel}" alt="">
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="content mt-4 mt-lg-0">
                                <div class="date mb-20 fsz-14px">
                                    <a href="#" class="tag py-1 px-4 border-1 border brd-gakeslab rounded-pill me-2">
                                        ${item.nama_kategori}
                                    </a>
                                </div>
                                <h4 class="title mb-20">
                                    <a href="${window.baseUrl}Artikel/Detail/${item.id_artikel}">
                                        ${item.judul_artikel}
                                    </a>
                                </h4>
                                <div class="text color-666">
                                    ${item.konten_artikel.substring(0, 50)}...
                                </div>
                                <div class="meta-bot fsz-12px color-999">
                                    <ul class="d-flex">
                                        <li class="date me-5">
                                            <a href="#"><i class="la la-calendar me-2"></i>
                                                ${item.tgl_pub_artikel}
                                            </a>
                                        </li>
                                        <li class="author me-5">
                                            <a href="#"><i class="la la-user me-2"></i> by ${item.nama}</a>
                                        </li>
                                        <li class="comment">
                                            <a href="#"><i class="la la-comment me-2"></i> 55 Comments</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `);
		});
	}

	function setupPagination() {
		const totalPages = Math.ceil(artikelData.length / itemsPerPage);
		const paginationContainer = $('#pagination-container');
		paginationContainer.empty();

		// Previous button
		if (currentPage > 1) {
			paginationContainer.append(`
                <a href="javascript:void(0)" class="page-link" data-page="${currentPage - 1}">
                    <span class="text text-uppercase"><i class="la la-angle-left"></i> prev</span>
                </a>
            `);
		}

		// Page number buttons
		for (let i = 1; i <= totalPages; i++) {
			paginationContainer.append(`
                <a href="javascript:void(0)" class="page-link ${i === currentPage ? 'active' : ''}" data-page="${i}">
                    <span>${i}</span>
                </a>
            `);
		}

		// Next button
		if (currentPage < totalPages) {
			paginationContainer.append(`
                <a href="javascript:void(0)" class="page-link" data-page="${currentPage + 1}">
                    <span class="text text-uppercase">next <i class="la la-angle-right"></i></span>
                </a>
            `);
		}
	}

	// Event handler for pagination click
	$('#pagination-container').on('click', '.page-link', function () {
		const page = $(this).data('page');
		if (page) {
			currentPage = page;
			displayArticles(currentPage);
			setupPagination();
		}
	});

	// Initial load
	displayArticles(currentPage);
	setupPagination();
});
