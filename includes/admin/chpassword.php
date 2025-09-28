<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if ((!$_SESSION['user_loggedon']) || $_SESSION['user_id'] <= 0) {
    error403();
}

$query_user = 'SELECT `user_password` FROM '.$db_table_prefix.'users WHERE `user_id` = '.$_SESSION['user_id'];
$result_user = $db->query($query_user) or system_message('Cannot select user data. '.$db->error(), null, true);

if (!($user = $db->fetch_assoc($result_user))) {
    error404();
}

$errors = [];

if ($_POST) {
    if (empty($_POST['password'])) {
        $errors['password'] = $langAdmin->setArrayMeanings('AD_ENTER_NEW_PASSWORD');
    } else {
        if ($_POST['password'] != $_POST['password_confirm']) {
            $errors['password'] = $langAdmin->setArrayMeanings('AD_NOT_MATCH_PASSWORD');
        }
    }

    if (empty($_POST['old_password'])) {
        $errors['old_password'] = $langAdmin->setArrayMeanings('AD_ENTER_OLD_PASSWORD');
    }

    if (pcg_stripslashes($_POST['old_password']) != $user['user_password']) {
        $errors['old_password'] = $langAdmin->setArrayMeanings('AD_INVALID_PASSWORD');
    }

    if (empty($errors)) {
        $query_up = 'UPDATE '.$db_table_prefix.'users
                        SET `user_password` = \''.pcg_stripslashes($_POST['password']).'\'
                      WHERE `user_id` = '.$_SESSION['user_id'];
        $db->query($query_up) or system_message('Cannot update user data. '.$db->error(), null, true);

        redirect('?');
    }
}

$template->assign_block_vars('form', ['ACTION' => '?']);
