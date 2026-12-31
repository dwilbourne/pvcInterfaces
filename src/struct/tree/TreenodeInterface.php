<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

use pvc\interfaces\struct\collection\BaseCollectionInterface;

/**
 * Public read-only contract for a node within a Tree.
 *
 * @template NodeIdType of array-key
 * @template CollectionType of BaseCollectionInterface
 */
interface TreenodeInterface
{
    /**
     * @return TreeInterface<NodeIdType, array-key>
     */
    public function getTree(): TreeInterface;

    /**
     * @return NodeIdType
     */
    public function getNodeId(): int|string;

    /**
     * @return TreenodeInterface<NodeIdType, CollectionType>|null
     */
    public function getParent(): ?TreenodeInterface;

    /**
     * @return CollectionType
     */
    public function getChildren(): BaseCollectionInterface;

    /**
     * @param NodeIdType $nodeId
     * @return TreenodeInterface<NodeIdType, CollectionType>|null
     */
    public function getChild(int|string $nodeId): ?TreenodeInterface;

    /**
     * Always returns a CollectionInterface (empty if root or only child).
     *
     * @return BaseCollectionInterface<NodeIdType, TreenodeInterface<NodeIdType, CollectionType>>
     */
    public function getSiblings(): BaseCollectionInterface;

    /**
     * @return BaseCollectionInterface<NodeIdType, TreenodeInterface<NodeIdType, CollectionType>>
     */
    public function getAncestors(): BaseCollectionInterface;

    /**
     * @return BaseCollectionInterface<NodeIdType, TreenodeInterface<NodeIdType, CollectionType>>
     */
    public function getDescendants(): BaseCollectionInterface;

    /**
     * @param TreenodeInterface<NodeIdType, CollectionType> $node
     */
    public function isChildOf(TreenodeInterface $node): bool;

    /**
     * @param TreenodeInterface<NodeIdType, CollectionType> $node
     */
    public function isDescendantOf(TreenodeInterface $node): bool;

    /**
     * @param TreenodeInterface<NodeIdType, CollectionType> $node
     */
    public function isAncestorOf(TreenodeInterface $node): bool;

    public function isRoot(): bool;

    public function isLeaf(): bool;

    public function hasChildren(): bool;

    /**
     * @return non-negative-int
     */
    public function getDepth(): int;
}
