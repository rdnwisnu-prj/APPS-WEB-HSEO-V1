<div class="content-wrapper font-poppins">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div
            class="d-flex flex-column flex-sm-row align-items-center justify-content-sm-between mb-6 text-center text-sm-start gap-2">
            <div class="mb-2 mb-sm-0">
                <h4 class="mb-1">ID Gakeslab #<?php echo $profile['id_gakeslab']; ?></h4>
                <p class="mb-0"><?= format_indo(date($profile['tgl_gabung'])); ?></p>
            </div>
            <a href="<?php echo base_url()?>Member/Produk" class="btn btn-primary fs-7">Lihat Data</a>
        </div>


        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
        <?php endif; ?>


        <div class="card font-poppins fs-7 fw-medium">
            <div class="card-header">
                <h6 class="card-title mb-0 section-title">
                    <?php echo $heading;?></h6>
            </div>
            <form action="" method="post" enctype="multipart/form-data" accept-charset="utf-8">
                <input type="hidden" name="id_produk" id="id_produk" value="<?= $produk['id_produk']; ?>">
                <div class="card-body pb-0">

                    <div class="row mb-3">
                        <label for="" class="col-sm-3 col-form-label text-sm-end">Foto Produk ini</label>
                        <div class="col-sm-6" style="padding-top:5px">
                            <?php if ($produk['id_produk'] <= 20): ?>
                            <!-- Jika produk yang diedit adalah produk ke-1 hingga ke-20, tampilkan foto produk yang ada -->
                            <img src="<?= base_url('uploads/img/member/produk/' . $produk['foto_produk']); ?>"
                                alt="Foto Produk" width="200">
                            <?php else: ?>
                            <!-- Jika produk yang diedit adalah produk ke-21 dan seterusnya, tampilkan gambar 'product-not.png' -->
                            <img src="<?= base_url('assets/img/product-not.png'); ?>" alt="Foto Produk" width="200">
                            <?php endif; ?>
                        </div>
                    </div>





                    <div class="row mb-3">
                        <label for="foto_produk" class="col-sm-3 col-form-label text-sm-end">Foto Produk</label>
                        <div class="col-sm-6">
                            <?php if ($totalProduk >= 20): ?>
                            <!-- Jika produk sudah lebih dari atau sama dengan 20, tampilkan foto default dan jangan upload -->
                            <input class="form-control mb-1 fs-7" type="file" id="foto_produk" name="foto_produk"
                                style="display: none;" />
                            <small class="form-text text-danger">Anda sudah memiliki 20 produk. Upload foto produk tidak
                                diperbolehkan lagi.</small>
                            <?php else: ?>
                            <!-- Jika belum 20 produk, input foto tetap aktif -->
                            <input class="form-control mb-1 fs-7" type="file" id="foto_produk" name="foto_produk" />
                            <p class="fs-7"><em>(Hanya mendukung format JPG, JPEG, dan PNG dengan maksimal ukuran
                                    500kb)</em></p>
                            <small class="form-text text-danger"><?= form_error('foto_produk') ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="nama_produk" class="col-sm-3 col-form-label text-sm-end">Nama
                            Produk
                        </label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control fs-7" name="nama_produk"
                                value="<?= $produk['nama_produk']; ?>">
                            <small class="form-text text-danger"><?= form_error('nama_produk') ?></small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="desc_produk" class="col-sm-3 col-form-label text-sm-end">Deskripsi Produk</label>
                        <div class="col-sm-6">
                            <textarea name="desc_produk" id="desc_produk" class="form-control fs-7"
                                rows="6"><?= $produk['desc_produk']; ?></textarea>
                            <small class="form-text text-danger"><?= form_error('desc_produk') ?></small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="kategori_produk" class="col-sm-3 col-form-label text-sm-end">Kategori Produk
                        </label>
                        <div class="col-sm-6">
                            <select class="select2 form-select select2form fs-7" id="kategori_produk"
                                name="kategori_produk" data-adata-allow-clear="true"
                                data-placeholder="Pilih Kategori :">
                                <option value=""></option>
                                <?php foreach ($kategori as $kat): ?>
                                <option value="<?= $kat['id']; ?>"
                                    <?= ($produk['kategori_produk'] == $kat['id']) ? 'selected' : ''; ?>>
                                    <?= $kat['kategori']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="form-text text-danger"><?= form_error('kategori_produk') ?></small>
                        </div>
                    </div>


                    <div class="row mb-3">
                        <label for="tipe_produk" class="col-sm-3 col-form-label text-sm-end">Tipe
                            Produk
                        </label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control fs-7" name="tipe_produk"
                                value="<?= $produk['tipe_produk']; ?>">
                            <small class="form-text text-danger"><?= form_error('tipe_produk') ?></small>
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-sm-3 col-form-label text-sm-end" for="basic-default-name"></label>
                        <div class="col-sm-6">
                            <button type="submit" class="btn btn-primary pull-left fs-7">Submit</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>