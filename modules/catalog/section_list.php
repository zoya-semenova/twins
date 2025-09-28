<?php

$this->testEngine();

if (!empty($_GET['turn_id'])) {
    $selectBread = $db->getRow('SELECT
                                `ct`.`id` AS `turn_id`,
                                `ct`.`num` AS `turn_num`,
                                `c`.`id` AS `complex_id`,
                                `c`.`num` AS `complex_num`
                                FROM `cat_turn` AS `ct`
                                LEFT JOIN `cat_complex` AS `c`
                                    ON `c`.`id` = `ct`.`cat_complex_id`
                                WHERE `ct`.`id` = ?i', $_GET['turn_id']);
    $where = $db->parse(' cat_turn_id = ?i', $_GET['turn_id']);
} else {
    error404();
}

$catalogModel->getList($template, [
    'title' => 'Подъезд',
    'table' => 'cat_section',
    'order' => false,
    'order_field' => false,
    'data' => ['id', 'num'],
    'where' => $where,
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=section_edit&turn_id='.$_GET['turn_id']]],
        'item' => [
            'edit' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=section_edit&id={ID}'],
            'delete' => ['access' => $this->getAccess('catalog', 'delete'), 'link' => '?load=catalog&amp;action=delete&section_id={ID}'],
            'docs' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=type_list&section_id={ID}'],
            'child' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=floor_list&section_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать подъезд',
    'DELETE_TOOLTIP'=>'Удалить подъезд',
    'ADD_TITLE'=>'Добавить подъезд',
    'ADD_DESC'=>'Вы можете добавлять любое количество подъездов',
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
];
foreach ($breadCrumbs as $item) {
    $template->assign_block_vars('list.breadCrumbsLink', [
        'TITLE'=>$item['num'],
        'LINK'=> $item['link'],
    ]);
}

if (!empty($breadCrumbs)) {
    $template->assign_block_vars('list.breadCrumbs', [
        'TITLE'=>$selectBread['turn_num'],
    ]);
}

$template->set_filenames(['module' => 'universal_list.tpl']);
