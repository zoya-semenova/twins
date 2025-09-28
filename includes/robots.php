<?php

include '../config.php';

header("Content-Type: text/plain");

if (DEVELOPER_MODE) {
    $robots = file_get_contents('robots_develop.txt');
    echo $robots;
    exit();
}

$robots = file_get_contents('../robots.txt');
echo $robots;
