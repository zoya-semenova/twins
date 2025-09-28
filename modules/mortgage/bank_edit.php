<?php

$id = \PCG\Pages::initEditPage($this, 'mortgage', 'edit', $mortgageModel, '?load=mortgage&action=bank_list');

$mortgageForm = new formCreator($mortgageModel, $template, 'bank', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'image' => [
        'title' => 'Логотип банка',
    ],
], $id);


\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' банка',
    'blocks' => [
        'Общие параметры' => [
            'FORM1'      => $mortgageForm->createForm(),
        ],
    ],
], $template);
