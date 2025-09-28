<?php

if(empty($_GET['floor_id'])) error404();
$floorGet =  $_GET['floor_id'];

$id = \PCG\Pages::initEditPage($this, 'catalog', 'edit', $catalogModel, '?load=catalog&action=flat_list&floor_id='.$floorGet);

$chessForm = new formCreator($catalogModel, $template, 'cat_chess_empty_flat', [
    'cat_floor_id' => [
        'title' => 'ID этажа (Это не надо трогать)',
        'value' => $floorGet,
    ],
], $id);

$chessFormEmpty = new formCreator($catalogModel, $template, 'cat_chess_empty_flat', [
    'cat_empty_flat' => [
        'field' => 'child',
        'title' => 'Добавление пустых квартир:',
        'order' => 'ASC',
        'order_field' => 'order',
        'fields' => [
            'cat_chess_empty_flat_id' => [
                'field' => 'hidden',
            ],
            'flat_num' => [
                'title' => 'Номер квартиры',
            ],
            'empty_flat' => [
                'title' => 'Количество пустых ячеек в шахматке (Слева)',
                'hint' => 'Количество пустых квартир которые будут выводиться после данной квартиры',
            ],
            'empty_flat_right' => [
                'title' => 'Количество пустых ячеек в шахматке (Справа)',
                'hint' => 'Количество пустых квартир которые будут выводиться до данной квартиры',
            ],
            'order' => [
                'field' => 'hidden',
                'class' => 'order',
            ],
        ],
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' пустот в шахматке для этажа',
    'blocks' => [

        'Пустоты' => [
            'FORM'      => $chessFormEmpty->createForm(),
        ],
        'Не трогать' => [
            'FORM'      => $chessForm->createForm(),
        ],
    ],
], $template);
