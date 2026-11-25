<div class="content-wrapper font-poppins">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h4 class="mb-1"><?php echo $heading;?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active"><?php echo $heading;?></li></ol></nav>
    </div>
    <div class="d-flex gap-2">
                <a href="<?= base_url('Admin/Foto/index/' . $galeri['id']); ?>" class="btn btn-primary">Lihat
                    Data Foto</a>
            </div>
</div>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
        <?php endif; ?>


        <div class="card font-poppins  fw-medium">
            <div class="card-header border-bottom">
                <h6 class="card-title mb-0 section-title">
                    <?php echo $subheading;?></h6>
            </div>
            <form action="" method="post" enctype="multipart/form-data" accept-charset="utf-8">
                <div class="card-body pb-0">
                    <div class="row mb-3">
                        <label for="foto" class="col-sm-3 col-form-label text-sm-end">Foto *</label>
                        <div class="col-sm-9">
                            <input class="form-control mb-1 " type="file" id="foto" name="foto" />
                            <p class=""><em>(Hanya mendukung format JPG, JPEG, dan PNG dengan maksimal ukuran
                                    500kb)</em></p>
                            <small class="form-text text-danger"><?= form_error('foto') ?></small>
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