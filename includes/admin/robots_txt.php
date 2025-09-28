<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (!$pcgCore->getAccess('admin', 'robots_txt')) {
    error403();
}

$filename = $engine_path.'/robots.txt';
$filenameRss = $engine_path.'/rss.xml';
$filename_sitemap = $engine_path.'/sitemap.xml';
$filename_yandex_m = $engine_path.'/data/content/yandex_m.txt';
$filename_metrics = $engine_path.'/data/content/metrics.txt';
$filename_theme_color = $engine_path.'/data/content/theme_color.txt';
$filename_safari_color = $engine_path.'/data/content/safari_color.txt';

$favicon = '/data/images/favicon/';
$iconOg = '/data/content/og_images/';
$politic = '/data/content/politic/';
$terms_use = '/data/content/terms_use/';

$faviconFileNamePng = 'favicon.png';
$faviconFileNameSvg = 'favicon.svg';
$politicFile = listDir($politic.'upload/');
$termFile = listDir($terms_use.'upload/');
$filesOg=listDir($iconOg.'upload/');

if ($_POST) {

    if(isset($_SESSION['access']['admin']['logs']) && $_SESSION['access']['admin']['logs']){
      setUserLogs('update',array_merge(['post'=>$_POST, 'files'=>$_FILES]), 'Опции');
    }

    file_put_contents($filename, pcg_stripslashes($_POST['text']));
    chmod($filename, 0775);

    file_put_contents($filenameRss, pcg_stripslashes($_POST['rss']));
    chmod($filenameRss, 0775);

    file_put_contents($filename_sitemap, pcg_stripslashes($_POST['sitemap']));
    chmod($filename_sitemap, 0775);

    file_put_contents($filename_yandex_m, $_POST['yandex_m']);
    chmod($filename_yandex_m, 0775);

    file_put_contents($filename_metrics, $_POST['metrics']);
    chmod($filename_metrics, 0775);

    file_put_contents($filename_theme_color, pcg_stripslashes($_POST['theme_color']));
    chmod($filename_theme_color, 0775);

    file_put_contents($filename_safari_color, pcg_stripslashes($_POST['safari_color']));
    chmod($filename_safari_color, 0775);

    if (isset($_POST['del_favicon'])) {
        delIcon($favicon, $faviconFileNamePng);
    }

    if (!empty($_FILES['favicon']) && ($_FILES['favicon']['error'] == 0)) {
        saveIcon($favicon, $faviconFileNamePng, $_FILES['favicon']);
    }

    if (isset($_POST['del_favicon_svg'])) {
        delIcon($favicon, $faviconFileNameSvg);
    }

    if (!empty($_FILES['favicon_svg']) && ($_FILES['favicon_svg']['error'] == 0)) {
        saveIcon($favicon, $faviconFileNameSvg, $_FILES['favicon_svg']);
    }

    if (isset($_POST['del_og_img'])) {
        delIcon($iconOg, $filesOg);
    }

    if (!empty($_FILES['og_img']) && ($_FILES['og_img']['error'] == 0)) {
        saveIcon($iconOg, $_FILES['og_img']['name'], $_FILES['og_img']);
    }

    if (isset($_POST['del_politic'])) {
        delIcon($politic, $politicFile);
    }

    if (!empty($_FILES['politic']) && ($_FILES['politic']['error'] == 0)) {
        saveIcon($politic, $_FILES['politic']['name'], $_FILES['politic']);
    }

    if (isset($_POST['del_terms_use'])) {
        delIcon($terms_use, $termFile);
    }

    if (!empty($_FILES['terms_use']) && ($_FILES['terms_use']['error'] == 0)) {
        saveIcon($terms_use, $_FILES['terms_use']['name'], $_FILES['terms_use']);
    }

    redirect('?');
}

$text = '';

if (file_exists($filename)) {
    $text = file_get_contents($filename);
}

$rss = '';

if (file_exists($filenameRss)) {
    $rss = file_get_contents($filenameRss);
}

$sitemap = '';

if (file_exists($filename_sitemap)) {
    $sitemap = file_get_contents($filename_sitemap);
}

$yandex_m = '';

if (file_exists($filename_yandex_m)) {
    $yandex_m = file_get_contents($filename_yandex_m);
}

$metrics = '';

if (file_exists($filename_metrics)) {
    $metrics = file_get_contents($filename_metrics);
}

$theme_color = '';

if (file_exists($filename_theme_color)) {
    $theme_color = file_get_contents($filename_theme_color);
}

$safari_color = '';

if (file_exists($filename_safari_color)) {
    $safari_color = file_get_contents($filename_safari_color);
}

$template->assign_block_vars('form', [
    'TEXT' => htmlspecialchars($text),
    'RSS' => htmlspecialchars($rss),
    'ACTION' => '?',
    'SITEMAP' => htmlspecialchars($sitemap),
    'YANDEX_METRIC' => htmlspecialchars($yandex_m),
    'METRICS' => htmlspecialchars($metrics),
    'THEME_COLOR' => htmlspecialchars($theme_color),
    'SAFARI_COLOR' => htmlspecialchars($safari_color),
    'POLITIC' => $politicFile,
    'TERM_USER' => $termFile,
]);

if (is_file($engine_path.$favicon.'upload/'.$faviconFileNamePng)) {
    $template->assign_block_vars('form.icon', [
        'SRC' => $favicon.'upload/'.$faviconFileNamePng,
    ]);
}

if (is_file($engine_path.$favicon.'upload/'.$faviconFileNameSvg)) {
    $template->assign_block_vars('form.icon_svg', [
        'SRC' => $favicon.'upload/'.$faviconFileNameSvg,
    ]);
}

if (is_file($engine_path.$iconOg.'upload/'.$filesOg)) {
    $template->assign_block_vars('form.og_img', [
        'SRC' => $iconOg.'upload/'.$filesOg,
    ]);
}

if (is_file($engine_path.$politic.'upload/'.$politicFile)) {
    $template->assign_block_vars('form.politic', [
        'SRC' => $politic.'upload/'.$politicFile,
    ]);
}

if (is_file($engine_path.$terms_use.'upload/'.$termFile)) {
    $template->assign_block_vars('form.terms_use', [
        'SRC' => $terms_use.'upload/'.$termFile,
    ]);
}
function listDir($dirname) {
    global $engine_path;

    if (!is_dir($engine_path.$dirname)) {
        return false;
    }
    $subdirs = scandir($engine_path.$dirname);

    foreach ($subdirs as $subdir) {
        if ($subdir == '.' || $subdir == '..') {
            continue;
        }
        $filepath = $engine_path.$dirname.$subdir;

        if (is_file($filepath)) {
            return $subdir;
        }
    }
}

function saveIcon($dirname, $filename, $file) {
    global $engine_path;

    if (!is_dir($engine_path.$dirname.'/upload')) {
        mkdir($engine_path.$dirname.'/upload', 0775, true);
    }

    $subdirs = scandir($engine_path.$dirname);
    foreach ($subdirs as $subdir) {
        if ($subdir == '.' || $subdir == '..' || !is_dir($engine_path.$dirname.'/'.$subdir)) {
            continue;
        }
        $filepath = $engine_path.$dirname.'/'.$subdir.'/'.$filename;

        if (is_file($filepath)) {
            unlink($filepath);
        }
    }
    move_uploaded_file($file['tmp_name'], $engine_path.$dirname.'upload/'.$filename);
}

function delIcon($dirname, $filename) {
    global $engine_path;

    if (!is_dir($engine_path.$dirname)) {
        return;
    }
    $subdirs = scandir($engine_path.$dirname);
    foreach ($subdirs as $subdir) {
        if ($subdir == '.' || $subdir == '..' || !is_dir($engine_path.$dirname.'/'.$subdir)) {
            continue;
        }
        $filepath = $engine_path.$dirname.'/'.$subdir.'/'.$filename;

        if (is_file($filepath)) {
            unlink($filepath);
        }
    }
}
