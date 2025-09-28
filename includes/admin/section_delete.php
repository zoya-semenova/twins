<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (!$pcgCore->getAccess('admin', 'sections')) {
    error403();
}

if (!is_numeric($_GET['id'])) {
    error404();
}

$query_sel = 'SELECT `section_id`, `section_link` FROM '.$db_table_prefix.'sections WHERE `section_id` = '.$_GET['id'];
$result_sel = $db->query($query_sel) or system_message('Cannot select section data. '.$db->error(), null, true);

if (!($sel = $db->fetch_assoc($result_sel))) {
    error404();
}

$filename = $engine_path.'/data/sections_texts/'.getFolderByNum($_GET['id']).'/'.$_GET['id'];

if (file_exists($filename)) {
    unlink($filename);
}

if ($section['section_ext'] == 0) {
    $filename = $engine_path.$section['section_link'].'.index.php';

    if (file_exists($filename)) {
        unlink($filename);
    }
}

$query_del = 'DELETE FROM '.$db_table_prefix.'sections WHERE `section_id` = '.$_GET['id'];
$db->query($query_del) or system_message('Cannot delete section data. '.$db->error(), null, true);

redirect($_SERVER['HTTP_REFERER']);
