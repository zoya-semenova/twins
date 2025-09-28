<?php

$this->testEngine();

$mod_path = $engine_path.'/modules/feedback/';

if (!defined('ADMIN_PANEL')) {
    $this->getRouter()->addIncludeRule('', 'list');
}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
