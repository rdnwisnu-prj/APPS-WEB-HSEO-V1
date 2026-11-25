<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h4 class="mb-1"><?php echo $heading;?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active"><?php echo $heading;?></li></ol></nav>
    </div>
    <div class="d-flex gap-2">
                <a href="<?php echo base_url()?>Admin/Agenda/store" class="btn btn-primary">Tambah
                    Data</a>
            </div>
</div>

        <?php if ($this->session->flashdata('success')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>"></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
        <?php endif; ?>


        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example" class="display table table-bordered " style="width:100%">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 10%;">Banner</th>
                                <th>Nama Agenda</th>
                                <th class="text-center" style="width: 15%;">Tgl Agenda</th>
                                <th class="text-center" style="width: 13%;">Waktu Agenda</th>
                                <th class="text-center" style="width: 13%;">Kontak Agenda</th>
                                <th class="text-center">Status</th>
                                <th class="text-center" style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($agenda as $agen): ?>
                            <tr>
                                <td> <?= $no++; ?></td>
                                <td>
                                    <img src="<?= base_url('uploads/img/agenda/banner/' . $agen['banner_agenda']); ?>"
                                        alt="Foto" width="100">
                                </td>
                                <td><?= $agen['nama_agenda']; ?></td>
                                <td class="text-center"><?= format_indo(date($agen['tgl_agenda'])); ?></td>
                                <td class="text-center"><?= format_indo(date($agen['waktu_agenda'])); ?></td>
                                <td class="text-center"><?= $agen['kontak_agenda']; ?></td>
                                <td class="text-center">
                                    <?php if ($agen['is_active'] == 1): ?>
                                    <span class="badge badge-soft-success">Aktif</span>
                                    <?php else: ?>
                                    <span class="badge badge-soft-danger">Tidak Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="dropdown table-action"><button class="action-icon btn btn-xs shadow btn-icon btn-outline-light" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-dots-vertical"></i></button><ul class="dropdown-menu dropdown-menu-right"><li><a class="dropdown-item " href="<?= base_url(); ?>Admin/Agenda/Peserta/<?= $agen['id_agenda']; ?>"><i class="ti ti-users me-2 text-muted"></i>Peserta</a></li><li><a class="dropdown-item " href="<?= base_url(); ?>Admin/Agenda/update/<?= $agen['id_agenda']; ?>"><i class="ti ti-pencil me-2 text-muted"></i>Edit</a></li><li><a class="dropdown-item btn-destroy" href="<?= base_url(); ?>Admin/Agenda/destroy/<?= $agen['id_agenda']; ?>"><i class="ti ti-trash me-2 text-muted"></i>Hapus</a></li></ul></div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>