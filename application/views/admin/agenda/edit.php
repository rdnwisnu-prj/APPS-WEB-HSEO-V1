<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h4 class="mb-1"><?php echo $heading;?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active"><?php echo $heading;?></li></ol></nav>
    </div>
    <div class="d-flex gap-2">
                <a href="<?php echo base_url()?>Admin/Agenda" class="btn btn-primary">Lihat
                    Data</a>
            </div>
</div>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
        <?php endif; ?>


        <div class="card">
            <form action="" method="post" enctype="multipart/form-data" accept-charset="utf-8">
                <input type="hidden" name="id_agenda" id="id_agenda" value="<?= $agenda['id_agenda']; ?>">
                <div class="card-header border-bottom">
                    <h6 class="card-title mb-0 section-title">
                        <?php echo $subheading;?></h6>
                </div>
                <div class="card-body pb-0">

                    <div class="row mb-3">
                        <label for="nama_agenda" class="col-sm-3 col-form-label text-sm-end">Nama
                            Agenda *
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control " name="nama_agenda"
                                value="<?= $agenda['nama_agenda']; ?>">
                            <small class="form-text text-danger"><?= form_error('nama_agenda') ?></small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="tgl_agenda" class="col-sm-3 col-form-label text-sm-end ">Tanggal
                            Agenda *
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control " value="<?= $agenda['tgl_agenda']; ?>"
                                id="tgl_agenda" name="tgl_agenda" />
                            <small class="form-text text-danger"><?= form_error('tgl_agenda') ?></small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="waktu_agenda" class="col-sm-3 col-form-label text-sm-end ">Waktu
                            Agenda *
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control " value="<?= $agenda['waktu_agenda']; ?>"
                                id="waktu_agenda" name="waktu_agenda" />
                            <small class="form-text text-danger"><?= form_error('waktu_agenda') ?></small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="lokasi_agenda" class="col-sm-3 col-form-label text-sm-end">Lokasi
                            Agenda *
                        </label>
                        <div class="col-sm-9">
                            <textarea name="lokasi_agenda" id="lokasi_agenda" class="form-control "
                                rows="2"><?= $agenda['lokasi_agenda']; ?></textarea>
                            <small class="form-text text-danger"><?= form_error('lokasi_agenda') ?></small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="kontak_agenda" class="col-sm-3 col-form-label text-sm-end">Kontak
                            Agenda *
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control " name="kontak_agenda"
                                value="<?= $agenda['kontak_agenda']; ?>">
                            <small class="form-text text-danger"><?= form_error('kontak_agenda') ?></small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="banner_agenda" class="col-sm-3 col-form-label text-sm-end">Banner Saat
                            ini
                        </label>
                        <div class="col-sm-9" style="padding-top:5px">
                            <img src="<?= base_url('uploads/img/agenda/banner/' . $agenda['banner_agenda']); ?>"
                                alt="Foto Pengurus" width="200">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="banner_agenda" class="col-sm-3 col-form-label text-sm-end">Banner *</label>
                        <div class="col-sm-9">
                            <input class="form-control mb-1 " type="file" id="formFile" name="banner_agenda" />
                            <p class=""><em>(Hanya mendukung format JPG, JPEG, dan PNG dengan maksimal ukuran
                                    500kb)</em></p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="desc_agenda" class="col-sm-3 col-form-label text-sm-end">Deskripsi
                            Agenda *
                        </label>
                        <div class="col-sm-9">
                            <textarea name="desc_agenda" id="desc_agenda" class="form-control "
                                placeholder="Input Lokasi Agenda" rows="4"><?= $agenda['desc_agenda']; ?></textarea>
                            <small class="form-text text-danger"><?= form_error('desc_agenda') ?></small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="kontak_agenda" class="col-sm-3 col-form-label text-sm-end">Status
                            Agenda *
                        </label>
                        <div class="col-sm-9">
                            <label class="form-check mt-3">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                    <?= ($agenda['is_active'] == 1) ? 'checked' : ''; ?> />
                                <span class="form-check-label">Aktif</span>
                            </label>
                        </div>
                    </div>

                </div>

                <div class="card-header border-bottom">
                    <h6 class="card-title mb-0 section-title">
                        <?php echo $subseo;?></h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <label for="title" class="col-sm-3 col-form-label text-sm-end">Judul
                            Halaman *
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control " name="title" value="<?= $agenda['title']; ?>">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="meta_keyword" class="col-sm-3 col-form-label text-sm-end">Kata Kunci
                            Pencarian
                        </label>
                        <div class="col-sm-9">
                            <textarea name="meta_keyword" id="meta_keyword" class="form-control "
                                rows="4"><?= $agenda['meta_keyword']; ?></textarea>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="meta_desc" class="col-sm-3 col-form-label text-sm-end">Deskripsi
                            Pencarian</label>
                        <div class="col-sm-9">
                            <textarea name="meta_desc" id="meta_desc" class="form-control "
                                rows="4"><?= $agenda['meta_desc']; ?></textarea>
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-sm-3 col-form-label text-sm-end" for="basic-default-name"></label>
                        <div class="col-sm-9">
                            <button type="submit" class="btn btn-primary pull-left ">Submit</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

    </div>