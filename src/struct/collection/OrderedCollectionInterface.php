<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\collection;

/**
 * @template TKey of array-key
 * @template ElementType of OrderedElementInterface
 * @extends CollectionInterface<TKey, ElementType>
 */
interface OrderedCollectionInterface extends CollectionInterface
{
    /**
     * setIndex moves an existing element from one ordinal position in the collection to another.
     *
     * @param  TKey  $key
     * @param  non-negative-int  $newIndex
     *
     * @return void
     */
    public function setIndex(int|string $key, int $newIndex): void;

    /**
     * getIndex gets the ordinal position of the element in the list corresponding to $key
     *
     * @param  TKey  $key
     *
     * @return int
     */
    public function getIndex(int|string $key): int;

    /**
     * @param non-negative-int $index
     * @return ElementType|null
     */
    public function getNth(int $index): mixed;

    /**
     * @return ElementType|null
     */
    public function getFirst(): mixed;

    /**
     * @return ElementType|null
     */
    public function getLast(): mixed;

    /**
     * @param  TKey  $referenceKey
     * @param  TKey  $newKey
     * @param  ElementType  $element
     * @return void
     */
    public function insertBefore(int|string $referenceKey, int|string $newKey, mixed $element): void;

    /**
     * @param  TKey  $referenceKey
     * @param  TKey  $newKey
     * @param  ElementType  $element
     * @return void
     */
    public function insertAfter(int|string $referenceKey, int|string $newKey, mixed $element): void;

}