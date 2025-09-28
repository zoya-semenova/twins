<?php

$this->testEngine();

if (!empty($_GET['cat_id'])) {
  $selectCat = $db->getRow('SELECT `id`, `title` FROM `cat_infrastructure` WHERE `id` = ?i', $_GET['cat_id']);
  $where = $db->parse(' `cat_infrastructure_id` = ?i', $_GET['cat_id']);
}else{
  error404();
}

$infrastructureModel->getList($template, [
    'title' => 'Объекты инфраструктуры',
    'table' => 'infrastructure_object',
    'order' => false,
    'order_field' => false,
    'data' => ['id', 'title'],
    'where'=> $where,
    'actions' => [
        'list' => ['add' => [
            'access' => $this->getAccess('infrastructure', 'edit'),
            'link' => "?load=infrastructure&amp;action=item_edit&cat_id={$_GET['cat_id']}", ]],
        'item' => [
            'edit' => [
                'access' => $this->getAccess('infrastructure', 'edit'),
                'link' => "?load=infrastructure&amp;action=item_edit&id={ID}&cat_id={$_GET['cat_id']}", ],
            'delete' => ['access' => $this->getAccess('infrastructure', 'edit'), 'link' => '?load=infrastructure&amp;action=delete&item_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать объект',
    'DELETE_TOOLTIP'=>'Удалить объект',
    'ADD_TITLE'=>'Добавить объект',
    'ADD_DESC'=>'Вы можете добавлять любое количество объектов',
]);

$breadCrumbs = [
  [
      'num'=>'Категории инфраструктуры',
      'link'=>'?load=infrastructure&action=cat_list',
  ],
];
foreach ($breadCrumbs as $item) {
  $template->assign_block_vars('list.breadCrumbsLink', [
      'TITLE'=>$item['num'],
      'LINK'=> $item['link'],
  ]);
}

if (!empty($breadCrumbs) && !empty($selectCat)) {
  $template->assign_block_vars('list.breadCrumbs', [
      'TITLE'=>$selectCat['title'],
  ]);
}

$template->set_filenames(['module' => 'universal_list.tpl']);
