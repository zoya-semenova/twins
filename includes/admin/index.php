<?php

$pcgCore->testEngine();

include $engine_path.'/includes/admin/update_date.php';

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

$template->assign_block_vars('list', []);

if ($pcgCore->getAccess('admin', 'general')
 || $pcgCore->getAccess('admin', 'sections')
 || $pcgCore->getAccess('admin', 'templates')
 || $pcgCore->getAccess('admin', 'robots_txt')) {
    $template->assign_block_vars('list.block', [
        'TITLE' => $langAdmin->setArrayMeanings('AD_COMMON_SETTINGS'),
        'LINK'  => $SITE_URL.'/'.ADMIN_PATH.'/index.php',
        'CLASS' => ''
    ]);

    if ($pcgCore->getAccess('admin', 'sections')) {
        $template->assign_block_vars('list.block.item', [
            'TITLE' => $langAdmin->setArrayMeanings('AD_PAGES_AND_SECTIONS'),
            'ICON'  => file_get_contents($engine_path.'/includes/admin/ico/pages.svg'),
            'LINK'  => $SITE_URL.'/'.ADMIN_PATH.'/sections.php',
            'CLASS' => ''
        ]);
    }

    if ($pcgCore->getAccess('admin', 'email')) {
        $template->assign_block_vars('list.block.item', [
            'TITLE' => $langAdmin->setArrayMeanings('AD_PAGE_EMAILS'),
            'ICON'  => file_get_contents($engine_path.'/includes/admin/ico/template.svg'),
            'LINK'  => $SITE_URL.'/'.ADMIN_PATH.'/email.php',
            'CLASS' => ''
        ]);
    }

    if ($pcgCore->getAccess('admin', 'robots_txt')) {
        $template->assign_block_vars('list.block.item', [
            'TITLE' => $langAdmin->setArrayMeanings('AD_OPTIONS_ROBOTS'),
            'ICON'  => file_get_contents($engine_path.'/includes/admin/ico/robots.svg'),
            'LINK'  => $SITE_URL.'/'.ADMIN_PATH.'/robots_txt.php',
            'CLASS' => ''
        ]);
    }

    if ($pcgCore->getAccess('admin', 'clear_cache') && $pcgCore->getAccess('admin', 'cache_or_build')) {
      $template->assign_block_vars('list.block.item', [
          'TITLE' => $langAdmin->setArrayMeanings('AD_CLEAR_CACHE'),
          'ICON'  => file_get_contents($engine_path.'/includes/admin/ico/clean.svg'),
          'LINK'  => $SITE_URL.'/'.ADMIN_PATH.'/clear_cache.php',
          'CLASS' => ''
              ]);
    }

    if ($pcgCore->getAccess('admin', 'clear_cache')&& !$pcgCore->getAccess('admin', 'cache_or_build')) {
        $template->assign_block_vars('list.block.item', [
            'TITLE' => $langAdmin->setArrayMeanings('AD_FRONT_BUILD'),
            'ICON'  => file_get_contents($engine_path.'/includes/admin/ico/clean.svg'),
            'LINK'  => $SITE_URL.'/build/api/front-build',
            'CLASS' => '__no-follow front-build-run'
        ]);

    }
}

if ($pcgCore->getAccess('admin', 'users')) {
    $template->assign_block_vars('list.block', [
        'TITLE' => $langAdmin->setArrayMeanings('AD_USERS'),
        'LINK'  => $SITE_URL.'/'.ADMIN_PATH.'/users.php',
        'CLASS' => ''
    ]);
    $template->assign_block_vars('list.block.item', [
        'TITLE' => $langAdmin->setArrayMeanings('AD_ALL_USERS'),
        'ICON'  => file_get_contents($engine_path.'/includes/admin/ico/users.svg'),
        'LINK'  => $SITE_URL.'/'.ADMIN_PATH.'/users.php',
        'CLASS' => ''
    ]);
    $template->assign_block_vars('list.block.item', [
        'TITLE' => $langAdmin->setArrayMeanings('AD_ADD_USERS'),
        'ICON'  => file_get_contents($engine_path.'/includes/admin/ico/add_user.svg'),
        'LINK'  => $SITE_URL.'/'.ADMIN_PATH.'/user_register.php',
        'CLASS' => ''
    ]);
}

foreach ($MODULES_INSTALLED as $module_name => $module_info) {
    $dashboard_file = $engine_path.'/modules/'.$module_name.'/dashboard.php';

    if (!empty($module_info['admin_dashboard']) && file_exists($dashboard_file)) {
        $dashboard = include $dashboard_file;

        if (!empty($dashboard)) {
            $template->assign_block_vars('list.block', [
                'TITLE'   => htmlspecialchars($module_info['admin_dashboard_title']),
                'CONTENT' => $dashboard,
            ]);
        }
    }
}
