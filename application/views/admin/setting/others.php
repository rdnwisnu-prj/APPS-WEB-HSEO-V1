<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div
            class="d-flex flex-column flex-md-row justify-content-start align-items-start align-items-md-center mb-6 row-gap-4">
            <div class="d-flex flex-column justify-content-center">
                <h5 class="mb-2">Pengaturan Umum</h5>
            </div>
        </div>

        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>">
            <?php if ($this->session->flashdata('flash')): ?>
            <?php endif; ?>
        </div>

        <div class="flash-error" data-flashdata="<?= $this->session->flashdata('error'); ?>">
            <?php if ($this->session->flashdata('error')): ?>
            <?php endif; ?>
        </div>


        <div class="row">
            <div class="col-md-12">
                <div class="nav-align-top">
                    <ul class="nav nav-pills flex-column flex-md-row mb-6 gap-2 gap-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url()?>Admin/Setting"><i
                                    class="ti-sm ti ti-photo-edit me-1_5"></i>
                                Logo</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url()?>Admin/Setting/Icon"><i
                                    class="ti-sm ti ti-favicon me-1_5"></i>
                                Favicon</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url()?>Admin/Setting/General"><i
                                    class="ti-sm ti ti-file-info me-1_5"></i> Nama Web</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url()?>Admin/Setting/Kontak"><i
                                    class="ti-sm ti ti-address-book me-1_5"></i> Kontak</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="<?php echo base_url()?>Admin/Setting/Others"><i
                                    class="ti-sm ti ti-settings me-1_5"></i> Lain-Lain</a>
                        </li>
                    </ul>
                </div>
                <div class="card mb-6">
                    <h5 class="card-header">Change Password</h5>
                    <div class="card-body pt-1">
                        <form id="formAccountSettings" method="GET" onsubmit="return false">
                            <div class="row">
                                <div class="mb-6 col-md-6 form-password-toggle">
                                    <label class="form-label" for="currentPassword">Current Password</label>
                                    <div class="input-group input-group-merge">
                                        <input class="form-control" type="password" name="currentPassword"
                                            id="currentPassword"
                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                        <span class="input-group-text cursor-pointer"><i
                                                class="ti ti-eye-off"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="mb-6 col-md-6 form-password-toggle">
                                    <label class="form-label" for="newPassword">New Password</label>
                                    <div class="input-group input-group-merge">
                                        <input class="form-control" type="password" id="newPassword" name="newPassword"
                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                        <span class="input-group-text cursor-pointer"><i
                                                class="ti ti-eye-off"></i></span>
                                    </div>
                                </div>

                                <div class="mb-6 col-md-6 form-password-toggle">
                                    <label class="form-label" for="confirmPassword">Confirm New Password</label>
                                    <div class="input-group input-group-merge">
                                        <input class="form-control" type="password" name="confirmPassword"
                                            id="confirmPassword"
                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                        <span class="input-group-text cursor-pointer"><i
                                                class="ti ti-eye-off"></i></span>
                                    </div>
                                </div>
                            </div>
                            <h6 class="text-body">Password Requirements:</h6>
                            <ul class="ps-4 mb-0">
                                <li class="mb-4">Minimum 8 characters long - the more, the better</li>
                                <li class="mb-4">At least one lowercase character</li>
                                <li>At least one number, symbol, or whitespace character</li>
                            </ul>
                            <div class="mt-6">
                                <button type="submit" class="btn btn-primary me-3">Save changes</button>
                                <button type="reset" class="btn btn-outline-light border">Reset</button>
                            </div>
                        </form>
                    </div>
                </div>


            </div>
        </div>

    </div>