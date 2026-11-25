<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h4 class="mb-1"><?php echo $heading;?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active"><?php echo $heading;?></li></ol></nav>
    </div>
    <div class="d-flex gap-2">
                <a href="<?php echo base_url()?>Admin/Galeri/store" class="btn btn-primary">Tambah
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
                    <table id="example" class="table nowrap dt-responsive align-middle table-hover bordered-table" style="width:100%">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 10%;">Banner</th>
                                <th>Nama Album</th>
                                <th class="text-center">Tanggal</th>
                                <th class="text-center" style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($galeri as $gal): ?>
                            <tr>
                                <td style="width: 5%;"> <?= $no++; ?></td>
                                <td>
                                    <img src="<?= base_url('uploads/img/galeri/banner/' . $gal['banner_galeri']); ?>"
                                        alt="Foto" width="100">
                                </td>
                                <td><?= $gal['nama_galeri']; ?></td>
                                <td class="text-center"><?= format_indo(date($gal['tgl_galeri'])); ?></td>
                                <td class="text-center">
                                    <div class="dropdown table-action"><button class="action-icon btn btn-xs shadow btn-icon btn-outline-light" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-dots-vertical"></i></button><ul class="dropdown-menu dropdown-menu-right"><li><a class="dropdown-item " href="<?= base_url('Admin/Foto/index/' . urlencode($gal['id'])); ?>"><i class="ti ti-photo me-2 text-muted"></i>Lihat Foto</a></li><li><a class="dropdown-item " href="<?= base_url(); ?>Admin/Galeri/update/<?= $gal['id']; ?>"><i class="ti ti-pencil me-2 text-muted"></i>Edit</a></li><li><a class="dropdown-item btn-destroy" href="<?= base_url(); ?>Admin/Galeri/destroy/<?= $gal['id']; ?>"><i class="ti ti-trash me-2 text-muted"></i>Hapus</a></li></ul></div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>