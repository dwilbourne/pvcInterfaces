<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

use pvc\interfaces\struct\collection\OrderedCollectionInterface;

/**
 * Central factory for tree nodes and ordered child collections.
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
     * @return TreenodeMutableInterface<NodeIdType>
     */
    public function createNode(TreeInterface $tree, int|string $nodeId): TreenodeMutableInterface;

    /**
     * @return OrderedCollectionInterface<NodeIdType, TreenodeReadOnlyInterface<NodeIdType>>
     */
    public function createChildCollection(): OrderedCollectionInterface;
}
