<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (!$pcgCore->getAccess('admin', 'users')) {
    error403();
}

$template->assign_block_vars('list', []);
$template->assign_block_vars('list.add', ['LINK' => $SITE_URL.'/'.ADMIN_PATH.'/user_register.php']);

$query_sel = 'SELECT * FROM '.$db_table_prefix.'users ORDER BY `user_login`';
$result_sel = $db->query($query_sel) or system_message('Cannot select users data. '.$db->error(), null, false);
while ($sel = $db->fetch_assoc($result_sel)) {
    $template->assign_block_vars('list.item', [
        'LOGIN' => htmlspecialchars($sel['user_login']),
        'ID'    => htmlspecialchars($sel['user_id']),
        'NAME'  => htmlspecialchars($sel['name']),
    ]);
    $template->assign_block_vars('list.item.edit', ['LINK' => $SITE_URL.'/'.ADMIN_PATH.'/user_edit.php?id='.$sel['user_id']]);
    $template->assign_block_vars('list.item.delete', ['LINK' => $SITE_URL.'/'.ADMIN_PATH.'/user_delete.php?id='.$sel['user_id']]);
}
