<div class="page-wrapper">

    <?php if ($this->session->flashdata('flash')): ?>
    <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
    <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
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

        <ul class="nav nav-tabs nav-bordered mb-3">
            <li class="nav-item">
                <a href="<?= base_url('Setting/Cabang') ?>" class="nav-link active">
                    Cabang
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('Setting/Menu') ?>" class="nav-link">
                    Menu
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('Setting/Role') ?>" class="nav-link">
                    Role & Access
                </a>
            </li>
        </ul>

        <div class="tab-content">
            <div class="row">
                <div class="col-12 col-lg-4">
                    <div class="card">
                        <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                            <h5 class="card-title m-0"> <?= isset($edit_data) ? 'Edit' : 'Tambah' ?>
                                <?php echo $header;?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <form
                                action="<?= isset($edit_data) ? base_url('Setting/Cabang/update') : base_url('Setting/Cabang/create') ?>"
                                method="post">
                                <?php if(isset($edit_data)): ?>
                                <input type="hidden" name="id_cabang" value="<?= $edit_data['id_cabang'] ?>">
                                <?php endif; ?>



                                <div class="mb-3">
                                    <label for="nama_cabang" class="form-label">Nama Cabang <span class="text-danger">
                                            *</span></label>
                                    <input type="text" id="nama_cabang" name="nama_cabang"
                                        class="form-control  <?= form_error('nama_cabang') ? 'is-invalid' : '' ?>"
                                        placeholder="Enter Nama Cabang"
                                        value="<?= isset($edit_data) ? htmlspecialchars($edit_data['nama_cabang'] ?? '') : set_value('nama_cabang') ?>" />

                                    <div class="invalid-feedback">
                                        <?= form_error('nama_cabang') ?>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="tipe_cabang" class="form-label">Tipe Cabang <span
                                            class="text-danger">*</span></label>
                                    <?php
                                    $tipe_options = ['Head Office', 'Branch', 'Retail', 'Project', 'Other'];
                                    $selected_tipe = isset($edit_data)
                                        ? ($edit_data['tipe_cabang'] ?? '')
                                        : set_value('tipe_cabang');
                                    ?>
                                    <select id="tipe_cabang" name="tipe_cabang"
                                        class="form-select <?= form_error('tipe_cabang') ? 'is-invalid' : '' ?>">
                                        <option value="">-- Pilih Tipe Cabang --</option>
                                        <?php foreach ($tipe_options as $tipe): ?>
                                        <option value="<?= $tipe; ?>" <?= $selected_tipe === $tipe ? 'selected' : ''; ?>>
                                            <?= $tipe; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <div class="invalid-feedback">
                                        <?= form_error('tipe_cabang') ?>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="lokasi" class="form-label">Lokasi <span
                                            class="text-danger">*</span></label>
                                    <input type="text" id="lokasi" name="lokasi"
                                        class="form-control <?= form_error('lokasi') ? 'is-invalid' : '' ?>"
                                        placeholder="Enter Lokasi"
                                        value="<?= isset($edit_data) ? htmlspecialchars($edit_data['lokasi'] ?? '') : set_value('lokasi') ?>" />

                                    <div class="invalid-feedback">
                                        <?= form_error('lokasi') ?>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <?php
                                    $selected_status = isset($edit_data)
                                        ? (string) ($edit_data['status'] ?? '1')
                                        : (string) set_value('status', '1');
                                    ?>
                                    <label for="status" class="form-label">Status <span
                                            class="text-danger">*</span></label>
                                    <select id="status" name="status"
                                        class="form-select <?= form_error('status') ? 'is-invalid' : '' ?>">
                                        <option value="1" <?= $selected_status === '1' ? 'selected' : ''; ?>>Aktif
                                        </option>
                                        <option value="0" <?= $selected_status === '0' ? 'selected' : ''; ?>>Nonaktif
                                        </option>
                                    </select>

                                    <div class="invalid-feedback">
                                        <?= form_error('status') ?>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <?php if(isset($edit_data)): ?>
                                    <div class="row">
                                        <div class="col-6">
                                            <button type="submit" class="btn btn-custom w-100">Update</button>
                                        </div>
                                        <div class="col-6">
                                            <a href="<?= base_url('Setting/Cabang') ?>"
                                                class="btn btn-light w-100">Batal</a>
                                        </div>
                                    </div>
                                    <?php else: ?>
                                    <button type="submit" class="btn btn-custom w-100"><i
                                            class="ri ri-save-line align-bottom me-2"></i>
                                        Submit</button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Data <?= $header;?></h5>
                        </div>
                        <div class="card-body">
                            <table id="general"
                                class="table nowrap dt-responsive align-middle table-hover bordered-table"
                                style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Cabang</th>
                                        <th>Tipe Cabang</th>
                                        <th>Lokasi</th>
                                        <th>Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($cabang as $cab): ?>
                                    <tr>
                                        <td class="text-center" style="width: 5%;"> <?= $no++; ?></td>
                                        <td><?= htmlspecialchars($cab['nama_cabang'] ?? '-'); ?></td>
                                        <td><?= htmlspecialchars($cab['tipe_cabang'] ?? '-'); ?></td>
                                        <td><?= htmlspecialchars($cab['lokasi'] ?? '-'); ?></td>
                                        <td>
                                            <?php if ((string) ($cab['status'] ?? '1') === '1'): ?>
                                            <span class="badge bg-success">Aktif</span>
                                            <?php else: ?>
                                            <span class="badge bg-secondary">Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center" style="width: 5%;">
                                            <div class="dropdown table-action">
                                                <button class="action-icon btn btn-xs shadow btn-icon btn-outline-light"
                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-right">
                                                    <li><a class="dropdown-item"
                                                            href="<?= base_url(); ?>Setting/Cabang/edit/<?= $cab['id_cabang']; ?>">
                                                            <i class="ri-pencil-line align-bottom me-2 text-muted"></i>
                                                            Edit</a>
                                                    </li>
                                                    <li><a class="dropdown-item btn-destroy"
                                                            href="<?= base_url('Setting/Cabang/destroy/' . $cab['id_cabang']); ?>">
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
            </div>
        </div>
    </div>
