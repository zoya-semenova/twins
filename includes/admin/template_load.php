<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (!$pcgCore->getAccess('admin', 'templates')) {
    error403();
}

if (empty($_GET['template'])) {
    error404();
}

$tpl_path = $engine_path.'/template/'.$_GET['template'];

if (!file_exists($tpl_path)) {
    error404();
}

$str = file_get_contents($tpl_path);

/* $txt = '';
  for ($i = 0; $i < ceil(strlen($str)/255); $i++)
  {
  $txt .= iconv('UTF-8', 'WINDOWS-1251', substr($str, $i*255, 255));
  } */
echo $str;
exit();
