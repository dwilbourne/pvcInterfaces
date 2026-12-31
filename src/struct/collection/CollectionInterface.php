<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\collection;

/**
 * @template TKey of array-key
 * @template ElementType
 * @extends BaseCollectionInterface<TKey, ElementType>
 */
interface CollectionInterface extends BaseCollectionInterface
{
    /**
     * Adds a new element. Throws an exception if the key already exists.
     *
     * @param TKey $key
     * @param ElementType $element
     */
    public function add(int|string $key, mixed $element): void;
}
