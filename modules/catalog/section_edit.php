<?php

$blockGet = !empty($_GET['turn_id']) ? $_GET['turn_id'] : '';
$redirectCat = !empty($_POST['cat_section__cat_turn_id']) ? $_POST['cat_section__cat_turn_id'] : '';

$id = \PCG\Pages::initEditPage($this, 'catalog', 'edit', $catalogModel, "?load=catalog&action=section_list&&turn_id={$redirectCat}");

$blockForm = new formCreator($catalogModel, $template, 'cat_section', [
    'cat_turn_id' => [
        'title' => 'Комплекс',
        'value' => $blockGet,
    ],
    'num' => [
        'title' => 'Номер подъезда',
    ],
    'angle' => [
        'title' => 'Угол поворота компаса',
    ],
], $id);

$blockFormStreet = new formCreator($catalogModel, $template, 'cat_section', [
    'cat_street_top_id' => [
        'title' => 'Название улицы сверху',
        'addition_data' => [0 => 'Не выбрано'],
    ],
    'cat_street_right_id' => [
        'title' => 'Название улицы справа',
        'addition_data' => [0 => 'Не выбрано'],
    ],
    'cat_street_bottom_id' => [
        'title' => 'Название улицы снизу',
        'addition_data' => [0 => 'Не выбрано'],
    ],
    'cat_street_left_id' => [
        'title' => 'Название улицы слева',
        'addition_data' => [0 => 'Не выбрано'],
    ],
], $id);

$blockFormCharacteristics = new formCreator($catalogModel, $template, 'cat_section', [
  'section_characteristics' => [
    'field' => 'child',
    'title' => 'Характеристики',
    'order' => 'ASC',
    'order_field' => 'order',
    'fields' => [
        'cat_section_id' => [
            'field' => 'hidden',
        ],
        'title' => [
            'title' => 'Характеристика',
        ],
        'value' => [
            'title' => 'Значение',
        ],
        'image' => [
          'title' => 'Иконка характеристики',
        ],
        'order' => [
            'field' => 'hidden',
            'class' => 'order',
        ],
    ],
  ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' подъезда',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $blockForm->createForm(),
        ],
        'Улицы' => [
            'FORM'      => $blockFormStreet->createForm(),
        ],
        'Характеристики' => [
            'FORM'      => $blockFormCharacteristics->createForm(),
        ],
    ],
], $template, 'catalog/default_edit.tpl');

$template->assign_vars([
    'ASSOC_NAME'=>'cat_section__cat_turn_id',
]);

$nameBlock = $db->getAll(
    'SELECT `ct`.`id`,
            CONCAT(`cs`.`num`," ",`ct`.`num`) AS `title`
        FROM `cat_complex` AS `cs`
        INNER JOIN `cat_turn` AS `ct`
            ON `ct`.`cat_complex_id` = `cs`.`id`'
);

foreach ($nameBlock as $oneBlock) {
    $template->assign_block_vars('form.selectCat', [
        'ID' => $oneBlock['id'],
        'TITLE' => $oneBlock['title'],
    ]);
}
