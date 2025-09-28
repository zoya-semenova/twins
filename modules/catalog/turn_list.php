<?php

$this->testEngine();

if (!empty($_GET['complex_id'])) {
    $selectBread = $db->getRow('SELECT
                                `c`.`id` AS `complex_id`,
                                `c`.`num` AS `complex_num`
                                FROM `cat_complex` AS `c`
                                WHERE `c`.`id` = ?i', $_GET['complex_id']);
    $where = $db->parse(' cat_complex_id = ?i', $_GET['complex_id']);
} else {
    error404();
}

$catalogModel->getList($template, [
    'title' => 'Секция',
    'table' => 'cat_turn',
    'order' => false,
    'order_field' => false,
    'data' => ['id', 'num'],
    'where' => $where,
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=turn_edit&complex_id='.$_GET['complex_id']]],
        'item' => [
            'edit' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=turn_edit&id={ID}'],
            'delete' => ['access' => $this->getAccess('catalog', 'delete'), 'link' => '?load=catalog&amp;action=delete&turn_id={ID}'],
            'child' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=section_list&turn_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать секцию',
    'DELETE_TOOLTIP'=>'Удалить секцию',
    'ADD_TITLE'=>'Добавить секцию',
    'ADD_DESC'=>'Вы можете добавлять любое количество секций',
    'CHILD_TOOLTIP'=>'Подъезд',
]);

$breadCrumbs = [
    [
        'num'=>'Комплексы',
        'link'=>'?load=catalog&action=complex_list',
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
        'TITLE'=>$selectBread['complex_num'],
    ]);
}

$template->set_filenames(['module' => 'universal_list.tpl']);
