<?php
$this->testEngine();
$template->set_filenames(['module' => 'catalog/flat.tpl']);

$template->assign_block_vars('show', [
    'FLOOR_ID'=>$rule['ids'][0],
    'FLAT_ID'=>$rule['ids'][1],
]);


$select = $db->getRow('SELECT
                        `cfa`.`cat_view_id` AS `flat_view_id`,
                        `cfa`.`room` AS `flat_room`,
                        `cfa`.`num` AS `flat_num`,
                        `cfa`.`area` AS `flat_area`,
                        `cfa`.`price` AS `flat_price`,
                        `ct`.`num` AS `turn_num`
                      FROM `cat_flat` AS `cfa`
                      LEFT JOIN `cat_floor` AS `cf`
                        ON `cfa`.`cat_floor_id` = `cf`.`id`
                      LEFT JOIN `cat_section` AS `cs`
                        ON `cf`.`cat_section_id` = `cs`.`id`
                      LEFT JOIN `cat_turn` AS `ct`
                        ON `cs`.`cat_turn_id` = `ct`.`id`
                      WHERE `cfa`.`id` = ?i',$rule['ids'][1]);

$price = number_format($select['flat_price'], 0,'',' ');

if($select['flat_view_id'] == 1){
  //var_dump($select);exit();
  switch ($select['flat_room']) {
    case '0':
      $roomDesc = 'студия';
      $roomTitle = 'студия';
    break;
    case '1':
      $roomDesc = 'однокомнатная';
      $roomTitle = '1к';
    break;
    case '2':
      $roomDesc = 'двухкомнатная';
      $roomTitle = '2к';
    break;
    case '3':
      $roomDesc = 'трехкомнатная';
      $roomTitle = '3к';
    break;
    case '4':
      $roomDesc = 'четырехкомнатная';
      $roomTitle = '4к';
    break;
  }

  $metaTitle = "Квартира {$roomTitle} № {$select['flat_num']}  на Уралмаше площадью {$select['flat_area']} м²";
  $metaDesc = "В продаже квартира {$roomDesc} № {$select['flat_num']} в районе Уралмаш в Екатеринбурге стоимостью {$price} рублей. Купить квартиру в новостройке ЖК “Твинс” можно по телефону +7 (343) 363-05-00.";



}

if(!empty($metaTitle)){
  $template->assign_vars(['PAGE_TITLE' => pcg_htmlspecialchars($metaTitle)]);
}
if(!empty($metaDesc)){
  $template->assign_vars(['SITE_DESCRIPTION' => pcg_htmlspecialchars($metaDesc)]);
}


