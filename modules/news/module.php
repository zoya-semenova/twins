<?php
$this->testEngine();

$mod_path = $engine_path.'/modules/news/';

$newsModel = new dataModel($db, [
    'news' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'news_type_id' => ['type'=>'int', 'assoc' => [
            'table' => 'news_type',
            'field' => 'id',
            'title' => 'title',
        ]],
        'public_date' => ['type' => 'date'],
        'end_date' => ['type' => 'date'],
        'title' => ['type' => 'varchar'],
        'text' => ['type' => 'text'],
        'image' => ['type' => 'image'],
        'preview_image' => ['type' => 'image'],
        'meta_title' => ['type' => 'varchar'],
        'meta_description' => ['type' => 'textarea'],
        'url' => ['type' => 'varchar'],
        'order' => ['type' => 'int'],
    ],

    'news_type' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'title' => ['type' => 'varchar'],
        'type' => ['type' => 'varchar'],
        'order' => ['type' => 'int'],
    ],
]);
$newsModel->checkStucture();

$mod_path = $engine_path.'/modules/news/';

if (!defined('ADMIN_PANEL')) {
    $this->getRouter()->addIncludeRule("", "public/list");
    $this->getRouter()->addIncludeRule("?s", "news:url:id", "public/show");
}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
