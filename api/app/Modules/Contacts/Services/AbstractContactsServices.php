<?php

namespace App\Modules\Contacts\Services;

use App\Modules\Contacts\Repository\ContactRepository;

abstract class AbstractContactsServices{

    public function __construct(ContactRepository $contactRepository) {
        $this->repository = $contactRepository;
    }
}
