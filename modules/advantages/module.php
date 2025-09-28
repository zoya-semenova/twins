<?php

$this->testEngine();

$mod_path = $engine_path.'/modules/advantages/';

$advantagesModel = new dataModel($db, [
    'advantages' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'title' =>['type'=>'varchar'],
        'text' =>['type'=>'text'],
        'image'=>['type'=>'image'],
        'order' => ['type' => 'int'],
    ],
]);

$advantagesModel->checkStucture();

if (!defined('ADMIN_PANEL')) {}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
