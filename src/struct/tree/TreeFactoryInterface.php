<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

use pvc\interfaces\struct\collection\BaseCollectionInterface;
use pvc\interfaces\struct\tree\collection\ChildBaseCollectionInterface;
use pvc\interfaces\struct\tree\dto\TreeDtoInterface;
use pvc\interfaces\struct\tree\dto\TreenodeDtoInterface;

/**
 * Central factory for all internal tree components, collections, and DTOs.
 *
 * @template NodeIdType of array-key
 * @template TreeIdType of array-key
 * @template CollectionType of BaseCollectionInterface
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
     * @return CollectionType
     */
    public function createChildCollection(bool $ordered): BaseCollectionInterface;

    /**
     * @return CollectionType
     */
    public function createDtoCollection(): BaseCollectionInterface;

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
