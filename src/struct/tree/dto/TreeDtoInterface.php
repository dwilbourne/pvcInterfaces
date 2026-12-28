<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree\dto;

use pvc\interfaces\struct\collection\CollectionInterface;

/**
 * Immutable Value Object representing an entire dehydrated tree.
 *
 * @template NodeIdType of array-key
 * @template TreeIdType of array-key
 */
interface TreeDtoInterface
{
    /**
     * @return TreeIdType|null
     */
    public function getTreeId(): int|string|null;

    public function isOrdered(): bool;

    /**
     * @return CollectionInterface<NodeIdType, TreenodeDtoInterface<NodeIdType, TreeIdType>>
     */
    public function getNodes(): CollectionInterface;
}
