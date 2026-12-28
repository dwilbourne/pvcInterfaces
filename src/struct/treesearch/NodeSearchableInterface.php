<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\treesearch;

use pvc\interfaces\struct\tree\collection\SearchableChildrenInterface;

/**
 * Narrow interface for graph/tree search and traversal utilities.
 *
 * @template NodeIdType of array-key
 */
interface NodeSearchableInterface
{
    /**
     * @return NodeIdType
     */
    public function getNodeId(): int|string;

    /**
     * @return NodeSearchableInterface<NodeIdType>|null
     */
    public function getParent(): ?NodeSearchableInterface;

    /**
     * @return SearchableChildrenInterface<NodeIdType, NodeSearchableInterface<NodeIdType>>
     */
    public function getChildren(): SearchableChildrenInterface;
}
