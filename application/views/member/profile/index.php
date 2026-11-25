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
                            <div class="d-flex justify-content-center">
                                <a href="javascript:;" class="btn btn-primary w-100" data-bs-target="#editUser"
                                    data-bs-toggle="modal">Edit</a>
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
                            <a class="nav-link fs-7 active" href="<?php echo base_url()?>Member/Profile"><i
                                    class="ti ti-user-check ti-sm me-1_5"></i>Account</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fs-7" href="<?php echo base_url(); ?>Member/Profile/ChangePassword"><i
                                    class="ti ti-lock ti-sm me-1_5"></i>Ganti Password</a>
                        </li>

                        <?php if ($this->session->userdata('is_member') == 1) : ?>
                        <li class="nav-item">
                            <a class="nav-link fs-7" href="<?php echo base_url(); ?>Member/Form">
                                <i class="ti ti-forms ti-sm me-1_5"></i>Form Member
                            </a>
                        </li>
                        <?php endif; ?>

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
                                <div class="card-info">
                                    <dl class="row">
                                        <dt class="col-sm-3">Nama Perusahaan</dt>
                                        <dd class="col-sm-9"><?php echo $profile['nama_perusahaan']; ?></dd>
                                        <dt class="col-sm-3">Tlp Perusahaan</dt>
                                        <dd class="col-sm-9"><?php echo $profile['tlp_perusahaan']; ?></dd>
                                        <dt class="col-sm-3">Web Perusahaan</dt>
                                        <dd class="col-sm-9"><?php echo $profile['nama_web_perusahaan']; ?></dd>
                                        <dt class="col-sm-3">Email Perusahaan</dt>
                                        <dd class="col-sm-9"><?php echo $profile['email_perusahaan']; ?></dd>
                                        <dt class="col-sm-3">Industri Perusahaan</dt>
                                        <dd class="col-sm-9"><?php echo $profile['kategori_perusahaan']; ?></dd>
                                        <dt class="col-sm-3">Alamat Perusahaan</dt>
                                        <dd class="col-sm-9"><?php echo $profile['alamat_perusahaan']; ?></dd>
                                        <dt class="col-sm-3">Provinsi Perusahaan</dt>
                                        <dd class="col-sm-9"><?php echo $profile['nama_provinsi']; ?></dd>
                                        <dt class="col-sm-3">Kota Perusahaan</dt>
                                        <dd class="col-sm-9"><?php echo $profile['nama_kota']; ?></dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="editUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-simple modal-edit-user">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="text-center mb-6">
                        <h4 class="mb-6">Update Informasi Akun</h4>
                    </div>
                    <form action="<?= base_url('Member/Profile/update') ?>" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id_member" value="<?php echo $profile['id_member']; ?>">
                        <div class="row">
                            <div class="col-sm-6 mb-3">
                                <label for="nama_member" class="form-label">Nama
                                    PIC</label>
                                <input type="text" class="form-control" id="nama_member" name="nama_member"
                                    value="<?php echo $profile['nama_member']; ?>" autofocus />
                            </div>

                            <div class="col-sm-6">
                                <label for="phone_member" class="form-label">Nomer Whatsapp PIC
                                </label>
                                <input type="text" class="form-control" id="phone_member" name="phone_member"
                                    value="<?php echo $profile['phone_member']; ?>" />
                            </div>

                            <div class="col-sm-6 mb-3">
                                <label for="nama_perusahaan" class="form-label">Nama
                                    Perusahaan</label>
                                <input type="text" class="form-control" id="nama_perusahaan" name="nama_perusahaan"
                                    value="<?php echo $profile['nama_perusahaan']; ?>" autofocus />
                            </div>

                            <div class="col-sm-6">
                                <label for="nama_pimpinan" class="form-label">Nama Pimpinan
                                    Perusahaan</label>
                                <input type="text" class="form-control" id="nama_pimpinan" name="nama_pimpinan"
                                    value="<?php echo $profile['nama_pimpinan']; ?>" />
                            </div>

                            <div class="col-sm-6 mb-3">
                                <label for="jabatan_perusahaan" class="form-label">Jabatan di
                                    Perusahaan</label>
                                <input type="text" class="form-control" id="jabatan_perusahaan"
                                    name="jabatan_perusahaan" value="<?php echo $profile['jabatan_perusahaan']; ?>" />
                            </div>

                            <div class="col-sm-6">
                                <label for="tlp_perusahaan" class="form-label">Tlp/Fax
                                    Perusahaan</label>
                                <input type="text" class="form-control" id="tlp_perusahaan" name="tlp_perusahaan"
                                    value="<?php echo $profile['tlp_perusahaan']; ?>" />
                            </div>

                            <div class="col-sm-6">
                                <label for="email_perusahaan" class="form-label">Email
                                    Perusahaan</label>
                                <input type="email" class="form-control" id="email_perusahaan" name="email_perusahaan"
                                    value="<?php echo $profile['email_perusahaan']; ?>" />
                            </div>

                            <div class="col-sm-6 mb-3">
                                <label for="nama_web_perusahaan" class="form-label">Website
                                    Perusahaan</label>
                                <input type="text" class="form-control" id="nama_web_perusahaan"
                                    name="nama_web_perusahaan" value="<?php echo $profile['nama_web_perusahaan']; ?>" />
                            </div>

                            <div class="col-sm-6 mb-3">
                                <label for="kategori_perusahaan" class="form-label">Kategori
                                    Perusahaan</label>
                                <select class="select2 select2Kategori" id="kategori_perusahaan"
                                    name="kategori_perusahaan">
                                    <?php
                                        $kategoriList = ["Industri", "NIE", "Cabang", "Non NIE", "PMA", "Eksportir", "Lain-Lain"];
                                        foreach ($kategoriList as $kategori) {
                                            $selected = ($kategori == $profile['kategori_perusahaan']) ? "selected" : "";
                                            echo "<option value='$kategori' $selected>$kategori</option>";
                                        }
                                    ?>
                                </select>

                            </div>

                            <div class="col-sm-6">
                                <label for="logo_perusahaan" class="form-label">Logo
                                    Perusahaan</label>
                                <input class="form-control mb-1" type="file" id="formFile" name="logo_perusahaan" />
                            </div>

                            <div class="col-sm-12 mb-3">
                                <label for="alamat_perusahaan" class="form-label">Alamat Perusahaan
                                </label>
                                <textarea class="form-control" name="alamat_perusahaan" id="alamat_perusahaan"
                                    placeholder="Input Alamat Perusahaan"
                                    rows="3"><?php echo $profile['alamat_perusahaan']; ?></textarea>
                            </div>

                            <div class="col-sm-6 mb-6">
                                <label for="provinsi_perusahaan" class="form-label">Wilayah Provinsi Perusahaan</label>
                                <select class="select2 form-select select2form fs-7 select2Provinsi"
                                    id="provinsi_perusahaan" name="provinsi_perusahaan" data-adata-allow-clear="true"
                                    data-placeholder="Pilih Provinsi :">
                                    <option value=""></option>
                                    <?php foreach ($provinsi as $prov): ?>
                                    <option value="<?= $prov['id_provinsi']; ?>"
                                        <?= ($prov['id_provinsi'] == $profile['provinsi_perusahaan']) ? 'selected' : '' ?>>
                                        <?= $prov['nama_provinsi']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="form-text text-danger"><?= form_error('provinsi_perusahaan') ?></small>
                            </div>

                            <div class="col-sm-6">
                                <label for="kota_perusahaan" class="form-label">Wilayah Kota Perusahaan</label>
                                <select class="select2 form-select select2form fs-7 select2Kota" id="kota_perusahaan"
                                    name="kota_perusahaan" data-selected-kota="<?= $profile['kota_perusahaan']; ?>"
                                    data-adata-allow-clear="true" data-placeholder="Pilih Kota :">
                                    <option value=""></option>
                                    <!-- Daftar kota akan dimuat melalui AJAX -->
                                </select>
                            </div>


                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary me-3">Submit</button>
                                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal"
                                    aria-label="Close">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>