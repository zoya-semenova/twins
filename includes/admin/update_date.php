<?php

$pcgCore->testEngine();
$gitLogLastUpdate = $engine_path.'/.git/logs/refs/remotes/cms/master';

if (is_file($gitLogLastUpdate)) {
    $file = file($gitLogLastUpdate);
    $lastPull = end($file);
    $dataArray = explode(' ', $lastPull);
    foreach ($dataArray as $data) {
        if (is_numeric($data)) {
            $updateDate = date('j.n.Y G:i', $data);
            $template->assign_var('CMS_DATE_UPDATE', 'Дата последнего обновления </br>'.$updateDate);
        }
    }
}
