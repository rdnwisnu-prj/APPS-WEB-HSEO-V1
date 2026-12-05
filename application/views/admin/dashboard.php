        <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap"><div><h4 class="mb-1">Selamat datang, <?= html_escape($this->session->userdata('nama')); ?></h4><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active">Dashboard</li></ol></nav></div></div>

        <?php if ($this->session->flashdata('success')): ?>
        <div class="flash-login" data-flashdata="<?= $this->session->flashdata('success'); ?>" hidden></div>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>" hidden></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>" hidden></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('flash')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>" hidden></div>
        <div class="flash-login" data-flashdata="<?= $this->session->flashdata('flash'); ?>" hidden></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-xl-3 col-sm-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="fs-13 text-muted mb-1">Total Semua Member</p>
                                <h4 class="mb-0"><?php echo $total_member; ?></h4>
                            </div>
                            <span class="avatar avatar-lg rounded-circle bg-soft-primary text-primary"><i class="ti ti-users-plus fs-24"></i></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="fs-13 text-muted mb-1">Total Member Aktif</p>
                                <h4 class="mb-0"><?php echo $total_member_aktif; ?></h4>
                            </div>
                            <span class="avatar avatar-lg rounded-circle bg-soft-success text-success"><i class="ti ti-user-check fs-24"></i></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="fs-13 text-muted mb-1">Total Produk</p>
                                <h4 class="mb-0"><?php echo $total_produk; ?></h4>
                            </div>
                            <span class="avatar avatar-lg rounded-circle bg-soft-warning text-warning"><i class="ti ti-package fs-24"></i></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="fs-13 text-muted mb-1">Total Pengurus</p>
                                <h4 class="mb-0"><?php echo $total_pengurus; ?></h4>
                            </div>
                            <span class="avatar avatar-lg rounded-circle bg-soft-info text-info"><i class="ti ti-git-fork fs-24"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
