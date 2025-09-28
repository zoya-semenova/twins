<?php

$this->testEngine();
$template->set_filenames([
    'module' => 'news/show.tpl',
]);

$template->assign_block_vars('back', [
    'TITLE' => 'НОВОСТИ',
    'LINK' => $this->section['section_link']
]);

$selectItem = $db->getRow('SELECT
                        `n`.`url`,
                        `n`.`meta_title`,
                        `n`.`meta_description`
                        FROM `news` AS `n`
                        WHERE `n`.id=?i', $rule['ids'][0]);

$template->assign_block_vars('show', [
    'ID'=>!empty($selectItem['url']) ? $selectItem['url'] : $rule['ids'][0],
]);

if (!empty($selectItem['meta_title'])) {
    $template->assign_vars(['PAGE_TITLE' => pcg_htmlspecialchars($selectItem['meta_title'])]);
}

if (!empty($selectItem['meta_description'])) {
    $template->assign_vars(['SITE_DESCRIPTION' => pcg_htmlspecialchars($selectItem['meta_description'])]);
}
