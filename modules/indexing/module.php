<?php

$this->testEngine();

$indexingModel = new dataModel($db, [
    'indexing'=>[
        'id' => ['type'=>'int', 'key' => 'primary'],
        'url'=>['type'=>'varchar'],
        'order' => ['type' => 'int'],
    ],
    'indexing_place' => [
      'id' => ['type' => 'int', 'key' => 'primary'],
      'title' => ['type' => 'varchar'],
      'type' => ['type' => 'varchar'],
    ],
    'indexing_view' => [
        'id' => ['type'=>'int', 'key' => 'primary'],
        'indexing_id' => ['type'=>'int', 'assoc' => [
            'table' => 'indexing',
            'field' => 'id',
            'title' => 'url',
        ]],
        'indexing_place_id' => ['type'=>'int', 'assoc' => [
            'table' => 'indexing_place',
            'field' => 'id',
            'title' => 'title',
        ]],
        'order' => ['type'=>'int'],
    ],
]);
$indexingModel->checkStucture();

$mod_path = $engine_path.'/modules/indexing/';

if (!defined('ADMIN_PANEL')) {
}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
