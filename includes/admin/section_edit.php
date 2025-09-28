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

if (!is_numeric($_GET['id'])) {
    error404();
}

$query_sel = 'SELECT * FROM '.$db_table_prefix.'sections WHERE `section_id` = '.$_GET['id'];
$result_sel = $db->query($query_sel) or system_message('Cannot select section data. '.$db->error(), null, true);

if (!($sel = $db->fetch_assoc($result_sel))) {
    error404();
}

$subsections = $pcgCore->getSections($sel['section_id']);

if ($_POST) {
  if(isset($_SESSION['access']['admin']['logs']) && $_SESSION['access']['admin']['logs']){
    setUserLogs('update',array_merge(['post'=>$_POST,'id'=>$_GET['id']]),'admin-section');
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

        if (empty($_POST['url']) || $url[0] != '/') {
            $url = $sections[$parent]['section_link'].ltrim($url, '/');
        }

        $url = '/'.trim($url, '/').'/';

        $url = preg_replace('/[\\\\\/]+/', '/', $url);

        if (isset($sections[$parent]) && $sections[$parent]['section_link'] == $url && empty($_POST['title'])) {
            $errors['url'] = $langAdmin->setArrayMeanings('AD_UNABLE_TO_GENERATE_URL');
        } else {
            $query_checkurl = 'SELECT `section_id` '
                    .'          FROM '.$db_table_prefix.'sections '
                    .'         WHERE `section_id` <> '.$_GET['id'].' '
                    .'           AND `section_link` = \''.addslashes($url).'\' '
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
            //$order = '(SELECT IFNULL(`ss`.`m`, 0) FROM (SELECT MAX(`so`.`section_order`)+1 AS `m` FROM '.$db_table_prefix.'sections AS `so` WHERE `so`.`section_id` <> '.$_GET['id'].' AND `so`.`section_parent_id` = '.$parent.') AS `ss`)';
            $query_max_order = 'SELECT MAX(`section_order`) AS `m` '
                    .'           FROM '.$db_table_prefix.'sections '
                    .'          WHERE `section_id` <> '.$_GET['id'].' '
                    .'            AND `section_parent_id` = '.$parent;
            $result_max_order = $db->query($query_max_order) or system_message('Cannot select max section order data. '.$db->error(), null, true);
            $max_order = $db->fetch_assoc($result_max_order);
            $db->free_result($result_max_order);

            if (isset($max_order['m']) && $max_order['m'] > 0) {
                $order = $max_order['m'] + 1;
            }
        } elseif (is_numeric($_POST['order']) && in_array($_POST['order'], array_keys($sections))) {
            //$order = '(SELECT IFNULL(`ss`.`section_order`, 0) FROM (SELECT (`so`.`section_order`+1) AS `section_order` FROM '.$db_table_prefix.'sections AS `so` WHERE `so`.`section_id` = '.$_POST['order'].') AS `ss`)';
            $query_sect_order = 'SELECT `section_order` '
                    .'            FROM '.$db_table_prefix.'sections AS `so`'
                    .'           WHERE `so`.`section_id` = '.$_POST['order'];
            $result_sect_order = $db->query($query_sect_order) or system_message('Cannot get selected section order data. '.$db->error(), null, true);
            $sect_order = $db->fetch_assoc($result_sect_order);
            $db->free_result($result_sect_order);

            if ($sect_order) {
                $order = $sect_order['section_order'] + 1;
            }
        }

        $ext = (isset($_POST['external']) ? '1' : '0');
        $active = (isset($_POST['active']) ? '1' : '0');
        $show_menu = (isset($_POST['visible']) ? '1' : '0');
        $static_link = (isset($_POST['static_link']) ? '1' : '0');

        if (!empty($_POST['static_link'])) {
            $url = $_POST['url'];
        }
        $query_ins = 'UPDATE '.$db_table_prefix.'sections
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
                             `section_footer` = \''.pcg_addslashes($_POST['footer']).'\',
                             `lang` = \''.LangSettings::getInstance()->getLanguage($_POST['lang']).'\',
                             `appointment` = \''.pcg_addslashes($_POST['appointment']).'\'
                       WHERE `section_id` = '.$_GET['id'];
        $db->query($query_ins) or system_message('Cannot update section data. '.$db->error(), null, true);
        $id = $_GET['id'];

        if ($url != $sel['section_link'] || isset($_POST['external']) && $sel['section_ext'] == 0) {
            $old_filename = $engine_path.$url.'.index.php';

            if (file_exists($old_filename)) {
                unlink($old_filename);
            }
        }

        $query_up = 'UPDATE '.$db_table_prefix.'sections
                        SET `section_order` = `section_order` + 1
		      WHERE `section_id` <> '.$id.' '
                .'     AND `section_parent_id` = '.($parent == 0 ? 'NULL' : $parent).'
			AND `section_order` >= (SELECT s.section_order
                                                  FROM (SELECT ss.section_order
                                                          FROM '.$db_table_prefix.'sections AS `ss`
							 WHERE ss.section_id = '.$id.') AS `s`)';
        $db->query($query_up) or system_message('Cannot update sections order data. '.$db->error(), null, false);

        redirect($SITE_URL.'/'.ADMIN_PATH.'/sections.php');
    }
}

$template->assign_block_vars('form', ['ACTION' => '?id='.$_GET['id'],
    'ID'               => $_GET['id'],
    'TITLE'            => htmlspecialchars(pcg_stripslashes($sel['section_title'])),
    'URL'              => htmlspecialchars($sel['section_link']),
    'APPOINTMENT'      => htmlspecialchars($sel['appointment']),
    'META_TITLE'       => htmlspecialchars(pcg_stripslashes($sel['section_meta_title'])),
    'META_KEYWORDS'    => htmlspecialchars(pcg_stripslashes($sel['section_keywords'])),
    'META_DESCRIPTION' => htmlspecialchars(pcg_stripslashes($sel['section_description'])),
]);

foreach ($MODULES_INSTALLED as $module_name => $module_info) {
    if ($module_info['sections_available']) {
        $template->assign_block_vars('form.module', ['NAME' => $module_name,
            'TITLE' => $module_info['title'], ]);

        if ($sel['section_module'] == $module_name) {
            $template->assign_block_vars('form.module.selected', []);
        } else {
            $template->assign_block_vars('form.module.unselected', []);
        }
    }
}

$selected_parent = (int) $sel['section_parent_id'];

foreach ($sections as $section_id => $section) {
    if ($section_id != $sel['section_id'] && !in_array($section_id, array_keys($subsections))) {
        $template->assign_block_vars('form.parent', [
            'ID'      => $section_id,
            'TITLE'   => htmlspecialchars($section['section_title']),
            'LEVEL'   => isset($section['section_level']) ? $section['section_level'] : '',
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
}

$selected_lang = LangSettings::getInstance()->getLanguage($sel['lang']);
$langs = LangSettings::getInstance()->getListForDropdown();
foreach ($langs as $lang) {
    $template->assign_block_vars('form.lang', $lang);

    if ($lang['CODE'] === $selected_lang) {
        $template->assign_block_vars('form.lang.selected', []);
    } else {
        $template->assign_block_vars('form.lang.unselected', []);
    }
}

if ($sel['section_active'] == 1) {
    $template->assign_block_vars('form.active', []);
} else {
    $template->assign_block_vars('form.not_active', []);
}

if ($sel['section_visible'] == 1) {
    if ($sel['section_active'] == 1) {
        $template->assign_block_vars('form.visible', []);
    } else {
        $template->assign_block_vars('form.visible_disabled', []);
    }
} else {
    if ($sel['section_active'] == 1) {
        $template->assign_block_vars('form.not_visible', []);
    } else {
        $template->assign_block_vars('form.not_visible_disabled', []);
    }
}

if ($sel['section_static_link'] == 1) {
    $template->assign_block_vars('form.static', []);
} else {
    $template->assign_block_vars('form.not_static', []);
}

$query_orders = 'SELECT `section_id`, `section_title`, `section_order`
		   FROM '.$db_table_prefix.'sections '
        .'       WHERE `section_parent_id` = '.$selected_parent.'
		    AND `section_id` <> '.$_GET['id'].'
	       ORDER BY `section_order`, `section_title`';
$result_orders = $db->query($query_orders) or system_message('Cannot select sections for order data. '.$db->error(), null, false);
$count_orders = $db->num_rows($result_orders);
$current_order = 0;
$orders = [];
$orders_num = [];
while ($order = $db->fetch_assoc($result_orders)) {
    ++$current_order;
    $orders_num[] = $order['section_order'];

    if ($current_order < $count_orders) {
        $orders[] = $order;
    }
}

$order_selected = false;
foreach ($orders as $n_order => $order) {
    $orders_num[] = $order['section_order'];
    $template->assign_block_vars('form.order', [
        'ID' => $order['section_id'],
        'TITLE' => htmlspecialchars($order['section_title']),
    ]);

    if (isset($orders[$n_order + 1]) && (($sel['section_order'] > $order['section_order'] && $sel['section_order'] < $orders[$n_order + 1]['section_order'])) || (!isset($orders[$n_order + 1]) && !$order_selected && $n_order != count($orders) - 1)) {
        $template->assign_block_vars('form.order.selected', []);
        $order_selected = true;
    } else {
        $template->assign_block_vars('form.order.unselected', []);
    }
}

if (!$order_selected) {
    if (empty($orders_num) || $sel['section_order'] < min($orders_num)) {
        $template->assign_block_vars('form.order_min_selected', []);
    } elseif ($sel['section_order'] > max($orders_num)) {
        $template->assign_block_vars('form.order_max_selected', []);
    }
} else {
    $template->assign_block_vars('form.order_selected', []);
}

$templates_cfg = $engine_path.'/template/config.php';

if (file_exists($templates_cfg)) {
    include $templates_cfg;

    $pcgCore->registerTemplates($templates, $sel['section_template'], 'pages');
    $pcgCore->registerTemplates($templates, $sel['section_head'], 'heads');
    $pcgCore->registerTemplates($templates, $sel['section_footer'], 'footers');
}
