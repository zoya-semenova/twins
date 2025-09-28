<?php

$this->testEngine();

$mod_path = $engine_path.'/modules/banner/';

$bannerModel = new dataModel($db, [
    'banner' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'show' =>['type'=>'yesno', 'default'=>'n'],
        'title' =>['type'=>'varchar'],
        'sub_title' =>['type'=>'varchar'],
        'text' =>['type'=>'textarea'],
        'button_title' => ['type' => 'varchar'],
        'order' => ['type'=>'int'],
    ],
]);

$bannerModel->checkStucture();

if (!defined('ADMIN_PANEL')) {}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
