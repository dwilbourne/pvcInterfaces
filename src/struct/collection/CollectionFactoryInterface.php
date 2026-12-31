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
     * @param  array<TKey, TValue>  $array
     * @return CollectionType
     */
    public function create(array $array = []);
}