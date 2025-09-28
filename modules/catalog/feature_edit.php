<?php

$id = \PCG\Pages::initEditPage($this, 'catalog', 'edit', $catalogModel, '?load=catalog&action=feature_list');

$dataTextForm = new formCreator($catalogModel, $template, 'flat_features', [
    'title' => [
        'title' => 'Заголовок',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' особенностей',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $dataTextForm->createForm(),
        ],
    ],
], $template);
