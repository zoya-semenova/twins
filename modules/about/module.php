<?php

$this->testEngine();

$mod_path = $engine_path.'/modules/about/';

$aboutModel = new dataModel($db, [
    'about' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'title' =>['type'=>'varchar'],
        'text' =>['type'=>'text'],
        'image' => ['type' => 'image'],
        'order' => ['type'=>'int'],
    ],
]);

$aboutModel->checkStucture();

if (!defined('ADMIN_PANEL')) {
    $this->getRouter()->addIncludeRule('', 'public/show');
}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
