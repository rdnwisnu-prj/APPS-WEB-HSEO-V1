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
                        <a class="nav-link  fw-medium" href="<?= base_url()?>Admin/Setting/General">Nama
                            Web</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  fw-medium" href="<?= base_url()?>Admin/Setting/Kontak">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  fw-medium" href="<?= base_url()?>Admin/Setting/Sosmed">Social
                            Media</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  fw-medium active"
                            href="<?= base_url()?>Admin/Setting/UpdatePassword">Ganti
                            Password</a>
                    </li>
                </ul>
                <div class="card">
                    <div class="card-header border-bottom">
                        <h6 class="card-title mb-0 section-title fs-6">
                            <?php echo $subheading;?></h6>
                    </div>
                    <div class="card-body">
                        <form id="changepasswordadmin" action="<?= base_url('Admin/Setting/UpdatePassword') ?>"
                            method="post">
                            <!-- Current Password -->
                            <div class="row mb-3 form-password-toggle">
                                <label class="col-sm-3 col-form-label text-sm-end" for="current_passwordadmin">Password
                                    Saat ini</label>
                                <div class="col-sm-9">
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="current_passwordadmin" name="current_passwordadmin"
                                            class="form-control" />
                                        <span class="input-group-text cursor-pointer" id="toggle_current_passwordadmin">
                                            <i class="ti ti-eye-off"></i>
                                        </span>
                                    </div>
                                    <small
                                        class="form-text text-danger"><?= form_error('current_passwordadmin') ?></small>
                                </div>
                            </div>

                            <!-- New Password -->
                            <div class="row mb-3 form-password-toggle">
                                <label class="col-sm-3 col-form-label text-sm-end" for="new_passwordadmin1">Password
                                    Baru</label>
                                <div class="col-sm-9">
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="new_passwordadmin1" name="new_passwordadmin1"
                                            class="form-control" />
                                        <span class="input-group-text cursor-pointer" id="toggle_new_passwordadmin1">
                                            <i class="ti ti-eye-off"></i>
                                        </span>
                                    </div>
                                    <small class="form-text text-danger"><?= form_error('new_passwordadmin1') ?></small>
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="row mb-3 form-password-toggle">
                                <label class="col-sm-3 col-form-label text-sm-end" for="new_passwordadmin2">Konfirmasi
                                    Password</label>
                                <div class="col-sm-9">
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="new_passwordadmin2" name="new_passwordadmin2"
                                            class="form-control" />
                                        <span class="input-group-text cursor-pointer" id="toggle_new_passwordadmin2">
                                            <i class="ti ti-eye-off"></i>
                                        </span>
                                    </div>
                                    <small class="form-text text-danger"><?= form_error('new_passwordadmin2') ?></small>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="row mb-3">
                                <div class="col-sm-9 offset-sm-3">
                                    <button type="submit" class="btn btn-primary me-2 ">Update Password</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>