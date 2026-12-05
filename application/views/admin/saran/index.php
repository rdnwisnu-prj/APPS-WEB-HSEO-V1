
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
                                    <div class="dropdown table-action"><button class="btn btn-icon btn-sm btn-outline-light shadow" aria-label="Aksi" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-dots-vertical"></i></button><ul class="dropdown-menu dropdown-menu-end"><li><a class="dropdown-item" href="https://wa.me/62<?= preg_replace('/[^0-9]/', '', $sar['phone_member']); ?>"
                                                target="_blank">
                                                <i class="ti ti-brand-whatsapp me-2 text-muted"></i>WhatsApp</a></li><li><a class="dropdown-item" href="mailto:<?= $sar['email_perusahaan']; ?>"
                                                target="_blank">
                                                <i class="ti ti-mail me-2 text-muted"></i>Email</a></li></ul></div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    