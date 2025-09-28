<?php

function loadComponents($alias) {
    $lastSymbol = substr($alias, -1);

    if ($lastSymbol === '*') {
        $alias = substr($alias, 0, strlen($alias) - 1);
        $alias = str_replace('.', DIRECTORY_SEPARATOR, $alias);
        $dir = DIRECTORY_ROOT.DIRECTORY_SEPARATOR.$alias;

        if ($handle = opendir($dir)) {
            while (false !== ($entry = readdir($handle))) {
                if ($entry != "." && $entry != "..") {
                    require_once $dir.$entry;
                }
            }

            closedir($handle);
        }
    } else {
        $alias = str_replace('.', DIRECTORY_SEPARATOR, $alias);
        $file = DIRECTORY_ROOT.DIRECTORY_SEPARATOR.$alias.'.php';

        if (file_exists($file)) {
            require_once $file;
        }
    }
}

function getmicrotime() {
    list($usec, $sec) = explode(" ", microtime());
    return ((float) $usec + (float) $sec);
}
