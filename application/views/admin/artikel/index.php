<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h4 class="mb-1"><?php echo $heading;?></h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active"><?php echo $heading;?></li></ol></nav>
    </div>
    <div class="d-flex gap-2">
                <a href="<?php echo base_url()?>Admin/Artikel/store" class="btn btn-primary">Tambah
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
                                <th>Foto</th>
                                <th>Banner</th>
                                <th>Judul Artikel</th>
                                <th>Tanggal Publish</th>
                                <th class="text-center" style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($artikel as $art): ?>
                            <tr>
                                <td style="width: 5%;"> <?= $no++; ?></td>
                                <td>
                                    <img src="<?= base_url('uploads/img/artikel/photo/' . $art['photo_artikel']); ?>"
                                        alt="Foto" width="100">
                                </td>
                                <td>
                                    <img src="<?= base_url('uploads/img/artikel/banner/' . $art['banner_artikel']); ?>"
                                        alt="Banner" width="100">
                                </td>
                                <td><?= $art['judul_artikel']; ?></td>
                                <td class="text-center"><?= format_indo(date($art['tgl_pub_artikel'])); ?></td>
                                <td class="text-center">
                                    <div class="dropdown table-action"><button class="action-icon btn btn-xs shadow btn-icon btn-outline-light" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-dots-vertical"></i></button><ul class="dropdown-menu dropdown-menu-right"><li><a class="dropdown-item " href="<?= base_url(); ?>Admin/Artikel/update/<?= $art['id_artikel']; ?>"><i class="ti ti-pencil me-2 text-muted"></i>Edit</a></li><li><a class="dropdown-item btn-destroy" href="<?= base_url(); ?>Admin/Artikel/destroy/<?= $art['id_artikel']; ?>"><i class="ti ti-trash me-2 text-muted"></i>Hapus</a></li></ul></div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>