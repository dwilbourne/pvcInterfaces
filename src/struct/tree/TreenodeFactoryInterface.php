<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

/**
 * @template NodeIdType of array-key
 * @template TreeIdType of array-key
 * @template NodeType of TreenodeInterface
 * @template TreenodeDtoType of TreenodeDtoInterface
 */
interface TreenodeFactoryInterface
{
    /**
     * @param  TreenodeDtoType $dto
     * @return NodeType
     */
    public function create(TreenodeDtoInterface $dto);
}