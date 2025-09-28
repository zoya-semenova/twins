<?php

$this->testEngine();

if (!empty($_GET['section_id'])) {
    $selectBread = $db->getRow('SELECT
                                `cs`.`id` AS `section_id`,
                                `cs`.`num` AS `section_num`,
                                `ct`.`id` AS `turn_id`,
                                `ct`.`num` AS `turn_num`,
                                `c`.`id` AS `complex_id`,
                                `c`.`num` AS `complex_num`
                                FROM `cat_section` AS `cs`
                                LEFT JOIN `cat_turn` AS `ct`
                                    ON `ct`.id = `cs`.`cat_turn_id`
                                LEFT JOIN `cat_complex` AS `c`
                                    ON `c`.`id` = `ct`.`cat_complex_id`
                                WHERE `cs`.`id` = ?i', $_GET['section_id']);
    $where = $db->parse(' cat_section_id = ?i', $_GET['section_id']);
} else {
    error404();
}

$catalogModel->getList($template, [
    'title' => 'Этажи',
    'table' => 'cat_floor',
    'order' => false,
    'order_field' => false,
    'data' => ['id', 'num'],
    'where' => $where,
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=floor_edit&section_id='.$_GET['section_id']]],
        'item' => [
            'edit' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=floor_edit&id={ID}'],
            'delete' => ['access' => $this->getAccess('catalog', 'delete'), 'link' => '?load=catalog&amp;action=delete&floor_id={ID}'],
            'child' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=flat_list&floor_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать этаж',
    'DELETE_TOOLTIP'=>'Удалить этаж',
    'ADD_TITLE'=>'Добавить этаж',
    'ADD_DESC'=>'Вы можете добавлять любое количество этажей',
]);

$breadCrumbs = [
    [
        'num'=>'Комплексы',
        'link'=>'?load=catalog&action=complex_list',
    ],
    [
        'num'=>$selectBread['complex_num'],
        'link'=>"?load=catalog&action=turn_list&complex_id={$selectBread['complex_id']}",
    ],
    [
        'num'=>$selectBread['turn_num'],
        'link'=>"?load=catalog&action=section_list&turn_id={$selectBread['turn_id']}",
    ],
];
foreach ($breadCrumbs as $item) {
    $template->assign_block_vars('list.breadCrumbsLink', [
        'TITLE'=>$item['num'],
        'LINK'=> $item['link'],
    ]);
}

if (!empty($breadCrumbs)) {
    $template->assign_block_vars('list.breadCrumbs', [
        'TITLE'=>"{$selectBread['section_num']} подъезд",
    ]);
}

$template->set_filenames(['module' => 'universal_list.tpl']);
