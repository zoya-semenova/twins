<?php

$this->testEngine();


if (!empty($_GET['bank_id'])) {
    $selectBread = $db->getRow('SELECT
                                `b`.`id` AS `bank_id`,
                                `b`.`title` AS `bank_title`
                                FROM `bank` AS `b`
                                WHERE `b`.`id` = ?i', $_GET['bank_id']);
    $where = $db->parse(' bank_id = ?i', $_GET['bank_id']);
} else {
    error404();
}

$mortgageModel->getList($template, [
    'title' => 'Список программ',
    'table' => 'mortgage',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'where' => $where,
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('mortgage', 'edit'), 'link' => "?load=mortgage&amp;action=mortgage_edit&bank_id={$selectBread['bank_id']}"]],
        'item' => [
            'edit' => ['access' => $this->getAccess('mortgage', 'edit'), 'link' => "?load=mortgage&amp;action=mortgage_edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('mortgage', 'edit'), 'link' => '?load=mortgage&amp;action=delete&mortgage_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать',
    'DELETE_TOOLTIP'=>'Удалить',
    'ADD_TITLE'=>'Добавить',
    'ADD_DESC'=>'Вы можете добавлять любое количество программ банков',
    'REORDER'=>'mortgage',
]);


$breadCrumbs = [
    [
        'num'=>'Банки',
        'link'=>'?load=mortgage&action=bank_list',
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
        'TITLE'=>$selectBread['bank_title'],
    ]);
}


$template->set_filenames(['module' => 'universal_list.tpl']);
