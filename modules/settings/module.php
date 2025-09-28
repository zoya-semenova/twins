<?php
$this->testEngine();

$mod_path = $engine_path.'/modules/settings/';

if (!defined('ADMIN_PANEL')) {
    $this->getRouter()->addIncludeRule('api/links', 'api/links');
}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
