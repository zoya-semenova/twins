<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (empty($_GET['load'])) {
    error404();
}

$filename = $engine_path.'/modules/'.pcg_stripslashes($_GET['load']).'/module.php';

if (!file_exists($filename)) {
    error404();
}

$pcgCore->loadModule(pcg_stripslashes($_GET['load']));

if (!array_key_exists('module', $template->files)) {
    $template_filename = pcg_stripslashes($_GET['load']).'/module.tpl';
    $checkfilename = $engine_path.'/template/admin/'.$template_filename;

    if (file_exists($checkfilename)) {
        $template->set_filenames(['module' => $template_filename]);
    } else {
        $template_filename = pcg_stripslashes($_GET['load']).'.tpl';
        $checkfilename = $engine_path.'/template/admin/'.$template_filename;

        if (file_exists($checkfilename)) {
            $template->set_filenames(['module' => $template_filename]);
        } else {
            $template_filename = '../'.pcg_stripslashes($_GET['load']).'.tpl';
            $checkfilename = $engine_path.'/template/admin/'.$template_filename;

            if (file_exists($checkfilename)) {
                $template->set_filenames(['module' => $template_filename]);
            }
        }
    }
}
