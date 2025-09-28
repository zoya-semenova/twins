<?php

$id = \PCG\Pages::initEditPage($this, 'mortgage', 'edit', $mortgageModel, '?load=mortgage&action=conditions_list');

$mortgageForm = new formCreator($mortgageModel, $template, 'conditions', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'desc' => [
        'title' => 'Описание',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' условий',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $mortgageForm->createForm(),
        ],
    ],
], $template);
