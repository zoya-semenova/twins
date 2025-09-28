<?php

$this->testEngine();

$seoModel->getList($template, [
    'title' => 'SEO текст для фильтров',
    'table' => 'seo_text_block',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('seo', 'edit'), 'link' => "?load=seo&amp;action=seo_block_edit"]],
        'item' => [
            'edit' => ['access' => $this->getAccess('seo', 'edit'), 'link' => "?load=seo&amp;action=seo_block_edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('seo', 'edit'), 'link' => '?load=seo&amp;action=delete&seo_block_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать блок с текстом',
    'DELETE_TOOLTIP'=>'Удалить блок с текстом',
    'ADD_TITLE'=>'Добавить блок с текстом',
    'ADD_DESC'=>'Вы можете добавлять любое количество блоков',
    'REORDER'=>'seo_image_block',
]);

$template->set_filenames(['module' => 'universal_list.tpl']);
