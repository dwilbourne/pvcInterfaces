<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\treesearch;

use Iterator;
use pvc\interfaces\validator\ValTesterInterface;

/**
 * Lazy, iterable, and filterable traversal contract for tree/graph search algorithms.
 *
 * Yields matching nodes lazily as `NodeIdType => TNode` pairs, behaving like
 * CallbackFilterIterator: non-matching nodes are skipped in output while
 * traversal continues through their descendants.
 *
 * @template NodeIdType of array-key
 * @template TNode of NodeSearchableInterface<NodeIdType>
 */
interface TreeSearchInterface
{
    /**
     * @param TNode $startNode
     * @param ValTesterInterface<TNode>|null $filter
     * @return Iterator<NodeIdType, TNode>
     */
    public function search(
        NodeSearchableInterface $startNode,
        ?ValTesterInterface $filter = null
    ): Iterator;
}

