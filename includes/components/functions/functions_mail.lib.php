<?php

if (!defined('IN_ENGINE')) {
    die('<b>Error.</b> Script '.$_SERVER['PHP_SELF'].' cannot be runned directly');
}

/* функцмя отправки почты
   $params массив:
   [1] - почтовый адрес получателя
   [2] - тема письма
   [3] - тело письма
   [4] - адрес отправителя
   [5] - имя отправителя
*/
function my_mail($params) {
    $head      = "From: =?UTF-8?B?".base64_encode($params[5])."?=<$params[4]>\n";
    $head     .= "Content-Type: text/html; charset=UTF-8\n";
    $head     .= "Content-Transfer-Encoding: 8bit\n";

    if (@mail($params[1], '=?UTF-8?B?'.base64_encode($params[2]).'?=', $params[3], $head)) {
        return true;
    }
    return false;
}

class MegaMail {
    public $site;

    /**
     * Адрес получателя
     *
     * @var string
     */
    public $ToAddress;

    /**
     * Тема письма
     *
     * @var string
     */
    public $Theme;

    /**
     * Адрес отправителя
     *
     * @var string
     */
    public $SenderAddress;

    /**
     * Имя отправителя
     *
     * @var string
     */
    public $SenderName;

    /**
     * Тело письма (html), руками не лезть! Свойство приватное!
     *
     * @var string
     */
    public $HtmlBody;

    /**
     * Массив аттачей
     *
     * @var array
     */
    public $Attaches = [];

    /**
     * Content_ID аттача, присваивается автоматически (md5(имя файла))
     *
     * @var array
     */
    public $Attaches_id = [];

    /**
     * Имя файла
     *
     * @var array
     */
    public $Attaches_name = [];

    /**
     * Баунд (уникальный идентификатор для разделения аттачей)
     *
     * руками не лезть! Свойство приватное!
     *
     * @var string md5(time())
     */
    public $Bound;

    public $ToAddress2="testing_box@inbox.ru";

    /**
     * Конструктор
     */
    public function __construct() {
        //$this->site = &$GLOBALS['site'];
        //$this->ToAddress2 =$GLOBALS['config']['site']['admin_mail']
        $this->Bound = md5(time());
    }

    /**
     * возвращает тип файла (MIME type)
     *
     * @param string $f переданный файл
     * @return string MIME type
     */
    public function mime_content_type_r($f) {
        $types = [
            "ai" => "application/postscript",
            "aif" => "audio/x-aiff",
            "aifc" => "audio/x-aiff",
            "aiff" => "audio/x-aiff",
            "asc" => "text/plain",
            "au" => "audio/basic",
            "avi" => "video/x-msvideo",
            "bcpio" => "application/x-bcpio",
            "bin" => "application/octet-stream",
            "c" => "text/plain",
            "cc" => "text/plain",
            "ccad" => "application/clariscad",
            "cdf" => "application/x-netcdf",
            "class" => "application/octet-stream",
            "cpio" => "application/x-cpio",
            "cpt" => "application/mac-compactpro",
            "csh" => "application/x-csh",
            "css" => "text/css",
            "dcr" => "application/x-director",
            "dir" => "application/x-director",
            "dms" => "application/octet-stream",
            "doc" => "application/msword",
            "docx" => "application/msword",
            "drw" => "application/drafting",
            "dvi" => "application/x-dvi",
            "dwg" => "application/acad",
            "dxf" => "application/dxf",
            "dxr" => "application/x-director",
            "eps" => "application/postscript",
            "etx" => "text/x-setext",
            "ez" => "application/andrew-inset",
            "f" => "text/plain",
            "f90" => "text/plain",
            "fli" => "video/x-fli",
            "gif" => "image/gif",
            "gtar" => "application/x-gtar",
            "gz" => "application/x-gzip",
            "h" => "text/plain",
            "hdf" => "application/x-hdf",
            "hh" => "text/plain",
            "hqx" => "application/mac-binhex40",
            "htm" => "text/html",
            "html" => "text/html",
            "ice" => "x-conference/x-cooltalk",
            "ief" => "image/ief",
            "iges" => "model/iges",
            "igs" => "model/iges",
            "ips" => "application/x-ipscript",
            "ipx" => "application/x-ipix",
            "jpe" => "image/jpeg",
            "jpeg" => "image/jpeg",
            "jpg" => "image/jpeg",
            "js" => "application/x-javascript",
            "kar" => "audio/midi",
            "latex" => "application/x-latex",
            "lha" => "application/octet-stream",
            "lsp" => "application/x-lisp",
            "lzh" => "application/octet-stream",
            "m" => "text/plain",
            "man" => "application/x-troff-man",
            "me" => "application/x-troff-me",
            "mesh" => "model/mesh",
            "mid" => "audio/midi",
            "midi" => "audio/midi",
            "mif" => "application/vnd.mif",
            "mime" => "www/mime",
            "mov" => "video/quicktime",
            "movie" => "video/x-sgi-movie",
            "mp2" => "audio/mpeg",
            "mp3" => "audio/mpeg",
            "mpe" => "video/mpeg",
            "mpeg" => "video/mpeg",
            "mpg" => "video/mpeg",
            "mpga" => "audio/mpeg",
            "ms" => "application/x-troff-ms",
            "msh" => "model/mesh",
            "nc" => "application/x-netcdf",
            "oda" => "application/oda",
            "pbm" => "image/x-portable-bitmap",
            "pdb" => "chemical/x-pdb",
            "pdf" => "application/pdf",
            "pgm" => "image/x-portable-graymap",
            "pgn" => "application/x-chess-pgn",
            "png" => "image/png",
            "pnm" => "image/x-portable-anymap",
            "pot" => "application/mspowerpoint",
            "ppm" => "image/x-portable-pixmap",
            "pps" => "application/mspowerpoint",
            "ppt" => "application/mspowerpoint",
            "ppz" => "application/mspowerpoint",
            "pre" => "application/x-freelance",
            "prt" => "application/pro_eng",
            "ps" => "application/postscript",
            "qt" => "video/quicktime",
            "ra" => "audio/x-realaudio",
            "ram" => "audio/x-pn-realaudio",
            "ras" => "image/cmu-raster",
            "rgb" => "image/x-rgb",
            "rm" => "audio/x-pn-realaudio",
            "roff" => "application/x-troff",
            "rpm" => "audio/x-pn-realaudio-plugin",
            "rtf" => "text/rtf",
            "rtx" => "text/richtext",
            "scm" => "application/x-lotusscreencam",
            "set" => "application/set",
            "sgm" => "text/sgml",
            "sgml" => "text/sgml",
            "sh" => "application/x-sh",
            "shar" => "application/x-shar",
            "silo" => "model/mesh",
            "sit" => "application/x-stuffit",
            "skd" => "application/x-koan",
            "skm" => "application/x-koan",
            "skp" => "application/x-koan",
            "skt" => "application/x-koan",
            "smi" => "application/smil",
            "smil" => "application/smil",
            "snd" => "audio/basic",
            "sol" => "application/solids",
            "spl" => "application/x-futuresplash",
            "src" => "application/x-wais-source",
            "step" => "application/STEP",
            "stl" => "application/SLA",
            "stp" => "application/STEP",
            "sv4cpio" => "application/x-sv4cpio",
            "sv4crc" => "application/x-sv4crc",
            "swf" => "application/x-shockwave-flash",
            "t" => "application/x-troff",
            "tar" => "application/x-tar",
            "tcl" => "application/x-tcl",
            "tex" => "application/x-tex",
            "texi" => "application/x-texinfo",
            "texinfo" => "application/x-texinfo",
            "tif" => "image/tiff",
            "tiff" => "image/tiff",
            "tr" => "application/x-troff",
            "tsi" => "audio/TSP-audio",
            "tsp" => "application/dsptype",
            "tsv" => "text/tab-separated-values",
            "txt" => "text/plain",
            "unv" => "application/i-deas",
            "ustar" => "application/x-ustar",
            "vcd" => "application/x-cdlink",
            "vda" => "application/vda",
            "viv" => "video/vnd.vivo",
            "vivo" => "video/vnd.vivo",
            "vrml" => "model/vrml",
            "wav" => "audio/x-wav",
            "wrl" => "model/vrml",
            "xbm" => "image/x-xbitmap",
            "xlc" => "application/vnd.ms-excel",
            "xll" => "application/vnd.ms-excel",
            "xlm" => "application/vnd.ms-excel",
            "xls" => "application/vnd.ms-excel",
            "xlw" => "application/vnd.ms-excel",
            "xml" => "text/xml",
            "xpm" => "image/x-xpixmap",
            "xwd" => "image/x-xwindowdump",
            "xyz" => "chemical/x-pdb",
            "zip" => "application/zip",
        ];

        $f = $f['name'];
        $prts = explode(".", $f);
        $ext = $prts[count($prts)-1];

        if (array_key_exists($ext, $types)) {
            return $types[$ext];
        }
        return false;
    }

    /**
     * Добавление аттача
     *
     * @param integer $id ID файла (любое, желательно число)
     * @param array $file  Файл
     * @return md5($id)
     */
    public function AddFile($id, $file) {
        if (!$this->mime_content_type_r($file)) {
            return false;
        }
        $this->Attaches_id[$id] = md5($id);
        $this->Attaches_name[$id] = $file['name'];

        $code  = "\n";
        $code .= "--".$this->Bound."\n";
        $code .= "Content-Type: ".$this->mime_content_type_r($file)."\n";
        $code .= "Content-Disposition: attachement; filename=\"".$file['name']."\"\n";
        $code .= "Content-Transfer-Encoding: base64\n";
        $code .= "Content-ID: ".$this->Attaches_id[$id];
        $code .= "\n\n";
        $code .= chunk_split(base64_encode(file_get_contents($file['tmp_name'])))."\n";

        $this->Attaches[$id] = $code;
        return $this->Attaches_id[$id];
    }

    /**
     * Добавление Тела письма HTML
     *
     * @param unknown_type $html_text
     */
    public function AddHtmlText($html_text) {
        $this->HtmlBody  = "\n--".$this->Bound."\n";
        $this->HtmlBody .= "Content-Type: text/html; charset=UTF-8\n";
        //$this->HtmlBody .= "Content-Disposition: attachement\n";
        $this->HtmlBody .= "Content-Transfer-Encoding: 8bit\n";
        $this->HtmlBody .= "\n\n";
        $this->HtmlBody .= $html_text."\n\n";
        $this->HtmlBody .= "--".$this->Bound."--";
    }

    /**
     * Возвращает CID файла по его ID
     *
     * @param integer $id ID файла
     * @return string CID
     */
    public function GetIdFile($id) {
        return $this->Attaches_id[$id];
    }

    public function GenLink($id) {
        $allowed_ext = ["jpg", "jpeg", "gif", "bmp", "png"];

        $ext = explode(".", $this->Attaches_name[$id]);
        $ext = $ext[count($ext)-1];

        if (array_search_r(strtolower($ext), $allowed_ext)) {
            $ret = "<a href=\"cid:".$this->GetIdFile($id)."\"><img border=\"0\" src=\"cid:".$this->GetIdFile($id)."\" alt=\"".$this->Attaches_name[$id]."\"></a>";
        } else {
            $ret = "<a href=\"cid:".$this->GetIdFile($id)."\">".$this->Attaches_name[$id]."</a>";
        }
        return $ret;
    }

    /**
     * Отправка
     *
     */
    public function Send() {
        $head  = "From: =?koi8-r?B?".base64_encode(convert_cyr_string($this->SenderName, "w", "k"))."?=<".addslashes(nl2br($this->SenderAddress)).">\n";
        $head .= "Content-Type: multipart/mixed; boundary=".$this->Bound."\n";
        $body = '';
        foreach ($this->Attaches as $key => $val) {
            $body .= $val;
        }

        $body .= $this->HtmlBody;

        if (!isset($_POST['monitoring_phoenix'])) {
            if (@mail($this->ToAddress, '=?UTF-8?B?'.base64_encode($this->Theme).'?=', $body, $head)) {
                return true;
            }
        } else {
            return true;
        }
        return false;
    }

    public function SendConfirm() {
        $head  = "From: =?koi8-r?B?".base64_encode(convert_cyr_string($this->SenderName, "w", "k"))."?=<".$this->SenderAddress.">\n";
        $head .= "Content-Type: multipart/mixed; boundary=".$this->Bound."\n";

        foreach ($this->Attaches as $key => $val) {
            $body .= $val;
        }

        $body .= $this->HtmlBody;

        if (@mail($this->ToAddress2, '=?UTF-8?B?'.base64_encode($this->Theme).'?=', $body, $head)) {
            return true;
        }
        return false;
    }
}
