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
                        <a class="nav-link  fw-medium active" href="<?= base_url()?>Admin/Setting/Icon">
                            Favicon</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  fw-medium" href="<?= base_url()?>Admin/Setting/General">Nama Web</a>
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
                        <?php echo form_open_multipart(base_url().'Admin/Setting/Icon', array('class' => 'form-horizontal')); ?>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label text-sm-end " for="basic-default-name">Icon Saat
                                ini</label>
                            <div class="col-sm-9">
                                <?php if (!empty($konfig['icon'])): ?>
                                <img src="<?php echo base_url(); ?>uploads/img/<?php echo $konfig['logo']; ?>"
                                    class="existing-photo" style="height:80px;">
                                <?php else: ?>
                                <p class="">Icon belum tersedia</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label text-sm-end " for="basic-default-name">Icon
                                Baru</label>
                            <div class="col-xl-3 col-lg-6 col-md-9 col-sm-9">
                                <input class="form-control " type="file" id="formFile" name="icon" />
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label text-sm-end " for="basic-default-name"></label>
                            <div class="col-sm-9">
                                <button type="submit" class="btn btn-primary pull-left " name="form_icon">Update
                                    Icon</button>
                            </div>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
        </div>

    </div>