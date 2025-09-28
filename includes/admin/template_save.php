<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (!$pcgCore->getAccess('admin', 'templates')) {
    error403();
}

if (empty($_POST['template'])) {
    error404();
}

$txt = pcg_stripslashes($_POST['data']);

$filename = $engine_path.'/template/'.stripslashes($_POST['template']);

if (!file_exists($filename)) {
    error404();
}

if (file_put_contents($filename, $txt) !== false) {
    chmod($filename, 0777);
    echo 'saved';
    exit();
}

    error500();
