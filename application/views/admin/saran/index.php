<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div
            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 row-gap-4">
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
                    <table id="example" class="display table table-bordered " style="width:100%">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 10%;">Nama</th>
                                <th style="width: 15%;">Perusahaan</th>
                                <th>Saran</th>
                                <th>Kontak Member</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($saran as $sar): ?>
                            <tr>
                                <td style="width: 5%;"> <?= $no++; ?></td>
                                <td><?= $sar['nama_member']; ?></td>
                                <td><?= $sar['nama_perusahaan']; ?></td>
                                <td><?= $sar['pesan_saran']; ?></td>
                                <td class="text-center">
                                    <div class="dropdown table-action"><button class="action-icon btn btn-xs shadow btn-icon btn-outline-light" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-dots-vertical"></i></button><ul class="dropdown-menu dropdown-menu-right"><li><a class="dropdown-item " href="https://wa.me/62<?= preg_replace('/[^0-9]/', '', $sar['phone_member']); ?>"
                                                target="_blank">
                                                <i class="ti ti-brand-whatsapp"><i class="ti ti-eye me-2 text-muted"></i></a></li><li><a class="dropdown-item " href="mailto:<?= $sar['email_perusahaan']; ?>"
                                                target="_blank">
                                                <i class="ti ti-mail"><i class="ti ti-eye me-2 text-muted"></i></a></li></ul></div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    </div>