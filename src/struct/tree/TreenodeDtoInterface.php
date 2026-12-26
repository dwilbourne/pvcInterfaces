<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

/**
 * @template NodeIdType of array-key
 * @template TreeIdType of array-key
 * @extends TreenodeCoreInterface<NodeIdType, TreeIdType>
 */
interface TreenodeDtoInterface extends TreenodeCoreInterface
{
    /**
     * @param  array{nodeId:NodeIdType, parentId:NodeIdType|null, treeId:TreeIdType}  $dtoArray
     * @return void
     */
    public function hydrate(array $dtoArray): void;
}