<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <div
            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 row-gap-4">
            <div class="d-flex flex-column align-items-center">
                <h5 class="fs-5"><?php echo $heading;?> <?= $agenda['nama_agenda']; ?></h5>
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
                                <th>Nama Member</th>
                                <th>Nama Perusahaan</th>
                                <th>No Tlp PIC</th>
                                <th class="text-center">Hubungi Member</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($peserta as $p): ?>
                            <tr>
                                <td style="width: 5%;"> <?= $no++; ?></td>
                                <td><?= $p['nama_member']; ?></td>
                                <td><?= $p['nama_perusahaan']; ?></td>
                                <td><?= $p['phone_member']; ?></td>
                                <td class="text-center">
                                    <div class="dropdown table-action"><button class="action-icon btn btn-xs shadow btn-icon btn-outline-light" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-dots-vertical"></i></button><ul class="dropdown-menu dropdown-menu-right"><li><a class="dropdown-item " href="https://wa.me/62<?= preg_replace('/[^0-9]/', '', $p['phone_member']); ?>">
                                                <i class="ti ti-brand-whatsapp"><i class="ti ti-eye me-2 text-muted"></i></a></li></ul></div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
        <div class="my-4">
            <a href="<?= base_url() ?>Admin/Agenda" class="btn btn-secondary me-2 ">Kembali
            </a>
        </div>

    </div>