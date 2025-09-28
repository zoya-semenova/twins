<?php
$this->testEngine();

$template->set_filenames(['module' => 'catalog/chess.tpl']);

$selectMeta = $db->getRow('SELECT `m`.* FROM `cat_filter_meta` AS `m`
INNER JOIN `cat_section_meta` AS `s` ON `s`.`id`=`m`.`cat_section_id`
WHERE `s`.`url`= ?s AND `m`.`link` = ?s', "/chess/", "turnId={$_GET['turnId']}");

if (!empty($selectMeta['meta_title'])) {
    $template->assign_vars(['PAGE_TITLE' =>  pcg_htmlspecialchars($selectMeta['meta_title'])]);
}
if (!empty($selectMeta['meta_description'])) {
   $template->assign_vars(['SITE_DESCRIPTION' => pcg_htmlspecialchars($selectMeta['meta_description'])]);
}


