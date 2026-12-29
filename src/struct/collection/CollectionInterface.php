<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\collection;

use Countable;
use IteratorAggregate;
use pvc\interfaces\validator\ValTesterInterface;

/**
 * Interface CollectionInterface.
 *
 * @template TKey of array-key
 * @template ElementType
 * @extends IteratorAggregate<TKey, ElementType>
 */
interface CollectionInterface extends Countable, IteratorAggregate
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
     * Replaces the collection's contents with the given elements.
     *
     * @param array<TKey, ElementType> $elements
     */
    public function hydrate(array $elements): void;

    /**
     * @return array<TKey, ElementType>
     */
    public function dehydrate(): array;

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
     * @return array<int, TKey>
     */
    public function findElementKeys(ValTesterInterface $valTester): array;

    /**
     * Adds a new element. Throws an exception if the key already exists.
     *
     * @param TKey $key
     * @param ElementType $element
     */
    public function add(int|string $key, mixed $element): void;

    /**
     * Updates the payload of an existing element. Throws if the key does not exist.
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
     * @param iterable<TKey, ElementType> ...$collections
     */
    public function merge(iterable ...$collections): static;

    /**
     * @param callable(ElementType, TKey): bool $callback
     */
    public function filter(callable $callback): static;
}