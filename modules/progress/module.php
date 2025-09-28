<?php

$this->testEngine();

$progressModel = new dataModel($db, [
    'progress' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'title' => ['type' => 'varchar'],
        'preview_img' => ['type' => 'image'],

        'url' => ['type' => 'varchar'],
        'meta_title' => ['type' => 'varchar'],
        'meta_description' => ['type' => 'textarea'],
        'order' => ['type' => 'int'],
    ],
    'progress_images' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'order' => ['type' => 'int'],
        'progress_id' => [
            'type' => 'int',
            'assoc' => [
                'table' => 'progress',
                'field' => 'id',
                'title' => 'title',
            ],
        ],
    ],
]);

$progressModel->checkStucture();

$mod_path = $engine_path.'/modules/progress/';

if (!defined('ADMIN_PANEL')) {
  $this->getRouter()->addIncludeRule("", "public/list");
}
$rule = $this->getRouter()->getRule($mod_path);

include $rule['action'];
