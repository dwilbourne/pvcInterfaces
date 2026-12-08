<?php

namespace pvc\interfaces\struct\tree\core;

/**
 * @template NodeIdType of array-key
 *
 * This is the most basic common interface between dtos, treenodes and
 * searchable nodes.
 *
 * NodeSearchableInterface::search takes a startNode as an argument. $startNode
 * implements NodeSearchableInterface, which extends HasNodeIdInterface.
 * Searchable nodes do not necessarily implement the concept of belonging to a
 * tree.
 *
 * Dtos, whose purpose is to get data to/from a repository, only have ids, one of
 * which is returned by getNodeId.  They implement TreenodeCoreInterface, which
 * extends this interface.
 *
 * TreenodeInterface extends TreenodeCoreInterface and NodeSearchableInterface.
 *
 *
 */
interface HasNodeIdInterface
{
    /**
     * getNodeId
     * @return NodeIdType
     * calling getNodeId on an uninitialized node is an error
     */
    public function getNodeId();

}