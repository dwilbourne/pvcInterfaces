<?php

namespace pvc\interfaces\struct\collection;

/**
 * @template TKey of array-key
 * @template TValue of mixed
 * @template CollectionType of BaseCollectionInterface
 */
interface CollectionFactoryInterface
{
    /**
     * @param  iterable<TKey, TValue>  $array
     * @return CollectionType
     */
    public function create(iterable $array = []);
}