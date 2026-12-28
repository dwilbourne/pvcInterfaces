<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree\collection;

use pvc\interfaces\struct\collection\OrderedCollectionInterface;
use pvc\interfaces\struct\collection\OrderedElementInterface;
use pvc\interfaces\struct\tree\TreenodeInterface;

/**
 * Ordered child collection supporting arbitrary positioning (menus, HTML DOM).
 *
 * @template TKey of array-key
 * @template TNode of TreenodeInterface&OrderedElementInterface
 * @extends ChildCollectionInterface<TKey, TNode>
 * @extends OrderedCollectionInterface<TKey, TNode>
 */
interface OrderedChildCollectionInterface extends ChildCollectionInterface, OrderedCollectionInterface
{
    /**
     * @internal Only meant to be invoked by Tree / MutableTreenodeInterface
     * @param TKey $key
     * @param non-negative-int $index
     */
    public function setIndex(int|string $key, int $index): void;

    /**
     * @internal Only meant to be invoked by Tree / MutableTreenodeInterface
     * @param TKey $key
     * @param TNode $element
     */
    public function insertBefore(int|string $key, mixed $element): void;

    /**
     * @internal Only meant to be invoked by Tree / MutableTreenodeInterface
     * @param TKey $key
     * @param TNode $element
     */
    public function insertAfter(int|string $key, mixed $element): void;
}
