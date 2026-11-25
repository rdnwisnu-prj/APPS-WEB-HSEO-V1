<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h4 class="mb-1"><?php echo $heading;?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active"><?php echo $heading;?></li></ol></nav>
    </div>
    <div class="d-flex gap-2">
                <a href="<?php echo base_url()?>Admin/Berita" class="btn btn-primary">Lihat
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
                    <form action="" method="post" enctype="multipart/form-data" accept-charset="utf-8">
                        <input type="hidden" name="id_berita" id="id_berita" value="<?= $berita['id_berita']; ?>">
                        <div class="card-header border-bottom">
                            <h6 class="card-title mb-0 section-title">
                                <?php echo $subheading;?></h6>
                        </div>

                        <div class="card-body pb-0">
                            <div class="row mb-3">
                                <label for="judul_berita" class="col-sm-3 col-form-label text-sm-end">Judul
                                    Berita *
                                </label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control " name="judul_berita"
                                        value="<?= $berita['judul_berita']; ?>">
                                    <small class="form-text text-danger"><?= form_error('judul_berita') ?></small>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="konten_berita" class="col-sm-3 col-form-label text-sm-end">Konten
                                    Berita *
                                </label>
                                <div class="col-sm-9">
                                    <div id="full-editor"><?= $berita['konten_berita']; ?></div>
                                    <input type="hidden" name="konten_berita" id="konten_berita">
                                    <small class="form-text text-danger"><?= form_error('konten_berita') ?></small>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="tgl_pub_berita" class="col-sm-3 col-form-label text-sm-end ">Tanggal
                                    Publish Berita *
                                </label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control "
                                        value="<?= $berita['tgl_pub_berita']; ?>" id="tgl_pub_berita"
                                        name="tgl_pub_berita" />
                                    <small class="form-text text-danger"><?= form_error('tgl_pub_berita') ?></small>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="tags_id" class="col-sm-3 col-form-label text-sm-end">Tags *
                                </label>
                                <div class="col-sm-9">
                                    <select class="select2 form-select select2form " id="tags_id" name="tags_id"
                                        data-adata-allow-clear="true" data-placeholder="Pilih Tags :">
                                        <option value=""></option>
                                        <?php foreach ($tag as $k): ?>
                                        <option value="<?= $k['id_tags']; ?>"
                                            <?= ($berita['tags_id'] == $k['id_tags']) ? 'selected' : ''; ?>>
                                            <?= $k['nama_tags']; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="komentar" class="col-sm-3 col-form-label text-sm-end">Komentar *
                                </label>
                                <div class="col-sm-9">
                                    <select class="select2 form-select select2form " id="komentar" name="komentar"
                                        data-adata-allow-clear="true">
                                        <option value="On" <?= $berita['komentar'] == 'On' ? 'selected' : ''; ?>>
                                            On
                                        </option>
                                        <option value="Off" <?= $berita['komentar'] == 'Off' ? 'selected' : ''; ?>>
                                            Off
                                        </option>
                                    </select>
                                    <small class="form-text text-danger"><?= form_error('komentar') ?></small>
                                </div>
                            </div>
                        </div>
                        <div class="card-header border-bottom">
                            <h6 class="card-title mb-0 section-title">
                                <?php echo $subfoto;?></h6>
                        </div>
                        <div class="card-body pb-0">
                            <div class="row mb-3">
                                <label for="foto_pengurus" class="col-sm-3 col-form-label text-sm-end">Foto Saat
                                    ini
                                </label>
                                <div class="col-sm-9" style="padding-top:5px">
                                    <img src="<?= base_url('uploads/img/berita/photo/' . $berita['photo_berita']); ?>"
                                        alt="Foto Pengurus" width="200">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="photo_berita" class="col-sm-3 col-form-label text-sm-end">Foto *</label>
                                <div class="col-sm-9">
                                    <input class="form-control mb-1 " type="file" id="formFile"
                                        name="photo_berita" />
                                    <p class=""><em>(Hanya mendukung format JPG, JPEG, dan PNG dengan maksimal
                                            ukuran 500kb.)</em></p>
                                    <small class="form-text text-danger"><?= form_error('photo_berita') ?></small>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="foto_pengurus" class="col-sm-3 col-form-label text-sm-end">Banner Saat
                                    ini
                                </label>
                                <div class="col-sm-9" style="padding-top:5px">
                                    <img src="<?= base_url('uploads/img/berita/banner/' . $berita['banner_berita']); ?>"
                                        alt="Foto Pengurus" width="200">
                                </div>
                            </div>
                            <div class="row mb-0">
                                <label for="banner_berita" class="col-sm-3 col-form-label text-sm-end">Banner *</label>
                                <div class="col-sm-9">
                                    <input class="form-control mb-1 " type="file" id="formFile"
                                        name="banner_berita" />
                                    <p class=""><em>(Hanya mendukung format JPG, JPEG, dan PNG)</em></p>
                                    <small class="form-text text-danger"><?= form_error('banner_berita') ?></small>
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
                                    <input type="text" class="form-control " name="title"
                                        value="<?= $berita['title']; ?>">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="meta_keyword" class="col-sm-3 col-form-label text-sm-end">Kata Kunci
                                    Pencarian
                                </label>
                                <div class="col-sm-9">
                                    <textarea name="meta_keyword" id="meta_keyword" class="form-control "
                                        rows="4"><?= $berita['meta_keyword']; ?></textarea>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="meta_desc" class="col-sm-3 col-form-label text-sm-end">Deskripsi
                                    Pencarian</label>
                                <div class="col-sm-9">
                                    <textarea name="meta_desc" id="meta_desc" class="form-control "
                                        rows="4"><?= $berita['meta_desc']; ?></textarea>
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
        </div>
    </div>