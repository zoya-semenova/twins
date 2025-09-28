<?php

use PCG\Folders;

$this->testEngine();

$template->set_filenames(['module' => 'import/import.tpl']);

$selectSelect = $db->getAll('   SELECT cc.`id` AS `complex_id`, cc.`num` AS complex_title,
                                        ct.`id` AS turn_id, ct.num AS turn_title
                                FROM `cat_complex` AS cc
                                INNER JOIN `cat_turn` AS ct ON cc.`id` = ct.`cat_complex_id`');
foreach($selectSelect AS $select){
    $template->assign_block_vars('select_item', array(
        'ID'=> $select['turn_id'],
        'TITLE'=> $select['turn_title'],
    ));
    $template->assign_block_vars('select_item.unselect', array());
}

if ($_POST) {
    $pathFromFile = $engine_path."/data/excel/import/";

    if (!empty($_FILES) && is_array($_FILES['excel'])) {

      $selectFlat = $db->getInd('flat_num', 'SELECT
                            `ct`.`id` AS `turn_id`,
                            `ct`.`num` AS `turn_num`,
                            `cs`.`id` AS `section_id`,
                            `cs`.`num` AS `section_num`,
                            `cf`.`id` AS `floor_id`,
                            `cf`.`num` AS `floor_num`,
                            `cfl`.`id` AS `flat_id`,
                            `cfl`.`num` AS `flat_num`,
                            `cfl`.`room` AS `flat_room`,
                            `cfl`.`area` AS `flat_area`,
                            `cfl`.`price` AS `flat_price`,
                            `cfl`.`cat_status_id` AS `flat_status`,
                            `cv`.`title` AS `view_title`
                            FROM `cat_complex` AS `cc`
                            LEFT JOIN `cat_turn` AS `ct`
                              ON `ct`.`cat_complex_id` = `cc`.`id`
                            LEFT JOIN `cat_section` AS `cs`
                              ON `cs`.`cat_turn_id` = `ct`.`id`
                            LEFT JOIN `cat_floor` AS `cf`
                              ON `cf`.`cat_section_id` = `cs`.`id`
                            LEFT JOIN `cat_flat` AS `cfl`
                              ON `cfl`.`cat_floor_id` = `cf`.`id`
                            LEFT JOIN `cat_view` AS `cv`
                              ON `cv`.`id` = `cfl`.`cat_view_id`
                            WHERE `ct`.`id` = ?i', $_POST['turn']);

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
            $floor = 0;
            for ($row = 2; $row <= $cells->getHighestRow(); $row++) {
                $floorData = ($cells->get('B'.$row)) ? $cells->get('B'.$row)->getValue() : '';
                $floor = !empty($floorData) ? $floorData : $floor;

                $num = ($cells->get('C'.$row)) ? $cells->get('C'.$row)->getValue() : '';
                $room = ($cells->get('D'.$row)) ? $cells->get('D'.$row)->getValue() : '';
                $area =  ($cells->get('E'.$row)) ? $cells->get('E'.$row)->getValue() : '';

                $price = ($cells->get('F'.$row)) ? $cells->get('F'.$row)->getValue() : '';
                $price = preg_replace("/[^0-9]/", "", $price);


                $status = ($cells->get('G'.$row)) ? $cells->get('G'.$row)->getValue() : '';
                switch ($status) {
                    case 1:
                        $status = 1;
                    break;
                    case 2:
                        $status = 3;
                    break;
                    case 3:
                        $status = 2;
                    break;
                    default:
                        $status = 2;
                    break;
                }

                $area = preg_replace('/\,/', '.', $area, 1);

                if (preg_match('/[a-z]/', $num)) {
                    $num = preg_replace('/a/', 'а', $num, 1);
                }

                if (!empty($num)) {
                    $rez[$num] = [
                        'num'=>$num,
                        'floor'=>$floor,
                        'room'=>$room,
                        'area'=>$area,
                        'price'=>$price,
                        'status'=>$status,
                    ];
                }
            }

            $countFlat = 0;
            $falseData = [];

            foreach ($rez as $flat) {
                if (!empty($selectFlat[$flat['num']])
                    && $selectFlat[$flat['num']]['flat_room'] == $flat['room']
                    && $selectFlat[$flat['num']]['floor_num'] == $flat['floor']) {
                    $countFlat++;
                    $db->query(
                        'UPDATE `cat_flat`
                                    SET `area`=?s,
                                        `price`=?s,
                                        `cat_status_id`=?i
                                    WHERE `id`=?i',
                        $flat['area'],
                        $flat['price'],
                        $flat['status'],
                        $selectFlat[$flat['num']]['flat_id']
                    );

                } else {
                    if (!empty($selectFlat[$flat['num']]['flat_room'])
                        && $selectFlat[$flat['num']]['flat_room'] != $flat['room']) {
                        $falseData[$flat['num']]['false_room'] = $selectFlat[$flat['num']]['flat_room'];
                    }

                    if (!empty($selectFlat[$flat['num']]['floor_num'])
                        && $selectFlat[$flat['num']]['floor_num'] != $flat['floor']) {
                        $falseData[$flat['num']]['false_floor'] = $selectFlat[$flat['num']]['floor_num'];
                    }

                    $falseData[$flat['num']]['flat'] = $flat;
                }
            }
            json(['flat_update'=>$countFlat, 'fileFlat'=>array_values($falseData)]);
        } else {
            json(['error'=>'Неверный формат файла.']);
        }

        json(['ok'=>1]);
    }
}
