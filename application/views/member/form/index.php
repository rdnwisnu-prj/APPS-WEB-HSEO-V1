<div class="content-wrapper">
    <div class="container-fluid flex-grow-1 container-p-y">
        <div
            class="d-flex flex-column flex-sm-row align-items-center justify-content-sm-between mb-6 text-center text-sm-start gap-2">
            <div class="mb-2 mb-sm-0">
                <h4 class="mb-1">ID Gakeslab #<?php echo $profile['id_gakeslab']; ?></h4>
                <p class="mb-0"><?= format_indo(date($profile['tgl_gabung'])); ?></p>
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
                                    <span class="badge bg-label-success">Member</span>
                                    <?php else: ?>
                                    <span class="badge bg-label-danger">Non Member</span>
                                    <?php endif; ?>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-8 col-lg-7 order-0 order-md-1">
                <!-- User Pills -->
                <div class="nav-align-top">
                    <ul class="nav nav-pills flex-column flex-md-row flex-wrap mb-6 row-gap-2">
                        <li class="nav-item">
                            <a class="nav-link fs-7" href="<?php echo base_url()?>Member/Profile"><i
                                    class="ti ti-user-check ti-sm me-1_5"></i>Account</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fs-7" href="<?php echo base_url(); ?>Member/Profile/ChangePassword"><i
                                    class="ti ti-lock ti-sm me-1_5"></i>Ganti Password</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fs-7 active" href="<?php echo base_url(); ?>Member/Form"><i
                                    class="ti ti-forms ti-sm me-1_5"></i>Form Member</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link fs-7" href="<?php echo base_url(); ?>Member/Agenda"><i
                                    class="ti ti-calendar-event ti-sm me-1_5"></i>Agenda</a>
                        </li>
                    </ul>
                </div>
                <!--/ User Pills -->

                <div class="row">
                    <div class="col-md-12 mb-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="card-title mb-3 section-title">
                                    <?php echo $subheading;?></h6>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-secondary alert-dismissible" role="alert">
                                    Pastikan dokumen persyaratan di upload
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                                <form action="" method="post" enctype="multipart/form-data">
                                    <div class="row mb-4">
                                        <label class="col-sm-3 col-form-label" for="current_password">Download Dokuemn
                                            Formulir</label>
                                        <div class="col-sm-9">
                                            <a href="<?php echo base_url()?>uploads/form/FORMULIR PERMOHONAN KTA GAKESLAB INDONESIA TAHUN 2024.docx"
                                                class="btn btn-primary me-2 fs-7">Download
                                                Formulir</a> <span>Download dan isi Formulir Sebelum di upload</span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label">Upload
                                            Formulir</label>
                                        <div class="col-sm-9">
                                            <input class="form-control mb-1" type="file" id="formFile"
                                                name="form_anggota" />
                                            <p class="fs-7"><em>(Hanya mendukung format .docx dan PDF
                                                    maksimal
                                                    ukuran 2MB.)</em></p>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label" for="new_password1">Upload NPWP</label>
                                        <div class="col-sm-9">
                                            <input class="form-control mb-1" type="file" id="formFile"
                                                name="npwp_perusahaan" />
                                            <p class="fs-7"><em>(Hanya mendukung format JPG, JPEG, PNG dan PDF dengan
                                                    maksimal
                                                    ukuran 2MB.)</em></p>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label" for="new_password1">Upload NIB</label>
                                        <div class="col-sm-9">
                                            <input class="form-control mb-1" type="file" id="formFile"
                                                name="nib_perusahaan" />
                                            <p class="fs-7"><em>(Hanya mendukung format JPG, JPEG, PNG dan PDF dengan
                                                    maksimal
                                                    ukuran 2MB.)</em></p>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label" for="new_password1">Upload
                                            IPAK/SDAK</label>
                                        <div class="col-sm-9">
                                            <input class="form-control mb-1" type="file" id="formFile"
                                                name="ipak_perusahaan" />
                                            <p class="fs-7"><em>(Hanya mendukung format JPG, JPEG, PNG dan PDF dengan
                                                    maksimal
                                                    ukuran 2MB.)</em></p>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label" for="new_password1">Upload Sertifikat
                                            Produksi <br> (Jika ada/Opsional)</label>
                                        <div class="col-sm-9">
                                            <input class="form-control mb-1" type="file" id="formFile"
                                                name="sertifikat_produksi" />
                                            <p class="fs-7"><em>(Hanya mendukung format JPG, JPEG, PNG dan PDF dengan
                                                    maksimal
                                                    ukuran 2MB.)</em></p>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label" for="new_password1">Upload Nomor Izin
                                            Edar (NIE) AKL/AKD yang masih berlaku</label>
                                        <div class="col-sm-9">
                                            <input class="form-control mb-1" type="file" id="formFile"
                                                name="nie_perusahaan" />
                                            <p class="fs-7"><em>(Hanya mendukung format JPG, JPEG, PNG dan PDF dengan
                                                    maksimal
                                                    ukuran 2MB.)</em></p>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label" for="new_password1">Upload Akta
                                            Perusahaan</label>
                                        <div class="col-sm-9">
                                            <input class="form-control mb-1" type="file" id="formFile"
                                                name="akta_perusahaan" />
                                            <p class="fs-7"><em>(Hanya mendukung format JPG, JPEG, PNG dan PDF dengan
                                                    maksimal
                                                    ukuran 2MB.)</em></p>
                                        </div>
                                    </div>


                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label"></label>
                                        <div class="col-sm-9">
                                            <button type="submit" class="btn btn-primary me-2 fs-7">Submit</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>