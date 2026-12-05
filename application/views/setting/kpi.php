    <?php if ($this->session->flashdata('flash')): ?>
    <div class="flash-data" data-flashdata="<?= html_escape($this->session->flashdata('flash')); ?>" hidden></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
    <div class="flash-failed" data-flashdata="<?= html_escape($this->session->flashdata('error')); ?>" hidden></div>
    <?php endif; ?>
        <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap"><div><h4 class="mb-1"><?= $header;?></h4><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item">Pengaturan</li><li class="breadcrumb-item active" aria-current="page"><?= $header;?></li></ol></nav></div></div>

<div class="row">
                <div class="col-12 col-lg-9">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Data <?= $header;?></h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
<table id="alternative-pagination"
                                class="table table-nowrap">
                                <thead class="thead-light">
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
                                                class="btn btn-icon btn-sm btn-outline-light shadow btn-edit"
                                                data-bs-toggle="tooltip" data-bs-placement="bottom" title="edit menu"><i
                                                    class="ti ti-pencil"></i>
                                            </a>
                                            <a href="<?= base_url('Setting/Kpi/destroy/' . $k['id_kpi']); ?>"
                                                class="btn btn-icon btn-sm btn-outline-light shadow btn-delete btn-destroy"
                                                data-bs-toggle="tooltip" data-bs-placement="bottom"
                                                title="delete menu"><i class="ti ti-trash"></i>
                                            </a>

                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
</div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-3">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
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
                                        class="form-control <?= form_error('nama_kpi') ? 'is-invalid' : '' ?>"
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
                                        <button type="submit" class="btn btn-primary me-2">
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

    