<?php

use PCG\Files;
use PCG\Folders;

define('IN_ENGINE', true);
$engine_path = '.';
include $engine_path.'/includes/pcg.php';

$extentions = [
    'jpg' => 'jpeg',
    'jpeg' => 'jpeg',
    'png' => 'png',
    'svg' => 'svg+xml',
    'webp' => 'webp',
    'avif' => 'avif'
];

if (strpos($_SERVER['REQUEST_URI'], '/data/images/') !== false) {
    define('PATH', '/data/images/');
} elseif (strpos($_SERVER['REQUEST_URI'], '/data/files/') !== false) {
    define('PATH', '/data/files/');
} else {
    error404();
}

$filepath = urldecode(substr($_SERVER['REQUEST_URI'], strlen(PATH)));
$filepath = explode('?', $filepath);
$filepath = $filepath[0];

$filepath = explode('/', $filepath);

if (count($filepath) < 3) {
    error404();
}
$table = (PATH == '/data/images/') ? array_shift($filepath).'/' : '';
$size = array_shift($filepath);
$filename = implode('/', $filepath);

$filepath_original = $engine_path.PATH.$table.'upload/'.$filename;

if (file_exists($filepath_original)) {
    $filename_new = $engine_path.PATH.$table.$size.'/'.$filename; //echo $filename_new;exit;
    $dirname = dirname($filename_new);
    if (!file_exists($dirname)) {
        mkdir($dirname, 0776, true);
    }


    if($size == Files::FORMAT_DIR){
        Folders::copyFolder($filepath_original, $filename_new);
        if(file_exists($filename_new)){
            convertWebp($filename_new);
            convertImage($filename_new, "{$filename_new}.avif");
        }

    }elseif($size != Files::FORMAT_DIR){

        $sizes = explode('_', $size);
        $mode_width = is_numeric($sizes[0]) ? $sizes[0] : '100';
        $mode_height = is_numeric($sizes[1]) ? $sizes[1] : (is_numeric($sizes[0]) ? $sizes[0] : '100');
    
        resizeImage($filepath_original, $filename_new, $mode_width, $mode_height); 
    }
    

    $info = new SplFileInfo($filename_new);
    $ext = $extentions[$info->getExtension()];


    redirect('/'.$filename_new);

    header('Content-length: '.filesize($filename_new));
    header('Content-type: image/'.$ext);
    readfile($filename_new);
    exit();
}

error404();
