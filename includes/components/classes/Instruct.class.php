<?php

namespace PCG;

/**
 * Класс инструкции для сайта.
 *
 * @author  Alex
 * @package \PCG
 * @example /includes/components/classes/Instruct.class.php
 */
class Instruct {
    const PATH_DIR = '/template/admin/default/instruct/';

    const INSTRUCT_TOP = 'instruct_top';

    const INSTRUCT_BOTTOM = 'instruct_bottom';

    public static function fileName($paramName): ?string {
        $getParamArray = explode('&', $paramName);

        if (count($getParamArray) < 2) {
            return null;
        }
        return "{$getParamArray[0]}&{$getParamArray[1]}.txt";
    }
}
