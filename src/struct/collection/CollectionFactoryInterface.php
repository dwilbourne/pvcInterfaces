<?php

namespace pvc\interfaces\struct\collection;

use ArrayIterator;

/**
 * @template TKey of array-key
 * @template TValue of mixed
 * @template CollectionType of CollectionInterface
 */
interface CollectionFactoryInterface
{
    /**
     * @param  ArrayIterator<TKey, TValue>|null  $iterator
     * @return CollectionType
     */
    public function create(?ArrayIterator $iterator = null);
}