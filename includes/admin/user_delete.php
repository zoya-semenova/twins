<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (!$pcgCore->getAccess('admin', 'users')) {
    error403();
}

if (is_numeric($_GET['id'])) {
    $query_del = 'DELETE FROM '.$db_table_prefix.'users WHERE `user_id` = '.$_GET['id'];
    $db->query($query_del) or system_message('Cannot delete user data. '.$db->error(), null, true);
    if(isset($_SESSION['access']['admin']['logs']) && $_SESSION['access']['admin']['logs']){

      setUserLogs('delete',array_merge(['post'=>['table'=>'users','id'=>$_GET['id']]]),'admin-user');
    }
}

redirect('/admin/users.php/');
