<?php

$blockGet = !empty($_GET['section_id']) ? $_GET['section_id'] : '';
$redirectCat = !empty($_POST['cat_floor__cat_section_id']) ? $_POST['cat_floor__cat_section_id'] : '';

$id = \PCG\Pages::initEditPage($this, 'catalog', 'edit', $catalogModel, "?load=catalog&action=floor_list&&section_id={$redirectCat}");

$blockForm = new formCreator($catalogModel, $template, 'cat_floor', [
    'cat_section_id' => [
        'title' => 'Секции',
        'value' => $blockGet,
    ],
    'num' => [
        'title' => 'Номер этажа',
    ],
], $id);

$blockFormImg = new formCreator($catalogModel, $template, 'cat_floor', [
    'visual_path' => [
        'title' => 'Подсветка этажа на визуальном выборе',
    ],
    'plan_path' => [
        'title' => 'Подсветка этажа на второстепенном визуальном выборе',
    ],
    'view_box' => [
        'title' => 'ViewBox для изображения этажа на визуальном выборе квартиры',
    ],
    'image' => [
        'title' => 'Изображение этажа на визуальном выборе квартиры',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' этажа',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $blockForm->createForm(),
        ],
        'Изображение' => [
            'FORM'      => $blockFormImg->createForm(),
        ],
    ],
], $template, 'catalog/default_edit.tpl');

$template->assign_vars([
    'ASSOC_NAME'=>'cat_floor__cat_section_id',
]);

$nameBlock = $db->getAll(
    'SELECT `cs`.`id`,
            CONCAT(`cc`.`num`," ",`ct`.`num`, " Секция ", `cs`.`num`, " Подъезд") AS `title`
        FROM `cat_complex` AS `cc`
        INNER JOIN `cat_turn` AS `ct`
            ON `ct`.`cat_complex_id` = `cc`.`id`
        LEFT JOIN `cat_section` AS `cs`
            ON `cs`.`cat_turn_id` = `ct`.`id`'
);
foreach ($nameBlock as $oneBlock) {
    $template->assign_block_vars('form.selectCat', [
        'ID' => $oneBlock['id'],
        'TITLE' => $oneBlock['title'],
    ]);
}
