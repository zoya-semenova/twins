<?php
$this->testEngine();

$canonical = $this->router->SITE_URL.$this->router->getSiteRequestPath().(!empty($_SERVER['QUERY_STRING']) ? '?'.$_SERVER['QUERY_STRING'] : '');

if (!empty($canonical)) {
    $template->assign_vars(['CANONICAL'=> $canonical]);
}
