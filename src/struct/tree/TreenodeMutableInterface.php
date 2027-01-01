<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

/**
 * @internal Only meant to be used by TreeInterface and TreeFactoryInterface
 *
 * @template NodeIdType of array-key
 * @extends TreenodeReadOnlyInterface<NodeIdType>
 */
interface TreenodeMutableInterface extends TreenodeReadOnlyInterface
{
    /**
     * @param TreenodeMutableInterface<NodeIdType>|null $parent
     */
    public function setParent(?TreenodeMutableInterface $parent): void;

    /**
     * Rebinds the node's owning tree reference (used during cross-tree transfers).
     *
     * @param TreeInterface<NodeIdType, covariant array-key> $tree
     */
    public function setTree(TreeInterface $tree): void;

    /**
     * Appends $child to the end of this node's child collection (or inserts at $index if provided).
     *
     * @param TreenodeMutableInterface<NodeIdType> $child
     * @param non-negative-int|null $index
     */
    public function appendChild(TreenodeMutableInterface $child, ?int $index = null): void;

    /**
     * @param TreenodeMutableInterface<NodeIdType> $child
     * @param TreenodeMutableInterface<NodeIdType> $referenceSibling
     */
    public function insertChildBefore(
        TreenodeMutableInterface $child,
        TreenodeMutableInterface $referenceSibling
    ): void;

    /**
     * @param TreenodeMutableInterface<NodeIdType> $child
     * @param TreenodeMutableInterface<NodeIdType> $referenceSibling
     */
    public function insertChildAfter(
        TreenodeMutableInterface $child,
        TreenodeMutableInterface $referenceSibling
    ): void;

    /**
     * @param NodeIdType $childId
     * @param non-negative-int $newIndex
     */
    public function moveChildToIndex(int|string $childId, int $newIndex): void;

    /**
     * @param NodeIdType $childId
     */
    public function deleteChild(int|string $childId): void;
}
