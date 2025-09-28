<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (!$pcgCore->getAccess('admin', 'users')) {
    error403();
}

if (!is_numeric($_GET['id'])) {
    error404();
}

$query_sel = 'SELECT * FROM '.$db_table_prefix.'users WHERE `user_id` = '.$_GET['id'];
$result_sel = $db->query($query_sel) or system_message('Cannot select user data. '.$db->error(), null, true);

if (!($sel = $db->fetch_assoc($result_sel))) {
    error404();
}

$user_access = getAccess($_GET['id'], true);

$errors = [];

if ($_POST) {
    if(isset($_SESSION['access']['admin']['logs']) && $_SESSION['access']['admin']['logs']){
      $postUser = $_POST;
      unset($postUser['password'], $postUser['password_confirm']);
      setUserLogs('update',array_merge(['post'=>$postUser, 'id'=>$_GET['id']]),'admin-user');
    }

    $query_pass = '';

    if (!empty($_POST['password'])) {
        if ($_POST['password'] == $_POST['password_confirm']) {
            $query_pass = ', `user_password` = \''.pcg_stripslashes($_POST['password']).'\'';
        } else {
            $errors['password'] = $langAdmin->setArrayMeanings('AD_NOT_MATCH_PASSWORD');
        }
    }
    $query_up = 'UPDATE '.$db_table_prefix.'users
                    SET `name` = \''.pcg_addslashes($_POST['name']).'\',
                        `phone` = \''.pcg_addslashes($_POST['phone']).'\',
                        `company` = \''.pcg_addslashes($_POST['company']).'\'
                        '.$query_pass.'
                  WHERE `user_id` = '.$_GET['id'];
    $db->query($query_up) or system_message('Cannot update user data. '.$db->error(), null, true);

    $query_del = 'DELETE FROM '.$db_table_prefix.'users_access WHERE `user_id` = '.$_GET['id'];
    $db->query($query_del) or system_message('Cannot delete user access data. '.$db->error(), null, true);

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
                             SET `user_id` = '.$_GET['id'].',
                                 `module` = \''.$module.'\',
                                 `name` = \''.$name.'\',
                                 `value` = \''.$value.'\'';
            $db->query($query_ins) or system_message('Cannot insert user access data with identifier [ '.$module.' -> '.$name.' ]. '.$db->error(), null, false);
        }
    }

    redirect($SITE_URL.'/'.ADMIN_PATH.'/users.php');
}

$template->assign_block_vars('form', [
    'ACTION'       => '?id='.$_GET['id'],
    'LOGIN'        => htmlspecialchars($sel['user_login']),
    'NAME'         => htmlspecialchars($sel['name']),
    'COMPANY'      => htmlspecialchars($sel['company']),
    'PHONE'        => htmlspecialchars($sel['phone']),
    'ERR_PASSWORD' => isset($errors['password']) ? htmlspecialchars($errors['password']) : '',
]);

foreach ($user_access as $block_name => $block) {
    if (empty($block['items']) || empty($block['title'])) {
        continue;
    }
    $template->assign_block_vars('form.access', [
        'TITLE'	=> isset($block['title']) ? htmlspecialchars($block['title']) : '',
        'NAME'	=> htmlspecialchars($block_name),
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
                    'ID'    => htmlspecialchars($option_id),
                    'TITLE' => htmlspecialchars($option_title),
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
