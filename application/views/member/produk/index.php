<div class="content-wrapper">
    <div class="container-fluid flex-grow-1 container-p-y">
        <div
            class="d-flex flex-column flex-sm-row align-items-center justify-content-sm-between mb-6 text-center text-sm-start gap-2">
            <div class="mb-2 mb-sm-0">
                <h4 class="mb-1">ID Gakeslab #<?php echo $profile['id_gakeslab']; ?></h4>
                <p class="mb-0"><?= format_indo(date($profile['tgl_gabung'])); ?></p>
            </div>
            <a href="<?php echo base_url()?>Member/Produk/store" class="btn btn-primary fs-7">Tambah Data</a>
        </div>


        <?php if ($this->session->flashdata('success')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>"></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
        <?php endif; ?>

        <div class="card mb-6">
            <div class="card-header">
                <h6 class="card-title mb-3 section-title">
                    <?php echo $heading;?></h6>
            </div>
            <div class="card-body">
                <div class="row gy-6 mb-6">
                    <?php foreach ($produk as $index => $pro): ?>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card p-2 h-100 shadow-none border">
                            <div class="rounded-2 text-center mb-4">
                                <a href="#">
                                    <?php 
                        // Cek apakah produk saat ini adalah produk ke-21 atau lebih
                        if ($index < 20) {
                            // Untuk produk ke-1 sampai ke-20, gunakan foto produk yang diupload
                            $foto_produk_path = 'uploads/img/member/produk/' . $pro['foto_produk'];
                        } else {
                            // Untuk produk ke-21 dan seterusnya, gunakan gambar default
                            $foto_produk_path = 'assets/img/product-not.png';
                        }
                    ?>
                                    <img class="img-fluid" src="<?= base_url($foto_produk_path); ?>"
                                        alt="product image" />
                                </a>
                            </div>
                            <div class="card-body p-2">
                                <div class="d-flex justify-content-between align-items-center mb-4 fs-7">
                                    <span class="badge bg-label-primary"><?= $pro['kategori']; ?></span>
                                </div>
                                <h5><?= $pro['nama_produk']; ?></h5>
                                <p class="mt-1"><?= $pro['desc_produk']; ?></p>
                            </div>
                            <div class="card-footer p-2">
                                <div
                                    class="d-flex flex-column flex-md-row gap-4 text-nowrap flex-wrap flex-md-nowrap flex-lg-wrap flex-xxl-nowrap">
                                    <a class="w-100 btn bg-warning d-flex align-items-center text-white"
                                        href="<?= base_url(); ?>Member/Produk/update/<?= $pro['id_produk']; ?>">
                                        <i
                                            class="ti ti-edit ti-xs align-middle scaleX-n1-rtl me-2"></i><span>Edit</span>
                                    </a>
                                    <a class="w-100 btn bg-instagram d-flex align-items-center text-white btn-destroy"
                                        href="<?= base_url(); ?>Member/Produk/destroy/<?= $pro['id_produk']; ?>">
                                        <i class="ti ti-trash ti-xs scaleX-n1-rtl me-2"></i><span
                                            class="me-2">Hapus</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>

    </div>