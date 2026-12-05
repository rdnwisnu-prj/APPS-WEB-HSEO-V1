<?php
/** Layout admin_v2: shell Sales-CRM (templates/*) + page header template. Konten view berada di dalam .content. */
$shell = ['title' => $page_title . ' | Admin Cakra Training Center', 'page_title' => $page_title];
if (!empty($use_apexchart)) {
    $shell['use_apexchart'] = true;
}
$this->load->view('templates/header', $shell);
$this->load->view('templates/sidebar', $shell);
?>
                <?php if (!empty($flash_ok)) : ?><div class="flash-success" data-flashdata="<?= html_escape($flash_ok) ?>" hidden></div><?php endif; ?>
                <?php if (!empty($flash_err)) : ?><div class="flash-failed" data-flashdata="<?= html_escape($flash_err) ?>" hidden></div><?php endif; ?>
                <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
                    <div>
                        <h4 class="mb-1"><?= html_escape($page_title) ?></h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 p-0">
                                <li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?= html_escape($page_title) ?></li>
                            </ol>
                        </nav>
                    </div>
                    <?php if (!empty($page_actions)) : ?><div class="gap-2 d-flex align-items-center flex-wrap"><?= $page_actions ?></div><?php endif; ?>
                </div>

                <?php if (validation_errors()) : ?>
                    <div class="alert alert-danger" role="alert"><?= strip_tags(validation_errors('<div>', '</div>'), '<div>') ?></div>
                <?php endif; ?>
