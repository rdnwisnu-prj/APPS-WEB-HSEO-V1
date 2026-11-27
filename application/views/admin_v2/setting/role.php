<div class="page-wrapper">

    <?php if ($this->session->flashdata('flash')): ?>
    <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
    <div class="flash-failed" data-flashdata="<?= html_escape($this->session->flashdata('error')); ?>"></div>
    <?php endif; ?>

    <div class="content pb-0">
        <div class="mb-4">
            <h4 class="mb-1"><?= $header;?></h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><?= $header;?></li>
                    <li class="breadcrumb-item">Pengaturan</li>
                    <li class="breadcrumb-item active"><?= $subheader;?></li>
                </ol>
            </nav>
        </div>

        <?php $this->load->view('admin_v2/setting/_tabs', ['tab' => 'role']); ?>
        <div class="tab-content">
            <div class="row">
                <div class="col-12 col-lg-6">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="card-title mb-0">Data <?= $header;?></h5>
                            <button type="button" class="btn btn-cakra waves-effect waves-light" data-bs-toggle="modal"
                                data-bs-target="#addRole">
                                <i class="ri-add-circle-line align-bottom me-1"></i> Add
                                Role
                            </button>
                        </div>
                        <div class="card-body">
                            <table id="general"
                                class="table nowrap dt-responsive align-middle table-hover bordered-table"
                                style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Role</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($roles as $role): ?>
                                    <tr>
                                        <td class="text-center" style="width: 5%;"> <?= $no++; ?></td>
                                        <td><?= html_escape($role['nama_role']); ?></td>
                                        <td class="text-center" style="width: 10%;">
                                            <div class="dropdown table-action">
                                                <button class="action-icon btn btn-xs shadow btn-icon btn-outline-light"
                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-right">
                                                    <li><button class="dropdown-item btn-access-role"
                                                            data-bs-toggle="tooltip" data-bs-placement="bottom"
                                                            title="access role" data-role-id="<?= $role['id_role']; ?>"
                                                            data-role-name="<?= html_escape($role['nama_role']); ?>"><i
                                                                class="ri-git-repository-private-line align-bottom me-2 text-muted"></i>
                                                            Access</button>
                                                    </li>
                                                    <li><a class="dropdown-item edit-role" href="javascript:void(0);"
                                                            data-id-role="<?= $role['id_role']; ?>"
                                                            data-bs-placement="bottom" title="edit role">
                                                            <i class="ri-pencil-line align-bottom me-2 text-muted"></i>
                                                            Edit</a>
                                                    </li>
                                                    <li><a class="dropdown-item btn-destroy"
                                                            href="<?= base_url('Admin/Role/destroy/' . $role['id_role']); ?>">
                                                            <i
                                                                class="ri-delete-bin-line align-bottom me-2 text-muted"></i>Delete</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6 d-none" id="accessCard">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="card-title mb-0" id="roleTitle">Nama Role </h6>
                                </div>
                                <div class="flex-shrink-0">
                                    <ul class="list-inline card-toolbar-menu d-flex align-items-center mb-0">
                                        <li class="list-inline-item">
                                            <button type="button" class="btn-close fs-10 align-middle"></button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-body" id="accessList">
                            <div class="text-center py-4">
                                <div class="spinner-border" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-custom" id="saveAccess">
                                    <i class="ri-checkbox-circle-line align-bottom me-1"></i> Save Access
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addRole" tabindex="-1" role="dialog" aria-labelledby="addRole" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addRole">Tambah Role Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formAddRole" method="post">
                    <div class="modal-body">
                        <div class="row mb-3">
                            <label for="nama_role" class="col-md-2 col-form-label">Nama Role</label>
                            <div class="col-md-10">
                                <input class="form-control" type="text" placeholder="Role" id="nama_role"
                                    name="nama_role">
                                <div class="invalid-feedback" id="nama_role_error"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            <i class="ri-close-circle-line label-icon align-middle"></i> Close
                        </button>
                        <button type="submit" class="btn btn-custom">
                            <i class="ri-checkbox-circle-line label-icon align-middle"></i> Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editRole" tabindex="-1" role="dialog" aria-labelledby="editRole" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editRole">Edit Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formEditRole" method="post" action="<?= base_url('Admin/Role/update'); ?>">
                    <input type="hidden" name="id_role" id="edit_id_role">
                    <div class="modal-body">
                        <div class="row">
                            <label for="edit_nama_role" class="col-md-2 col-form-label">Nama Role</label>
                            <div class="col-md-10">
                                <input class="form-control" type="text" placeholder="Role" id="edit_nama_role"
                                    name="nama_role">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            <i class="ri-close-circle-line label-icon align-middle"></i> Close
                        </button>
                        <button type="submit" class="btn btn-custom">
                            <i class="ri-checkbox-circle-line label-icon align-middle"></i> Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<script>
// Handler Role & Access. jQuery dimuat di footer, jadi tunggu event load.
window.addEventListener('load', function () {
    var $ = window.jQuery, url = '<?= base_url('Admin/Role/') ?>', SUPERADMIN = 1, currentRole = 0;
    var notify = function (icon, title) {
        Swal.fire({ toast: true, position: 'top-end', showConfirmButton: false, timer: 2000, timerProgressBar: true, icon: icon, title: title });
    };
    var esc = function (s) { return $('<div>').text(s == null ? '' : s).html(); };

    $('#formAddRole').on('submit', function (e) {
        e.preventDefault();
        $.post(url + 'store', $(this).serialize(), function (res) {
            if (res.status === 'success') {
                notify('success', res.message);
                setTimeout(function () { location.reload(); }, 1200);
            } else {
                $('#nama_role').addClass('is-invalid');
                $('#nama_role_error').text(res.message);
            }
        }, 'json').fail(function () { notify('error', 'Gagal menyimpan role.'); });
    });

    $(document).on('click', '.edit-role', function () {
        $.getJSON(url + 'getRoleById/' + $(this).data('id-role'), function (r) {
            if (!r) { return notify('error', 'Role tidak ditemukan.'); }
            $('#edit_id_role').val(r.id_role);
            $('#edit_nama_role').val(r.nama_role);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('editRole')).show();
        });
    });

    var renderAccess = function (list) {
        var locked = currentRole === SUPERADMIN, html = '', lastHeader = null;
        $.each(list, function (_, m) {
            if (m.menu_header !== lastHeader) {
                lastHeader = m.menu_header;
                html += '<h6 class="mt-3 mb-2 text-muted">' + esc(m.menu_header || 'Umum') + '</h6>';
            }
            if (m.submenus.length) {
                html += '<div class="mb-2"><strong>' + esc(m.menu_name) + '</strong>';
                $.each(m.submenus, function (_, s) {
                    html += '<div class="form-check ms-3"><input class="form-check-input access-check" type="checkbox"'
                        + ' id="acc_' + m.menu_id + '_' + s.submenu_id + '" data-menu="' + m.menu_id + '" data-submenu="' + s.submenu_id + '"'
                        + (s.has_access ? ' checked' : '') + (locked ? ' disabled' : '') + '>'
                        + '<label class="form-check-label" for="acc_' + m.menu_id + '_' + s.submenu_id + '">' + esc(s.submenu_name) + '</label></div>';
                });
                html += '</div>';
            } else {
                html += '<div class="form-check mb-1"><input class="form-check-input access-check" type="checkbox"'
                    + ' id="acc_' + m.menu_id + '_0" data-menu="' + m.menu_id + '" data-submenu="0"'
                    + (m.has_access ? ' checked' : '') + (locked ? ' disabled' : '') + '>'
                    + '<label class="form-check-label" for="acc_' + m.menu_id + '_0">' + esc(m.menu_name) + '</label></div>';
            }
        });
        if (locked) {
            html = '<div class="alert alert-info py-2">Superadmin selalu memiliki akses penuh.</div>' + html;
        }
        $('#accessList').html(html || '<p class="text-muted mb-0">Belum ada menu.</p>');
        $('#saveAccess').prop('disabled', locked);
    };

    $(document).on('click', '.btn-access-role', function () {
        currentRole = parseInt($(this).data('role-id'), 10);
        $('#roleTitle').text('Akses: ' + $(this).data('role-name'));
        $('#accessCard').removeClass('d-none');
        $('#accessList').html('<div class="text-center py-4"><div class="spinner-border" role="status"></div></div>');
        $.getJSON(url + 'getMenuAccess/' + currentRole, renderAccess)
            .fail(function () { notify('error', 'Gagal memuat akses.'); });
    });

    $('#accessCard .btn-close').on('click', function () { $('#accessCard').addClass('d-none'); });

    $('#saveAccess').on('click', function () {
        var data = { role_id: currentRole, access_data: [] };
        $('.access-check:checked').each(function () {
            data.access_data.push({ menu_id: $(this).data('menu'), submenu_id: $(this).data('submenu') });
        });
        $.post(url + 'saveAccess', data, function (res) {
            notify(res.status === 'success' ? 'success' : 'error', res.message);
        }, 'json').fail(function () { notify('error', 'Gagal menyimpan akses.'); });
    });
});
</script>
