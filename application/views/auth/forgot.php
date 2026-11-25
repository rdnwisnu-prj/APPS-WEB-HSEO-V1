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

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="<?php echo base_url()?>vendor/vuexy/assets/vendor/css/pages/page-auth.css" />
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>vendor/vuexy/assets/vendor/libs/sweetalert2/sweetalert2.css" />
    <link rel="stylesheet" href="<?php echo base_url()?>assets/css/custom.css" />

    <!-- Helpers -->
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="<?php echo base_url()?>vendor/vuexy/assets/js/config.js"></script>
</head>

<body>
    <!-- Content -->

    <?php if ($this->session->flashdata('error')): ?>
    <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('flash')): ?>
    <div class="flash-logout" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
    <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>"></div>
    <?php endif; ?>

    <div class="authentication-wrapper authentication-cover">
        <div class="authentication-inner row m-0">
            <!-- /Left Text -->
            <div class="d-none d-lg-flex col-lg-8 p-0">
                <div class="auth-cover-bg auth-cover-bg-color d-flex justify-content-center align-items-center">
                </div>
            </div>
            <!-- /Left Text -->

            <!-- Forgot Password -->
            <div class="d-flex col-12 col-lg-4 align-items-center authentication-bg p-sm-12 p-6">
                <div class="w-px-400 mx-auto mt-12 mt-5">
                    <h4 class="mb-1">Lupa Password? 🔒</h4>
                    <p class="mb-6">Masukan Email Anda untuk reset password
                    </p>
                    <form id="formAuthentication" class="mb-6" action="<?php echo site_url('Auth/forgotPassword'); ?>"
                        method="post">
                        <div class="mb-6">
                            <label for="text" class="form-label">Email</label>
                            <input type="text" class="form-control" id="email_perusahaan" name="email_perusahaan"
                                placeholder="Input Email" autofocus required />
                        </div>
                        <button class="btn btn-primary d-grid w-100">Reset Password</button>
                    </form>

                    <div class="text-center">
                        <a href="<?php echo base_url()?>Auth" class="d-flex align-items-center justify-content-center">
                            <i class="ti ti-chevron-left scaleX-n1-rtl me-1_5"></i>
                            Kembali ke login
                        </a>
                    </div>
                </div>
            </div>
            <!-- /Forgot Password -->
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
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/@form-validation/popular.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/@form-validation/bootstrap5.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/@form-validation/auto-focus.js"></script>
    <script src="<?php echo base_url()?>vendor/vuexy/assets/vendor/libs/sweetalert2/sweetalert2.js"></script>

    <!-- Main JS -->
    <script src="<?php echo base_url()?>vendor/vuexy/assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="<?php echo base_url()?>vendor/vuexy/assets/js/pages-auth.js"></script>
    <script src="<?php echo base_url()?>assets/js/proses.js"></script>

</body>

</html>