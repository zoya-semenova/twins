<?php

$templates = [
    'pages' => [
        'title'=> 'Шаблоны страниц',
        'template'=> [
            'page.tpl' => ['title' => 'Общий шаблон страниц'],
        ],
    ],
    'heads' => [
        'title' => 'Хедеры',
        'template' => [
            'head.tpl' => ['title' => 'Хедер по умолчанию'],
            //'superhead.tpl' => array('title' => 'Хедер по призванию')
        ],
    ],
    'footers'=> [
        'title'=> 'Подвалы',
        'template' => [
            'footer.tpl' => ['title' => 'Подвал по умолчанию'],
            //'superfooter.tpl' => array('title' => 'Футер по призванию')
        ],
    ],
    'errors'=> [
        'title'=> 'Страницы ошибок',
        'template' => [
            'errors/403.tpl' => ['title' => '403 Доступ запрещен'],
            'errors/404.tpl' => ['title' => '404 Страница не найдена'],
        ],
    ],
];
