<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree\dto;

use pvc\interfaces\struct\collection\OrderedElementInterface;

/**
 * Immutable Value Object representing a dehydrated node for persistence/serialization.
 *
 * @template NodeIdType of array-key
 * @template TreeIdType of array-key
 */
interface TreenodeDtoInterface extends OrderedElementInterface
{
    /**
     * @return NodeIdType
     */
    public function getNodeId(): int|string;

    /**
     * @return TreeIdType|null
     */
    public function getTreeId(): int|string|null;

    /**
     * @return NodeIdType|null
     */
    public function getParentId(): int|string|null;

    /**
     * @return non-negative-int
     */
    public function getIndex(): int;

    public function hasIndex(): bool;
}
