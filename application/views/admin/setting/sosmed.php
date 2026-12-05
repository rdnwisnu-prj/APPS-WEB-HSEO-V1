
        <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap"><div><h4 class="mb-1"><?php echo $heading;?></h4><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active" aria-current="page"><?php echo $heading;?></li></ol></nav></div></div>

        <?php if ($this->session->flashdata('flash')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>" hidden></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>" hidden></div>
        <?php endif; ?>


        <div class="row g-3">
            <div class="col-xxl-12">
                <ul class="nav nav-tabs nav-bordered mb-3">
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="<?= base_url()?>Admin/Setting">
                            Logo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="<?= base_url()?>Admin/Setting/Icon">
                            Favicon</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="<?= base_url()?>Admin/Setting/General">Nama
                            Web</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="<?= base_url()?>Admin/Setting/Kontak">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium active" href="<?= base_url()?>Admin/Setting/Sosmed">Social
                            Media</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="<?= base_url()?>Admin/Setting/UpdatePassword">Ganti
                            Password</a>
                    </li>
                </ul>
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <?php echo $subheading;?></h6>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('Admin/Setting/Sosmed') ?>" method="post" accept-charset="utf-8">
                            <div class="row mb-3">
                                <label for="twitter" class="col-sm-3 col-form-label text-sm-end">Twitter</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="twitter"
                                        value="<?= set_value('twitter', $konfig['twitter']); ?>">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="facebook" class="col-sm-3 col-form-label text-sm-end">Facebook</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="facebook"
                                        value="<?= set_value('facebook', $konfig['facebook']); ?>">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="instagram" class="col-sm-3 col-form-label text-sm-end">Instagram
                                </label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="instagram"
                                        value="<?= set_value('instagram', $konfig['instagram']); ?>">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="youtube" class="col-sm-3 col-form-label text-sm-end">Youtube</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="youtube"
                                        value="<?= set_value('youtube', $konfig['youtube']); ?>">
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label class="col-sm-3 col-form-label text-sm-end" for="basic-default-name"></label>
                                <div class="col-sm-9">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    