<?php

$this->testEngine();

$mod_path = $engine_path.'/modules/import/';

$importModel = new dataModel($db, []);

$importModel->checkStucture();

if (!defined('ADMIN_PANEL')) {
}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
