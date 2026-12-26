<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\collection;

use Iterator;
use pvc\interfaces\validator\ValTesterInterface;

/**
 * Class CollectionInterface.
 *
 * @template TKey of array-key
 * @template ElementType
 * @extends Iterator<ElementType>
 *
 * also "kind of implements Countable".  There are two methods: countFiltered
 * and countUnfiltered.
 */
interface CollectionInterface extends Iterator
{
    /**
     * @function isEmpty
     * @return bool
     */
    public function isEmpty(): bool;

    /**
     * @function getElement gets an element via its key.  Because null and false and any other value you can think
     * of are legitimate types of elements, the implementing code will throw an exception if the key does not
     * exist.  There is no sensible return value that indicates the operation failed.
     *
     * @param TKey $key
     * @return ?ElementType
     */
    public function getElement($key);

    /**
     * @function getElements returns an array of all the elements in the list, keys are preserved.
     * If this is an indexed collection, the elements in the array are in order
     * @return array<TKey, ElementType>
     */
    public function getElements(): array;

    /**
     * @param  array<TKey, ElementType>  $elements
     * @return void
     */
    public function hydrate(array $elements): void;

    /**
     * @return array<TKey, ElementType>
     */
    public function dehydrate(): array;

    /**
     * @function findElementKey returns the key of the first element in the collection where the ValTester
     * argument returns true when applied to the element.  Returns null if the element is not found in the collection.
     *
     * @param ValTesterInterface<TKey> $valTester
     * @return TKey|null
     */
    public function findElementKey(ValTesterInterface $valTester);

    /**
     * hasKey
     * @param TKey $key
     *
     * @return bool
     */
    public function hasKey($key): bool;

    /**
     * @function findElementKeys returns all the keys for elements in the collection where the ValTester
     * argument returns true when applied to the element. Returns an empty array when no element in the
     * collection passes the test.
     *
     * @param ValTesterInterface<TKey> $valTester
     * @return array<TKey>
     */
    public function findElementKeys(ValTesterInterface $valTester): array;

    /**
     * getIndex gets the ordinal position of the element in the list corresponding to $key
     * @param TKey $key
     * @return int
     */
    public function getIndex($key): int;

    /**
     * crud operations
     */

    /**
     * @function add puts an element into the collection.
     * @param TKey $key
     * @param ElementType $element
     */
    public function add($key, $element): void;

    /**
     * @function update allows you to change the payload of an element in the collection.
     *
     * @param ElementType $element
     * @param TKey $key
     */
    public function update($key, $element): void;

    /**
     * @function delete deletes an element from the collection.
     * @param TKey $key
     */
    public function delete($key): void;

    /**
     * the following relate to the ordinal position of the
     * element in the list
     */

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
     * @param callable $callback
     * @return void
     */
    public function setAcceptCallback($callback): void;

    public function countUnfiltered(): int;
    public function countFiltered(): int;

    /**
     * @param Iterator<TKey, ElementType> ...$collections
     * @return CollectionInterface<TKey, ElementType>
     */
    public function merge(...$collections): CollectionInterface;

}
