<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div
            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
            <div class="d-flex flex-column align-items-center">
                <h5 class="fs-5"><?php echo $heading;?></h5>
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
                                <th class="text-center" style="width: 5%;">No</th>
                                <th class="text-center">Nama Member</th>
                                <th class="text-center">Perusahaan</th>
                                <th class="text-center">Industri</th>
                                <th class="text-center">No Tlp PIC</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Tgl Gabung</th>
                                <th class="text-center">Lihat Data</th>
                                <th class="text-center">Tipe</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($member as $mem): ?>
                            <tr>
                                <td> <?= $no++; ?></td>
                                <td><?= $mem['nama_member']; ?></td>
                                <td><?= $mem['nama_perusahaan']; ?></td>
                                <td><?= $mem['kategori_perusahaan']; ?></td>
                                <td><?= $mem['phone_member']; ?></td>
                                <td><?= $mem['email_perusahaan']; ?></td>
                                <td class="text-center"><?= format_indo(date($mem['tgl_gabung'])); ?></td>
                                <td>
                                    <span class="badge badge-soft-info">
                                        <a class="text-white"
                                            href="<?= base_url(); ?>Admin/Member/Details/<?= $mem['id_member']; ?>">
                                            Lihat Detail</i>
                                        </a>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input toggle-status" type="checkbox"
                                            id="flexSwitchCheckDefault_<?php echo $mem['id_member']; ?>"
                                            <?php echo $mem['is_member'] == 1 ? 'checked' : ''; ?>
                                            data-id="<?php echo $mem['id_member']; ?>"
                                            data-url="<?php echo base_url('Admin/Member/update_status'); ?>" />
                                        <label class="form-check-label"
                                            for="flexSwitchCheckDefault_<?php echo $mem['id_member']; ?>">
                                            <?php echo $mem['is_member'] == 1 ? 'Member' : 'Non Member'; ?>
                                        </label>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>