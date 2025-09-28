<?php

$pcgCore->testEngine();

if (!$pcgCore->getAccess('admin', 'admin')) {
    error403();
}

if (!empty($_GET) && is_array($_GET)) {
    if (!empty($_GET['id']) && !empty($_GET['table'])) {
        $db->query('DELETE FROM ?n WHERE ?n=?i', $_GET['table'], 'id', $_GET['id']);

        if(isset($_SESSION['access']['admin']['logs']) && $_SESSION['access']['admin']['logs']){
          setUserLogs('delete',array_merge(['post'=>['table'=>$_GET['table'],'id'=>$_GET['id']]]));
        }
        json(['ok'=>1]);
    }
}
