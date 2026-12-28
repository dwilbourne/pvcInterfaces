<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

use pvc\interfaces\struct\tree\collection\ChildCollectionInterface;

/**
 * @internal Only meant to be used by TreeInterface and TreeFactoryInterface
 *
 * @template NodeIdType of array-key
 * @extends TreenodeInterface<NodeIdType>
 */
interface MutableTreenodeInterface extends TreenodeInterface
{
    /**
     * @return ChildCollectionInterface<NodeIdType, MutableTreenodeInterface<NodeIdType>>
     */
    public function getChildren(): ChildCollectionInterface;

    /**
     * @param MutableTreenodeInterface<NodeIdType>|null $parent
     */
    public function setParent(?MutableTreenodeInterface $parent): void;

    /**
     * Rebinds the node's owning tree reference (used during cross-tree transfers).
     *
     * @param TreeInterface<NodeIdType, array-key> $tree
     */
    public function setTree(TreeInterface $tree): void;

    /**
     * @param MutableTreenodeInterface<NodeIdType> $child
     */
    public function attachChild(MutableTreenodeInterface $child): void;

    /**
     * @param NodeIdType $childId
     */
    public function detachChild(int|string $childId): void;

    /**
     * Releases all internal references for garbage collection.
     */
    public function destroy(): void;
}
