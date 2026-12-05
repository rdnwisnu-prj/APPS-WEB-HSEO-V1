
        <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap"><div><h4 class="mb-1"><?php echo $heading;?></h4><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 p-0"><li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li><li class="breadcrumb-item active"><?php echo $heading;?></li></ol></nav></div></div>

        <?php if ($this->session->flashdata('success')): ?>
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>" hidden></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>" hidden></div>
        <?php endif; ?>


        <div class="row g-3">
            <div class="col-xxl-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <?php echo $subheading1;?></h6>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('Admin/About') ?>" name="konten_about" method="post"
                            accept-charset="utf-8">
                            <div class="row mb-3">
                                <label for="title" class="col-sm-3 col-form-label text-sm-end">Judul Halaman
                                </label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="title"
                                        value="<?= set_value('title', $about['title']); ?>">
                                    <small class="form-text text-danger"><?= form_error('title') ?></small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="meta_keyword" class="col-sm-3 col-form-label text-sm-end">Meta
                                    Keyword</label>
                                <div class="col-sm-9">
                                    <textarea id="meta_keyword" name="meta_keyword" class="form-control"
                                        rows="3"><?= set_value('title', $about['meta_keyword']); ?></textarea>
                                    <small class="form-text text-danger"><?= form_error('meta_keyword') ?></small>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="meta_desc" class="col-sm-3 col-form-label text-sm-end">Meta Deskripsi
                                </label>
                                <div class="col-sm-9">
                                    <textarea id="meta_desc" name="meta_desc" class="form-control"
                                        rows="3"><?= set_value('title', $about['meta_desc']); ?></textarea>
                                    <small class="form-text text-danger"><?= form_error('meta_desc') ?></small>
                                </div>
                            </div>
                            <h6 class="card-title mb-3">
                                <?php echo $subheading2;?></h6>
                            <div class="row mb-3">
                                <label for="title_sec" class="col-sm-3 col-form-label text-sm-end">Judul Tentang
                                    Kami
                                </label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="title_sec"
                                        value="<?= set_value('title', $about['title_sec']); ?>">
                                    <small class="form-text text-danger"><?= form_error('title_sec') ?></small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="tag_web" class="col-sm-3 col-form-label text-sm-end">Detail Tentang
                                    Kami</label>
                                <div class="col-sm-9">
                                    <textarea id="detail_about" name="detail_about" class="form-control"
                                        rows="5"><?= set_value('title', $about['detail_about']); ?></textarea>
                                    <small class="form-text text-danger"><?= form_error('detail_about') ?></small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="visi" class="col-sm-3 col-form-label text-sm-end">Visi
                                </label>
                                <div class="col-sm-9">
                                    <div id="full-editor-visi"><?= set_value('title', $about['visi']); ?></div>
                                    <input type="hidden" name="visi" id="visi">
                                    <small class="form-text text-danger"><?= form_error('visi') ?></small>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="misi" class="col-sm-3 col-form-label text-sm-end">Misi
                                </label>
                                <div class="col-sm-9">
                                    <div id="full-editor-misi"><?= set_value('title', $about['misi']); ?></div>
                                    <input type="hidden" name="misi" id="misi">
                                    <small class="form-text text-danger"><?= form_error('misi') ?></small>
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

    