    <?php if ($this->session->flashdata('flash')): ?>
    <div class="flash-data d-none" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
    <div class="flash-failed d-none" data-flashdata="<?= html_escape($this->session->flashdata('error')); ?>"></div>
    <?php endif; ?>

    <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
        <div>
            <h4 class="mb-1"><?= html_escape($header) ?></h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li>
                    <li class="breadcrumb-item">Pengaturan</li>
                    <li class="breadcrumb-item active" aria-current="page">User</li>
                </ol>
            </nav>
        </div>
        <div class="gap-2 d-flex align-items-center flex-wrap"><a class="btn btn-primary js-oc" href="<?= base_url('Admin/User') ?>"><i class="ti ti-plus me-1"></i>Tambah User</a></div>
    </div>
        <?php $this->load->view('admin_v2/setting/_tabs', ['tab' => 'user']); ?>
        <?php
        $e = isset($edit_data) ? $edit_data : null;
        $val = function ($k) use ($e) { return html_escape($e ? $e[$k] : set_value($k)); };
        $fields = [
            ['nik', 'NIK / ID Pegawai', true],
            ['nama', 'Nama', true],
            ['username', 'Username', true],
            ['posisi', 'Posisi', false],
            ['jabatan', 'Jabatan', false],
        ];
        ?>
        <div class="tab-content">
            <div class="row">
                <div class="d-none" data-oc-source>
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="card-title m-0"><?= $e ? 'Edit' : 'Tambah' ?> User</h5>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url($e ? 'Admin/User/update' : 'Admin/User/create') ?>" method="post"
                                enctype="multipart/form-data" data-oc-form data-oc-title="<?= $e ? 'Edit' : 'Tambah' ?> User"<?= ($e || !empty($errors)) ? ' data-oc-open' : '' ?>>
                                <?php if ($e): ?>
                                <input type="hidden" name="id_user" value="<?= (int) $e['id_user'] ?>">
                                <?php endif; ?>

                                <?php foreach ($fields as $f): ?>
                                <div class="mb-3">
                                    <label for="<?= $f[0] ?>" class="form-label"><?= $f[1] ?>
                                        <?= $f[2] ? '<span class="text-danger"> *</span>' : '' ?></label>
                                    <input type="text" id="<?= $f[0] ?>" name="<?= $f[0] ?>"
                                        class="form-control <?= form_error($f[0]) ? 'is-invalid' : '' ?>"
                                        placeholder="Enter <?= $f[1] ?>" value="<?= $val($f[0]) ?>" />
                                    <div class="invalid-feedback"><?= form_error($f[0]) ?></div>
                                </div>
                                <?php endforeach; ?>

                                <div class="mb-3">
                                    <label for="role_id" class="form-label">Role <span class="text-danger"> *</span></label>
                                    <?php $sel = $e ? $e['role_id'] : set_value('role_id'); ?>
                                    <select id="role_id" name="role_id"
                                        class="form-select <?= form_error('role_id') ? 'is-invalid' : '' ?>">
                                        <option value="">-- Pilih Role --</option>
                                        <?php foreach ($role as $r): ?>
                                        <option value="<?= $r['id_role'] ?>" <?= (string) $sel === (string) $r['id_role'] ? 'selected' : '' ?>>
                                            <?= html_escape($r['nama_role']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="invalid-feedback"><?= form_error('role_id') ?></div>
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Password
                                        <?= $e ? '' : '<span class="text-danger"> *</span>' ?></label>
                                    <input type="password" id="password" name="password" autocomplete="new-password"
                                        class="form-control <?= form_error('password') ? 'is-invalid' : '' ?>"
                                        placeholder="<?= $e ? 'Kosongkan bila tidak diganti' : 'Minimal 8 karakter' ?>" />
                                    <div class="invalid-feedback"><?= form_error('password') ?></div>
                                </div>

                                <div class="mb-3">
                                    <label for="foto" class="form-label">Foto</label>
                                    <input type="file" id="foto" name="foto" class="form-control"
                                        accept=".jpg,.jpeg,.png,.webp" />
                                    <small class="form-text text-muted">JPG/PNG/WebP, maks 2 MB. Opsional.</small>
                                </div>

                                <div class="mb-3">
                                    <?php if ($e): ?>
                                    <div class="row">
                                        <div class="col-6">
                                            <button type="submit" class="btn btn-primary w-100">Update</button>
                                        </div>
                                        <div class="col-6">
                                            <a href="<?= base_url('Admin/User') ?>" class="btn btn-light w-100" data-oc-cancel>Batal</a>
                                        </div>
                                    </div>
                                    <?php else: ?>
                                    <button type="submit" class="btn btn-primary w-100"><i
                                            class="ti ti-device-floppy me-2"></i> Submit</button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Data User</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive"><table id="general" class="table table-nowrap" style="width:100%">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-center" style="width: 5%;">No</th>
                                        <th>NIK</th>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Jabatan</th>
                                        <th>Role</th>
                                        <th class="text-center" style="width: 5%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($user as $u): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= html_escape($u['nik']); ?></td>
                                        <td><?= html_escape($u['nama']); ?></td>
                                        <td><?= html_escape($u['username']); ?></td>
                                        <td><?= html_escape($u['jabatan']); ?></td>
                                        <td><?= html_escape($u['nama_role'] ?: '-'); ?></td>
                                        <td class="text-center">
                                            <div class="dropdown table-action">
                                                <button class="btn btn-icon btn-sm btn-outline-light shadow"
                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end p-2">
                                                    <li><a class="dropdown-item js-oc"
                                                            href="<?= base_url('Admin/User/edit/' . $u['id_user']); ?>">
                                                            <i class="ti ti-pencil me-2 "></i>
                                                            Edit</a>
                                                    </li>
                                                    <li><a class="dropdown-item text-danger btn-destroy"
                                                            href="<?= base_url('Admin/User/destroy/' . $u['id_user']); ?>">
                                                            <i class="ti ti-trash me-2 "></i>Delete</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
