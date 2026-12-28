<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

use pvc\interfaces\struct\collection\CollectionInterface;
use pvc\interfaces\struct\collection\OrderedElementInterface;
use pvc\interfaces\struct\tree\collection\SearchableChildrenInterface;
use pvc\interfaces\struct\treesearch\NodeSearchableInterface;

/**
 * Public read-only contract for a node within a Tree.
 *
 * @template NodeIdType of array-key
 * @extends NodeSearchableInterface<NodeIdType>
 */
interface TreenodeInterface extends NodeSearchableInterface, OrderedElementInterface
{
    /**
     * @return TreeInterface<NodeIdType, array-key>
     */
    public function getTree(): TreeInterface;

    /**
     * @return TreenodeInterface<NodeIdType>|null
     */
    public function getParent(): ?TreenodeInterface;

    /**
     * @return SearchableChildrenInterface<NodeIdType, TreenodeInterface<NodeIdType>>
     */
    public function getChildren(): SearchableChildrenInterface;

    /**
     * @param NodeIdType $nodeId
     * @return TreenodeInterface<NodeIdType>|null
     */
    public function getChild(int|string $nodeId): ?TreenodeInterface;

    /**
     * Always returns a CollectionInterface (empty if root or only child).
     *
     * @return CollectionInterface<NodeIdType, TreenodeInterface<NodeIdType>>
     */
    public function getSiblings(): CollectionInterface;

    /**
     * @return CollectionInterface<NodeIdType, TreenodeInterface<NodeIdType>>
     */
    public function getAncestors(): CollectionInterface;

    /**
     * @return CollectionInterface<NodeIdType, TreenodeInterface<NodeIdType>>
     */
    public function getDescendants(): CollectionInterface;

    /**
     * @param TreenodeInterface<NodeIdType> $node
     */
    public function isChildOf(TreenodeInterface $node): bool;

    /**
     * @param TreenodeInterface<NodeIdType> $node
     */
    public function isDescendantOf(TreenodeInterface $node): bool;

    /**
     * @param TreenodeInterface<NodeIdType> $node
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
