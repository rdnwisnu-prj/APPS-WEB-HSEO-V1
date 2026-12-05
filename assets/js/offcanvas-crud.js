/**
 * CRUD via offcanvas (Bootstrap 5).
 *
 * Tidak mengubah logika server: form yang dirender server (halaman form / index bergaya Setting)
 * diambil lewat fetch lalu ditampilkan di offcanvas; submit tetap ke action form yang sama.
 *
 * Markup:
 *  - a.js-oc[href]                 : buka offcanvas dengan form dari halaman href.
 *  - form[data-oc-form]            : form yang diambil. data-oc-title = judul, data-oc-size="lg" = lebar.
 *  - form[data-oc-open]            : server merender form aktif (edit / gagal validasi) -> tampilkan lagi.
 *  - [data-oc-cancel]              : tombol batal -> tutup offcanvas.
 */
(function () {
	'use strict';

	var FLASH_KEY = 'ocCrudFlash';
	var FLASH_SEL = '.flash-data, .flash-success, .flash-failed, .flash-error';

	// Pesan flash dari respons submit (sudah dikonsumsi server) dipasang ulang sebelum proses.js membacanya.
	try {
		var saved = sessionStorage.getItem(FLASH_KEY);
		if (saved) {
			sessionStorage.removeItem(FLASH_KEY);
			JSON.parse(saved).forEach(function (f) {
				var d = document.createElement('div');
				d.className = f.cls + ' hidden';
				d.hidden = true;
				d.setAttribute('data-flashdata', f.msg);
				document.body.appendChild(d);
			});
		}
	} catch (e) { /* sessionStorage tidak tersedia */ }

	if (!window.bootstrap || !window.fetch || !window.DOMParser) {
		return; // fallback: tautan tetap membuka halaman form biasa
	}

	var style = document.createElement('style');
	style.textContent =
		'.oc-crud{--bs-offcanvas-width:520px}.oc-crud.oc-lg{--bs-offcanvas-width:760px}' +
		'@media (max-width:575.98px){.oc-crud,.oc-crud.oc-lg{--bs-offcanvas-width:100%}}' +
		'.oc-crud .offcanvas-body .card{border:0;box-shadow:none;background:transparent;margin:0}' +
		'.oc-crud .offcanvas-body .card-header{display:none}' +
		'.oc-crud .offcanvas-body .card-body,.oc-crud .offcanvas-body .card-footer{padding-left:0;padding-right:0}' +
		'.oc-crud .offcanvas-body form>.row>[class*="col-"]{flex:0 0 100%;max-width:100%}' +
		'.oc-crud .oc-loading{display:flex;justify-content:center;padding:3rem 0}';
	document.head.appendChild(style);

	var el = document.createElement('div');
	el.className = 'offcanvas offcanvas-end oc-crud';
	el.tabIndex = -1;
	el.id = 'ocCrud';
	el.setAttribute('aria-labelledby', 'ocCrudTitle');
	el.innerHTML =
		'<div class="offcanvas-header border-bottom">' +
		'<h5 class="offcanvas-title" id="ocCrudTitle"></h5>' +
		'<button type="button" class="btn-close ms-auto" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>' +
		'</div><div class="offcanvas-body"></div>';
	document.body.appendChild(el);

	var oc = bootstrap.Offcanvas.getOrCreateInstance(el);
	var titleEl = el.querySelector('.offcanvas-title');
	var bodyEl = el.querySelector('.offcanvas-body');
	var busy = false;

	function esc(s) {
		var d = document.createElement('div');
		d.textContent = s;
		return d.innerHTML;
	}

	function loading() {
		bodyEl.innerHTML = '<div class="oc-loading"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Memuat...</span></div></div>';
	}

	function parse(html) {
		return new DOMParser().parseFromString(html, 'text/html');
	}

	/** Pesan error dari halaman respons: flash gagal + validation_errors() layout admin_v2. */
	function errorsOf(doc) {
		var msgs = [];
		doc.querySelectorAll('.flash-failed, .flash-error').forEach(function (f) {
			if (f.dataset.flashdata) msgs.push(esc(f.dataset.flashdata));
		});
		doc.querySelectorAll('.alert.alert-danger').forEach(function (a) {
			msgs.push(a.innerHTML);
		});
		return msgs;
	}

	function show(form, errs) {
		var f = document.importNode(form, true);
		f.removeAttribute('data-oc-open');
		titleEl.textContent = form.getAttribute('data-oc-title') || 'Form';
		el.classList.toggle('oc-lg', form.getAttribute('data-oc-size') === 'lg');
		bodyEl.innerHTML = '';
		if (errs && errs.length) {
			var a = document.createElement('div');
			a.className = 'alert alert-danger';
			a.setAttribute('role', 'alert');
			a.innerHTML = errs.map(function (m) { return '<div>' + m + '</div>'; }).join('');
			bodyEl.appendChild(a);
		}
		bodyEl.appendChild(f);
		if (window.CTCAdmin && CTCAdmin.initWidgets) CTCAdmin.initWidgets(bodyEl);
		if (window.flatpickr) {
			flatpickr(bodyEl.querySelectorAll('.js-date, input[placeholder="YYYY-MM-DD"]'), { dateFormat: 'Y-m-d', allowInput: true });
		}
		oc.show();
	}

	function failMsg(msg) {
		var a = document.createElement('div');
		a.className = 'alert alert-danger';
		a.textContent = msg;
		bodyEl.insertBefore(a, bodyEl.firstChild);
	}

	function open(url) {
		titleEl.textContent = 'Memuat...';
		loading();
		oc.show();
		fetch(url, { credentials: 'same-origin', headers: { Accept: 'text/html' } })
			.then(function (r) {
				return r.text().then(function (t) { return { r: r, t: t }; });
			})
			.then(function (x) {
				var doc = x.r.ok ? parse(x.t) : null;
				var form = doc && doc.querySelector('form[data-oc-form]');
				if (!form) {
					window.location.href = x.r.url || url; // sesi habis / 404 -> tampilkan halaman aslinya
					return;
				}
				show(form, errorsOf(doc));
			})
			.catch(function () {
				window.location.href = url;
			});
	}

	function submit(form) {
		if (busy) return;
		busy = true;
		var btns = form.querySelectorAll('button[type="submit"], button:not([type])');
		btns.forEach(function (b) { b.disabled = true; });
		var done = function () {
			busy = false;
			btns.forEach(function (b) { b.disabled = false; });
		};
		fetch(form.action, {
			method: 'POST',
			body: new FormData(form),
			credentials: 'same-origin',
			headers: { Accept: 'text/html' }
		})
			.then(function (r) {
				return r.text().then(function (t) { return { r: r, t: t }; });
			})
			.then(function (x) {
				if (!x.r.ok) {
					done();
					failMsg('Gagal menyimpan (HTTP ' + x.r.status + '). Silakan coba lagi.');
					bodyEl.scrollTop = 0;
					return;
				}
				var doc = parse(x.t);
				var again = doc.querySelector('form[data-oc-form][data-oc-open]');
				if (again) {
					// Gagal validasi / error yang mengarah kembali ke form: tampilkan respons server di offcanvas.
					done();
					show(again, errorsOf(doc));
					bodyEl.scrollTop = 0;
					return;
				}
				// Sukses (atau redirect ke daftar): pindahkan flash lalu muat halaman tujuan.
				var flash = [];
				doc.querySelectorAll(FLASH_SEL).forEach(function (f) {
					var cls = ['flash-data', 'flash-success', 'flash-failed', 'flash-error'].filter(function (c) { return f.classList.contains(c); })[0];
					if (cls && f.dataset.flashdata) flash.push({ cls: cls, msg: f.dataset.flashdata });
				});
				try { sessionStorage.setItem(FLASH_KEY, JSON.stringify(flash)); } catch (e) { /* abaikan */ }
				window.location.href = x.r.url;
			})
			.catch(function () {
				done();
				failMsg('Koneksi gagal. Silakan coba lagi.');
			});
	}

	document.addEventListener('click', function (e) {
		var a = e.target.closest('a.js-oc');
		if (a && !e.ctrlKey && !e.metaKey && !e.shiftKey && e.button === 0) {
			e.preventDefault();
			open(a.href);
			return;
		}
		if (e.target.closest('#ocCrud [data-oc-cancel]')) {
			e.preventDefault();
			oc.hide();
		}
	});

	bodyEl.addEventListener('submit', function (e) {
		var form = e.target.closest('form[data-oc-form]');
		if (!form) return;
		e.preventDefault();
		if (typeof form.reportValidity === 'function' && !form.reportValidity()) return;
		submit(form);
	});

	// Halaman yang dirender server dengan form aktif (mis. akses langsung URL edit) -> buka otomatis.
	// Sumber form tersembunyi di halaman dihapus agar tidak ada id ganda dengan isi offcanvas.
	var pre = document.querySelector('[data-oc-source] form[data-oc-form][data-oc-open]');
	if (pre) {
		show(pre, []);
	}
	document.querySelectorAll('[data-oc-source]').forEach(function (s) { s.parentNode.removeChild(s); });
})();
