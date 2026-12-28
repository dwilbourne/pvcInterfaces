<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

use pvc\interfaces\struct\collection\CollectionInterface;
use pvc\interfaces\struct\collection\OrderedCollectionInterface;
use pvc\interfaces\struct\tree\collection\ChildCollectionInterface;
use pvc\interfaces\struct\tree\dto\TreeDtoInterface;
use pvc\interfaces\struct\tree\dto\TreenodeDtoInterface;

/**
 * Central factory for all internal tree components, collections, and DTOs.
 *
 * @template NodeIdType of array-key
 * @template TreeIdType of array-key
 */
interface TreeFactoryInterface
{
    /**
     * @internal Only meant to be invoked by TreeInterface
     * @param TreeInterface<NodeIdType, TreeIdType> $tree
     * @param NodeIdType $nodeId
     * @param bool $ordered
     * @return MutableTreenodeInterface<NodeIdType>
     */
    public function createNode(TreeInterface $tree, int|string $nodeId, bool $ordered): MutableTreenodeInterface;

    /**
     * @return ChildCollectionInterface<NodeIdType, MutableTreenodeInterface<NodeIdType>>
     */
    public function createChildCollection(bool $ordered): ChildCollectionInterface;

    /**
     * @return CollectionInterface<NodeIdType, mixed>
     */
    public function createCollection(): CollectionInterface;

    /**
     * @return OrderedCollectionInterface<NodeIdType, TreenodeDtoInterface<NodeIdType, TreeIdType>>
     */
    public function createOrderedDtoCollection(): OrderedCollectionInterface;

    /**
     * @param TreenodeInterface<NodeIdType> $node
     * @return TreenodeDtoInterface<NodeIdType, TreeIdType>
     */
    public function createNodeDto(TreenodeInterface $node): TreenodeDtoInterface;

    /**
     * @param TreeInterface<NodeIdType, TreeIdType> $tree
     * @return TreeDtoInterface<NodeIdType, TreeIdType>
     */
    public function createTreeDto(TreeInterface $tree): TreeDtoInterface;
}
