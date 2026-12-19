<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

/**
 * @template TreenodeDtoType of TreenodeDtoInterface
 */

interface TreenodeDtoFactoryInterface
{
    /**
     * @return TreenodeDtoType
     */
    public function create();
}