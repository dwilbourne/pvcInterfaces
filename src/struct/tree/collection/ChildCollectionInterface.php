<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree\collection;

use pvc\interfaces\struct\collection\CollectionInterface;
use pvc\interfaces\struct\tree\TreenodeInterface;

/**
 * Unordered keyed child collection (indexed by Node ID).
 *
 * @template TKey of array-key
 * @template TNode of TreenodeInterface
 * @extends CollectionInterface<TKey, TNode>
 * @extends SearchableChildrenInterface<TKey, TNode>
 */
interface ChildCollectionInterface extends CollectionInterface, SearchableChildrenInterface
{
    /**
     * @internal Only meant to be invoked by Tree / MutableTreenodeInterface
     * @param TKey $key
     * @param TNode $element
     */
    public function add($key, $element): void;

    /**
     * @internal Only meant to be invoked by Tree / MutableTreenodeInterface
     * @param TKey $key
     * @param TNode $element
     */
    public function update($key, $element): void;

    /**
     * @internal Only meant to be invoked by Tree / MutableTreenodeInterface
     * @param TKey $key
     */
    public function delete($key): void;

    /**
     * @internal Only meant to be invoked during node destruction / branch deletion
     */
    public function destroy(): void;
}
