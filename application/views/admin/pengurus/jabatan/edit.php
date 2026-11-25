<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h4 class="mb-1"><?php echo $heading;?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active"><?php echo $heading;?></li></ol></nav>
    </div>
    <div class="d-flex gap-2">
                <a href="<?php echo base_url()?>Admin/Jabatan" class="btn btn-primary">Lihat
                    Data</a>
            </div>
</div>

        <?php if ($this->session->flashdata('success')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>"></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
        <?php endif; ?>


        <div class="row g-6">
            <div class="col-xxl-12">
                <div class="card">
                    <div class="card-header border-bottom">
                        <h6 class="card-title mb-0 section-title">
                            <?php echo $subheading;?></h6>
                    </div>
                    <div class="card-body">
                        <form action="" method="post" accept-charset="utf-8">
                            <input type="hidden" name="id_jabatan" id="id_jabatan"
                                value="<?= $jabatan['id_jabatan']; ?>">
                            <div class="row mb-3">
                                <label for="nama_jabatan" class="col-sm-3 col-form-label text-sm-end">Nama
                                    Jabatan
                                </label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="nama_jabatan"
                                        value="<?= $jabatan['nama_jabatan']; ?>">
                                    <small class="form-text text-danger"><?= form_error('nama_jabatan') ?></small>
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
        </div>

    </div>