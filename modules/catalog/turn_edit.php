<?php

$blockGet = !empty($_GET['complex_id']) ? $_GET['complex_id'] : '';
$redirectCat = !empty($_POST['cat_turn__cat_complex_id']) ? $_POST['cat_turn__cat_complex_id'] : '';

$id = \PCG\Pages::initEditPage($this, 'catalog', 'edit', $catalogModel, "?load=catalog&action=turn_list&&complex_id={$redirectCat}");

$blockForm = new formCreator($catalogModel, $template, 'cat_turn', [
    'cat_complex_id' => [
        'title' => 'Комплекс',
        'value' => $blockGet,
    ],
    'num' => [
        'title' => 'Номер секции',
    ],
    'title' => [
      'title' => 'Полное именование секции',
    ],
    'ready' => [
        'title' => 'Срок сдачи',
    ],
   ], $id);

$blockFormImg = new formCreator($catalogModel, $template, 'cat_turn', [
    'plan_path' => [
        'title' => 'Подсветка на плане комплекса',
    ],
    'plan_desc' => [
      'title' => 'Описание вместо второстепенного визуального выбора',
    ],
], $id);


$blockCordForm = new formCreator($catalogModel, $template, 'cat_turn', [
    'image_top_left_x' => [
        'title' => 'Координаты левого верхнего угла (x)',
    ],
    'image_top_left_y' => [
        'title' => 'Координаты левого верхнего угла (y)',
    ],
    'image_bottom_right_x' => [
        'title' => 'Координаты правого нижнего угла (x)',
    ],
    'image_bottom_right_y' => [
        'title' => 'Координаты правого нижнего угла (y)',
    ],
], $id);

$crmFormImg = new formCreator($catalogModel, $template, 'cat_turn', [
  'turn_crm' => [
    'field' => 'child',
    'title' => 'МакроЦРМ',
    'order' => 'ASC',
    'order_field' => 'order',
    'fields' => [
        'cat_turn_id' => [
            'field' => 'hidden',
        ],
        'cat_view_id' => [
            'title' => 'Вид помещения',
        ],
        'crm' => [
          'title' => 'CRM id',
        ],
        'order' => [
            'field' => 'hidden',
            'class' => 'order',
        ],
    ],
  ],
], $id);



\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' секции',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $blockForm->createForm(),
        ],
        'Сдвиг изображения' => [
            'FORM'      => $blockCordForm->createForm(),
        ],
        'Изображения' => [
            'FORM'      => $blockFormImg->createForm(),
        ],
        'CRM' => [
          'FORM'=>$crmFormImg->createForm(),
        ],
    ],
], $template);
