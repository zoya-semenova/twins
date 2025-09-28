<?php

$pcgCore->testEngine();

$template->assign_block_vars('macrocrm', []);

$objs =  file($engine_path.'/data/complexInfo.txt');
foreach ($objs as $house) {
    $template->assign_block_vars('macrocrm.object', [
        'TEXT'=>$house,
    ]);
}

$selectSiteFlat = $db->getAll('SELECT
                              `cc`.`id` AS `complex_id`,
                              `cc`.`num` AS `complex_num`,
                              `ct`.`id` AS `turn_id`,
                              `ct`.`num` AS `turn_num`,
                              `tc`.`crm` AS `turn_crm_id`,
                              `cs`.`id` AS `section_id`,
                              `cs`.`num` AS `section_num`,
                              `cf`.`id` AS `floor_id`,
                              `cf`.`num` AS `floor_num`,
                              `cfl`.`id` AS `flat_id`,
                              `cfl`.`num` AS `flat_num`,
                              `cfl`.`crm` AS `flat_crm`,
                              `cv`.`crm` AS `flat_view_crm`,
                              `cv`.`title` AS `flat_view_title`

                              FROM `cat_complex` AS `cc`
                              LEFT JOIN `cat_turn` AS `ct`
                                ON `ct`.`cat_complex_id` = `cc`.`id`
                              LEFT JOIN `cat_section` AS `cs`
                                ON `cs`.`cat_turn_id` = `ct`.`id`
                              LEFT JOIN `cat_floor` AS `cf`
                                ON `cf`.`cat_section_id` = `cs`.`id`
                              INNER JOIN `cat_flat` AS `cfl`
                                ON `cfl`.`cat_floor_id` = `cf`.`id`
                              LEFT JOIN `cat_view` AS `cv`
                                ON `cv`.`id` = `cfl`.`cat_view_id`
                              LEFT JOIN `turn_crm` AS `tc`
                                ON `tc`.`cat_turn_id` = `ct`.`id` AND `cv`.`id` = `tc`.`cat_view_id`
                              GROUP BY `cfl`.`id`');

$selectCrmFlat = $db->getAll('SELECT * FROM `crm_flat`');

$emptyCrm = [];
foreach($selectCrmFlat AS $crmFlat){
  foreach($selectSiteFlat AS $siteFlat){
    if(empty($siteFlat['flat_crm'])){
      $emptyCrm[$siteFlat['flat_id']] = "{$siteFlat['complex_num']}, {$siteFlat['turn_num']}, Секция:{$siteFlat['section_num']}, Этаж:{$siteFlat['floor_num']} {$siteFlat['flat_view_title']}:{$siteFlat['flat_num']}";
    }
  }

}

foreach ($emptyCrm as $empty) {
  $template->assign_block_vars('macrocrm.no_crm', [
      'TEXT'=>$empty,
  ]);
}

$template->set_filenames(['dash' => 'catalog/dashboard.tpl']); //для tpl лежащей тут ./templates/admin/dashboard.tpl
//Логика формирования и отправки переменных в блок под названием, например, dashboard.
return $template->parse('dash');
