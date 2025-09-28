<?php

$this->testEngine();

$metaModel = new dataModel($db, [
    'cat_filter_meta' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'title' => ['type' => 'varchar'],
        'cat_section_id' => array(  'type'=>'int',
            'assoc' => array('table' => 'cat_section_meta',
                'field' => 'id',
                'title' => 'title'
            )),
        'link' => ['type' => 'varchar'],
        'meta_title' => ['type' => 'varchar'],
        'meta_description' => ['type' => 'textarea'],
    ],
    'cat_section_meta' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'title' => ['type' => 'varchar'],
        'url' => ['type' => 'varchar'],
    ]
]);
$metaModel->checkStucture();

$mod_path = $engine_path.'/modules/meta/';

if (!defined('ADMIN_PANEL')) {}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
