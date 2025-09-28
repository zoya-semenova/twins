<?php

$id = \PCG\Pages::initEditPage($this, 'banner', 'edit', $bannerModel, '?load=banner&action=banner_edit&id=1');

$bannerForm = new formCreator($bannerModel, $template, 'banner', [
    'show' => [
      'title' => 'Показать банер',
    ],
    'title' => [
        'title' => 'Заголовок банера',
    ],
    'sub_title' => [
      'title' => 'Вспомогательный заголовок',
    ],
    'text' => [
      'title' => 'Текст',
    ],
    'button_title' => [
      'title' => 'Заголовок кнопки',
    ],
], $id);


\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' банер',
    'blocks' => [
        'Общие параметры' => [
            'FORM1'      => $bannerForm->createForm(),
        ],
    ],
], $template);
