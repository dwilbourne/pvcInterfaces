<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

/**
 * @template NodeIdType of array-key
 * @template TreeIdType of array-key
 * @template NodeType of TreenodeInterface
 * @template DtoType of TreenodeDtoInterface
 */
interface TreenodeFactoryInterface
{
    /**
     * @param  DtoType $dto
     * @return NodeType
     */
    public function createNode(TreenodeDtoInterface $dto);

    /**
     * @return DtoType
     */
    public function createDto(): TreenodeDtoInterface;
}