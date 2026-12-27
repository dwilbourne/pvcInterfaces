<?php

namespace pvc\interfaces\struct\tree;

use pvc\interfaces\struct\collection\CollectionInterface;

/**
 * @template NodeIdType of array-key
 *
 * This interface is shared by treenode dtos and treenodes.
 */
interface TreenodeReadOnlyInterface
{
    /**
     * @return NodeIdType
     */
    public function getNodeId();

    /**
     * @return TreenodeReadOnlyInterface<NodeIdType>|null
     */
    public function getParent(): ?TreenodeReadOnlyInterface;

    /**
     * @return CollectionInterface<NodeIdType, TreenodeReadOnlyInterface<NodeIdType>>
     */
    public function getChildren();
}