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
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No Tlp</th>
                                <th>Perusahaan</th>
                                <th>Pesan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($kontak as $k): ?>
                            <tr>
                                <td style="width: 5%;"> <?= $no++; ?></td>
                                <td><?= $k['nama_kontak']; ?></td>
                                <td><?= $k['email_kontak']; ?></td>
                                <td><?= $k['phone_kontak']; ?></td>
                                <td><?= $k['perusahaan_kontak']; ?></td>
                                <td><?= $k['pesan_kontak']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    </div>