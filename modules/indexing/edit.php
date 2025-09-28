<?php

$id = \PCG\Pages::initEditPage($this, 'indexing', 'edit', $indexingModel, '?load=indexing&action=list');

$indexingForm = new formCreator($indexingModel, $template, 'indexing', [
    'url' => [
        'title' => 'URL',
        'hint' => 'Относительный URL страницы сайта для отправки на индексацию'
    ],

], $id);

$indexingPlaceForm = new formCreator($indexingModel, $template, 'indexing', [
  'indexing_view' => [
      'field' => 'multiselect',
      'title' => 'Проиндексированные площадки',
      'order' => 'ASC',
      'order_field' => 'order',
      'fields' => [
          'indexing_id' => [
              'field' => 'hidden',
              'multiselect' => 'item',
          ],
          'indexing_place_id' => [
              'title' => 'Площадки',
              'multiselect' => 'list',
          ],
      ],
  ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' страницы для индексации',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $indexingForm->createForm(),
        ],
        'Площадки индексации' => [
          'FORM'      => $indexingPlaceForm->createForm(),
        ],
    ],
], $template);
