<?php $judul = isset($page_title) ? $page_title : ($title ?? ''); ?>
<section class="hx-pagehead">
    <div class="hx-container" style="position:relative;z-index:1">
        <h1><?= html_escape($judul) ?></h1>
        <nav class="hx-crumbs" aria-label="breadcrumb">
            <a href="<?= base_url() ?>">Beranda</a><span>/</span>
            <?php if (!empty($crumbs)) : foreach ($crumbs as $label => $href) : ?>
                <a href="<?= $href ?>"><?= html_escape($label) ?></a><span>/</span>
            <?php endforeach; endif; ?>
            <span><?= html_escape($judul) ?></span>
        </nav>
    </div>
</section>
