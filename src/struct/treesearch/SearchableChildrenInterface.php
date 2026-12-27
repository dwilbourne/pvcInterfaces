<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\treesearch;

use pvc\interfaces\struct\tree\TreenodeReadOnlyInterface;
use Traversable;

/**
 * @template TKey of array-key
 * @template-covariant TNode of TreenodeReadOnlyInterface
 * @extends Traversable<TKey, TNode>
 */
interface SearchableChildrenInterface extends Traversable
{
    /**
     * Because TNode is covariant, merge() must not mutate $this in-place
     * with a narrower type. Returning a widened collection or accepting
     * a template parameter on the method keeps PHPStan happy.
     *
     * @template TOtherKey of array-key
     * @template TOtherNode of TreenodeReadOnlyInterface
     * @param iterable<TOtherKey, TOtherNode> $other
     * @return SearchableChildrenInterface<TKey|TOtherKey, TNode|TOtherNode>
     */
    public function merge(iterable $other): SearchableChildrenInterface;
}