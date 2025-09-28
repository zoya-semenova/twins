<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (!$pcgCore->getAccess('admin', 'sections')) {
    error403();
}

$errors = [];

$sections = $pcgCore->getSections();

if ($_POST) {
  if(isset($_SESSION['access']['admin']['logs']) && $_SESSION['access']['admin']['logs']){
      setUserLogs('insert',array_merge(['post'=>$_POST]),'admin-section');
  }

    if (empty($_POST['title'])) {
        $errors['title'] = $langAdmin->setArrayMeanings('AD_ENTER_SECTION_NAME');
    }

    if (!empty($_POST['module']) && !in_array($_POST['module'], array_keys($MODULES_INSTALLED))) {
        $errors['module'] = $langAdmin->setArrayMeanings('AD_SPECIFIED_NON_EXIST_MODULE');
    }

    $parent = 0;

    if (is_numeric($_POST['parent']) && in_array($_POST['parent'], array_keys($sections))) {
        $parent = $_POST['parent'];
    }

    if (!isset($_POST['external'])) {
        $url = '';

        if (!empty($_POST['url'])) {
            $url = pcg_stripslashes($_POST['url']);
        } else {
            $url_translated = translate(pcg_stripslashes($_POST['title']));

            if ($url_translated) {
                $url = $url_translated;
            }
        }

        if (preg_match('/[а-яА-ЯЙй]+/', $url)) {
            $url = transliterate($url);
        }

        $url = preg_replace('/[\\\\\/]+/', '/', $url);
        $url = preg_replace('/\s+/', '_', $url);
        $url = preg_replace('/\_+/', '_', $url);
        $url = preg_replace('/[^A-Za-z0-9_\-\/]+/', '', $url);

        if ((!isset($_POST['url']) || empty($_POST['url']) || $url[0] != '/') && isset($sections[$parent])) {
            $url = $sections[$parent]['section_link'].ltrim($url, '/');
        }

        $url = '/'.trim($url, '/').'/';

        $url = preg_replace('/[\\\\\/]+/', '/', $url);

        if (isset($sections[$parent]) && $url == $sections[$parent]['section_link'] && (!isset($_POST['title']) || empty($_POST['title']))) {
            $errors['url'] = $langAdmin->setArrayMeanings('AD_UNABLE_TO_GENERATE_URL');
        } else {
            $query_checkurl = 'SELECT `section_id` '
                    .'          FROM '.$db_table_prefix.'sections '
                    .'         WHERE `section_link` = \''.addslashes($url).'\' '
                    .'           AND `lang`=\''.LangSettings::getInstance()->getLanguage($_POST['lang']).'\' '
                    .'         LIMIT 1';
            $result_checkurl = $db->query($query_checkurl) or system_message('Cannot check url. '.$db->error(), $MSGTYPE_ERROR);

            if ($checkurl = $db->fetch_assoc($result_checkurl)) {
                $errors['url'] = $langAdmin->setArrayMeanings('AD_URL_ALREADY_SECTION');
            }
        }
    } else {
        if (empty($_POST['url'])) {
            $errors['url'] = $langAdmin->setArrayMeanings('AD_EXTERNAL_LINK_URL');
        }
    }

    if (!empty($_POST['template'])) {
        $tpl_name = $engine_path.'/template/'.pcg_stripslashes($_POST['template']);

        if (!file_exists($tpl_name)) {
            $errors['template'] = $langAdmin->setArrayMeanings('AD_INVALID_TEMPLATE_SPECIFIED');
        }
    }

    if (empty($errors)) {
        $order = '0';

        if ($_POST['order'] == 'max') {
            $order = '(SELECT IFNULL(`ss`.`m`, 0) '
                    .'  FROM (SELECT MAX(`so`.`section_order`)+1 AS `m` '
                    .'          FROM '.$db_table_prefix.'sections AS `so` '
                    .'         WHERE `so`.`section_parent_id` = '.$parent.') AS `ss`)';
        } elseif (is_numeric($_POST['order']) && in_array($_POST['order'], array_keys($sections))) {
            $order = '(SELECT IFNULL(`ss`.`m`, 0) '
                    .'  FROM (SELECT (`so`.`section_order`+1) AS `m` '
                    .'          FROM '.$db_table_prefix.'sections AS `so` '
                    .'         WHERE `so`.`section_id` = '.$_POST['order'].') AS `ss`)';
        }

        $ext = (isset($_POST['external']) ? '1' : '0');
        $active = (isset($_POST['active']) ? '1' : '0');
        $show_menu = (isset($_POST['visible']) ? '1' : '0');
        $static_link = (isset($_POST['static_link']) ? '1' : '0');

        if (!empty($_POST['static_link'])) {
            $url = $_POST['url'];
        }
        $query_ins = 'INSERT INTO '.$db_table_prefix.'sections
                              SET `section_parent_id` = '.($parent == 0 ? '0' : $parent).',
                                  `section_active` = '.$active.',
                                  `section_visible` = '.$show_menu.',
                                  `section_static_link` = '.$static_link.',
                                  `section_order` = '.$order.',
                                  `section_title` = \''.pcg_addslashes($_POST['title']).'\',
                                  `section_link` = \''.addslashes($url).'\',
                                  `section_ext` = '.$ext.',
                                  `section_module` = \''.pcg_addslashes($_POST['module']).'\',
                                  `section_meta_title` = \''.pcg_addslashes($_POST['meta_title']).'\',
                                  `section_keywords` = \''.pcg_addslashes($_POST['meta_keywords']).'\',
                                  `section_description` = \''.pcg_addslashes($_POST['meta_description']).'\',
                                  `section_template` = \''.pcg_addslashes($_POST['template']).'\',
                                  `section_head` = \''.pcg_addslashes($_POST['head']).'\',
                                  `appointment` = \''.pcg_addslashes($_POST['appointment']).'\',
                                  `section_footer` = \''.pcg_addslashes($_POST['footer']).'\',
                                  `lang` = \''.LangSettings::getInstance()->getLanguage($_POST['lang']).'\'';

        $db->query($query_ins) or system_message('Cannot insert section data. '.$db->error(), null, true);
        $id = $db->insert_id();

        if (!isset($_POST['external'])) {
            //makeIndexFile($url.'index.php', array('SECTION_ID' => $id));
        }

        $query_up = 'UPDATE '.$db_table_prefix.'sections
                        SET `section_order` = `section_order` + 1
		      WHERE `section_id` <> '.$id.' '
                .'     AND `section_parent_id` = '.$parent.'
			AND `section_order` >= (SELECT s.section_order
                                                  FROM (SELECT ss.section_order
                                                          FROM '.$db_table_prefix.'sections AS `ss`
							 WHERE ss.section_id = '.$id.') AS `s`)';
        $db->query($query_up) or system_message('Cannot update sections order data. '.$db->error(), null, false);

        redirect($SITE_URL.'/'.ADMIN_PATH.'/sections.php');
    }
}

$template->set_filenames(['module' => 'default/section_edit.tpl']);
$template->assign_block_vars('form', [
    'ACTION'           => '?',
    'TITLE'            => isset($_POST['title']) ? htmlspecialchars(pcg_stripslashes($_POST['title'])) : '',
    'LINK'             => isset($url) ? htmlspecialchars($url) : '',
    'META_TITLE'       => isset($_POST['meta_title']) ? htmlspecialchars(pcg_stripslashes($_POST['meta_title'])) : '',
    'META_KEYWORDS'    => isset($_POST['meta_keywords']) ? htmlspecialchars(pcg_stripslashes($_POST['meta_keywords'])) : '',
    'META_DESCRIPTION' => isset($_POST['meta_description']) ? htmlspecialchars(pcg_stripslashes($_POST['meta_description'])) : '',
]);

foreach ($MODULES_INSTALLED as $module_name => $module_info) {
    if ($module_info['sections_available']) {
        $template->assign_block_vars('form.module', [
            'NAME' => $module_name,
            'TITLE' => $module_info['title'],
        ]);

        if (isset($_POST['module']) && pcg_stripslashes($_POST['module']) == $module_name) {
            $template->assign_block_vars('form.module.selected', []);
        } else {
            $template->assign_block_vars('form.module.unselected', []);
        }
    }
}

$selected_parent = ($_POST && isset($_POST['parent']) && in_array($_POST['parent'], array_keys($sections)) ? $_POST['parent'] : (isset($_GET['parent']) && is_numeric($_GET['parent']) && in_array($_GET['parent'], array_keys($sections)) ? $_GET['parent'] : 0));

foreach ($sections as $section_id => $section) {
    $template->assign_block_vars('form.parent', [
        'ID'      => $section_id,
        'TITLE'   => htmlspecialchars($section['section_title']),
        'LEVEL'   => isset($section['section_level']) ? $section['section_level'] : 0,
        'LINK'    => htmlspecialchars($section['section_link']),
        'LINK_JS' => addcslashes(htmlspecialchars($section['section_link']), '\''),
        'LANG'    => LangSettings::getInstance()->getLanguage($section['lang']),
    ]);

    if ($section_id == $selected_parent) {
        $template->assign_block_vars('form.parent.selected', []);
    } else {
        $template->assign_block_vars('form.parent.unselected', []);
    }
}

$selected_lang = ($_POST && isset($_POST['lang']) && in_array($_POST['lang'], array_keys(LangSettings::getInstance()->getLanguages())) ? $_POST['lang'] : null);

if (isset($_GET['parent']) && is_numeric($_GET['parent']) && in_array($_GET['parent'], array_keys($sections))) {
    $selected_lang = $sections[$_GET['parent']]['lang'];
}
$langs = LangSettings::getInstance()->getListForDropdown();
foreach ($langs as $lang) {
    $template->assign_block_vars('form.lang', $lang);

    if ($lang['CODE'] === $selected_lang) {
        $template->assign_block_vars('form.lang.selected', []);
    } else {
        $template->assign_block_vars('form.lang.unselected', []);
    }
}

if (isset($_POST['active']) || !$_POST) {
    $template->assign_block_vars('form.active', []);
} else {
    $template->assign_block_vars('form.not_active', []);
}

if (isset($_POST['visible']) || !$_POST) {
    $template->assign_block_vars('form.visible', []);
} else {
    $template->assign_block_vars('form.not_visible', []);
}

$template->assign_block_vars('form.not_static', []);

$query_orders = 'SELECT `section_id`, `section_title`
		   FROM '.$db_table_prefix.'sections '
        .'       WHERE `section_parent_id` = '.$selected_parent.'
	       ORDER BY `section_order`, `section_title`';
$result_orders = $db->query($query_orders) or system_message('Cannot select sections for order data. '.$db->error(), null, false);
$count_orders = $db->num_rows($result_orders);
$current_order = 0;
while ($order = $db->fetch_assoc($result_orders)) {
    ++$current_order;

    if ($current_order < $count_orders) {
        $template->assign_block_vars('form.order', [
            'ID' => $order['section_id'],
            'TITLE' => htmlspecialchars($order['section_title']),
        ]);

        if (isset($_POST['order']) && $order['section_id'] == $_POST['order']) {
            $template->assign_block_vars('form.order.selected', []);
        } else {
            $template->assign_block_vars('form.order.unselected', []);
        }
    }
}

if (!isset($_POST['order']) || $_POST['order'] == '0') {
    $template->assign_block_vars('form.order_min_selected', []);
} elseif (!is_numeric($_POST['order'])) {
    $template->assign_block_vars('form.order_max_selected', []);
}

$templates_cfg = $engine_path.'/template/config.php';

if (file_exists($templates_cfg)) {
    include $templates_cfg;

    $pcgCore->registerTemplates($templates, '', 'pages');
    $pcgCore->registerTemplates($templates, '', 'heads');
    $pcgCore->registerTemplates($templates, '', 'footers');
}
