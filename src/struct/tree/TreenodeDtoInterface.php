<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

/**
 * @template NodeIdType of array-key
 * @template TreeIdType of array-key
 */
interface TreenodeDtoInterface
{
    /**
     * getNodeId
     * @return NodeIdType
     * calling getNodeId on an uninitialized node is an error
     */
    public function getNodeId();

    /**
     * getParentId
     * @return ?NodeIdType
     */
    public function getParentId();

    /**
     * @return ?TreeIdType
     */
    public function getTreeId();

    /**
     * @param  array{nodeId:NodeIdType, parentId:NodeIdType|null, treeId:TreeIdType}  $dtoArray
     * @return void
     */
    public function hydrate(array $dtoArray): void;
}