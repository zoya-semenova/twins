<?php

namespace App\Modules\Docs\Services;

use App\Modules\Docs\Repository\DocsRepository;

abstract class AbstractDocsServices{

    public function __construct(DocsRepository $docsRepository) {
        $this->repository = $docsRepository;
    }
}
