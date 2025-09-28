<?php


$id = \PCG\Pages::initEditPage($this, 'progress', 'edit', $progressModel, "?load=progress&action=list");

$blockForm = new formCreator($progressModel, $template, 'progress', [
    'title' => [
        'title' => 'Заголовок альбома',
    ],
    'preview_img' => [
      'title' => 'Изображение для списка',
    ],
], $id);

/* $seoForm = new formCreator($progressModel, $template, 'progress', [
  'url' => [
      'title' => 'ЧПУ',
  ],
  'meta_title' => [
      'title' => 'Meta-title',
  ],
  'meta_description' => [
      'title' => 'Meta-description',
  ],
], $id); */

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' секции',
    'blocks' => [
        'Общие параметры' => [
            'FORM1'      => $blockForm->createForm(),
        ],
        'Изображения' => [
            'FORM2'      => $blockForm->createImageBlock(
                'progress_images',
                'progress_id',
                'progress'
            ),
        ],
/*         'SEO' => [
          'FORM1'      => $seoForm->createForm(),
        ], */
    ],
], $template);
