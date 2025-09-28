<?php
$this->testEngine();
header("X-Accel-Buffering: no");
header("Content-Encoding: identity");
header("Access-Control-Allow-Origin: *");
ob_implicit_flush(true);
if (ob_get_contents()){
  ob_end_flush();
}
set_time_limit(0);

$engine_path = dirname(__DIR__, 3);

front_build($engine_path, true, $GLOBALS['SITE_URL']);

die();

