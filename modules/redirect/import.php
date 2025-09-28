<?php

use PCG\Folders;

$this->testEngine();

$template->set_filenames(['module' => 'redirect/import.tpl']);

if ($_POST) {
    $pathFromFile = $engine_path."/data/excel/import/";

    if (!empty($_FILES) && is_array($_FILES['excel'])) {
        $selectRedirect = $db->getInd('request', 'SELECT 
                            `id`, 
                            `request`, 
                            `redirect`
                        FROM `redirect`');

        if (is_dir($pathFromFile)) {
            Folders::deleteDir($pathFromFile);
        }

        Folders::createFolder($pathFromFile);

        if (!empty($_FILES['excel']['tmp_name'])) {
            move_uploaded_file($_FILES['excel']['tmp_name'], $pathFromFile.$_FILES['excel']['name']);
        }
        $info = new \SplFileInfo($_FILES['excel']['name']);
        $format = $info->getExtension();

        if (file_exists($pathFromFile.$_FILES['excel']['name']) && $format == 'xlsx') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            $spreadsheet = $reader->load($pathFromFile.$_FILES['excel']['name']);

            $worksheet = $spreadsheet->getActiveSheet();
            $cells = $worksheet->getCellCollection();
            $rez = [];
            $falseData = [];
            for ($row = 2; $row <= $cells->getHighestRow(); $row++) {
                $request = ($cells->get('A'.$row)) ? $cells->get('A'.$row)->getValue() : '';
                $redirect = ($cells->get('B'.$row)) ? $cells->get('B'.$row)->getValue() : '';

                if (!empty($request) && !empty($redirect)) {
                    $rez[$request] = [
                        'request' => prepareUrl($request),
                        'redirect' => prepareUrl($redirect),
                    ];
                }
                else {
                    $falseData[] = [
                        'request' => $request,
                        'redirect' => $redirect
                    ];
                }
            }

            $updateRedirect = 0;
            $createRedirect = 0;
            foreach ($rez as $redirect) {
                if (!empty($selectRedirect[$redirect['request']])) {
                    $db->query(
                        'UPDATE `redirect` 
                                    SET `redirect`=?s
                                    WHERE `id`=?i',
                        $redirect['redirect'],
                        $selectRedirect[$redirect['request']]['id']
                    );
                    $updateRedirect++;
                } else {
                    $db->query(
                        'INSERT INTO `redirect` 
         SET `request`=?s, `redirect`=?s',
                        $redirect['request'],
                        $redirect['redirect']
                    );
                    $createRedirect++;
                }
            }
            json(['redirect_update'=>$updateRedirect, 'redirect_create'=>$createRedirect, 'false_data' => $falseData]);
        } else {
            json(['error'=>'Неверный формат файла.']);
        }

        json(['ok'=>1]);
    }
}
