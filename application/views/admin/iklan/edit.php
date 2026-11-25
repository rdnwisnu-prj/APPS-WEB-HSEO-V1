<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h4 class="mb-1"><?php echo $heading;?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active"><?php echo $heading;?></li></ol></nav>
    </div>
    <div class="d-flex gap-2">
                <a href="<?php echo base_url()?>Admin/Ads" class="btn btn-primary">Lihat
                    Data</a>
            </div>
</div>

        <?php if ($this->session->flashdata('success')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>"></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
        <?php endif; ?>


        <div class="card ">
            <div class="card-header border-bottom">
                <h6 class="card-title mb-0 section-title">
                    <?php echo $subheading;?></h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('Admin/Ads/update/' . $iklan['id_iklan']); ?>" method="post"
                    accept-charset="utf-8" enctype="multipart/form-data">
                    <input type="hidden" name="id_iklan" id="id_iklan" value="<?= $iklan['id_iklan']; ?>">
                    <div class="row mb-3">
                        <label for="size" class="col-sm-3 col-form-label text-sm-end">Ukuran Iklan *
                        </label>
                        <div class="col-sm-9">
                            <select class="select2 form-select select2form" id="size" name="size"
                                data-adata-allow-clear="true" data-placeholder="Pilih Ukuran :">
                                <option value=""></option>
                                <option value="Kecil" <?= $iklan['size'] == 'Kecil' ? 'selected' : '' ?>>Kecil - 250 x
                                    250</option>
                                <option value="BesarSilver" <?= $iklan['size'] == 'BesarSilver' ? 'selected' : '' ?>>
                                    Besar Silver - 970 x 90</option>
                                <option value="BesarPremium" <?= $iklan['size'] == 'BesarPremium' ? 'selected' : '' ?>>
                                    Besar Premium - 970 x 90</option>
                            </select>

                            <small class="form-text text-danger"><?= form_error('size') ?></small>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="img_ads" class="col-sm-3 col-form-label text-sm-end">Foto Iklan Saat ini *
                        </label>
                        <div class="col-sm-9">
                            <img src="<?= base_url('uploads/img/iklan/' . $iklan['img_ads']); ?>" alt="Foto Pengurus"
                                width="200">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="img_ads" class="col-sm-3 col-form-label text-sm-end">Upload Iklan *
                        </label>
                        <div class="col-sm-9">
                            <input class="form-control mb-1 " type="file" id="formFile" name="img_ads" />
                            <p class=""><em>(Hanya mendukung format JPG, JPEG, dan PNG dengan maksimal
                                    ukuran 500kb.)</em></p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="nama_client" class="col-sm-3 col-form-label text-sm-end">Nama
                            Client *
                        </label>
                        <div class="col-sm-9">
                            <input class="form-control " type="text" id="nama_client" name="nama_client"
                                value="<?= $iklan['nama_client']; ?>" />
                            <small class="form-text text-danger"><?= form_error('nama_client') ?></small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="link_ads" class="col-sm-3 col-form-label text-sm-end">Link
                            Gambar
                        </label>
                        <div class="col-sm-9">
                            <input class="form-control " type="text" id="link_ads" name="link_ads"
                                value="<?= $iklan['link_ads']; ?>" />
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