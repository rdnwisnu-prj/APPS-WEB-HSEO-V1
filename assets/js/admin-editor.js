/* Init editor Quill (#full-editor*) + flatpickr tanggal untuk halaman admin (template Sales-CRM, Quill 2). */
$(function () {
	// Quill: isi div #full-editor* disalin ke <input type="hidden"> saudaranya saat submit.
	if (window.Quill) {
		$('[id^="full-editor"]').each(function () {
			var $box = $(this);
			if ($box.hasClass('ql-container')) {
				return;
			}
			var $hidden = $box.siblings('input[type="hidden"]').first();
			var q = new Quill(this, {
				theme: 'snow',
				modules: {
					toolbar: [
						[{ header: [1, 2, 3, false] }],
						['bold', 'italic', 'underline', 'strike'],
						[{ list: 'ordered' }, { list: 'bullet' }],
						['blockquote', 'link', 'image'],
						['clean'],
					],
				},
			});
			var sync = function () {
				$hidden.val(q.getText().trim() === '' && q.root.innerHTML.indexOf('<img') === -1 ? '' : q.root.innerHTML);
			};
			q.on('text-change', sync);
			sync();
			$box.closest('form').on('submit', sync);
		});
	}

	// Flatpickr: input tanggal teks (placeholder YYYY-MM-DD) atau kelas .js-date.
	if (window.flatpickr) {
		flatpickr('.js-date, input[placeholder="YYYY-MM-DD"]', { dateFormat: 'Y-m-d', allowInput: true });
	}
});
