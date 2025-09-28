<?php

$id = \PCG\Pages::initEditPage($this, 'infrastructure', 'edit', $infrastructureModel, '?load=infrastructure&action=slider_list');

$infrastructureForm = new formCreator($infrastructureModel, $template, 'infrastructure_slider', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'image' => [
      'title' => 'Изображение',
    ],
], $id);


\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' слайд',
    'blocks' => [
        'Общие параметры' => [
            'FORM1'      => $infrastructureForm->createForm(),
        ],
    ],
], $template);
