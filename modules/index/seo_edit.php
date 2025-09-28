<?php

$id = \PCG\Pages::initEditPage($this, 'index', 'edit', $indexModel, '?load=index&action=seo_edit&id=1');

$indexForm = new formCreator($indexModel, $template, 'index_seo', [
    'title' => [
        'title' => 'Заголовок',
    ],
], $id);


\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' SEO заголовка',
    'blocks' => [
        'Общие параметры' => [
            'FORM1'      => $indexForm->createForm(),
        ],
    ],
], $template);
