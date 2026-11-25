<?php
/** Layout admin_v2: memakai shell yang sama dengan Setting/* (templates/*). */
$shell = ['title' => $page_title . ' | Admin HSEO'];
$this->load->view('templates/header', $shell);
$this->load->view('templates/sidebar');
?>
        <div class="page-wrapper">

            <?php if (!empty($flash_ok)) : ?><div class="flash-success" data-flashdata="<?= html_escape($flash_ok) ?>"></div><?php endif; ?>
            <?php if (!empty($flash_err)) : ?><div class="flash-failed" data-flashdata="<?= html_escape($flash_err) ?>"></div><?php endif; ?>

            <div class="content pb-0">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                    <div>
                        <h4 class="mb-1"><?= html_escape($page_title) ?></h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 p-0">
                                <li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li>
                                <li class="breadcrumb-item active"><?= html_escape($page_title) ?></li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex gap-2"><?= $page_actions ?? '' ?></div>
                </div>

                <?php if (validation_errors()) : ?>
                    <div class="alert alert-danger"><?= strip_tags(validation_errors('<div>', '</div>'), '<div>') ?></div>
                <?php endif; ?>
