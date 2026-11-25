<div class="content-wrapper">
    <div class="container-fluid flex-grow-1 container-p-y">
        <div
            class="d-flex flex-column flex-sm-row align-items-center justify-content-sm-between mb-6 text-center text-sm-start gap-2">
            <div class="mb-2 mb-sm-0">
                <h4 class="mb-1">ID Gakeslab #<?php echo $profile['id_gakeslab']; ?></h4>
                <p class="mb-0"><?= format_indo(date($profile['tgl_gabung'])); ?></p>
            </div>
            <div class="d-flex align-content-center flex-wrap gap-4">
                <a href="<?= site_url('Admin/Member/destroy/' . $profile['id_member']); ?>"
                    class="btn bg-instagram  text-white btn-destroy">Hapus Member</a>
                <?php if ($profile['is_member'] == 1): ?>
                <a href="<?php echo base_url()?>Admin/Member/Produk/<?= $profile['id_member']; ?>"
                    class="btn btn-info ">Lihat
                    Produk</a>
                <?php endif; ?>
            </div>
        </div>


        <?php if ($this->session->flashdata('success')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>"></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
        <?php endif; ?>

        <div class="row g-6">
            <div class="col-xl-4 col-lg-5 order-1 order-md-0">
                <div class="card mb-6">
                    <div class="card-body pt-12">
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
            <div class="col-xl-8 col-lg-7 order-0 order-md-1">
                <div class="card mb-6">
                    <div class="card-header">
                        <h6 class="card-title mb-3 section-title">
                            <?php echo $subheading;?></h6>
                    </div>
                    <div class="card-body">
                        <div class="card-info">
                            <dl class="row">
                                <dt class="col-sm-3">Nama Perusahaan</dt>
                                <dd class="col-sm-9"><?php echo $profile['nama_perusahaan']; ?></dd>
                                <dt class="col-sm-3">Tlp Perusahaan</dt>
                                <dd class="col-sm-9"><?php echo $profile['tlp_perusahaan']; ?></dd>
                                <dt class="col-sm-3">Web Perusahaan</dt>
                                <dd class="col-sm-9"><?php echo $profile['nama_web_perusahaan']; ?></dd>
                                <dt class="col-sm-3">Email Perusahaan</dt>
                                <dd class="col-sm-9"><?php echo $profile['email_perusahaan']; ?></dd>
                                <dt class="col-sm-3">Industri Perusahaan</dt>
                                <dd class="col-sm-9"><?php echo $profile['kategori_perusahaan']; ?></dd>
                                <dt class="col-sm-3">Alamat Perusahaan</dt>
                                <dd class="col-sm-9"><?php echo $profile['alamat_perusahaan']; ?></dd>
                                <dt class="col-sm-3">Provinsi Perusahaan</dt>
                                <dd class="col-sm-9"><?php echo $profile['nama_provinsi']; ?></dd>
                                <dt class="col-sm-3">Kota Perusahaan</dt>
                                <dd class="col-sm-9"><?php echo $profile['nama_kota']; ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <?php if ($profile['is_member'] == 1): ?>
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-3 section-title">
                            <?php echo $subheading2;?></h6>
                    </div>
                    <div class="card-body">
                        <?php 
                $dokumen_keys = [
                    'form_anggota' => 'Download Dokumen Formulir',
                    'npwp_perusahaan' => 'Download Dokumen NPWP',
                    'nib_perusahaan' => 'Download Dokumen NIB',
                    'ipak_perusahaan' => 'Download Dokumen IPAK/SDAK',
                    'sertifikat_produksi' => 'Download Dokumen Sertifikat Produksi',
                    'nie_perusahaan' => 'Download Dokumen Nomor Izin Edar (NIE) AKL/AKD',
                    'akta_perusahaan' => 'Download Dokumen Akta Perusahaan'
                ];

                // Loop untuk setiap dokumen yang ada dan tampilkan jika file tersedia
                foreach ($dokumen_keys as $key => $label) {
                    if (!empty($profile[$key])) { // Pastikan ada file untuk dokumen tersebut
                ?>
                        <div class="row mb-4">
                            <label class="col-sm-6 col-form-label" for="current_password"><?= $label ?></label>
                            <div class="col-sm-6">
                                <a href="<?= base_url($profile[$key]) ?>" class="btn btn-primary me-2 ">Download</a>
                            </div>
                        </div>
                        <?php 
                    }
                }
                ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>