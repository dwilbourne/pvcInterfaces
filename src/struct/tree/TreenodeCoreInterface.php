<?php

namespace pvc\interfaces\struct\tree;

/**
 * @template NodeIdType of array-key
 * @template TreeIdType of array-key
 *
 * This interface is shared by treenode dtos and treenodes.
 */
interface TreenodeCoreInterface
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

}