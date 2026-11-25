<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AdminLTE 3 | Log in (v2)</title>
    <link rel="icon" type="image/x-icon" href="<?php echo base_url(); ?>vendor/newz/assets/img/logo.png" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url()?>vendor/adminlte/plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="<?= base_url()?>vendor/adminlte/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url()?>vendor/adminlte/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="<?= base_url()?>assets/css/login.css">
</head>

<body>
    <div class="auth-wrapper auth-page">
        <div class="auth-inner row m-0">
            <div class="d-none d-lg-flex col-lg-8 p-0">
                <div class="auth-cover-bg auth-cover-bg-img d-flex justify-content-center align-items-center"></div>
            </div>

            <div class="d-flex col-xl-4 col-lg-4 align-items-center authentication-bg p-sm-12 p-6">
                <div class="w-px-400 mx-auto mt-12 pt-5">
                    <h4 class="mb-1">Selamat datang di Panel Gakeslab Jabar ! 👋</h4>
                    <p class="mb-6">Harap login terlebih dahulu</p>
                    <?= form_open('Auth', ['class' => 'mb-6']); ?>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="username" name="username"
                            placeholder="Username atau Email">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                        <small class="form-text text-danger">
                            <?= form_error('username') ?>
                        </small>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="••••••••••••">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                        <small class="form-text text-danger">
                            <?= form_error('password') ?>
                        </small>
                    </div>
                    <div class="my-8">
                        <div class="d-flex justify-content-between">
                            <div class="icheck-primary">
                                <input type="checkbox" id="remember">
                                <label for="remember">
                                    Ingatkan saya
                                </label>
                            </div>
                            <a href="<?php echo base_url()?>Auth/ForgotPassword">
                                <p class="mb-0">Lupa Password?</p>
                            </a>
                        </div>
                    </div>

                    <div class="social-auth-links text-center mt-2 mb-3">
                        <a href="#" class="btn btn-block btn-success">
                            Login
                        </a>
                    </div>
                    <?= form_close(); ?>


                    <p class="mb-0 text-center">
                        Belum Punya Akun? <a href="<?php echo base_url()?>Auth/Register">Daftar
                            disini</a>
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- jQuery -->
    <script src="<?= base_url()?>vendor/adminlte/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="<?= base_url()?>vendor/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="<?= base_url()?>vendor/adminlte/dist/js/adminlte.min.js"></script>
</body>

</html>