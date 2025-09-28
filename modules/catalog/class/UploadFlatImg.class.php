<?php

namespace PCG\catalog;

/**
 * Класс записи изображения при сохранении квартиры.
 */
use PCG\ConvertFile;

class UploadFlatImg {
    protected $db;

    protected $engine_path;

    protected $idFlat;

    public function __construct($idFlat) {
        global $db, $engine_path;
        $this->db = $db;
        $this->engine_path = $engine_path;
        $this->idFlat = $idFlat;
        $this->selectFlatInfo();
        $this->convertSVG();
    }

    protected function selectFlatInfo() {
        $this->infoFlat = $this->db->getRow(
            'SELECT
                `cs`.`cat_turn_id` AS `turn_id`,
                `cf`.`path`,
                `cf`.`area`,
                `cf`.`room`,
                `f`.`id` AS `flat_img_no_furniture_id`,
                `f`.`name` AS `flat_img_no_furniture_name`,
                `ff`.`id` AS `flat_img_furniture_id`,
                `ff`.`name` AS `flat_img_furniture_name`
            FROM `cat_flat` AS `cf`
            LEFT JOIN `cat_floor` AS `cfl`
                ON `cf`.`cat_floor_id` = `cfl`.`id`
            LEFT JOIN `cat_section` AS `cs`
                ON `cs`.`id` = `cfl`.`cat_section_id`
            LEFT JOIN `files` AS `f`
                ON `f`.`id` = `cf`.`image_no_furniture`
            LEFT JOIN `files` AS `ff`
                ON `ff`.`id` = `cf`.`image_furniture`
            WHERE `cf`.`id` = ?i',
            $this->idFlat
        );
    }

    protected function convertSVG() {
        $flatImageKeys = ['flat_img_furniture', 'flat_img_no_furniture'];
        $flatImages = [];
        foreach ($flatImageKeys as $flatImageKey) {
            if (!empty($this->infoFlat[$flatImageKey . '_id'])) {
                $info = new \SplFileInfo($this->infoFlat[$flatImageKey . '_name']);
                if ($info->getExtension() == 'svg') {
                    $flatImages[] = [
                        'id' => $this->infoFlat[$flatImageKey . '_id'],
                        'name' => $this->infoFlat[$flatImageKey . '_name']
                    ];
                }   
            }
        }
        foreach ($flatImages as $flatImage) {
            $this->processImage($flatImage['id'], $flatImage['name']);
        }
    }

    protected function processImage ($imageId, $imageName) {
        $img = \PCG\Files::getRelativePathFile('/data/images/files/', $imageId, $imageName);
        $imgFlatPath = '/data/images/files/upload/'.getFolderByNum($imageId).'/';


        if ($img) {
            $flatImg = file_get_contents($img);

            $xml = new \SimpleXMLElement($flatImg);

            $width = $xml->attributes()->width;
            $height = $xml->attributes()->height;

            if (!$width || !$height) {
                $viewBox = $xml->attributes()->viewBox;
                $viewBoxValues = explode(' ', $viewBox);
                $width = (float) $viewBoxValues[2];
                $height = (float) $viewBoxValues[3];
                $width *= 2;
                $height *= 2;
                $xml->addAttribute('width', $width);
                $xml->addAttribute('height', $height);
            }
        

            $text = $xml->xpath('//*[@id="text"]');
            
            if ($text) {
                $rmArray = [];
                $textClassNames = [
                    'room' => 'flat-plan-room',
                    'area' => 'flat-plan-area'
                ];
                foreach ($textClassNames as $prop=>$className) {
                    $textBlock = $text[0]->xpath("//*[@class='$className']");
                    if ($textBlock) {
                        $rmArray[] = $textBlock;
                    }
                }
                foreach ($rmArray as $rm) {
                    foreach ($rm as $nodeToRemove) {
                        unset($nodeToRemove[0]);
                    }
                }

                $areaRect = $text[0]->xpath('//*[@id="area"]');
                if ($areaRect) {
                    
                    $this->getXmlRectInfo($areaRect[0]);
                    $room = $this->infoFlat['room'] . '-К';
                    if ($this->infoFlat['room'] === '0') {
                        $room = 'Ст';
                    }
                    $this->addTextBlock(
                        $text[0],
                        $room,
                        26,
                        $textClassNames['room'],
                        22
                    );
                    $this->addTextBlock(
                        $text[0],
                        $this->infoFlat['area'],
                        48,
                        $textClassNames['area'],
                        15
                    );
                    \PCG\Files::writeInFile("{$img}", $xml->asXML());
                }
            }
        }
    }



    protected function getXmlRectInfo(\SimpleXMLElement $rect) {
        $this->rectParam = [
            'x'=>$rect->attributes()->x->__toString(),
            'y'=>$rect->attributes()->y->__toString(),
            'width'=>$rect->attributes()->width->__toString(),
            'height'=>$rect->attributes()->height->__toString()
        ];
    }

    protected function addTextBlock($rootEl, $string, $topOffset, $className, $fontSize) {
        $textX = ($this->rectParam['width']/2)+$this->rectParam['x'];
        $textY = $topOffset + $this->rectParam['y'];

        $textEl = $rootEl->addChild('text', $string);
        $textEl->addAttribute('class', $className);
        $textEl->addAttribute('x', (string) $textX);
        $textEl->addAttribute('y', (string) $textY);
        $textEl->addAttribute('text-anchor', 'middle');
        $textEl->addAttribute('font-size', $fontSize);
        $textEl->addAttribute('font-family', 'sans-serif');
        $textEl->addAttribute('fill', '#123140');
    }
}
