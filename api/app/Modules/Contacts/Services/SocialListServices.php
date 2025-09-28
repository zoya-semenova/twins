<?php

namespace App\Modules\Contacts\Services;

use App\Modules\Contacts\Repository\ContactRepository;

class SocialListServices extends AbstractContactsServices{

    public function getData(){
        $select = $this->repository->getSocialList();

        $rezSocial = [];
        foreach ($select as $social) {
            $rezSocial[$social->id] = [
                'id' => $social->id,
                'title' => $social->title,
                'link' => $social->link
            ];
            $imgBlock = \PCG\Files::getPath('/data/images/files/', 'upload', $social->icon_id, $social->icon_name);
            if ($imgBlock) {
                $rezSocial[$social->id]['iconDark'] = $imgBlock;
            }
            $imgLight = \PCG\Files::getPath('/data/images/files/', 'upload', $social->icon_light_id, $social->icon_light_name);
            if ($imgLight) {
                $rezSocial[$social->id]['iconLight'] = $imgLight;
            }
        }
        return array_values($rezSocial);
    }
}
