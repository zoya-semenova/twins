<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (isset($_SESSION['user_loggedon']) && $_SESSION['user_loggedon']) {
    redirect($SITE_URL.'/'.ADMIN_PATH.'/');
}

$errors = [];

if ($_POST) {
    if (empty($_POST['login'])) {
        $errors['login'] = $langAdmin->setArrayMeanings('AD_LOGIN');
    }

    if (empty($_POST['password'])) {
        $errors['password'] = $langAdmin->setArrayMeanings('AD_PASSWORD');
    }

    if (empty($errors)) {
        //$query_sel = 'SELECT * FROM '.$db_table_prefix.'users WHERE `user_login` = \''.pcg_addslashes($_POST['login']).'\' AND `user_password` = \''.pcg_addslashes($_POST['password']).'\' LIMIT 1';
        $query_sel = 'SELECT * FROM '.$db_table_prefix.'users WHERE `user_login` = ?s AND `user_password` = ?s LIMIT 1';
        $result_sel = $db->query($query_sel, $_POST['login'], $_POST['password']) or system_message('Cannot select user data. '.$db->error());

        if ($sel = $db->fetch_assoc($result_sel)) {
            foreach ($sel as $k => $v) {
                $_SESSION[$k] = $v;
            }
            $_SESSION['user_loggedon'] = true;
            $_SESSION['user_root'] = true;
            $_SESSION['root'] = true;

            redirect($SITE_URL.'/'.ADMIN_PATH.'/');
        } else {
            $errors['password'] = $langAdmin->setArrayMeanings('AD_INVALID_PASSWORD_AND_LOGIN');
        }
    }
}

$template->set_filenames(['page' => 'page_login.tpl']);
$template->assign_block_vars('form', [
    'ACTION'       => '?',
    'LOGIN'        => isset($_POST['login']) ? htmlspecialchars(pcg_stripslashes($_POST['login'])) : '',
    'ERR_LOGIN'	   => isset($errors['login']) ? htmlspecialchars($errors['login']) : '',
    'ERR_PASSWORD' => isset($errors['password']) ? htmlspecialchars($errors['password']) : '',
]);
