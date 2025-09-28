<?php
header("X-Accel-Buffering: no");
header("Content-Encoding: identity");
ob_implicit_flush(true);
ob_end_flush();
set_time_limit(0);

$pcgCore->testEngine();

$engine_path = dirname(__DIR__, 2);

if (!$pcgCore->getAccess('admin', 'clear_cache') || !DEVELOPER_MODE) {
  error403();
}

front_build($engine_path, true, $SITE_URL);

die();
