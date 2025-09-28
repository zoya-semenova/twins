<?php

namespace App\Modules\Contacts\Services;

use App\Helper\FunctionHelper;
use App\Modules\Contacts\Services\Filters\ContactsSearch;

class ContactListServices extends AbstractContactsServices{

    public function getData($request){

        if(count($request->all()) == 1){
            $request->merge(['ContactVisible'=>['y']]);
        }

        $classContact = new ContactsSearch($this->repository->getContactList());
        $select = $classContact->apply($request->all());

        $rezArray = [];
        foreach ($select as $contact) {
            $rezArray[$contact->id]['_id'] = $contact->id;
            $rezArray[$contact->id]['title'] = $contact->title;
            $rezArray[$contact->id]['address'] = $contact->address;
            $rezArray[$contact->id]['linkMap'] = $contact->link_map;

            if (!empty($contact->phone_id)) {
                $rezArray[$contact->id]['phone'][$contact->phone_id] = $contact->phone;
            }

            if (!empty($contact->email_id)) {
                $rezArray[$contact->id]['email'][$contact->email_id]['_id'] = $contact->email_id;
                $rezArray[$contact->id]['email'][$contact->email_id]['email'] = $contact->email;
                $rezArray[$contact->id]['email'][$contact->email_id]['title'] = $contact->email_title;
            }

            if (!empty($contact->days_id)) {
                $rezArray[$contact->id]['work'][$contact->days_id]['day'] = $contact->days;
                $rezArray[$contact->id]['work'][$contact->days_id]['time'] = $contact->time;
            }
        }
        $rezArray = FunctionHelper::arrayValues($rezArray);

        return $rezArray;
    }
}
