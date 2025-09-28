<?php

$this->testEngine();

$mod_path = $engine_path.'/modules/index/';

$indexModel = new dataModel($db, [
  'index_image_block'=>[
    'id' => ['type'=>'int', 'key' => 'primary'],
    'title' => ['type'=>'varchar'],
    'text' => ['type'=>'text'],
    'icon' => ['type'=>'image'],
    'image' => ['type'=>'image'],
    'order' => ['type'=>'int'],
  ],
  'index_seo'=>[
    'id' => ['type'=>'int', 'key' => 'primary'],
    'title' => ['type'=>'varchar'],
    'order' => ['type'=>'int'],
  ],

]);

$indexModel->checkStucture();

if (!defined('ADMIN_PANEL')) {}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
