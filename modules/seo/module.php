<?php

$this->testEngine();

$mod_path = $engine_path.'/modules/seo/';

$seoModel = new dataModel($db, [
  'seo_text_block'=>[
    'id' => ['type'=>'int', 'key' => 'primary'],
    'title' => ['type'=>'varchar'],
    'text' => ['type'=>'text'],
    'image' => ['type'=>'image'],
    'order' => ['type'=>'int'],
  ],

]);

$seoModel->checkStucture();

if (!defined('ADMIN_PANEL')) {}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
