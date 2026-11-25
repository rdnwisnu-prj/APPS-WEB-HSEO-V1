<div class="content-wrapper">
    <!-- Content -->

    <div class="container-fluid flex-grow-1 container-p-y">
        <h5 class="mb-6"><?php echo $heading;?></h5>

        <?php if ($this->session->flashdata('success')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>"></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
        <?php endif; ?>


        <div class="row g-6">
            <div class="col-xxl-12">
                <div class="card">
                    <div class="card-header border-bottom">
                        <h6 class="card-title mb-0 section-title">
                            <?php echo $subheading;?></h6>
                    </div>
                    <div class="card-body">
                        <form action="" method="post" accept-charset="utf-8">
                            <div class="row mb-3">
                                <label for="title" class="col-sm-3 col-form-label text-sm-end">Judul
                                    Halaman
                                </label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="title"
                                        value="<?= set_value('title', $page['title']); ?>">
                                    <small class="form-text text-danger"><?= form_error('title') ?></small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="meta_keyword" class="col-sm-3 col-form-label text-sm-end">Meta
                                    Keyword</label>
                                <div class="col-sm-9">
                                    <textarea id="meta_keyword" name="meta_keyword" class="form-control"
                                        rows="3"><?= set_value('title', $page['meta_keyword']); ?></textarea>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="meta_desc" class="col-sm-3 col-form-label text-sm-end">Meta
                                    Deskripsi
                                </label>
                                <div class="col-sm-9">
                                    <textarea id="meta_desc" name="meta_desc" class="form-control"
                                        rows="3"><?= set_value('title', $page['meta_desc']); ?></textarea>
                                </div>
                            </div>

                            <div class="row mb-6">
                                <label class="col-sm-3 col-form-label text-sm-end" for="basic-default-name"></label>
                                <div class="col-sm-9">
                                    <button type="submit" class="btn btn-primary pull-left ">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>