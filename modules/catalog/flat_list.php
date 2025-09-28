<?php

$this->testEngine();

if (!empty($_GET['floor_id'])) {
    $selectBread = $db->getRow('SELECT
                    `t`.`id` AS `turn_id`,
                    `t`.`num` AS `turn_num`,
                    `c`.`num` AS `complex_num`,
                    `c`.`id` AS `complex_id`,
                    `cs`.`num` AS `section_num`,
                    `cs`.`id` AS `section_id`,
                    `cf`.`id` AS `floor_id`,
                    `cf`.`num` AS `floor_num`
                FROM `cat_turn` AS `t`
                LEFT JOIN `cat_complex` AS `c`
                    ON `c`.`id` = `cat_complex_id`
                LEFT JOIN `cat_section` AS `cs`
                    ON `t`.`id` = `cs`.`cat_turn_id`
                LEFT JOIN `cat_floor` AS `cf`
                    ON `cs`.`id` = `cf`.`cat_section_id`
                WHERE `cf`.`id` = ?i', $_GET['floor_id']);
    $where = $db->parse(' cat_floor_id = ?i', $_GET['floor_id']);
} else {
    $where = '';
}

$flats = $db->getAll('SELECT
                        `cf`.`id`,`cf`.`num`,
                        `cf`.`price`,`cf`.`area`,
                        `cf`.`room`,
                        `cf`.`cat_status_id` AS `status_id`,
                        `cf`.`cat_view_id` AS `view_id`
                        FROM `cat_flat` AS `cf`
                        WHERE ?p
                        ORDER BY `cf`.`order`, CAST(`cf`.`num` AS SIGNED) ', $where);
$statuses = $db->getAll('SELECT `title`,`id` FROM `cat_status`');
$views = $db->getAll('SELECT `title`,`id` FROM `cat_view`');

$template->assign_block_vars('list', [
    'TITLE'=>'Квартиры',
   // 'ADD_FLAT'=>'?load=catalog&amp;action=copy_floor&amp;floor_id='.$_GET['floor_id'],
]);

if ($this->getAccess('catalog', 'edit')) {
    $template->assign_block_vars('list.add', [
        'LINK'=>'?load=catalog&amp;action=flat_edit&amp;floor_id='.$_GET['floor_id'],
    ]);
}

$chess =  $db->getOne('SELECT `id` FROM `cat_chess_empty_flat` WHERE `cat_floor_id` = ?i', $_GET['floor_id']);
if ($this->getAccess('catalog', 'edit')) {
    $chessId = empty($chess) ? '' : "&amp;id={$chess}";
    $template->assign_block_vars('list.chess', [
        'LINK'=>'?load=catalog&amp;action=chess_empty_edit'.$chessId.'&amp;floor_id='.$_GET['floor_id'],
    ]);
}

foreach ($flats as $oneFlat) {
    $template->assign_block_vars('list.item', [
        'ID'=>$oneFlat['id'],
        'NUM'=>$oneFlat['num'],
        'PRICE'=>$oneFlat['price'],
        'AREA'=>$oneFlat['area'],
        'ROOM' =>$oneFlat['room'],
    ]);
    $template->assign_block_vars('list.item.status', []);
    $template->assign_block_vars('list.item.view', []);
    $template->assign_block_vars('list.item.room', []);
    foreach ($statuses as $oneStatus) {
        $template->assign_block_vars('list.item.status.option', [
            'VALUE'=>$oneStatus['id'],
            'TITLE'=>$oneStatus['title'],
        ]);

        if ($oneStatus['id']==$oneFlat['status_id']) {
            $template->assign_block_vars('list.item.status.option.selected', []);
        } else {
            $template->assign_block_vars('list.item.status.option.unselected', []);
        }
    }
    foreach ($views as $oneView) {
        $template->assign_block_vars('list.item.view.option', [
            'VALUE'=>$oneView['id'],
            'TITLE'=>$oneView['title'],
        ]);

        if ($oneView['id']==$oneFlat['view_id']) {
            $template->assign_block_vars('list.item.view.option.selected', []);
        } else {
            $template->assign_block_vars('list.item.view.option.unselected', []);
        }
    }

    if ($this->getAccess('catalog', 'edit')) {
        $template->assign_block_vars('list.item.edit', [
            'LINK'=>'?load=catalog&amp;action=flat_edit&id='.$oneFlat['id'].'&amp;floor_id='.$_GET['floor_id'],
        ]);
    }

    if ($this->getAccess('catalog', 'delete')) {
        $template->assign_block_vars('list.item.delete', [
            'LINK'=>'?load=catalog&amp;action=delete&flat_id='.$oneFlat['id'],
        ]);
    }
}

$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать квартиру',
    'DELETE_TOOLTIP'=>'Удалить квартиру',
    'ADD_TITLE'=>'Добавить квартиру',
    'ADD_DESC'=>'Вы можете добавлять любое количество квартир',
    'REORDER'=>'flat',
]);

$breadCrumbs = [
    [
        'num'=>'Комплексы',
        'link'=>'?load=catalog&action=complex_list',
    ],
    [
        'num'=>$selectBread['complex_num'],
        'link'=>"?load=catalog&action=turn_list&complex_id={$selectBread['complex_id']}",
    ],
    [
        'num'=>$selectBread['turn_num'],
        'link'=>"?load=catalog&action=section_list&turn_id={$selectBread['turn_id']}",
    ],
    [
        'num'=>"Секция {$selectBread['section_num']}",
        'link'=>"?load=catalog&action=floor_list&section_id={$selectBread['section_id']}",
    ],
];
foreach ($breadCrumbs as $item) {
    $template->assign_block_vars('list.breadCrumbsLink', [
        'TITLE'=>$item['num'],
        'LINK'=> $item['link'],
    ]);
}

if (!empty($breadCrumbs)) {
    $template->assign_block_vars('list.breadCrumbs', [
        'TITLE'=>"{$selectBread['floor_num']} этаж",
    ]);
}

$template->set_filenames(['module' => 'catalog/flat_list.tpl']);
