<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div class="mb-4"><h4 class="mb-1"><?php echo $heading;?></h4><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active"><?php echo $heading;?></li></ol></nav></div>

        <?php if ($this->session->flashdata('flash')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
        <?php endif; ?>


        <div class="row g-6">
            <div class="col-xxl-12">
                <ul class="nav nav-tabs nav-bordered mb-3 ">
                    <li class="nav-item">
                        <a class="nav-link  fw-medium" href="<?= base_url()?>Admin/Setting">
                            Logo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  fw-medium" href="<?= base_url()?>Admin/Setting/Icon">
                            Favicon</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  fw-medium active" href="<?= base_url()?>Admin/Setting/General">Nama
                            Web</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  fw-medium" href="<?= base_url()?>Admin/Setting/Kontak">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  fw-medium" href="<?= base_url()?>Admin/Setting/Sosmed">Social Media</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  fw-medium" href="<?= base_url()?>Admin/Setting/UpdatePassword">Ganti
                            Password</a>
                    </li>
                </ul>
                <div class="card">
                    <div class="card-header border-bottom">
                        <h6 class="card-title mb-0 section-title fs-6">
                            <?php echo $subheading;?></h6>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('Admin/Setting/General') ?>" method="post" accept-charset="utf-8">
                            <div class="row mb-3">
                                <label for="nama_web" class="col-sm-3 col-form-label text-sm-end">Nama
                                    Web</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control " name="nama_web"
                                        value="<?= set_value('nama_web', $konfig['nama_web']); ?>"
                                        placeholder="Input Nama Web">
                                    <small class="form-text text-danger"><?= form_error('nama_web') ?></small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="tag_web" class="col-sm-3 col-form-label text-sm-end">Tag Web</label>
                                <div class="col-sm-9">
                                    <textarea id="tag_web" name="tag_web" class="form-control "
                                        placeholder="Input Nama Tag"><?= set_value('tag_web', $konfig['tag_web']); ?></textarea>
                                    <small class="form-text text-danger"><?= form_error('tag_web') ?></small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="deskripsi_web" class="col-sm-3 col-form-label text-sm-end">Deskripsi
                                    Web</label>
                                <div class="col-sm-9">
                                    <textarea id="deskripsi_web" name="deskripsi_web" class="form-control " rows="5"
                                        placeholder="Input Deskripsi"><?= set_value('deskripsi_web', $konfig['deskripsi_web']); ?></textarea>
                                    <small class="form-text text-danger"><?= form_error('deskripsi_web') ?></small>
                                </div>
                            </div>

                            <div class="row mb-6">
                                <label class="col-sm-3 col-form-label text-sm-end" for="basic-default-name"></label>
                                <div class="col-sm-9">
                                    <button type="submit" class="btn btn-primary pull-left ">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>