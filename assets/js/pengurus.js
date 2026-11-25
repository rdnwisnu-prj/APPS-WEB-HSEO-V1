$(document).ready(function () {
	const pengurusData = window.pengurusData; // Data pengurus dari variabel global
	const itemsPerPage = 8; // Jumlah item per halaman
	let currentPage = 1;
	let selectedJabatan = ''; // Menyimpan jabatan yang dipilih

	function displayPengurus(page) {
		const startIndex = (page - 1) * itemsPerPage;
		const endIndex = page * itemsPerPage;

		// Filter data pengurus berdasarkan jabatan yang dipilih
		const filteredData = selectedJabatan
			? pengurusData.filter((item) => item.jabatan == selectedJabatan)
			: pengurusData;

		const pageData = filteredData.slice(startIndex, endIndex);

		const pengurusContainer = $('#pengurus-container');
		pengurusContainer.empty();

		pageData.forEach((item) => {
			pengurusContainer.append(`
                <div class="col-lg-3">
                    <div class="team-card mt-50">
                        <div class="img img-cover th-330">
                            <img src="${window.baseUrl}uploads/img/foto_pengurus/${item.foto_pengurus}" alt="">
                        </div>
                        <div class="info pt-40">
                            <p class="fsz-13px color-999 mb-2">${item.nama_jabatan}</p>
                            <h6 class="fsz-20px fw-bold">${item.nama_pengurus}</h6>
                        </div>
                    </div>
                </div>
            `);
		});
	}

	function setupPagination() {
		// Filter data pengurus berdasarkan jabatan yang dipilih
		const filteredData = selectedJabatan
			? pengurusData.filter((item) => item.jabatan == selectedJabatan)
			: pengurusData;

		const totalPages = Math.ceil(filteredData.length / itemsPerPage);
		const paginationContainer = $('#pagination-pengurus');
		paginationContainer.empty();

		// Tombol Previous
		if (currentPage > 1) {
			paginationContainer.append(`
                <a href="javascript:void(0)" class="page-link" data-page="${currentPage - 1}">
                    <span class="text text-uppercase"><i class="la la-angle-left"></i> prev</span>
                </a>
            `);
		}

		// Tombol nomor halaman
		for (let i = 1; i <= totalPages; i++) {
			paginationContainer.append(`
                <a href="javascript:void(0)" class="page-link ${i === currentPage ? 'active' : ''}" data-page="${i}">
                    <span>${i}</span>
                </a>
            `);
		}

		// Tombol Next
		if (currentPage < totalPages) {
			paginationContainer.append(`
                <a href="javascript:void(0)" class="page-link" data-page="${currentPage + 1}">
                    <span class="text text-uppercase">next <i class="la la-angle-right"></i></span>
                </a>
            `);
		}
	}

	// Event listener untuk perubahan halaman pada pagination
	$('#pagination-pengurus').on('click', '.page-link', function () {
		const page = $(this).data('page');
		if (page) {
			currentPage = page;
			displayPengurus(currentPage);
			setupPagination();
		}
	});

	// Event listener untuk dropdown filter jabatan
	$('select.select-jabatan').on('change', function () {
		selectedJabatan = $(this).val(); // Ambil nilai jabatan yang dipilih
		currentPage = 1; // Reset halaman ke 1 setiap kali filter diubah
		displayPengurus(currentPage);
		setupPagination();
	});

	// Load awal
	displayPengurus(currentPage);
	setupPagination();
});
