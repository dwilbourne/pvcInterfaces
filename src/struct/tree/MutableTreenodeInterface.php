<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

use pvc\interfaces\struct\collection\BaseCollectionInterface;

/**
 * @internal Only meant to be used by TreeInterface and TreeFactoryInterface
 *
 * @template NodeIdType of array-key
 * @template CollectionType of BaseCollectionInterface
 * @extends TreenodeInterface<NodeIdType>
 */
interface MutableTreenodeInterface extends TreenodeInterface
{
    /**
     * @param MutableTreenodeInterface<NodeIdType, CollectionType>|null $parent
     */
    public function setParent(?MutableTreenodeInterface $parent): void;

    /**
     * Rebinds the node's owning tree reference (used during cross-tree transfers).
     *
     * @param TreeInterface<NodeIdType, array-key> $tree
     */
    public function setTree(TreeInterface $tree): void;

    /**
     * @param MutableTreenodeInterface<NodeIdType, CollectionType> $child
     */
    public function addChild(MutableTreenodeInterface $child): void;

    /**
     * @param NodeIdType $childId
     */
    public function deleteChild(int|string $childId): void;
}
