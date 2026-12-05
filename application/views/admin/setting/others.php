        <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap"><div><h4 class="mb-1">Pengaturan Umum</h4><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active" aria-current="page">Pengaturan Umum</li></ol></nav></div></div>

<div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>" hidden>
            <?php if ($this->session->flashdata('flash')): ?>
            <?php endif; ?>
        </div>

        <div class="flash-error" data-flashdata="<?= $this->session->flashdata('error'); ?>" hidden>
            <?php if ($this->session->flashdata('error')): ?>
            <?php endif; ?>
        </div>


        <div class="row">
            <div class="col-md-12">
                <div>
                    <ul class="nav nav-tabs nav-bordered mb-3">
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url()?>Admin/Setting"><i
                                    class="ti ti-photo-edit"></i>
                                Logo</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url()?>Admin/Setting/Icon"><i
                                    class="ti ti-favicon"></i>
                                Favicon</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url()?>Admin/Setting/General"><i
                                    class="ti ti-file-info"></i> Nama Web</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url()?>Admin/Setting/Kontak"><i
                                    class="ti ti-address-book"></i> Kontak</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="<?php echo base_url()?>Admin/Setting/Others"><i
                                    class="ti ti-settings"></i> Lain-Lain</a>
                        </li>
                    </ul>
                </div>
                <div class="card mb-3">
                    <div class="card-header"><h5 class="card-title mb-0">Change Password</h5></div>
                    <div class="card-body pt-1">
                        <form id="formAccountSettings" method="GET" onsubmit="return false">
                            <div class="row">
                                <div class="mb-4 col-md-6 form-password-toggle">
                                    <label class="form-label" for="currentPassword">Current Password</label>
                                    <div class="input-group input-group-flat pass-group">
                                        <input class="form-control pass-input" type="password" name="currentPassword"
                                            id="currentPassword"
                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                        <span class="input-group-text toggle-password"><i class="ti ti-eye-off"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="mb-4 col-md-6 form-password-toggle">
                                    <label class="form-label" for="newPassword">New Password</label>
                                    <div class="input-group input-group-flat pass-group">
                                        <input class="form-control pass-input" type="password" id="newPassword" name="newPassword"
                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                        <span class="input-group-text toggle-password"><i class="ti ti-eye-off"></i></span>
                                    </div>
                                </div>

                                <div class="mb-4 col-md-6 form-password-toggle">
                                    <label class="form-label" for="confirmPassword">Confirm New Password</label>
                                    <div class="input-group input-group-flat pass-group">
                                        <input class="form-control pass-input" type="password" name="confirmPassword"
                                            id="confirmPassword"
                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                        <span class="input-group-text toggle-password"><i class="ti ti-eye-off"></i></span>
                                    </div>
                                </div>
                            </div>
                            <h6 >Password Requirements:</h6>
                            <ul class="ps-4 mb-0">
                                <li class="mb-4">Minimum 8 characters long - the more, the better</li>
                                <li class="mb-4">At least one lowercase character</li>
                                <li>At least one number, symbol, or whitespace character</li>
                            </ul>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary me-3">Save changes</button>
                                <button type="reset" class="btn btn-light">Reset</button>
                            </div>
                        </form>
                    </div>
                </div>


            </div>
        </div>

    