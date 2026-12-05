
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
            <a href="<?= base_url() ?>Admin/Produk" class="btn btn-light me-2">Kembali
            </a>
        </div>

    