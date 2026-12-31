<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

use pvc\interfaces\struct\collection\CollectionInterface;
use pvc\interfaces\struct\tree\dto\TreeDtoInterface;
use pvc\interfaces\struct\tree\dto\TreenodeDtoInterface;

/**
 * Aggregate Root governing single-root tree topology, mutations, transfers, and hydration.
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

    public function isOrdered(): bool;

    /**
     * @internal
     * @return TreeFactoryInterface<NodeIdType, TreeIdType>
     */
    public function getTreeFactory(): TreeFactoryInterface;

    /**
     * @return TreenodeInterface<NodeIdType>|null
     */
    public function getRoot(): ?TreenodeInterface;

    /**
     * @param NodeIdType $nodeId
     */
    public function hasNode(int|string $nodeId): bool;

    /**
     * @param NodeIdType $nodeId
     * @return TreenodeInterface<NodeIdType>|null
     */
    public function getNode(int|string $nodeId): ?TreenodeInterface;

    /**
     * @return CollectionInterface<NodeIdType, TreenodeInterface<NodeIdType>>
     */
    public function getNodeCollection(): CollectionInterface;

    /**
     * @param TreenodeInterface<NodeIdType> $node
     *
     * @return CollectionInterface<NodeIdType, TreenodeInterface<NodeIdType>>
     */
    public function getChildrenOf(TreenodeInterface $node
    ): CollectionInterface;

    /**
     * Adds the root node (when $parent is null and tree is empty) or appends a child under $parent.
     *
     * @param NodeIdType $nodeId
     * @param TreenodeInterface<NodeIdType>|null $parent
     * @return TreenodeInterface<NodeIdType>
     */
    public function addNode(int|string $nodeId, ?TreenodeInterface $parent = null): TreenodeInterface;

    /**
     * @param TreenodeInterface<NodeIdType> $node
     * @param TreenodeInterface<NodeIdType> $newParent
     */
    public function moveNode(TreenodeInterface $node, TreenodeInterface $newParent): void;

    /**
     * @param TreenodeInterface<NodeIdType> $node
     * @param TreenodeInterface<NodeIdType> $referenceSibling
     */
    public function insertNodeBefore(TreenodeInterface $node, TreenodeInterface $referenceSibling): void;

    /**
     * @param TreenodeInterface<NodeIdType> $node
     * @param TreenodeInterface<NodeIdType> $referenceSibling
     */
    public function insertNodeAfter(TreenodeInterface $node, TreenodeInterface $referenceSibling): void;

    /**
     * @param TreenodeInterface<NodeIdType> $node
     * @param non-negative-int $index
     */
    public function moveNodeToIndex(TreenodeInterface $node, int $index): void;

    /**
     * Permanently deletes $node from the tree and frees its resources.
     *
     * @param NodeIdType $nodeId
     */
    public function deleteNode(int|string $nodeId, bool $deleteBranchOK = false): void;

    /**
     * Atomically transfers $node (and its descendants) from this tree into $targetTree.
     *
     * @param TreenodeInterface<NodeIdType> $node
     * @param TreeInterface<NodeIdType, TreeIdType> $targetTree
     * @param TreenodeInterface<NodeIdType>|null $targetParent
     */
    public function transferTo(
        TreenodeInterface $node,
        TreeInterface $targetTree,
        ?TreenodeInterface $targetParent = null
    ): void;

    /**
     * @internal
     * @param MutableTreenodeInterface<NodeIdType> $branchRoot
     * @param TreenodeInterface<NodeIdType>|null $targetParent
     */
    public function validateBranchAdoption(
        MutableTreenodeInterface $branchRoot,
        ?TreenodeInterface $targetParent = null
    ): void;

    /**
     * @internal
     * @param MutableTreenodeInterface<NodeIdType> $branchRoot
     * @param TreenodeInterface<NodeIdType>|null $targetParent
     */
    public function adoptBranch(MutableTreenodeInterface $branchRoot, ?TreenodeInterface $targetParent = null): void;

    /**
     * @param TreenodeInterface<NodeIdType> $node
     * @return TreenodeDtoInterface<NodeIdType, TreeIdType>
     */
    public function dehydrateNode(TreenodeInterface $node): TreenodeDtoInterface;

    /**
     * @return TreeDtoInterface<NodeIdType, TreeIdType>
     */
    public function dehydrate(): TreeDtoInterface;

    /**
     * @param TreeDtoInterface<NodeIdType, TreeIdType> $dto
     */
    public function hydrate(TreeDtoInterface $dto): void;

    /**
     * @param TreenodeInterface<NodeIdType>|TreenodeDtoInterface<NodeIdType, TreeIdType> $node
     */
    public static function rootTest(TreenodeInterface|TreenodeDtoInterface $node): bool;
}
