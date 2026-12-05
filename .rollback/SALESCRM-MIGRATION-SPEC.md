# Spesifikasi migrasi admin → template Sales-CRM (Dreams "CRMS")

Template sumber (READ-ONLY, jangan diubah): `/home/rdnwisnu/Documents/ADMIN TEMPLATE/sales-crm/html`
Referensi markup: `blank-page.html`, `data-tables.html`, `tables-basic.html`, `form-basic-inputs.html`, `form-horizontal.html`,
`form-select.html`, `form-pickers.html`, `ui-modals.html`, `ui-offcanvas.html`, `ui-nav-tabs.html`, `ui-badges.html`, `ui-buttons.html`,
`ui-alerts.html`, `ui-sweetalerts.html`, `ui-cards.html`, `profile-settings.html`, `login.html`, `forgot-password.html`,
`reset-password.html`, `error-404.html`, `index.html`/`dashboard.html` (statistik/widget), `manage-users.html`, `roles-permissions.html`.

## Runtime
CodeIgniter 3.1.13, PHP 7.4 (`/usr/bin/php7.4 -l file.php` untuk lint). DILARANG sintaks PHP 8 (match, `?->`, named args, str_contains, dst).
Server lokal: http://hseo.local:8000 (nginx → php7.4-fpm). Jangan ubah controller/model/route/business logic/nama field form/name/id yang dipakai JS.

## Shell (SUDAH SELESAI, jangan diubah kecuali diminta)
- `application/views/templates/{header,sidebar,footer,brand}.php` — head + topbar `.navbar-header` + `.sidebar` + `.page-wrapper > .content` + `.footer`.
- `admin_v2/layout/header.php` mencetak page header template + breadcrumb + `$page_actions` + flash + validation_errors; konten view langsung di dalam `.content`.
- `admin/template/header.php` (modul lama) hanya membuka shell + flash; view modul lama WAJIB membuat page header sendiri (pola di bawah).
- `Admin_Controller::shell()` (MY_Controller) → templates/* lalu view (view Setting dahulu punya page-wrapper sendiri → hapus wrapper itu, konten langsung).
- Asset: `assets/crm/` (bootstrap.min.css, style.css template, tabler-icons, simplebar, datatables v2 (js3), sweetalert2, flatpickr (+l10n id), choices.js, quill, apexchart opsional via `$use_apexchart`=true di data view), jQuery 3.7.1 di `assets/crm/vendor/jquery`.
- Glue: `assets/crm/css/ctc-admin.css` (hanya perekat), `assets/crm/js/ctc-admin.js` (filter menu, Choices untuk `select.select2|select2form|js-select`, `window.CTCAdmin.initWidgets(root)`).
- Helper `application/helpers/adminui_helper.php` sudah memakai badge-soft-*, btn-icon, ti.
- Template script.js otomatis menginisialisasi: `.datatable` (DataTables v2), `[data-provider="flatpickr"]`, `[data-choices]`, `.select`, `.toggle-password` + `.pass-input`, `[data-bs-toggle=tooltip|popover]`, `.btnFullscreen`, `.needs-validation`.
  JANGAN memberi kelas `.datatable` pada tabel — tabel aplikasi diinisialisasi oleh `assets/js/datatable.js` (`table.table:not(.no-dt)`), hindari dobel init.

## Pemetaan komponen (lama → template)
| Lama (V4 Corporate / Bootstrap-icons / FontAwesome) | Sales-CRM native |
|---|---|
| `<div class="page">`, `<main class="view">` | hapus (konten langsung di `.content`) |
| `.ph` + `.bc` + `h1` + `.ph-actions` | `<div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap"><div><h4 class="mb-1">Judul</h4><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active">Judul</li></ol></nav></div><div class="gap-2 d-flex align-items-center flex-wrap">…aksi…</div></div>` |
| `.chip chip-ok/warn/err/info/mute` | `badge badge-soft-success/warning/danger/info/secondary` (atau `chip_class($tone)`) |
| `.ibtn` | `btn btn-icon btn-sm btn-outline-light shadow` |
| `.btn-ghost`, `btn-label-secondary` | `btn btn-light` (cancel) / `btn btn-outline-light shadow` (sekunder) |
| `.btn-err`, `.btn-ok` | `btn-danger`, `btn-success` |
| `.alert err/ok/warn/info` | `alert alert-danger/success/warning/info` |
| `.kpi*`, kartu statistik | pola kartu statistik template (`card` + `avatar avatar-lg rounded-circle bg-soft-primary` + ikon `ti`), lihat index.html |
| `.muted`, `.small` | `text-muted`, `fs-13` / `small` |
| ikon `bi bi-*`, `fa(s|r|b) fa-*`, `mdi`, `bx`, `feather` | Tabler `ti ti-*` (mis. bi-pencil→ti-pencil, bi-trash→ti-trash, bi-plus→ti-plus, bi-save→ti-device-floppy, bi-eye→ti-eye, bi-search→ti-search, bi-download→ti-download, bi-upload→ti-upload, bi-arrow-left→ti-arrow-left, fa-key→ti-key, fa-shield-alt→ti-shield, fa-exclamation-circle→ti-alert-circle, bi-check→ti-check, bi-x→ti-x, bi-gear→ti-settings, bi-people→ti-users, bi-calendar→ti-calendar) |
| card | `card` / `card-header` (`d-flex align-items-center justify-content-between`) / `card-title mb-0` (h5/h6) / `card-body` — sudah native Bootstrap, pertahankan |
| tabel | `<div class="table-responsive"><table class="table table-nowrap">` + `<thead class="thead-light">` |
| form horizontal (`col-sm-3 col-form-label` / `col-sm-9`) | boleh dipertahankan (native Bootstrap, ada di form-horizontal.html); label `form-label`, input `form-control`, select `form-select`, error `invalid-feedback`/`text-danger fs-13` |
| password toggle lama | `<div class="input-group input-group-flat pass-group"><input class="form-control pass-input" …><span class="input-group-text toggle-password"><i class="ti ti-eye-off"></i></span></div>` |
| nav-tabs | `nav nav-tabs nav-bordered` / `nav-pills` sesuai ui-nav-tabs.html |
| modal/offcanvas | markup Bootstrap 5 template (`modal-header` + `btn-close custom-btn-close` dsb, lihat ui-modals.html / ui-offcanvas.html) |
| empty state | `<div class="text-center py-5"><span class="avatar avatar-xl rounded-circle bg-light text-dark mb-2"><i class="ti ti-database-off fs-24"></i></span><p class="text-muted mb-0">Belum ada data</p></div>` |
| loading | `<span class="spinner-border spinner-border-sm me-1"></span>` |

## Aturan
- Data tetap dinamis dari PHP; jangan pakai dummy data template. Jangan memasukkan gambar/teks demo template.
- Pertahankan semua `name`, `id`, `action`, `method`, hidden input, kelas hook JS: `btn-destroy`, `btn-logout`, `js-oc`, `flash-data`, `flash-success`, `flash-failed`, `select2`, `select2form`, `js-select`, `js-date`, `full-editor*`, `no-dt`, `data-filter`, `data-nosort`, `table-action`, CSRF/hidden fields.
- Escape output tetap (`html_escape`). Jangan menghapus validasi.
- Tidak ada inline style baru kecuali tak terhindarkan; tidak ada CSS baru selain yang benar-benar perlu (tambahkan ke ctc-admin.css hanya bila kelas template tidak ada, catat di laporan).
- Lint setiap file PHP yang diubah dengan `/usr/bin/php7.4 -l`.
