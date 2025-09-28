<?php
$this->testEngine();

$template->set_filenames(['module' => 'catalog/floor.tpl']);

$select = $db->getRow('SELECT
                        `cfa`.`cat_view_id` AS `flat_view_id`,
                        `cf`.`num` AS `floor_num`,
                        `ct`.`num` AS `turn_num`
                      FROM `cat_flat` AS `cfa`
                      LEFT JOIN `cat_floor` AS `cf`
                        ON `cfa`.`cat_floor_id` = `cf`.`id`
                      LEFT JOIN `cat_section` AS `cs`
                        ON `cf`.`cat_section_id` = `cs`.`id`
                      LEFT JOIN `cat_turn` AS `ct`
                        ON `cs`.`cat_turn_id` = `ct`.`id`
                      WHERE `cf`.`id` = ?i',$rule['ids'][0]);


if($select['flat_view_id'] == 1){

$metaTitle = "Выбрать квартиру на {$select['floor_num']} этаже в {$select['turn_num']} секции ЖК «Твинс»»";
$metaDesc = "Выбор квартиры по планировке, площади и цене на {$select['floor_num']} этаже ЖК «Твинс» в {$select['turn_num']} секции";
}

if(!empty($metaTitle)){
$template->assign_vars(['PAGE_TITLE' => pcg_htmlspecialchars($metaTitle)]);
}
if(!empty($metaDesc)){
$template->assign_vars(['SITE_DESCRIPTION' => pcg_htmlspecialchars($metaDesc)]);
}
