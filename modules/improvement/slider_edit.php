<?php

$id = \PCG\Pages::initEditPage($this, 'improvement', 'edit', $improvementModel, '?load=improvement&action=slider_list');

$improvementForm = new formCreator($improvementModel, $template, 'improvement_slider', [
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
            'FORM1'      => $improvementForm->createForm(),
        ],
    ],
], $template);
