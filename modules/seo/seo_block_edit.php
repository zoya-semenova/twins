<?php

$id = \PCG\Pages::initEditPage($this, 'seo', 'edit', $seoModel, '?load=seo&action=seo_block_list');

$seoForm = new formCreator($seoModel, $template, 'seo_text_block', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'text' => [
      'title' => 'Текст',
    ],
    'image' => [
      'title' => 'Изображение',
    ],
], $id);


\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' блок с текстом',
    'blocks' => [
        'Общие параметры' => [
            'FORM1'      => $seoForm->createForm(),
        ],
    ],
], $template);
