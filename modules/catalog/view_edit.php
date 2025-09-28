<?php

$id = \PCG\Pages::initEditPage($this, 'catalog', 'edit', $catalogModel, '?load=catalog&action=view_list');

$blockCartForm = new formCreator($catalogModel, $template, 'cat_view', [
    'block_title' => [
        'title' => 'Заголовок для карточки',
    ],
    'block_link' => [
      'title' => 'Произвольная ссылка',
    ],
    'block_text' => [
        'title' => 'Текст для карточки',
    ],
    'block_empty_flat_text' => [
        'title' => 'Текст если проданы помещения',
    ],
    'block_image' => [
        'title' => 'Изображение для карточки',
    ],
], $id);

$blockForm = new formCreator($catalogModel, $template, 'cat_view', [
    'title' => [
        'title' => 'Заголовок',
        'readonly'=>true

    ],
    'name' => [
        'title' => 'Латинское именование',
        'readonly'=>true
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' вида помещения',
    'blocks' => [
        'Карточки типов' => [
            'FORM'      => $blockCartForm->createForm(),
        ],
        'Общие параметры' => [
            'FORM'      => $blockForm->createForm(),
        ],
    ],
], $template);
