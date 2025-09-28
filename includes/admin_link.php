<?php

if (isset($_SESSION['access']['admin']['admin']) && $_SESSION['access']['admin']['admin']) {
    $pcgCore->template->set_filenames(['link_admin' => '_link_admin.tpl']);
    $pcgCore->template->assign_block_vars('admin_link', [
    ]);
}
