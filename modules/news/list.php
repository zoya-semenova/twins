<?php

$this->testEngine();

$newsModel->getList($template, [
    'title' => 'Новости/Акции',
    'table' => 'news',
    'order' => 'DESC',
    'order_field' => 'public_date',
    'data' => ['id', 'title', 'news_type'=>'title'],
    'join' => [
        ['news_type', 'id', 'news_type_id'],
    ],
    'actions' => [
        'list' => ['add_news' => ['access' => $this->getAccess('news', 'edit'), 'link' => "?load=news&amp;action=edit&type=1"],
            'add_action' => ['access' => $this->getAccess('news', 'edit'), 'link' => "?load=news&amp;action=edit&type=2"],
        ],
        'item' => [
            'sub_title'=>['access' => $this->getAccess('news', 'edit'), 'title'=>'news_type__title'],
            'edit' => ['access' => $this->getAccess('news', 'edit'), 'link' => "?load=news&amp;action=edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('news', 'edit'), 'link' => '?load=news&amp;action=delete&id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать новость/акцию',
    'DELETE_TOOLTIP'=>'Удалить новость/акцию',
    'ADD_NEWS_TITLE'=>'Добавить новость',
    'ADD_ACTION_TITLE'=>'Добавить акцию',
    'ADD_DESC'=>'Вы можете добавлять любое количество новостей/акций',
]);
$template->set_filenames(['module' => 'news/universal_list.tpl']);
