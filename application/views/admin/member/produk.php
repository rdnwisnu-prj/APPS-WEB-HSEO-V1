<div class="content-wrapper">
    <div class="container-fluid flex-grow-1 container-p-y">
        <div
            class="d-flex flex-column flex-sm-row align-items-center justify-content-sm-between mb-6 text-center text-sm-start gap-2">
            <div class="mb-2 mb-sm-0">
                <h4 class="mb-1">ID Gakeslab #<?php echo $profile['id_gakeslab']; ?></h4>
                <p class="mb-0"><?= format_indo(date($profile['tgl_gabung'])); ?></p>
            </div>
            <div class="d-flex align-content-center flex-wrap gap-4">
                <a href="<?php echo base_url()?>Admin/Member" class="btn btn-secondary ">Kembali</a>
            </div>
        </div>


        <?php if ($this->session->flashdata('success')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>"></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
        <?php endif; ?>

        <div class="card mb-6">
            <div class="card-body pt-12">
                <div class="row">
                    <div class="col-md-6">
                        <div class="customer-avatar-section">
                            <div class="d-flex align-items-center flex-column">
                                <img class="img-fluid rounded mb-4"
                                    src="<?= base_url('uploads/img/member/logo/' . $profile['logo_perusahaan']); ?>"
                                    height="120" width="120" alt="User avatar" />
                                <div class="customer-info text-center mb-6">
                                    <h5 class="mb-0"><?php echo $profile['nama_perusahaan']; ?></h5>
                                    <span>ID Gakeslab #<?php echo $profile['id_gakeslab']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-container">
                            <h5 class="pb-4 border-bottom text-capitalize mt-6 mb-4">Details</h5>
                            <dl class="row">
                                <dt class="col-sm-6 fw-bold">Nama Member :</dt>
                                <dd class="col-sm-6"><?php echo $profile['nama_member']; ?></dd>
                                <dt class="col-sm-6 fw-bold">Kontak Whatsapp :</dt>
                                <dd class="col-sm-6"><?php echo $profile['phone_member']; ?></dd>
                                <dt class="col-sm-6 fw-bold">Status :</dt>
                                <dd class="col-sm-6"> <?php if ($profile['is_member'] == 1): ?>
                                    <span class="badge badge-soft-success">Member</span>
                                    <?php else: ?>
                                    <span class="badge badge-soft-danger">Non Member</span>
                                    <?php endif; ?>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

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
                                <div class="d-flex justify-content-between align-items-center mb-4 ">
                                    <span class="badge badge-soft-primary"><?= $pro['kategori']; ?></span>
                                </div>
                                <h5><?= $pro['nama_produk']; ?></h5>
                                <p class="mt-1"><?= $pro['desc_produk']; ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>

    </div>
</div>