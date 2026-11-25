<div class="content-wrapper font-poppins">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h4 class="mb-1"><?php echo $heading;?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active"><?php echo $heading;?></li></ol></nav>
    </div>
    <div class="d-flex gap-2">
                <a href="<?php echo base_url()?>Admin/Galeri" class="btn btn-primary">Lihat
                    Data Galeri</a>
                <a href="<?= base_url('Admin/Foto/store/' . $galeri['id'] ); ?>" class="btn btn-primary">Tambah
                    Data</a>
            </div>
</div>

        <?php if ($this->session->flashdata('success')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>"></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
        <?php endif; ?>


        <div class="card font-poppins  fw-medium">
            <div class="card-header border-bottom">
                <h6 class="card-title mb-0 section-title">
                    <?php echo $subheading;?></h6>
            </div>
            <div class="card-body">
                <h5 class="text-center">Nama Album : <?= $galeri['nama_galeri']; ?></h5>
                <div class="row">
                    <?php foreach ($fotos as $foto): ?>
                    <div class="col-sm-6 col-lg-4 mb-3">
                        <div class="card p-2 h-100 shadow-none border">
                            <div class="rounded-2 text-center mb-4">
                                <a href="app-academy-course-details.html"><img class="img-fluid"
                                        src="<?= base_url('uploads/img/galeri/foto/' . $foto['foto']); ?>"
                                        alt="tutor image 1" /></a>
                            </div>
                            <div class="card-body p-4 pt-2">
                                <a href="<?= base_url(); ?>Admin/Foto/destroy/<?= $galeri['id']; ?>/<?= $foto['id_foto']; ?>"
                                    class="btn btn-primary w-100 btn-destroy"><i
                                        class="ti ti-trash ti-xs scaleX-n1-rtl me-2"></i><span
                                        class="me-2">Delete</span></a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                </div>
            </div>


        </div>

    </div>