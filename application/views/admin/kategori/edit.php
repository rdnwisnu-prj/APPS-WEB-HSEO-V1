
        <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap"><div><h4 class="mb-1"><?php echo $heading;?></h4><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active"><?php echo $heading;?></li></ol></nav></div><div class="gap-2 d-flex align-items-center flex-wrap"><a href="<?php echo base_url()?>Admin/KategoriBerita" class="btn btn-primary"><i class="ti ti-list me-1"></i>Lihat Data</a></div></div>

        <?php if ($this->session->flashdata('success')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>" hidden></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>" hidden></div>
        <?php endif; ?>


        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <?php echo $subheading;?></h6>
            </div>
            <div class="card-body">
                <form action="" method="post" accept-charset="utf-8">
                    <input type="hidden" name="id_kategori" id="id_kategori" value="<?= $kategori['id_kategori']; ?>">
                    <div class="row mb-3">
                        <label for="nama_kategori" class="col-sm-3 col-form-label text-sm-end">Nama
                            Kategori
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="nama_kategori"
                                value="<?= $kategori['nama_kategori']; ?>">
                            <small class="form-text text-danger"><?= form_error('nama_kategori') ?></small>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <label class="col-sm-3 col-form-label text-sm-end" for="basic-default-name"></label>
                        <div class="col-sm-9">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    