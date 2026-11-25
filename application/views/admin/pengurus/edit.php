<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h4 class="mb-1"><?php echo $heading;?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active"><?php echo $heading;?></li></ol></nav>
    </div>
    <div class="d-flex gap-2">
                <a href="<?php echo base_url()?>Admin/Pengurus" class="btn btn-primary">Lihat
                    Data</a>
            </div>
</div>

        <?php if ($this->session->flashdata('success')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>"></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
        <?php endif; ?>


        <div class="card">
            <div class="card-header border-bottom">
                <h6 class="card-title mb-0 section-title">
                    <?php echo $subheading;?></h6>
            </div>
            <div class="card-body">
                <form action="" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                    <input type="hidden" name="id_pengurus" id="id_pengurus" value="<?= $pengurus['id_pengurus']; ?>">
                    <div class="row mb-3">
                        <label for="foto_pengurus" class="col-sm-3 col-form-label text-sm-end">Foto Saat
                            ini
                        </label>
                        <div class="col-sm-9" style="padding-top:5px">
                            <img src="<?= base_url('uploads/img/foto_pengurus/' . $pengurus['foto_pengurus']); ?>"
                                alt="Foto Pengurus" width="200">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="foto_pengurus" class="col-sm-3 col-form-label text-sm-end">Upload Foto
                        </label>
                        <div class="col-sm-9">
                            <input class="form-control mb-1" type="file" id="formFile" name="foto_pengurus" />
                            <p class=""><em>(Hanya mendukung format JPG, JPEG, dan PNG dengan maksimal
                                    ukuran 500kb.)</em></p>
                            <small class="form-text text-danger"><?= form_error('foto_pengurus') ?></small>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="jabatan" class="col-sm-3 col-form-label text-sm-end">Jabatan
                        </label>
                        <div class="col-sm-9">
                            <select class="select2 form-select select2form" id="jabatan" name="jabatan"
                                data-adata-allow-clear="true" data-placeholder="Pilih Jabatan :">
                                <option value=""></option>
                                <?php foreach ($jabatan as $j): ?>
                                <option value="<?= $j['id_jabatan']; ?>"
                                    <?= ($pengurus['jabatan'] == $j['id_jabatan']) ? 'selected' : ''; ?>>
                                    <?= $j['nama_jabatan']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="form-text text-danger"><?= form_error('jabatan') ?></small>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="nama_pengurus" class="col-sm-3 col-form-label text-sm-end">Nama
                            Pengurus
                        </label>
                        <div class="col-sm-9">
                            <input class="form-control" type="text" id="nama_pengurus" name="nama_pengurus"
                                value="<?= $pengurus['nama_pengurus']; ?>" />
                            <small class="form-text text-danger"><?= form_error('nama_pengurus') ?></small>
                        </div>
                    </div>

                    <div class="row mb-6">
                        <label class="col-sm-3 col-form-label text-sm-end" for="basic-default-name"></label>
                        <div class="col-sm-9">
                            <button type="submit" class="btn btn-primary pull-left ">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>