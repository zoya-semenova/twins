<?php
$this->testEngine();

$mod_path = $engine_path.'/modules/docs/';

$docsModel = new dataModel($db, [
    'docs' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'text' => ['type' => 'text'],

        'link_image' => ['type' => 'varchar'],
        'image' => ['type' => 'image'],

        'title_file' => ['type' => 'varchar'],
        'file_docs' => ['type' => 'file']
    ],
]);
$docsModel->checkStucture();

$mod_path = $engine_path.'/modules/docs/';

if (!defined('ADMIN_PANEL')) {
    $this->getRouter()->addIncludeRule("", "public/show");
}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
