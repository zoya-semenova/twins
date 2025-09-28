<?php

namespace App\Modules\Catalog\Services\Params;

class CatalogFactory {

    const COMPLEX = 'complex';
    const TURN = 'turn';
    const FLAT = 'flat';
    const FLOOR = 'floor';
    const SECTION = 'section';

    public static function getDataManager($mode, $dataArray = []) {
        switch ($mode) {
            case (self::COMPLEX):
                return new CatalogComplexParam($dataArray);
            break;
             case (self::TURN):
                return new CatalogTurnParam($dataArray);
            break;
            case (self::FLOOR):
                return new CatalogFloorParam($dataArray);
            break;
            case (self::FLAT):
                return new CatalogFlatParam($dataArray);
            break;
            case (self::SECTION):
                return new CatalogSectionParam($dataArray);
            break;
            default:
                return new CatalogFlatParam($dataArray);
            break;
        }
    }
}
