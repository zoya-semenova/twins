<?php
$this->testEngine();

$mod_path = $engine_path.'/modules/redirect/';
include_once $mod_path.'function/function.php';

$selectRedirect = function ($request) use ($db){
    return $db->getRow("SELECT `r`.* FROM `redirect` AS `r`
WHERE `r`.`request`= ?s ORDER BY `order`", $request);
};
$request = prepareUrl($_SERVER['REQUEST_URI']);
$decodeRequest = urldecode($request);

if (!($redirect = $selectRedirect($request))) {
    $redirect = $selectRedirect($decodeRequest);
}

if (!$redirect) {
    $matchRedirect = function ($request, $selectRequest){
        $selectRequest = preg_quote($selectRequest);
        $selectRequest = str_replace('/', '\/', $selectRequest);
        $selectRequest = str_replace('\*', '.*', $selectRequest);
        return preg_match("/^".$selectRequest."\/?$/", $request);
    };
    $select = $db->getAll("SELECT `r`.* FROM `redirect` AS `r` ORDER BY `order`");
    foreach ($select as $selectRedirect) {
        if (!$matchRedirect($request, $selectRedirect['request']) &&
            !$matchRedirect($decodeRequest, $selectRedirect['request'])) {
            continue;
        }
        $redirect = $selectRedirect;
        break;
    }
}

if ($redirect){
    redirect($redirect['redirect'], true);
}