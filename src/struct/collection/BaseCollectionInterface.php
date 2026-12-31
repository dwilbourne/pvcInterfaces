<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\collection;

use Countable;
use IteratorAggregate;
use pvc\interfaces\validator\ValTesterInterface;

/**
 * @template TKey of array-key
 * @template ElementType
 * @extends IteratorAggregate<TKey, ElementType>
 */
interface BaseCollectionInterface extends Countable, IteratorAggregate
{
    public function isEmpty(): bool;

    /**
     * Gets an element via its key. Because null, false, and any other value
     * are legitimate element types, throws an exception if the key does not exist.
     *
     * @param TKey $key
     * @return ElementType
     */
    public function getElement(int|string $key): mixed;

    /**
     * Returns an array of all elements in the collection with keys preserved.
     *
     * @return array<TKey, ElementType>
     */
    public function getElements(): array;

    /**
     * Returns a list of all keys in the collection in their current order.
     *
     * @return list<TKey>
     */
    public function getKeys(): array;

    /**
     * Returns the key of the first element where $valTester returns true,
     * or null if no matching element is found.
     *
     * @param ValTesterInterface<ElementType> $valTester
     * @return TKey|null
     */
    public function findElementKey(ValTesterInterface $valTester): int|string|null;

    /**
     * @param TKey $key
     */
    public function hasKey(int|string $key): bool;

    /**
     * Returns all keys for elements where $valTester returns true.
     *
     * @param ValTesterInterface<ElementType> $valTester
     * @return list<TKey>
     */
    public function findElementKeys(ValTesterInterface $valTester): array;

    /**
     * Updates the payload of an existing element. Throws an exception if the key does not exist.
     *
     * @param TKey $key
     * @param ElementType $element
     */
    public function update(int|string $key, mixed $element): void;

    /**
     * Deletes an element. Throws an exception if the key does not exist.
     *
     * @param TKey $key
     */
    public function delete(int|string $key): void;

    /**
     * @param BaseCollectionInterface<TKey, ElementType> ...$collections
     */
    public function merge(BaseCollectionInterface ...$collections): static;

    /**
     * @param callable(ElementType, TKey): bool $callback
     */
    public function filter(callable $callback): static;
}
