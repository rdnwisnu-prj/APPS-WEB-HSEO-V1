<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h4 class="mb-1"><?php echo $heading;?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active"><?php echo $heading;?></li></ol></nav>
    </div>
    <div class="d-flex gap-2">
                <a href="<?php echo base_url()?>Admin/Artikel" class="btn btn-primary">Lihat
                    Data</a>
            </div>
</div>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
        <?php endif; ?>


        <div class="card">
            <form action="" method="post" name="konten_artikel" enctype="multipart/form-data" accept-charset="utf-8">
                <input type="hidden" name="id_artikel" id="id_artikel" value="<?= $artikel['id_artikel']; ?>">
                <div class="card-header border-bottom">
                    <h6 class="card-title mb-0 section-title">
                        <?php echo $subheading;?></h6>
                </div>
                <div class="card-body pb-0">
                    <div class="row mb-3">
                        <label for="judul_artikel" class="col-sm-3 col-form-label text-sm-end">Judul
                            Artikel *
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control " name="judul_artikel"
                                value="<?= $artikel['judul_artikel']; ?>">
                            <small class="form-text text-danger"><?= form_error('judul_artikel') ?></small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="konten_artikel" class="col-sm-3 col-form-label text-sm-end">Konten
                            Artikel *
                        </label>
                        <div class="col-sm-9">
                            <div id="full-editor-artikel"><?= $artikel['konten_artikel']; ?></div>
                            <input type="hidden" name="konten_artikel" id="konten_artikel">
                            <small class="form-text text-danger"><?= form_error('konten_artikel') ?></small>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="tgl_pub_artikel" class="col-sm-3 col-form-label text-sm-end ">Tanggal
                            Publish Artikel *
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control " value="<?= $artikel['tgl_pub_artikel']; ?>"
                                id="tgl_pub_artikel" name="tgl_pub_artikel" />
                            <small class="form-text text-danger"><?= form_error('tgl_pub_artikel') ?></small>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="kategori_artikel" class="col-sm-3 col-form-label text-sm-end">Kategori *
                        </label>
                        <div class="col-sm-9">
                            <select class="select2 form-select select2form " id="kategori_artikel"
                                name="kategori_artikel" data-adata-allow-clear="true"
                                data-placeholder="Pilih Kategori :">
                                <option value=""></option>
                                <?php foreach ($kategori as $k): ?>
                                <option value="<?= $k['id_kategori']; ?>"
                                    <?= ($artikel['kategori_artikel'] == $k['id_kategori']) ? 'selected' : ''; ?>>
                                    <?= $k['nama_kategori']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="form-text text-danger"><?= form_error('kategori_artikel') ?></small>
                        </div>
                    </div>
                </div>
                <div class="card-header border-bottom">
                    <h6 class="card-title mb-0 section-title">
                        <?php echo $subfoto;?></h6>
                </div>
                <div class="card-body pb-0">

                    <div class="row mb-3">
                        <label for="photo_artikel" class="col-sm-3 col-form-label text-sm-end">Foto Saat
                            ini
                        </label>
                        <div class="col-sm-9" style="padding-top:5px">
                            <img src="<?= base_url('uploads/img/artikel/photo/' . $artikel['photo_artikel']); ?>"
                                alt="Foto Pengurus" width="200">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="photo_artikel" class="col-sm-3 col-form-label text-sm-end">Foto *</label>
                        <div class="col-sm-9">
                            <input class="form-control mb-1 " type="file" id="formFile" name="photo_artikel" />
                            <p class=""><em>(Hanya mendukung format JPG, JPEG, dan PNG dengan maksimal ukuran
                                    500kb)</em></p>
                            <small class="form-text text-danger"><?= form_error('photo_artikel') ?></small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="banner_artikel" class="col-sm-3 col-form-label text-sm-end">Banner Saat
                            ini
                        </label>
                        <div class="col-sm-9" style="padding-top:5px">
                            <img src="<?= base_url('uploads/img/artikel/banner/' . $artikel['banner_artikel']); ?>"
                                alt="Foto Pengurus" width="200">
                        </div>
                    </div>

                    <div class="row mb-0">
                        <label for="banner_artikel" class="col-sm-3 col-form-label text-sm-end">Banner *</label>
                        <div class="col-sm-9">
                            <input class="form-control mb-1 " type="file" id="formFile" name="banner_artikel" />
                            <p class=""><em>(Hanya mendukung format JPG, JPEG, dan PNG dengan maksimal ukuran
                                    500kb)</em></p>
                            <small class="form-text text-danger"><?= form_error('banner_artikel') ?></small>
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
                            <input type="text" class="form-control " name="title" value="<?= $artikel['title']; ?>">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="meta_keyword" class="col-sm-3 col-form-label text-sm-end">Kata Kunci
                            Pencarian
                        </label>
                        <div class="col-sm-9">
                            <textarea name="meta_keyword" id="meta_keyword" class="form-control "
                                rows="4"><?= $artikel['meta_keyword']; ?></textarea>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="meta_desc" class="col-sm-3 col-form-label text-sm-end">Deskripsi
                            Pencarian</label>
                        <div class="col-sm-9">
                            <textarea name="meta_desc" id="meta_desc" class="form-control "
                                rows="4"><?= $artikel['meta_desc']; ?></textarea>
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