<?php

use PCG\Files;
use PCG\Folders;
use PCG\Instruct;

$pcgCore->testEngine();

if (!empty($_POST['instruct']) && $_POST['instruct'] == 'ok') {
    $pathFromInstruct = $engine_path.Instruct::PATH_DIR;

    if (!is_dir($pathFromInstruct)) {
        Folders::createFolder($pathFromInstruct);
    }
    $dataInstruct = json_encode($_POST);

    $fileName = Instruct::fileName($_POST['module_path']);
    Files::writeInFile($pathFromInstruct.$fileName, $dataInstruct);

    json(['ok'=>1]);
}
error404();
