<div class="content-wrapper font-poppins">
    <!-- Content -->

    <?php if ($this->session->flashdata('success')): ?>
    <div class="flash-login" data-flashdata="<?= $this->session->flashdata('success'); ?>"></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
    <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>"></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
    <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
    <?php endif; ?>


    <div class="container-fluid flex-grow-1 container-p-y">
        <h4 class="mb-4">Selamat datang, <?= $this->session->userdata('nama'); ?> 👋🏻</h4>
        <div class="row g-6">
            <div class="col-lg-3 col-sm-6">
                <div class="card card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="avatar me-4">
                                <span class="avatar avatar-lg rounded-circle badge-soft-success"><i
                                        class="ti ti-users-plus ti-28px"></i></span>
                            </div>
                            <h4 class="mb-0"><?php echo $total_member; ?></h4>
                        </div>
                        <p class="mb-1">Total Semua Member</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="avatar me-4">
                                <span class="avatar avatar-lg rounded-circle badge-soft-success"><i
                                        class="ti ti-user-check ti-28px"></i></span>
                            </div>
                            <h4 class="mb-0"><?php echo $total_member_aktif; ?></h4>
                        </div>
                        <p class="mb-1">Total Member Aktif</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="avatar me-4">
                                <span class="avatar avatar-lg rounded-circle badge-soft-success"><i
                                        class="ti ti-clock ti-28px"></i></span>
                            </div>
                            <h4 class="mb-0"><?php echo $total_produk; ?></h4>
                        </div>
                        <p class="mb-1">Total Produk</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="avatar me-4">
                                <span class="avatar avatar-lg rounded-circle badge-soft-success"><i
                                        class="ti ti-git-fork ti-28px"></i></span>
                            </div>
                            <h4 class="mb-0"><?php echo $total_pengurus; ?></h4>
                        </div>
                        <p class="mb-1">Total Pengurus</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>







<?php if ($this->session->flashdata('flash')): ?>
<div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
<div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
<?php endif; ?>

<?php if ($this->session->flashdata('flash')): ?>
<div class="flash-login" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
<?php endif; ?>
