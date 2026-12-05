
        <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap"><div><h4 class="mb-1">ID Gakeslab #<?php echo $profile['id_gakeslab']; ?></h4><p class="text-muted mb-1"><?= format_indo(date($profile['tgl_gabung'])); ?></p><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active" aria-current="page">ID Gakeslab #<?php echo $profile['id_gakeslab']; ?></li></ol></nav></div><div class="gap-2 d-flex align-items-center flex-wrap"><a href="<?php echo base_url()?>Admin/Member" class="btn btn-light"><i class="ti ti-arrow-left me-1"></i>Kembali</a></div></div>


        <?php if ($this->session->flashdata('success')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>" hidden></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>" hidden></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="customer-avatar-section">
                            <div class="d-flex align-items-center flex-column">
                                <img class="img-fluid rounded mb-4"
                                    src="<?= base_url('uploads/img/member/logo/' . $profile['logo_perusahaan']); ?>"
                                    height="120" width="120" alt="User avatar" />
                                <div class="customer-info text-center mb-4">
                                    <h5 class="mb-0"><?php echo $profile['nama_perusahaan']; ?></h5>
                                    <span>ID Gakeslab #<?php echo $profile['id_gakeslab']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-container">
                            <h5 class="text-capitalize mt-4 mb-3">Details</h5>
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

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-3">
                    <?php echo $heading;?></h6>
            </div>
            <div class="card-body">
                <div class="row gy-6 mb-4">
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
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <span class="badge badge-soft-info"><?= $pro['kategori']; ?></span>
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

    
