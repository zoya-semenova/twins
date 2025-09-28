<?php

$this->testEngine();

$template->set_filenames(['module' => 'import/export.tpl']);
$pathFromFile = "/template/import/";
$pathToFile = "/data/excel/export/";
if (is_dir($pathToFile)) {
    \PCG\Folders::deleteDir($engine_path.$pathToFile);
}
\PCG\Folders::createFolder($engine_path.$pathToFile);

if ($_POST && $_POST['export'] == 'ok') {
    $select = $db->getAll('SELECT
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
                              ON `cv`.`id` = `cfl`.`cat_view_id`');


    $flats = [];
    foreach ($select as $item) {
        $flats[$item['turn_id']]['num'] = $item['turn_num'];
        $flats[$item['turn_id']]['sections'][$item['section_id']]['num'] = $item['section_num'];
        $flats[$item['turn_id']]['sections'][$item['section_id']]['floors'][$item['floor_id']]['num'] = $item['floor_num'];
        $flats[$item['turn_id']]['sections'][$item['section_id']]['floors'][$item['floor_id']]['flats'][$item['flat_id']] = [
            'num' => $item['flat_num'],
            'price' => $item['flat_price'],
            'area' => $item['flat_area'],
            'room' => $item['flat_room'],
            'status' => $item['flat_status'],
            'view' => $item['view_title']
        ];
    }

    $links = [];
    foreach ($flats as $turn) {
        $prevFloor = $prevSection = 0;
        $countSection = $countFloor = $countFlat = 0;
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = $reader->load($engine_path.$pathFromFile.'template.xlsx');
        //Создаем экземпляр класса электронной таблицы
        //$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        //Получаем текущий активный лист
        $sheet = $spreadsheet->getActiveSheet();
        foreach ($turn['sections'] as $indexSection => $section) {
            foreach ($section['floors'] as $indexFloor => $floor) {
                foreach ($floor['flats'] as $indexFlat => $flat) {
                    $row = $countFlat + 2;
                    $sheet->setCellValue('C'.$row, $flat['num']);
                    $sheet->setCellValue('D'.$row, $flat['room']);
                    $area = preg_replace('/\./', ',', $flat['area'], 1);
                    $sheet->setCellValue('E'.$row, $area);
                    $sheet->setCellValue('F'.$row, number_format($flat['price'], 0, '', ' ').' ₽');
                    switch ($flat['status']) {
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
                    $sheet->setCellValue('G'.$row, $status);
                    $sheet->setCellValue('H'.$row, $flat['view']);
                    $countFlat++;
                }
                $sheet->mergeCells('B'.($prevFloor+2).':B'.($countFlat+1));
                $sheet->setCellValue('B'.($prevFloor+2), $floor['num']);
                $prevFloor = $countFlat;
            }
            $sheet->mergeCells('A'.($prevSection+2).':A'.($countFlat+1));
            $sheet->setCellValue('A'.($prevSection+2), $section['num']);
            $prevSection = $countFlat;
        }
        $sheet
            ->getStyle('A2:H'.($countFlat+1))
            ->getAlignment()
            ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet
            ->getStyle('A2:H'.($countFlat+1))
            ->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getColumnDimension('G')->setAutoSize(true);
        $sheet->getStyle('A2:A'.($countFlat+1))->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('7fffd4');
        $sheet->getStyle('A2:A'.($countFlat+1))->getFont()->setSize(36);
        $sheet->getStyle('B2:B'.($countFlat+1))->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('808080');
        $sheet->getStyle('B2:B'.($countFlat+1))->getFont()->setSize(18);
        $sheet->getStyle('F2:F'.($countFlat+1))->getFont()->setBold( true );
        $sheet->getColumnDimension('F')->setAutoSize(false);
        $sheet->getColumnDimension('F')->setWidth(20);
        $sheet->getColumnDimension('E')->setAutoSize(true);
        $sheet->getColumnDimension('H')->setAutoSize(true);
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];
        $sheet->getStyle('B2:B'.$countFlat)->applyFromArray($styleArray);
        $sheet->getStyle('A2:A'.$countFlat)->applyFromArray($styleArray);
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $name = str_replace(' ', '_', 'Жилой Комплекс «Твинс», очередь '.$turn['num'].' '.date('d-m-Y H:i:s'));
        //Прописываем полный путь до папки и указываем имя файла
        $writer->save($engine_path.$pathToFile.$name.'.xlsx');
        $links[] = $pathToFile.$name.'.xlsx';
    }

    json(['status' => 'success', 'data' => $links]);
}
