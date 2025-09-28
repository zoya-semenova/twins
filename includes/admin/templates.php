<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (!$pcgCore->getAccess('admin', 'templates')) {
    error403();
}

$template->assign_block_vars('form', ['ACTION' => '?']);

$templates = [];
$tpl_config = $engine_path.'/template/config.php';

if (file_exists($tpl_config)) {
    include $tpl_config;
    foreach ($templates as $filename => $data) {
        if (empty($data['title'])) {
            $data['title'] = $filename;
        }
        $template->assign_block_vars('form.item', [
            'FILENAME'    => htmlspecialchars($filename),
            'TITLE'       => htmlspecialchars($data['title']),
            'FILENAME_JS' => htmlspecialchars(addcslashes($filename, '\\\'')),
        ]);

        if (!empty($data['templates'])) {
            $template->assign_block_vars('form.item.folder', []);
        } else {
            $template->assign_block_vars('form.item.file', []);
        }
    }
}
