<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

/**
 * @template NodeIdType of array-key
 * @template TreeIdType of array-key
 * @template NodeType of TreenodeInterface
 */
interface TreenodeFactoryInterface
{
    /**
     * @param  TreenodeDtoInterface<NodeIdType, TreeIdType> $dto
     * @return NodeType
     */
    public function create(TreenodeDtoInterface $dto);
}