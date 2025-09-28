<?php

$pcgCore->testEngine();

$engine_path = dirname(__FILE__);
$engine_path = rtrim($engine_path, '/').'/../..';
$engine_path = '/'.trim(realpath($engine_path), '/');

if (!$pcgCore->getAccess('admin', 'clear_cache')) {
    error403();
}

$pcgCore->updateCache();

if (detectAjax()) {
    json(['ok'=>'1']);
}

redirect(trim($SITE_URL, '/').'/'.ADMIN_PATH);
