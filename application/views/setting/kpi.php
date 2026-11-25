<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">

            <?php if ($this->session->flashdata('flash')): ?>
            <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
            <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
            <?php endif; ?>

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Pengaturan</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Pengaturan</a></li>
                                <li class="breadcrumb-item active"><?= $header;?></li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-lg-9">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Data <?= $header;?></h5>
                        </div>
                        <div class="card-body">
                            <table id="alternative-pagination"
                                class="table nowrap dt-responsive align-middle table-hover bordered-table"
                                style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Sasaran Mutu</th>
                                        <th>Satuan</th>
                                        <th>Tipe Target</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($kpi as $k): ?>
                                    <tr>
                                        <td class="text-center" style="width: 5%;"> <?= $no++; ?></td>
                                        <td><?= $k['nama_kpi']; ?></td>
                                        <td><?= $k['satuan']; ?></td>
                                        <td><?= $k['tipe_target']; ?></td>
                                        <td class="text-center" style="width: 5%;">
                                            <a href="<?= base_url(); ?>Setting/Kpi/edit/<?= $k['id_kpi']; ?>"
                                                class="btn btn-icon rounded-pill btn-edit btn-sm waves-effect waves-light"
                                                data-bs-toggle="tooltip" data-bs-placement="bottom" title="edit menu"><i
                                                    class="ri-edit-box-line"></i>
                                            </a>
                                            <a href="<?= base_url('Setting/Kpi/destroy/' . $k['id_kpi']); ?>"
                                                class="btn btn-icon rounded-pill btn-delete btn-sm waves-effect waves-light btn-destroy"
                                                data-bs-toggle="tooltip" data-bs-placement="bottom"
                                                title="delete menu"><i class="ri-delete-bin-line"></i>
                                            </a>

                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-3">
                    <div class="card">
                        <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                            <h5 class="card-title m-0"> <?= isset($edit_data) ? 'Edit' : 'Tambah' ?>
                                <?php echo $header;?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <form
                                action="<?= isset($edit_data) ? base_url('Setting/Kpi/update') : base_url('Setting/Kpi/create') ?>"
                                method="post">
                                <?php if(isset($edit_data)): ?>
                                <input type="hidden" name="id_kpi" value="<?= $edit_data['id_kpi'] ?>">
                                <?php endif; ?>



                                <div class="mb-3">
                                    <label for="nama_kpi" class="form-label">Nama Sasaran Mutu <span
                                            class="text-danger">
                                            *</span></label>
                                    <input type="text" id="nama_kpi" name="nama_kpi"
                                        class="form-control  <?= form_error('nama_kpi') ? 'is-invalid' : '' ?>"
                                        placeholder="Input Nama Sasaran Mutu"
                                        value="<?= isset($edit_data) ? $edit_data['nama_kpi'] : set_value('nama_kpi') ?>" />

                                    <div class="invalid-feedback">
                                        <?= form_error('nama_kpi') ?>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="satuan" class="form-label">Satuan </label>
                                    <input type="text" id="satuan" name="satuan" class="form-control"
                                        placeholder="Input Satuan"
                                        value="<?= isset($edit_data) ? $edit_data['satuan'] : set_value('satuan') ?>" />
                                </div>

                                <div class="mb-3">
                                    <label for="tipe_target" class="form-label">Tipe Target </label>
                                    <input type="text" id="tipe_target" name="tipe_target" class="form-control"
                                        placeholder="Input Tipe Target"
                                        value="<?= isset($edit_data) ? $edit_data['tipe_target'] : set_value('tipe_target') ?>" />
                                </div>

                                <div class="mb-3">
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-custom me-2">
                                            <?= isset($edit_data) ? 'Update' : 'Submit' ?>
                                        </button>
                                        <?php if(isset($edit_data)): ?>
                                        <a href="<?= base_url('Setting/Kpi') ?>" class="btn btn-light">Batal</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>