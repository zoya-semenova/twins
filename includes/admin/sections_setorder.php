<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (!$pcgCore->getAccess('admin', 'sections')) {
    error403();
}

$sections = $pcgCore->getSections();

if (is_array($_POST['section_order'])) {
    foreach ($_POST['section_order'] as $section_id => $order) {
        $parent = (!empty($_POST['section_parent'][$section_id])) ? $_POST['section_parent'][$section_id] : 0;

        if (!is_numeric($parent) || !is_numeric($order) || !in_array($section_id, array_keys($sections))) {
            continue;
        }

        $query_up = 'UPDATE '.$db_table_prefix.'sections 
                        SET `section_parent_id` = '.($parent == 0 ? 'NULL' : $parent).',
                            `section_order` = '.$order.'
                      WHERE `section_id` = '.$section_id;
        $db->query($query_up) or system_message('Cannot update section data. '.$db->error(), null, false);
    }
}

exit();
