<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

use ArrayIterator;
use pvc\interfaces\struct\collection\CollectionInterface;

/**
 * @template NodeIdType of array-key
 * @template NodeType of TreenodeInterface
 * @template TreeType of TreeInterface
 * @template DtoType of TreenodeDtoInterface
 * @template CollectionType of CollectionInterface
 */
interface TreenodeFactoryInterface
{
    /**
     * @param TreeType $tree
     * @param  DtoType $dto
     * @return NodeType
     */
    public function createNode(TreeInterface $tree, TreenodeDtoInterface $dto);

    /**
     * @return DtoType
     */
    public function createDto(): TreenodeDtoInterface;

    /**
     * @param  ArrayIterator<NodeIdType, NodeType>|null  $arrayIterator
     * @return CollectionType
     */
    public function createNodeCollection(?ArrayIterator $arrayIterator = null): CollectionInterface;

    /**
     * @param  ArrayIterator<NodeIdType, DtoType>|null  $arrayIterator
     * @return CollectionType
     */
    public function createDtoCollection(?ArrayIterator $arrayIterator = null): CollectionInterface;
}