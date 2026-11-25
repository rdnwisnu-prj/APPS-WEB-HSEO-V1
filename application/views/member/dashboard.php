<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <h5 class="mb-6">Selamat datang, <?= $this->session->userdata('nama_member'); ?> 👋🏻</h5>


        <?php if ($this->session->flashdata('flash')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('flash')): ?>
        <div class="flash-login" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
        <?php endif; ?>

        <div class="row g-6">
            <div class="col-lg-3 col-sm-6">
                <div class="card card-border-shadow-success h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="avatar me-4">
                                <span class="avatar-initial rounded bg-label-primary"><i
                                        class="ti ti-brand-producthunt ti-28px"></i></span>
                            </div>
                            <h4 class="mb-0"><?php echo $total_produk; ?></h4>
                        </div>
                        <p class="mb-1">Data Produk</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="card card-border-shadow-primary h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="avatar me-4">
                                <span class="avatar-initial rounded bg-label-warning"><i
                                        class="ti ti-calendar-event ti-28px"></i></span>
                            </div>
                            <h4 class="mb-0"><?php echo $total_agenda; ?></h4>
                        </div>
                        <p class="mb-1">Data Agenda</p>
                    </div>
                </div>
            </div>

        </div>

    </div>


</div>