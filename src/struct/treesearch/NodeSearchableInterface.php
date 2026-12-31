<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\treesearch;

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
     * @return iterable<NodeIdType, NodeSearchableInterface<NodeIdType>>
     */
    public function getChildren(): iterable;
}
