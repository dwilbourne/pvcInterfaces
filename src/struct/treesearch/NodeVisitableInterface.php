<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\treesearch;

/**
 * Required for depth-first post-order searches to track per-node visitation state.
 *
 * @template NodeIdType of array-key
 * @extends NodeSearchableInterface<NodeIdType>
 */
interface NodeVisitableInterface extends NodeSearchableInterface
{
    public function initializeVisitStatus(): void;

    public function getVisitStatus(): VisitStatus;

    public function setVisitStatus(VisitStatus $status): void;
}
