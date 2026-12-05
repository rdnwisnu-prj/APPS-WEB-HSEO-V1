
        <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap"><div><h4 class="mb-1"><?php echo $heading;?></h4><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active" aria-current="page"><?php echo $heading;?></li></ol></nav></div></div>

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
                                    <a class="badge badge-soft-info text-decoration-none" href="<?= base_url(); ?>Admin/Member/Details/<?= $mem['id_member']; ?>">Lihat Detail</a>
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

    