<?php

$this->testEngine();
$template->set_filenames(['module' => 'catalog/filters.tpl']);
$template->assign_vars(['CANONICAL' => $this->router->SITE_URL.$this->router->getSiteRequestPath()]);

parse_str($_SERVER['QUERY_STRING'], $siteArray);

$dbArray = $db->getAll('SELECT * FROM `filterAllies`');

if($dbArray && !empty($siteArray)){
  foreach($dbArray AS $dbData){
    parse_str($dbData['filter_url'], $twoArray);
    if(isset($metaTitle)){
      break;
    }
    foreach($siteArray AS $key=>$value){
      if(isset($twoArray[$key]) && is_array($twoArray[$key])){
        $test = array_uintersect($value, $twoArray[$key], 'strcasecmp');
        if(!(count($test) == count($twoArray[$key]) && count($value) == count($twoArray[$key]))){
          unset($metaTitle,$metaDesc);
          break;
        }else{
          $metaTitle = $dbData['meta_title'];
          $metaDesc = $dbData['meta_description'];
          $canonical = $dbData['filter_url'];
        }
      }
    }


  }
}

if(!empty($canonical)){
  $template->assign_vars(['CANONICAL' => $this->router->SITE_URL.$this->router->getSiteRequestPath().'?'.$canonical]);
}
if(!empty($metaTitle)){
  $template->assign_vars(['PAGE_TITLE' => pcg_htmlspecialchars($metaTitle)]);
}
if(!empty($metaDesc)){
  $template->assign_vars(['SITE_DESCRIPTION' => pcg_htmlspecialchars($metaDesc)]);
}
