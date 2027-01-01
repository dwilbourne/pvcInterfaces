<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

use pvc\interfaces\struct\collection\CollectionInterface;
use pvc\interfaces\struct\collection\OrderedCollectionInterface;

/**
 * Aggregate Root governing single-root tree topology, sibling ordering, mutations, and transfers.
 *
 * @template NodeIdType of array-key
 * @template TreeIdType of array-key
 */
interface TreeInterface
{
    /**
     * @return TreeIdType|null
     */
    public function getTreeId(): int|string|null;

    public function isEmpty(): bool;

    /**
     * @internal
     * @return TreeFactoryInterface<NodeIdType, TreeIdType>
     */
    public function getTreeFactory(): TreeFactoryInterface;

    /**
     * @return TreenodeReadOnlyInterface<NodeIdType>|null
     */
    public function getRoot(): ?TreenodeReadOnlyInterface;

    /**
     * @param NodeIdType $nodeId
     */
    public function hasNode(int|string $nodeId): bool;

    /**
     * @param NodeIdType $nodeId
     * @return TreenodeReadOnlyInterface<NodeIdType>|null
     */
    public function getNode(int|string $nodeId): ?TreenodeReadOnlyInterface;

    /**
     * Returns a flat map of all nodes in the tree keyed by NodeIdType.
     *
     * @return CollectionInterface<NodeIdType, TreenodeReadOnlyInterface<NodeIdType>>
     */
    public function getNodeCollection(): CollectionInterface;

    /**
     * @param TreenodeReadOnlyInterface<NodeIdType> $node
     * @return OrderedCollectionInterface<NodeIdType, TreenodeReadOnlyInterface<NodeIdType>>
     */
    public function getChildrenOf(TreenodeReadOnlyInterface $node): OrderedCollectionInterface;

    /**
     * Adds the root node (when $parent is null and tree is empty) or inserts a new child under $parent
     * (appended at the end when $index is null, or placed at $index).
     *
     * @param NodeIdType $nodeId
     * @param TreenodeReadOnlyInterface<NodeIdType>|null $parent
     * @param non-negative-int|null $index
     * @return TreenodeReadOnlyInterface<NodeIdType>
     */
    public function appendNode(
        int|string $nodeId,
        ?TreenodeReadOnlyInterface $parent = null,
        ?int $index = null
    ): TreenodeReadOnlyInterface;

    /**
     * Creates a new node with $nodeId and inserts it immediately before $referenceSibling.
     *
     * @param NodeIdType $nodeId
     * @param TreenodeReadOnlyInterface<NodeIdType> $referenceSibling
     * @return TreenodeReadOnlyInterface<NodeIdType>
     */
    public function insertNodeBefore(
        int|string $nodeId,
        TreenodeReadOnlyInterface $referenceSibling
    ): TreenodeReadOnlyInterface;

    /**
     * Creates a new node with $nodeId and inserts it immediately after $referenceSibling.
     *
     * @param NodeIdType $nodeId
     * @param TreenodeReadOnlyInterface<NodeIdType> $referenceSibling
     * @return TreenodeReadOnlyInterface<NodeIdType>
     */
    public function insertNodeAfter(
        int|string $nodeId,
        TreenodeReadOnlyInterface $referenceSibling
    ): TreenodeReadOnlyInterface;

    /**
     * Reparents an existing $node under $newParent (appended at the end when $index is null, or placed at $index).
     *
     * @param TreenodeReadOnlyInterface<NodeIdType> $node
     * @param TreenodeReadOnlyInterface<NodeIdType> $newParent
     * @param non-negative-int|null $index
     */
    public function moveNode(
        TreenodeReadOnlyInterface $node,
        TreenodeReadOnlyInterface $newParent,
        ?int $index = null
    ): void;

    /**
     * Moves an existing $node immediately before $referenceSibling (reparenting if necessary).
     *
     * @param TreenodeReadOnlyInterface<NodeIdType> $node
     * @param TreenodeReadOnlyInterface<NodeIdType> $referenceSibling
     */
    public function moveNodeBefore(
        TreenodeReadOnlyInterface $node,
        TreenodeReadOnlyInterface $referenceSibling
    ): void;

    /**
     * Moves an existing $node immediately after $referenceSibling (reparenting if necessary).
     *
     * @param TreenodeReadOnlyInterface<NodeIdType> $node
     * @param TreenodeReadOnlyInterface<NodeIdType> $referenceSibling
     */
    public function moveNodeAfter(
        TreenodeReadOnlyInterface $node,
        TreenodeReadOnlyInterface $referenceSibling
    ): void;

    /**
     * Moves an existing $node to $index within its current parent's child collection.
     *
     * @param TreenodeReadOnlyInterface<NodeIdType> $node
     * @param non-negative-int $index
     */
    public function moveNodeToIndex(TreenodeReadOnlyInterface $node, int $index): void;

    /**
     * Permanently deletes $node from the tree and frees its resources.
     *
     * @param NodeIdType $nodeId
     */
    public function deleteNode(int|string $nodeId, bool $deleteBranchOK = false): void;

    /**
     * Atomically transfers $node (and its descendants) from this tree into $targetTree,
     * placing it under $targetParent at $index (or appended at the end when $index is null).
     *
     * @param TreenodeReadOnlyInterface<NodeIdType> $node
     * @param TreeInterface<NodeIdType, TreeIdType> $targetTree
     * @param TreenodeReadOnlyInterface<NodeIdType>|null $targetParent
     * @param non-negative-int|null $index
     */
    public function transferTo(
        TreenodeReadOnlyInterface $node,
        TreeInterface $targetTree,
        ?TreenodeReadOnlyInterface $targetParent = null,
        ?int $index = null
    ): void;

    /**
     * @internal
     * @param TreenodeMutableInterface<NodeIdType> $branchRoot
     * @param TreenodeReadOnlyInterface<NodeIdType>|null $targetParent
     * @param non-negative-int|null $index
     */
    public function validateBranchAdoption(
        TreenodeMutableInterface $branchRoot,
        ?TreenodeReadOnlyInterface $targetParent = null,
        ?int $index = null
    ): void;

    /**
     * @internal
     * @param TreenodeMutableInterface<NodeIdType> $branchRoot
     * @param TreenodeReadOnlyInterface<NodeIdType>|null $targetParent
     * @param non-negative-int|null $index
     */
    public function adoptBranch(
        TreenodeMutableInterface $branchRoot,
        ?TreenodeReadOnlyInterface $targetParent = null,
        ?int $index = null
    ): void;
}
