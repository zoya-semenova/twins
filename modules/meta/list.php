<?php

$this->testEngine();

if (!empty($_GET['section_id'])) {
    $selectBread = $db->getRow('SELECT 
                                `c`.`id` AS `section_id`, 
                                `c`.`title` AS `section_title`
                                FROM `cat_section_meta` AS `c`
                                WHERE `c`.`id` = ?i', $_GET['section_id']);
    $where = $db->parse(' cat_section_id = ?i', $_GET['section_id']);
} else {
    error404();
}

$metaModel->getList($template, [
    'title' => 'Мета данные',
    'table' => 'cat_filter_meta',
    'order' => false,
    'order_field' => false,
    'data' => ['id', 'title'],
    'where' => $where,
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('meta', 'edit'), 'link' => '?load=meta&amp;action=edit&section_id='.$_GET['section_id']]],
        'item' => [
            'edit' => ['access' => $this->getAccess('meta', 'edit'), 'link' => '?load=meta&amp;action=edit&id={ID}'],
            'delete' => ['access' => $this->getAccess('meta', 'edit'), 'link' => '?load=meta&amp;action=delete&id={ID}'],
        ],
    ],
]);

$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать мета данные',
    'DELETE_TOOLTIP'=>'Удалить мета данные',
    'ADD_TITLE'=>'Добавить мета данные',
    'ADD_DESC'=>'Вы можете добавлять любое количество ссылок с мета данными',
]);

$breadCrumbs = [
    [
        'num'=>'Разделы',
        'link'=>'?load=meta&action=section_list',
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
        'TITLE'=>$selectBread['section_title'],
    ]);
}

$template->set_filenames(['module' => 'universal_list.tpl']);
