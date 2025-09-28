<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (!$pcgCore->getAccess('admin', 'users')) {
    error403();
}

$errors = [];

$user_access = getAccess(0, true);

if ($_POST) {
    if(isset($_SESSION['access']['admin']['logs']) && $_SESSION['access']['admin']['logs']){
      $postUser = $_POST;
      unset($postUser['password'], $postUser['password_confirm']);
      setUserLogs('insert',array_merge(['post'=>$postUser]),'admin-user');
    }

    if (empty($_POST['login'])) {
        $errors['login'] = $langAdmin->setArrayMeanings('AD_LOGIN');
    } else {
        $query_check = 'SELECT `user_id` FROM '.$db_table_prefix.'users WHERE `user_login` = \''.pcg_addslashes($_POST['login']).'\' LIMIT 1';
        $result_check = $db->query($query_check) or system_message('Cannot check user login data. '.$db->error(), null, true);

        if ($check = $db->fetch_assoc($result_check)) {
            $errors['login'] = $langAdmin->setArrayMeanings('AD_LOGIN_IS_BUSY');
        }
    }

    if (empty($_POST['password'])) {
        $errors['password'] = $langAdmin->setArrayMeanings('AD_PASSWORD');
    } else {
        if ($_POST['password'] != $_POST['password_confirm']) {
            $errors['password'] = $langAdmin->setArrayMeanings('AD_NOT_MATCH_PASSWORD');
        }
    }

    if (empty($errors)) {
        $query_ins = 'INSERT INTO '.$db_table_prefix.'users SET ?u';
        $ins = [
            'user_login'    => $_POST['login'],
            'user_password' => $_POST['password'],
        ];
        $db->query($query_ins, $ins) or system_message('Cannot insert user data. '.$db->error(), null, true);
        $id = $db->insert_id();

        foreach ($user_access as $block_name => $block) {
            foreach ($block['items'] as $name => $item) {
                $module = $block_name;
                $value = $item['default'];

                if ($item['type'] == 'checkbox') {
                    if (isset($_POST['access'][$block_name][$name])) {
                        $value = 'true';
                    } else {
                        $value = 'false';
                    }
                } else {
                    $value = $_POST['access'][$block_name][$name];
                }

                $query_ins = 'INSERT '.$db_table_prefix.'users_access
                                 SET `user_id` = '.$id.',
                                     `module` = \''.$module.'\',
                                     `name` = \''.$name.'\',
                                     `value` = \''.$value.'\'';
                $db->query($query_ins) or system_message('Cannot insert user access data with identifier [ '.$module.' -> '.$name.' ]. '.$db->error(), null, false);
            }
        }

        redirect($SITE_URL.'/'.ADMIN_PATH.'/users.php');
    }
}

$template->set_filenames(['module' => 'default/user_edit.tpl']);
$template->assign_block_vars('form', [
    'ACTION' => '?',
    'LOGIN'  => isset($_POST['login']) ? htmlspecialchars(pcg_stripslashes($_POST['login'])) : '',
]);

foreach ($user_access as $block_name => $block) {
    $template->assign_block_vars('form.access', [
        'TITLE'	 => htmlspecialchars($block['title']),
        'NAME'	 => htmlspecialchars($block_name),
    ]);
    foreach ($block['items'] as $name => $item) {
        if (empty($item['type'])) {
            $item['type'] = 'checkbox';
        }

        if (empty($item['title'])) {
            $item['title'] = $name;
        }
        $template->assign_block_vars('form.access.item', [
            'NAME'	    => htmlspecialchars($name),
            'VALUE'	    => isset($item['value']) ? htmlspecialchars($item['value']) : '',
            'DEFAULT_VALUE' => isset($item['default']) ? htmlspecialchars($item['default']) : '',
            'HINT'	    => isset($item['hint']) ? htmlspecialchars($item['hint']) : '',
            'TITLE'	    => isset($item['title']) ? htmlspecialchars($item['title']) : '',
        ]);

        if (!empty($item['hint'])) {
            $template->assign_block_vars('form.access.item.hint', []);
        }
        $template->assign_block_vars('form.access.item.'.$item['type'], []);

        if ($item['type'] == 'checkbox') {
            if ($item['value']) {
                $template->assign_block_vars('form.access.item.'.$item['type'].'.checked', []);
            } else {
                $template->assign_block_vars('form.access.item.'.$item['type'].'.unchecked', []);
            }
        }

        if ($item['type'] == 'select' && isset($item['options']) && is_array($item['options'])) {
            foreach ($item['options'] as $option_id => $option_title) {
                $template->assign_block_vars('form.access.item.'.$item['type'].'.option', [
                    'ID'	 => htmlspecialchars($option_id),
                    'TITLE'	 => htmlspecialchars($option_title),
                ]);

                if ($option_id == $item['value']) {
                    $template->assign_block_vars('form.access.item.'.$item['type'].'.option.selected', []);
                } else {
                    $template->assign_block_vars('form.access.item.'.$item['type'].'.option.unselected', []);
                }
            }
        }
    }
}
