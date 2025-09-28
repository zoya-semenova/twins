<?php

namespace App\Modules\Catalog\Services\Params;

use Carbon\Carbon;
use stdClass;

abstract class AbstractCatalogParam {

    const CATALOG_PATH = '/catalog/';
    const CHESS_PATH = '/chess/';
    const FILTER_PATH = '/filters/';

    protected $data;

    public function __construct($data) {
        $this->data = $data;
    }

    protected function collectionPrice(array $params) {
        $array = [];
        foreach($params AS $data){
            $array[] = [
                'currency' => $data['currency'],
                'value' => $data['price'],
                'valueOld' => $data['priceOld']
            ];
        }

        return $array;
    }

    protected function collectionStreet(array $params) {
        return [
            'top' => $this->clearNullField($params['top']),
            'right' => $this->clearNullField($params['right']),
            'bottom' => $this->clearNullField($params['bottom']),
            'left' => $this->clearNullField($params['left']),
        ];
    }

    protected function clearNullField($param) {
        if (isset($param))return $param;
        return "";
    }

    protected function getQuarter($int) {
        switch ($int) {
            case '1':
                return "I";
            break;
            case '2':
                return "II";
            break;
            case '3':
                return "III";
            break;
            case '4':
                return "IV";
            break;
            default:
                return "IV";
            break;
        }
    }

    protected function getReadyData($date) {
            $year = date("Y", strtotime("{$date}"));
            $quarter = $this->getQuarter(intval((date('n', strtotime("{$date}"))+2)/3));
            $string = "{$quarter} кв. {$year}г.";

         return $string;
    }

    protected function collectionVisual($params) {
        $array = [];
        foreach ($params as $item) {
            if (!empty($item['imgId'])) {
                if ($img = \PCG\Files::getPath('/data/images/files/', 'upload', $item['imgId'], $item['imgName'])) {
                    $array[$item['type']][] = [
                        '_name' => $item['name'],
                        'title' => $item['title'],
                        'viewBox' => $item['viewBox'],
                        'img' => $img
                    ];
                }
            }
        }
        if (count($array) === 0) {
            $array = new stdClass();
        }

        return $array;
    }

    protected function collectionVisualInfo($paramsArray) {
        $array = [];
        foreach($paramsArray AS $param){
            if(empty($param['path']))continue;
            $array[$param['type']][] = [
                'path' =>$param['path'],
                '_name' => $param['name']
            ];
        }
        if (count($array) === 0) {
            $array = new stdClass();
        }
        return $array;
    }

    public function recalculatePremise($premise, CatalogFlatParam $data) {
        if (empty($data->getNumberId())) {
            return $premise;
        }

        if (!isset($premise[$data->getViewId()])) {
            $premise[$data->getViewId()] = [
                '_type' => $data->getViewId(),
                'count' => 0,
                'promo' => false,
                'complexId' => $data->getComplexId(),
                'list' => []
            ];
        }
        if ($data->getNameStatus() != 'free') {
            return $premise;
        }

        $premise[$data->getViewId()]['count']++;
        if ($data->getOldPrice()) {
            $premise[$data->getViewId()]['promo'] = true;
        }

        if (empty($premise[$data->getViewId()]['list'][$data->getRoom()])) {
            $premise[$data->getViewId()]['list'][$data->getRoom()] = [
                'title' => $data->getRoom(),
                'room' => $data->getRoom(),
                'price' => $this->addRange($data->getPrice(),$data->getPrice(),$data->getPrice()),
                'area' => $this->addRange($data->getArea(),$data->getArea(),$data->getArea()),
                'count' => 1
            ];
        }
        else {
            $premise[$data->getViewId()]['list'][$data->getRoom()]['area'] = $this->addRange(
                                                                                $premise[$data->getViewId()]['list'][$data->getRoom()]['area']['min'],
                                                                                $premise[$data->getViewId()]['list'][$data->getRoom()]['area']['max'],
                                                                                $data->getArea());
            $premise[$data->getViewId()]['list'][$data->getRoom()]['price'] = $this->addRange(
                                                                                $premise[$data->getViewId()]['list'][$data->getRoom()]['price']['min'],
                                                                                $premise[$data->getViewId()]['list'][$data->getRoom()]['price']['max'],
                                                                                $data->getPrice());
            $premise[$data->getViewId()]['list'][$data->getRoom()]['count']++;
        }

        return $premise;
    }

    private function addRange($methodMin, $methodMax, $data) {
        if (!isset($methodMin) && !isset($methodMax)) {
            $methodMin = $data;
            $methodMax = $data;
        }

        if (!empty($methodMin) && $methodMin > $data) {
            $methodMin =$data;
        } elseif (!empty($methodMax) && $methodMax < $data) {
            $methodMax = $data;
        }
        return ['min'=>$methodMin, 'max'=>$methodMax];
    }

    public function collectionPremise($params) {
        $array = [];

        foreach ($params as $viewId => $view) {
            $array[$viewId] = [
                '_type' => (string)$view['_type'],
                'count' => $view['count'],
                'hasPromo' => $view['promo'],
                'link' => self::FILTER_PATH."?viewId[]={$viewId}&complexId[]={$view['complexId']}",
                'list' => []
            ];
            foreach ($view['list'] as $roomId => $room) {
                $array[$viewId]['list'][$roomId] = [
                    'title' => $room['room'],
                    'room' => $room['room'],
                    'count' => $room['count'],
                    'area' => self::collectionRange($room['area']),
                    'price' => self::collectionPricePremise($room['price']),
                ];
            }
        }

        return $array;
    }

    protected function collectionRange($params) {
        return [
            'min' => $params['min'],
            'max' => $params['max']
        ];
    }

    protected function collectionPricePremise($params) {
        $array = [];
        $array[] = [
            'currency' => "rub",
            'value' => $this->collectionRange($params)
        ];

        return $array;
    }

    public function getOptionalProps() {
        $rez = new stdClass();

        return ['optionalProps' => $rez];
    }
}
