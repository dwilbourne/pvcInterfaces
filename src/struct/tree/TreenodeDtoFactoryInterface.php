<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

/**
 * @template DtoType of TreenodeDtoInterface
 */

interface TreenodeDtoFactoryInterface
{
    /**
     * @return DtoType
     */
    public function create();
}