<?php

$id = \PCG\Pages::initEditPage($this, 'filterAllies', 'edit', $filterAlliesModel, '?load=filterAllies&action=filter_list');

$dataTextForm = new formCreator($filterAlliesModel, $template, 'filterAllies', [
    'title' => [
        'title' => 'Заголовок подборки',
    ],
    'filter_url' => [
        'title' => 'Гет-параметры',
        'hint' => 'Пример (area[0]=43.38&area[1]=86.23&floor[0]=2&floor[1]=16&price[0]=2137520&price[1]=6056300&room[0]=2)',
    ],
], $id);

$filterSeoForm = new formCreator($filterAlliesModel, $template, 'filterAllies', [
    'seo_h1' => [
        'title' => 'H1',
    ],
    'seo_text' => [
        'title' => 'seo текст',
    ],
], $id);

$filterAlliesSeoForm = new formCreator($filterAlliesModel, $template, 'filterAllies', [
    'meta_title' => [
        'title' => 'Meta-title',
    ],
    'meta_description' => [
        'title' => 'Meta-description',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' подборки',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $dataTextForm->createForm(),
        ],
        'SEO текст' => [
            'FORM' => $filterSeoForm->createForm(),
        ],
        'SEO' => [
            'FORM' => $filterAlliesSeoForm->createForm(),
        ],
    ],
], $template);
