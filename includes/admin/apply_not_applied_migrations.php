<?php

$pcgCore->testEngine();

$engine_path = dirname(__FILE__);
$engine_path = rtrim($engine_path, '/').'/../..';
$engine_path = '/'.trim(realpath($engine_path), '/');

if (!$pcgCore->getAccess('admin', 'applied_migrations')) {
    error403();
}

$notAppliedMigrations = \PCG\Migrations::getNotAppliedMigrations($engine_path, $pcgCore->db);

\PCG\Migrations::applyMigrations($notAppliedMigrations, $pcgCore->db, $SITE_URL);

if (detectAjax()) {
    json();
}

redirect(trim($SITE_URL, '/').'/'.ADMIN_PATH);