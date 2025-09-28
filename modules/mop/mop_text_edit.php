<?php

$id = \PCG\Pages::initEditPage( $this,'mop','edit',$mopModel,"?load=mop&action=mop_text_edit&id=1");

$typesForm = new formCreator($mopModel, $template, 'mop_text', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'text' => [
        'title' => 'Описание',
    ],
], $id);

$typesImagesForm = new formCreator($mopModel, $template, 'mop_text', [
  'mop_text_images' => [
      'field' => 'child',
      'title' => 'Изображения:',
      'order' => 'ASC',
      'order_field' => 'order',
      'fields' => [
          'mop_text_id' => [
              'field' => 'hidden',
          ],
          'title' => [
              'title' => 'Описание',
          ],
          'image' => [
              'title' => 'Изображение',
          ],
          'order' => [
              'field' => 'hidden',
              'class' => 'order',
          ],
      ],
  ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' холлы',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $typesForm->createForm(),
        ],
        'Изображения' => [
          'FORM'      => $typesImagesForm->createForm(),
      ],
    ],
], $template);
