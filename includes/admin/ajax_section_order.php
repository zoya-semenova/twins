<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (!$pcgCore->getAccess('admin', 'sections')) {
    error403();
}

$template->set_filenames(['admin' => 'ajax_section_order.tpl']);

$sections_count = 0;

if (is_numeric($_GET['parent'])) {
    $query_sel = 'SELECT `section_id`, `section_title`
                    FROM '.$db_table_prefix.'sections
                   WHERE `section_parent_id` '.($_GET['parent'] == 0 ? ' IS NULL' : ' = '.$_GET['parent']);

    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $query_sel .= ' AND `section_id` <> '.$_GET['id'];
    }
    $query_sel .= ' ORDER BY `section_order`, `section_title`';
    $result_sel = $db->query($query_sel);
    $current = 0;
    $count = $db->num_rows($result_sel);
    while ($sel = $db->fetch_assoc($result_sel)) {
        ++$current;

        if ($current < $count || $count < 2) {
            ++$sections_count;
            $template->assign_block_vars('item', [
                'ID'	=> $sel['section_id'],
                'TITLE'	=> htmlspecialchars($sel['section_title']),
            ]);
        }
    }
}

if ($sections_count > 2) {
    $template->assign_block_vars('max', []);
}

$template->pparse('admin');
exit();
