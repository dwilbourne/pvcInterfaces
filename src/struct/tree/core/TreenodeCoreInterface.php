<?php

namespace pvc\interfaces\struct\tree\core;

/**
 * @template NodeIdType of array-key
 * @template TreeIdType of array-key
 * @extends HasNodeIdInterface<NodeIdType>
 *
 * This interface is shared by treenode dtos and treenodes.
 * This contains getters only.  Dtos have individual setters for the
 * properties.  On the other hand, treenodes use a hydrate method to set their
 * properties.  Therefore, only the getters are common to the both of them.
 */
interface TreenodeCoreInterface extends HasNodeIdInterface
{
    /**
     * getParentId
     * @return NodeIdType|null
     */
    public function getParentId();

    /**
     * @return TreeIdType|null
     */
    public function getTreeId();

}