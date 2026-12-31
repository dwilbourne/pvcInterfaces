<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\collection;

/**
 * @template TKey of array-key
 * @template ElementType
 * @extends BaseCollectionInterface<TKey, ElementType>
 */
interface OrderedCollectionInterface extends BaseCollectionInterface
{
    /**
     * Moves an existing element from one ordinal position in the collection to another.
     * Throws an exception if the key does not exist or the index is out of bounds.
     *
     * @param TKey $key
     * @param non-negative-int $newIndex
     */
    public function setIndex(int|string $key, int $newIndex): void;

    /**
     * Gets the ordinal position of the element corresponding to $key.
     * Throws an exception if the key does not exist.
     *
     * @param TKey $key
     * @return non-negative-int
     */
    public function getIndex(int|string $key): int;

    /**
     * Gets the element at the given ordinal position. Because null is a legitimate
     * element value, throws an exception if the index is out of bounds.
     *
     * @param non-negative-int $index
     * @return ElementType
     */
    public function getNth(int $index): mixed;

    /**
     * Gets the first element in the collection. Because null is a legitimate
     * element value, throws an exception if the collection is empty.
     *
     * @return ElementType
     */
    public function getFirst(): mixed;

    /**
     * Gets the last element in the collection. Because null is a legitimate
     * element value, throws an exception if the collection is empty.
     *
     * @return ElementType
     */
    public function getLast(): mixed;

    /**
     * Appends a new element to the end of the collection.
     * Throws an exception if the key already exists.
     *
     * @param TKey $key
     * @param ElementType $element
     */
    public function append(int|string $key, mixed $element): void;

    /**
     * Inserts a new element immediately before the element identified by $referenceKey.
     * Throws an exception if $referenceKey does not exist or $newKey already exists.
     *
     * @param TKey $referenceKey
     * @param TKey $newKey
     * @param ElementType $element
     */
    public function insertBefore(int|string $referenceKey, int|string $newKey, mixed $element): void;

    /**
     * Inserts a new element immediately after the element identified by $referenceKey.
     * Throws an exception if $referenceKey does not exist or $newKey already exists.
     *
     * @param TKey $referenceKey
     * @param TKey $newKey
     * @param ElementType $element
     */
    public function insertAfter(int|string $referenceKey, int|string $newKey, mixed $element): void;
}
