<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\treesearch;

use pvc\interfaces\struct\tree\TreenodeReadOnlyInterface;

/**
 * Class NodeSearchableInterface.  The methods necessary to do a breadth-first
 * search
 *
 * @template NodeIdType of array-key
 * @template-covariant NodeType of TreenodeReadOnlyInterface
 *
 * methods necessary to support searches
 */
interface NodeSearchableInterface
{
    /**
     * @return NodeIdType
     */
    public function getNodeId() : int|string;
    /**
     * @return NodeType|null
     * do not use a specific return type here (e.g. NodeSearchableInterface).
     * Different implementations of getParent will return a "wider" object,
     * and you will get a liskov substitution problem.
     */
    public function getParent();

    /**
     * @return SearchableChildrenInterface<NodeIdType, NodeType>
     */
    public function getChildren();
}
