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
                                <th>Foto Produk</th>
                                <th>Kategori Produk</th>
                                <th>Nama Produk</th>
                                <th>Tipe Produk</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($produk as $p): ?>
                            <tr>
                                <td style="width: 5%;"> <?= $no++; ?></td>
                                <td><img src="<?= base_url('uploads/img/member/produk/' . $p['foto_produk']); ?>"
                                        alt="Foto" width="100"></td>
                                <td><?= $p['kategori']; ?></td>
                                <td><?= $p['nama_produk']; ?></td>
                                <td><?= $p['tipe_produk']; ?></td>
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