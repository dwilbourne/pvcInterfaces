<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

use pvc\interfaces\struct\collection\OrderedCollectionInterface;
use pvc\interfaces\struct\treesearch\NodeSearchableInterface;

/**
 * Public read-only contract for a node within a Tree.
 *
 * @template NodeIdType of array-key
 * @extends NodeSearchableInterface<NodeIdType>
 */
interface TreenodeReadOnlyInterface extends NodeSearchableInterface
{
    /**
     * @return TreeInterface<NodeIdType, covariant array-key>
     */
    public function getTree(): TreeInterface;

    /**
     * @return NodeIdType
     */
    public function getNodeId(): int|string;

    /**
     * @return TreenodeReadOnlyInterface<NodeIdType>|null
     */
    public function getParent(): ?TreenodeReadOnlyInterface;

    /**
     * @return OrderedCollectionInterface<NodeIdType, TreenodeReadOnlyInterface<NodeIdType>>
     */
    public function getChildren(): OrderedCollectionInterface;

    /**
     * @param NodeIdType $nodeId
     * @return TreenodeReadOnlyInterface<NodeIdType>|null
     */
    public function getChild(int|string $nodeId): ?TreenodeReadOnlyInterface;

    /**
     * Always returns an OrderedCollectionInterface (empty if root or only child).
     *
     * @return OrderedCollectionInterface<NodeIdType, TreenodeReadOnlyInterface<NodeIdType>>
     */
    public function getSiblings(): OrderedCollectionInterface;

    /**
     * @return OrderedCollectionInterface<NodeIdType, TreenodeReadOnlyInterface<NodeIdType>>
     */
    public function getAncestors(): OrderedCollectionInterface;

    /**
     * @return OrderedCollectionInterface<NodeIdType, TreenodeReadOnlyInterface<NodeIdType>>
     */
    public function getDescendants(): OrderedCollectionInterface;

    /**
     * @param TreenodeReadOnlyInterface<NodeIdType> $node
     */
    public function isChildOf(TreenodeReadOnlyInterface $node): bool;

    /**
     * @param TreenodeReadOnlyInterface<NodeIdType> $node
     */
    public function isDescendantOf(TreenodeReadOnlyInterface $node): bool;

    /**
     * @param TreenodeReadOnlyInterface<NodeIdType> $node
     */
    public function isAncestorOf(TreenodeReadOnlyInterface $node): bool;

    public function isRoot(): bool;

    public function isLeaf(): bool;

    public function hasChildren(): bool;

    /**
     * @return non-negative-int
     */
    public function getDepth(): int;
}
