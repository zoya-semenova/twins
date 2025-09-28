<?php
$this->testEngine();

$redirects = $db->getAll('SELECT
                        `r`.`id`,
                        `r`.`request`,
                        `r`.`redirect`,
                        `r`.`order`
                        FROM `redirect` AS `r`
                        ORDER BY `r`.`order`');

$template->assign_block_vars('list', [
    'TITLE'=>'Редиректы',
    //'ADD_FLAT'=>'?load=redirect&amp;action=copy_floor&amp;floor_id='.$_GET['floor_id'],
]);

if ($this->getAccess('redirect', 'edit')) {
    $template->assign_block_vars('list.add', [
        'LINK'=>'?load=redirect&amp;action=edit',
    ]);
    $template->assign_block_vars('list.import', [
        'LINK'=>'?load=redirect&amp;action=import',
    ]);
}

foreach ($redirects as $oneRedirect) {
    $template->assign_block_vars('list.item', [
        'ID'=>$oneRedirect['id'],
        'REQUEST'=>htmlspecialchars($oneRedirect['request']),
        'REDIRECT'=>htmlspecialchars($oneRedirect['redirect']),
        'ORDER' => $oneRedirect['order'],
    ]);

    if ($this->getAccess('redirect', 'edit')) {
        $template->assign_block_vars('list.item.edit', [
            'LINK'=>'?load=redirect&amp;action=edit&id='.$oneRedirect['id'],
        ]);
    }

    if ($this->getAccess('redirect', 'edit')) {
        $template->assign_block_vars('list.item.delete', [
            'LINK'=>'?load=redirect&amp;action=delete&id='.$oneRedirect['id'],
        ]);
    }
}

$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать редирект',
    'DELETE_TOOLTIP'=>'Удалить редирект',
    'ADD_TITLE'=>'Добавить редирект',
    'IMPORT_TITLE'=>'Загрузить из файла',
    'ADD_DESC'=>'Вы можете добавлять любое количество редиректов',
    'REORDER' => 'redirects'
]);

$template->set_filenames(['module' => 'redirect/list.tpl']);
