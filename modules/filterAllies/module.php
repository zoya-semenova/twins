<?php

$this->testEngine();

$filterAlliesModel = new dataModel($db, [
    'filterAllies' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'title' => ['type' => 'varchar'],
        'filter_url' => ['type' => 'textarea'],

        'seo_h1'=>['type' => 'varchar'],
        'seo_text'=>['type' => 'text'],

        'meta_title' => ['type' => 'varchar'],
        'meta_description' => ['type' => 'textarea'],
    ],
]);
$filterAlliesModel->checkStucture();

$mod_path = $engine_path.'/modules/filterAllies/';

if (!defined('ADMIN_PANEL')) {
}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
