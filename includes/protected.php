<?php

include $engine_path.'/includes/pcg.php';

$ACTION = $pcgCore->getAction();

$pcgCore->loadPlugins();
$pcgCore->makeDefaultAdminMenu();

$MODULES_INSTALLED = $pcgCore->makeModuleMenu();

include_once $engine_path.'/includes/admin/modules/section_texts_model.php';
include_once $engine_path.'/includes/admin/modules/email_model.php';

$action_filename = $engine_path.'/includes/admin/'.$ACTION.'.php';

if (file_exists($action_filename)) {
    include $action_filename;
}

$content = '';
$tpl_root = rtrim($template->root, '/\\');

if (array_key_exists('module', $template->files)) {
    $content = $template->parse('module');
}

if (!$content && file_exists($tpl_root.'/default/'.$ACTION.'.tpl')) {
    $template->set_filenames(['admin' => 'default/'.$ACTION.'.tpl']);
    $content = $template->parse('admin');
}

if (!DEVELOPER_MODE) {
    $filename_yandex_m = $engine_path.'/data/content/yandex_m.txt';

    if (!(file_exists($filename_yandex_m) && ($yandex_m = file_get_contents($filename_yandex_m)) && trim($yandex_m))) {
        $template->assign_block_vars('metric_error', []);
    }
}

$pathToLogBigImgInResources = \PCG\Files::getPathToLogBigImgs();

//Пути к фавиконкам
$pcgCore->getFaviconContent();

if (file_exists($pathToLogBigImgInResources)) {
    $pathsToImgs = file($pathToLogBigImgInResources);

    if (!empty($pathsToImgs)
    && is_array($pathsToImgs)) {
        $template->assign_block_vars('big_imgs_in_resources_error', []);
        foreach ($pathsToImgs as $onePath) {
            $template->assign_block_vars('big_imgs_in_resources_error.img', [
                'PATH' => $onePath,
            ]);
        }
    }
}

if ($pcgCore->getAccess('admin', 'applied_migrations')) {
    //если есть непримененные миграции
    $notAppliedMigrations = \PCG\Migrations::getNotAppliedMigrations($engine_path, $pcgCore->db);

    if (!empty($notAppliedMigrations)) {
        // то показать кнопку (применить все непримененные миграции)
        if(DEVELOPER_MODE){
            include_once $engine_path.'/includes/admin/apply_not_applied_migrations.php';
        }else{
            $template->assign_block_vars('not_applied_migrations_exists', [
                'LINK_APPLY' => trim($SITE_URL, '/').'/'.ADMIN_PATH.'/apply_not_applied_migrations.php',
            ]);
            foreach ($notAppliedMigrations as $oneMigration) {
                $template->assign_block_vars('not_applied_migrations_exists.one_migration', [
                    'NAME' => $oneMigration['title'],
                ]);
            }
        }
    }
}

if ($pcgCore->getAccess('admin', 'clear_cache')&& $pcgCore->getAccess('admin', 'cache_or_build')) {
  $template->assign_vars(['CMS_FRONT_BUILD'=>'__disabled']);
}

if (array_key_exists('page', $template->files)) {
    $template->assign_vars(['CONTENT' => $content]);
    $template->assign_block_vars('section_content', ['TEXT' => $content]);
    $template->pparse('page');
} elseif (file_exists($tpl_root.'/page.tpl')) {
    $template->set_filenames(['page' => 'page.tpl']);
    $template->assign_block_vars('section_content', ['CONTENT' => $content]);
    $template->pparse('page');
}

if (DEVELOPER_MODE) {
    echo(getmicrotime() - $start);
}
