<!doctype html>

<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default"
    data-assets-path="<?php echo base_url()?>vendor/vuexy/assets/" data-template="vertical-menu-template-no-customizer"
    data-style="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title><?php echo $judul;?></title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo base_url(); ?>vendor/newz/assets/img/logo.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="<?php echo base_url()?>vendor/vuexy/assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>vendor/vuexy/assets/vendor/fonts/tabler-icons.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>vendor/vuexy/assets/vendor/fonts/flag-icons.css" />

    <!-- Core CSS -->

    <link rel="stylesheet" href="<?php echo base_url()?>vendor/vuexy/assets/vendor/css/rtl/core.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>vendor/vuexy/assets/vendor/css/rtl/theme-default.css" />

    <link rel="stylesheet" href="<?php echo base_url()?>vendor/vuexy/assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/node-waves/node-waves.css" />

    <link rel="stylesheet"
        href="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/typeahead-js/typeahead.css" />
    <!-- Vendor -->
    <link rel="stylesheet"
        href="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/@form-validation/form-validation.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/bs-stepper/bs-stepper.css" />
    <link rel="stylesheet"
        href="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/bootstrap-select/bootstrap-select.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/select2/select2.css" />
    <link rel="stylesheet"
        href="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/@form-validation/form-validation.css" />
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>vendor/vuexy/assets/vendor/libs/sweetalert2/sweetalert2.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>assets/css/sweetalert.css" />


    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="<?php echo base_url()?>vendor/vuexy/assets/vendor/css/pages/page-auth.css" />

    <!-- Helpers -->
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/js/helpers.js"></script>
    <!--! Template sweetalertizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="<?php echo base_url()?>vendor/vuexy/assets/js/config.js"></script>
</head>

<body>
    <?php if ($this->session->flashdata('error')): ?>
    <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
    <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>"></div>
    <?php endif; ?>
    <!-- Content -->

    <div class="authentication-wrapper authentication-cover">
        <div class="authentication-inner row m-0">
            <!-- /Left Text -->
            <div class="d-none d-lg-flex col-lg-6 p-0">
                <div class="auth-cover-bg auth-cover-bg-color d-flex justify-content-center align-items-center">
                </div>
            </div>
            <!-- /Left Text -->

            <div class="d-flex col-lg-6 align-items-center justify-content-center authentication-bg p-5">
                <div class="w-px-600">
                    <h4 class="mb-1">Ayo Menjadi Bagian dari Gakeslab Jawa Barat 🚀</h4>
                    <p class="mb-10">
                        <span>Sudah punya akun ?</span>
                        <a href="<?php echo base_url()?>Auth">
                            <span>Login disini</span>
                        </a>
                    </p>
                    <div id="multiStepsValidation" class="bs-stepper border-none shadow-none mt-5">
                        <div class="bs-stepper wizard-numbered border-none shadow-none mt-5">
                            <div class="bs-stepper-header border-none pt-12 px-0">
                                <div class="step" data-target="#accountDetailsValidation">
                                    <button type="button" class="step-trigger">
                                        <span class="bs-stepper-circle"><i
                                                class="ti ti-building-skyscraper ti-md"></i></span>
                                        <span class="bs-stepper-label">
                                            <span class="bs-stepper-title">Data Perusahaaan</span>
                                            <span class="bs-stepper-subtitle">Informasi Perusahaan</span>
                                        </span>
                                    </button>
                                </div>
                                <div class="line">
                                    <i class="ti ti-chevron-right"></i>
                                </div>
                                <div class="step" data-target="#personalInfoValidation">
                                    <button type="button" class="step-trigger">
                                        <span class="bs-stepper-circle"><i class="ti ti-user ti-md"></i></span>
                                        <span class="bs-stepper-label">
                                            <span class="bs-stepper-title">Akun</span>
                                            <span class="bs-stepper-subtitle">Informasi Akun</span>
                                        </span>
                                    </button>
                                </div>
                            </div>
                            <div class="bs-stepper-content px-0">
                                <form id="multiStepsForm" action="<?php echo base_url('Auth/Register') ?>" method="post"
                                    enctype="multipart/form-data">
                                    <!-- Account Details -->
                                    <div id="accountDetailsValidation" class="content">
                                        <div class="content-header mb-6">
                                            <h4 class="mb-0">Data Perusahaaan</h4>
                                            <p class="mb-0">Informasi Perusahaan</p>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6 mb-3">
                                                <label for="nama_perusahaan" class="form-label">Nama
                                                    Perusahaan *</label>
                                                <input type="text" class="form-control" id="nama_perusahaan"
                                                    name="nama_perusahaan" placeholder="Input Nama Perusahaan"
                                                    value="<?= set_value('nama_perusahaan') ?>" autofocus />
                                                <small
                                                    class="form-text text-danger"><?= form_error('nama_perusahaan') ?></small>
                                            </div>

                                            <div class="col-sm-6">
                                                <label for="nama_pimpinan" class="form-label">Nama Pimpinan
                                                    Perusahaan *</label>
                                                <input type="text" class="form-control" id="nama_pimpinan"
                                                    name="nama_pimpinan" placeholder="Input Nama Pimpinan Perusahaan"
                                                    value="<?= set_value('nama_pimpinan') ?>" autofocus />
                                                <small
                                                    class="form-text text-danger"><?= form_error('nama_pimpinan') ?></small>
                                            </div>

                                            <div class="col-sm-6 mb-3">
                                                <label for="jabatan_perusahaan" class="form-label">Jabatan di
                                                    Perusahaan *</label>
                                                <input type="text" class="form-control" id="jabatan_perusahaan"
                                                    name="jabatan_perusahaan" placeholder="Input Jabatan Perusahaan"
                                                    value="<?= set_value('jabatan_perusahaan') ?>" autofocus />
                                                <small
                                                    class="form-text text-danger"><?= form_error('jabatan_perusahaan') ?></small>
                                            </div>

                                            <div class="col-sm-6">
                                                <label for="tlp_perusahaan" class="form-label">Tlp/Fax
                                                    Perusahaan</label>
                                                <input type="text" class="form-control" id="tlp_perusahaan"
                                                    name="tlp_perusahaan" placeholder="Input No Tlp/Fax Perusahaan"
                                                    value="<?= set_value('tlp_perusahaan') ?>" autofocus />
                                                <small
                                                    class="form-text text-danger"><?= form_error('tlp_perusahaan') ?></small>
                                            </div>

                                            <div class="col-sm-6">
                                                <label for="email_perusahaan" class="form-label">Email
                                                    Perusahaan</label>
                                                <input type="email" class="form-control" id="email_perusahaan"
                                                    name="email_perusahaan" placeholder="Input Email Perusahaan"
                                                    value="<?= set_value('email_perusahaan') ?>" autofocus />
                                                <small
                                                    class="form-text text-danger"><?= form_error('email_perusahaan') ?></small>
                                            </div>

                                            <div class="col-sm-6 mb-3">
                                                <label for="nama_web_perusahaan" class="form-label">Website
                                                    Perusahaan</label>
                                                <input type="text" class="form-control" id="nama_web_perusahaan"
                                                    name="nama_web_perusahaan" placeholder="Input Nama Perusahaan"
                                                    value="<?= set_value('nama_web_perusahaan') ?>" autofocus />
                                            </div>

                                            <div class="col-sm-6 mb-3">
                                                <label for="kategori_perusahaan" class="form-label">Kategori
                                                    Perusahaan *</label>
                                                <select class="select2" id="kategori_perusahaan"
                                                    name="kategori_perusahaan">
                                                    <option label=" "></option>
                                                    <option value="Industri"
                                                        <?= set_select('kategori_perusahaan', 'Industri') ?>>Industri
                                                    </option>
                                                    <option value="NIE" <?= set_select('kategori_perusahaan', 'NIE') ?>>
                                                        NIE
                                                    </option>
                                                    <option value="Cabang"
                                                        <?= set_select('kategori_perusahaan', 'Cabang') ?>>Cabang
                                                    </option>
                                                    <option value="Non NIE"
                                                        <?= set_select('kategori_perusahaan', 'Non NIE') ?>>Non NIE
                                                    </option>
                                                    <option value="PMA" <?= set_select('kategori_perusahaan', 'PMA') ?>>
                                                        PMA
                                                    </option>
                                                    <option value="Eksportir"
                                                        <?= set_select('kategori_perusahaan', 'Eksportir') ?>>Eksportir
                                                    </option>
                                                    <option value="Lain-Lain"
                                                        <?= set_select('kategori_perusahaan', 'Lain-Lain') ?>>Lain-Lain
                                                    </option>
                                                </select>
                                                <small
                                                    class="form-text text-danger"><?= form_error('kategori_perusahaan') ?></small>
                                            </div>

                                            <div class="col-sm-6">
                                                <label for="logo_perusahaan" class="form-label">Logo
                                                    Perusahaan *</label>
                                                <input class="form-control mb-1" type="file" id="formFile"
                                                    name="logo_perusahaan" />
                                            </div>

                                            <div class="col-sm-12 mb-3">
                                                <label for="alamat_perusahaan" class="form-label">Alamat Perusahaan
                                                    *</label>
                                                <textarea class="form-control" name="alamat_perusahaan"
                                                    id="alamat_perusahaan" placeholder="Input Alamat Perusahaan"
                                                    rows="3"></textarea>
                                            </div>

                                            <div class="col-sm-6 mb-6">
                                                <label for="provinsi_perusahaan" class="form-label">Wilayah Provinsi
                                                    Perusahaan *</label>
                                                <select class="select2 form-select select2form fs-7"
                                                    id="provinsi_perusahaan" name="provinsi_perusahaan"
                                                    data-adata-allow-clear="true" data-placeholder="Pilih Provinsi :">
                                                    <option value=""></option>
                                                    <?php foreach ($provinsi as $prov): ?>
                                                    <option value="<?= $prov['id_provinsi']; ?>">
                                                        <?= $prov['nama_provinsi']; ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <small
                                                    class="form-text text-danger"><?= form_error('provinsi_perusahaan') ?></small>
                                            </div>

                                            <div class="col-sm-6">
                                                <label for="kota_perusahaan" class="form-label">Wilayah Kota
                                                    Perusahaan</label>
                                                <select class="select2 form-select select2form fs-7"
                                                    id="kota_perusahaan" name="kota_perusahaan"
                                                    data-adata-allow-clear="true" data-placeholder="Pilih Kota :">
                                                    <option value=""></option>
                                                </select>
                                            </div>
                                            <div class="col-12 d-flex justify-content-between">
                                                <button class="btn btn-label-secondary btn-prev" disabled>
                                                    <i class="ti ti-arrow-left ti-xs me-sm-2 me-0"></i>
                                                    <span class="align-middle d-sm-inline-block d-none">Previous</span>
                                                </button>
                                                <button class="btn btn-primary btn-next">
                                                    <span
                                                        class="align-middle d-sm-inline-block d-none me-sm-1 me-0">Next</span>
                                                    <i class="ti ti-arrow-right ti-xs"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Personal Info -->
                                    <div id="personalInfoValidation" class="content">
                                        <div class="content-header mb-6">
                                            <h4 class="mb-0">Data Akun</h4>
                                            <p class="mb-0">Informasi Akun</p>
                                        </div>
                                        <div class="mb-3">
                                            <label for="nama_member" class="form-label">Nama PIC *</label>
                                            <input type="text" class="form-control" id="nama_member" name="nama_member"
                                                placeholder="Nama Member" autofocus />
                                            <small
                                                class="form-text text-danger"><?= form_error('nama_member') ?></small>
                                        </div>
                                        <div class="mb-3">
                                            <label for="phone_member" class="form-label">Nomer Wa PIC *</label>
                                            <input type="text" class="form-control" id="phone_member"
                                                name="phone_member" placeholder="Email Member" autofocus />
                                            <small
                                                class="form-text text-danger"><?= form_error('phone_member') ?></small>
                                        </div>
                                        <div class="mb-3">
                                            <label for="username_member" class="form-label">Username *</label>
                                            <input type="text" class="form-control" id="username_member"
                                                name="username_member" placeholder="Username Member" autofocus />
                                            <small
                                                class="form-text text-danger"><?= form_error('username_member') ?></small>
                                        </div>
                                        <div class="mb-6 form-password-toggle">
                                            <label class="form-label" for="password_member">Password *</label>
                                            <div class="input-group input-group-merge">
                                                <input type="password" id="password_member" class="form-control"
                                                    name="password_member" placeholder="••••••••••••" />
                                                <span class="input-group-text cursor-pointer"><i
                                                        class="ti ti-eye-off"></i></span>
                                            </div>
                                            <small
                                                class="form-text text-danger"><?= form_error('password_member') ?></small>
                                        </div>
                                        <div class="col-12 d-flex justify-content-between">
                                            <button class="btn btn-label-secondary btn-prev">
                                                <i class="ti ti-arrow-left ti-xs me-sm-2 me-0"></i>
                                                <span class="align-middle d-sm-inline-block d-none">Previous</span>
                                            </button>
                                            <button type="submit" class="btn btn-primary btn-submit">Submit</button>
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

    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/popper/popper.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/js/bootstrap.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js">
    </script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/hammer/hammer.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/i18n/i18n.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/cleavejs/cleave.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/cleavejs/cleave-phone.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/bs-stepper/bs-stepper.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/select2/select2.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/@form-validation/popular.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/@form-validation/bootstrap5.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/@form-validation/auto-focus.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/@form-validation/popular.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/@form-validation/bootstrap5.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/@form-validation/auto-focus.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/sweetalert2/sweetalert2.js"></script>

    <!-- Main JS -->
    <script src="<?php echo base_url()?>vendor/vuexy/assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="<?php echo base_url()?>assets/js/register.js"></script>
    <script src="<?php echo base_url()?>assets/js/proses.js"></script>
    <script src="<?php echo base_url()?>assets/js/multi-step.js"></script>


    <script src="<?php echo base_url()?>vendor/vuexy/assets/js/pages-auth.js"></script>

    <script type="text/javascript">
    $(document).ready(function() {
        $('#provinsi_perusahaan').change(function() {
            var provinsi_id = $(this).val();
            $('#kota_perusahaan').html('<option value="">--Pilih Kota/Kabupaten--</option>');

            if (provinsi_id) {
                $.ajax({
                    url: "<?php echo site_url('Auth/getKotabyProvinsi'); ?>",
                    method: "POST",
                    data: {
                        provinsi_id: provinsi_id
                    },
                    dataType: "json",
                    success: function(data) {
                        $.each(data, function(key, value) {
                            $('#kota_perusahaan').append('<option value="' + value
                                .id_kota + '">' +
                                value.nama_kota + '</option>');
                        });
                    }
                });
            }
        });
    });
    </script>
</body>

</html>