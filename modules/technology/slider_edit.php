<?php

$id = \PCG\Pages::initEditPage($this, 'technology', 'edit', $technologyModel, '?load=technology&action=slider_list');

$technologyForm = new formCreator($technologyModel, $template, 'technology_slider', [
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
            'FORM1'      => $technologyForm->createForm(),
        ],
    ],
], $template);
