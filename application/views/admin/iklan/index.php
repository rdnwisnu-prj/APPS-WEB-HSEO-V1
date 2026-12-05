
        <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap"><div><h4 class="mb-1"><?php echo $heading;?></h4><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active"><?php echo $heading;?></li></ol></nav></div><div class="gap-2 d-flex align-items-center flex-wrap"><a href="<?php echo base_url()?>Admin/Ads/store" class="btn btn-primary"><i class="ti ti-plus me-1"></i>Tambah Data</a></div></div>

        <?php if ($this->session->flashdata('success')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>" hidden></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>" hidden></div>
        <?php endif; ?>


        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example" class="table table-nowrap">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th>Gambar</th>
                                <th>ukuran</th>
                                <th>Client</th>
                                <th>Link</th>
                                <th class="text-center" style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($iklan as $ads): ?>
                            <tr>
                                <td> <?= $no++; ?></td>
                                <td>
                                    <img src="<?= base_url('uploads/img/iklan/' . $ads['img_ads']); ?>" alt="Foto"
                                        width="100">
                                </td>
                                <td><?= $ads['size']; ?></td>
                                <td><?= $ads['nama_client']; ?></td>
                                <td><?= $ads['link_ads']; ?></td>
                                <td class="text-center">
                                    <div class="dropdown table-action"><button class="btn btn-icon btn-sm btn-outline-light shadow" aria-label="Aksi" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-dots-vertical"></i></button><ul class="dropdown-menu dropdown-menu-end"><li><a class="dropdown-item" href="<?= base_url(); ?>Admin/Ads/update/<?= $ads['id_iklan']; ?>"><i class="ti ti-pencil me-2 text-muted"></i>Edit</a></li><li><a class="dropdown-item btn-destroy" href="<?= base_url(); ?>Admin/Ads/destroy/<?= $ads['id_iklan']; ?>"><i class="ti ti-trash me-2 text-muted"></i>Hapus</a></li></ul></div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    