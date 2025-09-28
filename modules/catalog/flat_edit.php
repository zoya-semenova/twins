<?php

$this->testEngine();

use PCG\catalog\UploadFlatImg;

if (!$this->getAccess('catalog', 'edit')) {
    error403();
}
if(empty($_GET['floor_id']))error404();

$floorGet = !empty($_GET['floor_id']) ? $_GET['floor_id'] : '';
$redirectCat = !empty($_POST['cat_flat__cat_floor_id']) ? $_POST['cat_flat__cat_floor_id'] : '';

$selectSection = $db->getOne('SELECT `cs`.`id`
                              FROM `cat_section` AS `cs`
                              INNER JOIN `cat_floor` AS `cf`
                                ON `cf`.`cat_section_id` = `cs`.`id`
                              WHERE `cf`.`id` = ?i', $floorGet);

$where = $db->parse('cat_section_id = ?i', $selectSection);

$id = !empty($_GET['id']) && is_numeric($_GET['id']) ? $_GET['id'] : 0;

if ($_POST) {
    $id = $catalogModel->setData($_POST, $id, $_FILES);

    new UploadFlatImg($id);

    if (detectAjax()) {
        json(['id' => $id]);
    }
    redirect('?load=catalog&action=flat_list&floor_id='.$redirectCat);
}

$flatForm = new formCreator($catalogModel, $template, 'cat_flat', [
    'cat_floor_id' => [
        'title' => 'Этаж',
        'value' => $floorGet,
    ],
    'num' => [
        'title' => 'Номер квартиры',
    ],
    'cat_status_id' => [
        'title' => 'Статус',
    ],
    'cat_view_id' => [
        'title' => 'Вид помещения',
    ],
    'cat_type_id' => [
      'title' => 'Тип помещения',
      'where' => "$where",
      'addition_data' => [0 => 'Не выбрано'],
    ],
], $id);

$flatFormSpecifications = new formCreator($catalogModel, $template, 'cat_flat', [
    'area' => [
        'title' => 'Площадь',
    ],
    'price' => [
        'title' => 'Стоимость',
    ],
    'price_action' => [
        'title' => 'Акционная цена',
    ],
    'room'=>[
        'title' => 'Количество комнат',
    ],
], $id);

$flatFormImg = new formCreator($catalogModel, $template, 'cat_flat', [
    'path' => [
        'title' => 'Подсветка квартиры на плане этажа',
    ],
    'image_furniture'=>[
        'title' => 'Изображение квартиры с мебелью',
    ],
    'image_no_furniture'=>[
      'title' => 'Изображение квартиры без мебели',
    ],
], $id);

$flatFeatureForm = new formCreator($catalogModel, $template, 'cat_flat', [
    'flat_features_view' => [
        'field' => 'multiselect',
        'title' => 'Особенности',
        'order' => 'ASC',
        'order_field' => 'order',
        'fields' => [
            'cat_flat_id' => [
                'field' => 'hidden',
                'multiselect' => 'item',
            ],
            'flat_features_id' => [
                'title' => 'Особенности',
                'multiselect' => 'list',
            ],
        ],
    ],
], $id);



\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' квартиры',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $flatForm->createForm(),
        ],
        'Основные характеристики' => [
            'FORM1'      => $flatFormSpecifications->createForm(),
        ],
        'Особенности' => [
            'FORM1'      => $flatFeatureForm->createForm(),
        ],
        'Изображения' => [
            'FORM1'      => $flatFormImg->createForm(),
        ],
    ],
], $template, 'catalog/default_edit.tpl');

$template->assign_vars([
    'ASSOC_NAME'=>'cat_flat__cat_floor_id',
]);

$nameBlock = $db->getAll(
    'SELECT `cf`.`id`,
            CONCAT(`cs`.`num`," ",`ct`.`num`," Секция ",`cse`.`num`," Подъезд ",`cf`.num," этаж" ) AS `title`
        FROM `cat_complex` AS `cs`
        LEFT JOIN `cat_turn` AS `ct`
            ON `ct`.`cat_complex_id` = `cs`.`id`
        LEFT JOIN `cat_section` AS `cse`
            ON `cse`.`cat_turn_id` = `ct`.id
        INNER JOIN `cat_floor` AS `cf`
            ON `cf`.`cat_section_id` = `cse`.id'
);

foreach ($nameBlock as $oneBlock) {
    $template->assign_block_vars('form.selectCat', [
        'ID' => $oneBlock['id'],
        'TITLE' => $oneBlock['title'],
    ]);
}
