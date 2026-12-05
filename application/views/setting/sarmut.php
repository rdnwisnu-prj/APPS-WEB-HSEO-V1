    <?php if ($this->session->flashdata('flash')): ?>
    <div class="flash-data" data-flashdata="<?= html_escape($this->session->flashdata('flash')); ?>" hidden></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
    <div class="flash-failed" data-flashdata="<?= html_escape($this->session->flashdata('error')); ?>" hidden></div>
    <?php endif; ?>
        <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap"><div><h4 class="mb-1">Sasaran Mutu</h4><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><?= $header;?></li><li class="breadcrumb-item active" aria-current="page"><?= $subheader;?></li></ol></nav></div></div>

<div class="row">
            <div class="col-12 col-lg-4">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title m-0"> <?= isset($edit_data) ? 'Edit' : 'Tambah' ?>
                            <?php echo $header;?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form
                            action="<?= isset($edit_data) ? base_url('Setting/Sarmut/update') : base_url('Setting/Sarmut/create') ?>"
                            method="post">
                            <?php if(isset($edit_data)): ?>
                            <input type="hidden" name="id_sarmut" value="<?= $edit_data['id_sarmut'] ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label for="nama_sarmut" class="form-label">Nama Sasaran Mutu <span class="text-danger">
                                        *</span></label>
                                <input type="text" id="nama_sarmut" name="nama_sarmut"
                                    class="form-control <?= form_error('nama_sarmut') ? 'is-invalid' : '' ?>"
                                    placeholder="Input Nama Sasaran Mutu"
                                    value="<?= isset($edit_data) ? $edit_data['nama_sarmut'] : set_value('nama_sarmut') ?>" />
                                <div class="invalid-feedback">
                                    <?= form_error('nama_sarmut') ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <?php if(isset($edit_data)): ?>
                                <div class="row">
                                    <div class="col-6">
                                        <button type="submit" class="btn btn-primary w-100">Update</button>
                                    </div>
                                    <div class="col-6">
                                        <a href="<?= base_url('Setting/Sarmut') ?>"
                                            class="btn btn-light w-100">Batal</a>
                                    </div>
                                </div>
                                <?php else: ?>
                                <button type="submit" class="btn btn-primary w-100"><i
                                        class="ti ti-device-floppy me-2"></i>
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
                        <div class="table-responsive">
<table id="general" class="table table-nowrap">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Sasaran Mutu</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php foreach ($sarmut as $s): ?>
                                <tr>
                                    <td class="text-center" style="width: 5%;"> <?= $no++; ?></td>
                                    <td><?= $s['nama_sarmut']; ?></td>
                                    <td class="text-center" style="width: 5%;">
                                        <div class="dropdown table-action">
                                            <button class="btn btn-icon btn-sm btn-outline-light shadow" aria-label="Aksi" type="button"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ti ti-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item"
                                                        href="<?= base_url(); ?>Setting/Sarmut/edit/<?= $s['id_sarmut']; ?>">
                                                        <i class="ti ti-pencil me-2 text-muted"></i>
                                                        Edit</a>
                                                </li>
                                                <li><a class="dropdown-item btn-destroy"
                                                        href="<?= base_url('Setting/Sarmut/destroy/' . $s['id_sarmut']); ?>">
                                                        <i
                                                            class="ti ti-trash me-2 text-muted"></i>Delete</a>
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

