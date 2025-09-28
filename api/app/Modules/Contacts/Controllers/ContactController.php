<?php

namespace App\Modules\Contacts\Controllers;

use App\Modules\Contacts\Services\ContactListServices;
use App\Modules\Contacts\Services\SocialListServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class ContactController extends BaseController{

    public function __construct(ContactListServices $contactListServices,
                                SocialListServices $socialListServices)
    {
        $this->contactListServices = $contactListServices;
        $this->socialListServices = $socialListServices;
    }

    public function contacts(Request $request){
        $rez = $this->contactListServices->getData($request);

        return ['offices'=>$rez];
    }

    public function social(){
        $rez = $this->socialListServices->getData();

        return ['social'=>$rez];
    }
}
