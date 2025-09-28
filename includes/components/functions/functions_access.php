<?php

function getAccessData($user_id = null) {
    global $pcgCore, $db_table_prefix;

    if (is_null($user_id)) {
        if (isset($_SESSION['user_id']) && $_SESSION['user_id']) {
            $user_id = $_SESSION['user_id'];
        } else {
            $user_id = 0;
        }
    }
    $access = [];
    $query_sel = 'SELECT `module`, `name`, `value`
                              FROM '.$db_table_prefix.'users_access
                              WHERE `user_id` = '.$user_id.($user_id
            > 0 ? ' OR `user_id` = 0 ORDER BY `user_id`' : '');
    $result_sel = $pcgCore->db->query($query_sel) or system_message('Cannot select user access data. '.$db->error(), null, true);
    while ($sel = $pcgCore->db->fetch_assoc($result_sel)) {
        if (!isset($access[$sel['module']]) || !is_array($access[$sel['module']])) {
            $access[$sel['module']] = [];
        }
        $access[$sel['module']][$sel['name']] = $sel['value'];
    }
    $pcgCore->db->free_result($result_sel);

    return $access;
}

function getAccess($user_id = null, $return_fulldata = false) {
    if (is_null($user_id)) {
        if (isset($_SESSION['user_id']) && $_SESSION['user_id']) {
            $user_id = $_SESSION['user_id'];
        } else {
            $user_id = 0;
        }
    }

    global $engine_path, $MODULES_INSTALLED, $pcgCore;

    include $engine_path.'/includes/admin/admin_access.php';

    $modules_path = realpath($engine_path.'/modules/');

    if (file_exists($modules_path)) {
        $modules_dir = opendir($modules_path);
        while ($d = readdir($modules_dir)) {
            if (is_dir($modules_path.'/'.$d) && $d != '.' && $d != '..' && $d != '/' && $d
                            != '\\') {
                $module_file = $modules_path.'/'.$d.'/module_access.php';

                if (file_exists($module_file)) {
                    $module_access = [];
                    include $module_file;

                    $module_info = [];

                    if ($MODULES_INSTALLED) {
                        $module_info = $MODULES_INSTALLED[$d];
                    } else {
                        $module_info = [];
                        $moduleinfo_file = $modules_path.'/'.$d.'/module_info.php';

                        if (file_exists($moduleinfo_file)) {
                            include $moduleinfo_file;
                        }

                        if (!isset($module_info['title']) || empty($module_info['title'])) {
                            $module_info['title'] = $d;
                        }
                    }

                    if (is_array($module_access)) {
                        $_access[$d] = ['title'	 => $module_info['title'], 'items'	 => $module_access];
                    }
                }
            }
        }
        closedir($modules_dir);
    }

    $user_access = getAccessData($user_id);



    foreach ($user_access as $module => $data) {
        foreach ($data as $key => $value) {
            if($user_id == 1){
              if($module != 'admin'){
                $value = true;
              }
            }
            if (!isset($_access[$module]['items'][$key]['type']) || empty($_access[$module]['items'][$key]['type'])
                            || $_access[$module]['items'][$key]['type'] == 'checkbox') {
                $_access[$module]['items'][$key]['type'] = 'checkbox';

                if (in_array(strtolower($value), ['true', 'y', 1, 'yes', 'no', 'grant',
                    'granted', 'checked', 'selected', ])) {
                    $_access[$module]['items'][$key]['value'] = true;
                } else {
                    $_access[$module]['items'][$key]['value'] = false;
                }
            } else {
                if ($_access[$module]['items'][$key]['type'] == 'select') {
                    if (!is_array($_access[$module]['items'][$key]['options'])) {
                        $_access[$module]['items'][$key]['options'] = [];
                    }
                }
                $_access[$module]['items'][$key]['value'] = $value;
            }
        }
    }


    foreach ($_access as $module => $data) {
        if (!is_array($data['items'])) {
            continue;
        }
        foreach ($data['items'] as $key => $value) {
            if (empty($_access[$module]['items'][$key]['type'])) {
                $_access[$module]['items'][$key]['type'] = 'checkbox';
            }

            if ($_access[$module]['items'][$key]['type'] == 'select') {
                if (!is_array($_access[$module]['items'][$key]['options'])) {
                    $_access[$module]['items'][$key]['options'] = [];
                }
            }

            if (!isset($value['value'])) {
                $_access[$module]['items'][$key]['value'] = $value['default'];
            }
        }
    }

    if ($return_fulldata) {
        return $_access;
    }

    $short_access = [];
    foreach ($_access as $module => $data) {
        if (!isset($short_access[$module]) || !is_array($short_access[$module])) {
            $short_access[$module] = [];
        }
        foreach ($data['items'] as $key => $item_data) {
            $short_access[$module][$key] = $item_data['value'];
        }
    }

    return $short_access;
}
