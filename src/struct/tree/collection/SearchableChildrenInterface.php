<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree\collection;

use Iterator;
use pvc\interfaces\struct\treesearch\NodeSearchableInterface;

/**
 * Narrow, read-only collection contract for traversal and search algorithms.
 *
 * @template TKey of array-key
 * @template-covariant TNode of NodeSearchableInterface
 * @extends Iterator<TKey, TNode>
 */
interface SearchableChildrenInterface extends Iterator
{
    /**
     * Merges one or more iterators of nodes into a new collection without
     * overwriting existing keys (throws an exception on duplicate key).
     *
     * @template TOtherKey of array-key
     * @template TOtherNode of NodeSearchableInterface
     * @param Iterator<TOtherKey, TOtherNode> ...$collections
     * @return SearchableChildrenInterface<TKey|TOtherKey, TNode|TOtherNode>
     */
    public function merge(Iterator ...$collections): SearchableChildrenInterface;
}
