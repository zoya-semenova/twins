<?php
$this->testEngine();

$mod_path = $engine_path.'/modules/media/';

$mediaModel = new dataModel($db, [
    'media' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'media_platform_id' => ['type'=>'int', 'assoc' => [
            'table' => 'media_platform',
            'field' => 'id',
            'title' => 'title',
        ]],
        'date' => ['type' => 'date'],
        'title' => ['type' => 'varchar'],
        'link' => ['type' => 'textarea'],
        'preview_image' => ['type' => 'image'],
        'order' => ['type' => 'int'],
    ],
    'media_platform'=>[
        'id' => ['type' => 'int', 'key' => 'primary'],
        'title' => ['type' => 'varchar'],
    ]
]);
$mediaModel->checkStucture();

$mod_path = $engine_path.'/modules/media/';

if (!defined('ADMIN_PANEL')) {}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
