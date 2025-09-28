<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (!$pcgCore->getAccess('admin', 'templates')) {
    error403();
}

if (empty($_GET['folder'])) {
    error404();
}

$tpl_path = $engine_path.'/template/config.php';

if (!file_exists($tpl_path)) {
    error404();
}

$templates = [];
include $tpl_path;

$folder = explode('/', $_GET['folder']);

$val = '';
foreach ($folder as $name) {
    $val .= '[\''.$name.'\'][\'templates\']';
}
$val = '$filenames = $templates'.$val.';';

eval($val);

$template->set_filenames(['admin' => 'default/templates.tpl']);

if (is_array($filenames)) {
    foreach ($filenames as $filename => $data) {
        if (empty($data['title'])) {
            $data['title'] = $filename;
        }
        $template->assign_block_vars('fileitem', [
            'FILENAME' => htmlspecialchars($filename),
            'TITLE' => htmlspecialchars($data['title']),
            'FILENAME_JS' => htmlspecialchars(addcslashes($filename, '\\\'')),
            'FOLDERNAME_JS' => htmlspecialchars(addcslashes(trim($_GET['folder'], '/\\').'/'.$filename, '\\\'')),
        ]);

        if (!empty($data['templates'])) {
            $template->assign_block_vars('fileitem.folder', []);
        } else {
            $template->assign_block_vars('fileitem.file', []);
        }
    }
}

$template->pparse('admin');
exit();
