<?php

$id = \PCG\Pages::initEditPage($this, 'infrastructure', 'edit', $infrastructureModel, '?load=infrastructure&action=cat_list');

$catInfrastructureForm = new formCreator($infrastructureModel, $template, 'cat_infrastructure', [
    'title' => [
        'title' => 'Заголовок категории инфраструктуры',
    ],
    'image' => [
        'title' => 'Иконка категории',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' категории инфраструктуры',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $catInfrastructureForm->createForm(),
        ],
    ],
], $template);
