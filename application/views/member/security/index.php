<div class="content-wrapper">
    <div class="container-fluid flex-grow-1 container-p-y">
        <div
            class="d-flex flex-column flex-sm-row align-items-center justify-content-sm-between mb-6 text-center text-sm-start gap-2">
            <div class="mb-2 mb-sm-0">
                <h4 class="mb-1">ID Gakeslab #<?php echo $profile['id_gakeslab']; ?></h4>
                <p class="mb-0"><?= format_indo(date($profile['tgl_gabung'])); ?></p>
            </div>
        </div>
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
                                    <h5 class="mb-0"><?php echo $profile['nama_member']; ?></h5>
                                    <span>ID Gakeslab #<?php echo $profile['id_gakeslab']; ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="info-container">
                            <h5 class="pb-4 border-bottom text-capitalize mt-6 mb-4">Details</h5>
                            <ul class="list-unstyled mb-6">
                                <li class="mb-2">
                                    <span class="h6 me-1">Username :</span>
                                    <span><?php echo $profile['username_member']; ?></span>
                                </li>
                                <li class="mb-2">
                                    <span class="h6 me-1">Email :</span>
                                    <span><?php echo $profile['email_member']; ?></span>
                                </li>
                                <li class="mb-2">
                                    <span class="h6 me-1">Status :</span>
                                    <span class="badge bg-label-success"><?php echo $profile['is_member']; ?></span>
                                </li>
                            </ul>
                            <div class="d-flex justify-content-center">
                                <a href="javascript:;" class="btn btn-primary w-100" data-bs-target="#editUser"
                                    data-bs-toggle="modal">Edit Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-8 col-lg-7 order-0 order-md-1">
                <!-- User Pills -->
                <div class="nav-align-top">
                    <ul class="nav nav-pills flex-column flex-md-row flex-wrap mb-6 row-gap-2">
                        <li class="nav-item">
                            <a class="nav-link active" href="#"><i class="ti ti-user-check ti-sm me-1_5"></i>Account</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="ti ti-lock ti-sm me-1_5"></i>Security</a>
                        </li>
                    </ul>
                </div>
                <!--/ User Pills -->


            </div>

        </div>


    </div>