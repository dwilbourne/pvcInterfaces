<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\treesearch;

/**
 * Minimal structural contract for any node that can be traversed by tree/graph search utilities.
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

