$(document).ready(function () {
	const agendaData = window.agendaData;
	const itemsPerPage = 8;
	let currentPage = 1;

	// Fungsi untuk menampilkan data agenda
	function displayAgenda(data) {
		const agendaContainer = $('#agenda-container');
		agendaContainer.empty();

		if (data.length === 0) {
			agendaContainer.append('<p>Agenda tidak ditemukan.</p>');
			return;
		}

		data.forEach((item) => {
			agendaContainer.append(`
                <div class="col-lg-3">
                    <div class="card mt-50">
                        <a href="${window.base_url}Agenda/Detail/${item.id_agenda}">
                            <div class="img img-cover th-330">
                                <img src="${window.base_url}uploads/img/agenda/banner/${item.banner_agenda}" alt="">
                            </div>
                            <div class="card-body">
							<p class="text-muted mb-3">${item.tgl_agenda}</p>
							<h6 class="card-text">${item.nama_agenda.length > 75 ? item.nama_agenda.substring(0, 50) + '...' : item.nama_agenda}</h6>
                            </div>
                        </a>
                    </div>
                </div>
            `);
		});
	}

	// Fungsi untuk melakukan pencarian
	function searchAgenda(keyword) {
		$.ajax({
			url: `${window.base_url}Agenda/search`,
			type: 'GET',
			data: { keyword: keyword },
			dataType: 'json',
			success: function (response) {
				displayAgenda(response);
			},
			error: function () {
				console.error('Error fetching agenda data');
			},
		});
	}

	// Event untuk form pencarian
	$('#search-form').on('submit', function (e) {
		e.preventDefault();
		const keyword = $(this).find('input[name="keyword"]').val();
		searchAgenda(keyword);
	});

	// Inisialisasi halaman pertama
	displayAgenda(agendaData);
});
