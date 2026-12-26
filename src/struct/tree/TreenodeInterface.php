<?php

/**
 * @author: Doug Wilbourne (dougwilbourne@gmail.com)
 */

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

use pvc\interfaces\struct\collection\CollectionInterface;
use pvc\interfaces\struct\treesearch\NodeVisitableInterface;
use pvc\interfaces\struct\treesearch\SearchableChildrenInterface;

/**
 * Interface TreenodeInterface defines the basic operations for a generic tree node.
 *
 * each node has an id which is unique within the tree.  That id will be used as
 * a key in collections and arrays so it is typed as a generic array-key,
 * leaving the implementor to choose between integers and strings.
 *
 * Since nodes will almost certainly be subclassed, treenodes themselves are generic also.
 *
 * Each node has a collection of children.  The type of collection can vary so
 * it is also generic.
 *
 * Nodes implement a read only interface and the concrete nodes themselves
 * can only be accessed by the containing tree.  In other words, trees create
 * their own (concrete) nodes and they never return a concrete instance, they return
 * NodeInterface which is readonly.  So nodes cannot be mutated except via
 * methods that the tree exposes.
 *
 * @template NodeIdType of array-key
 * @template NodeType of TreenodeInterface
 * @template TreeIdType of array-key
 * @template TreeType of TreeInterface
 * @template TreenodeDtoType of TreenodeDtoInterface
 * @extends TreenodeCoreInterface<NodeIdType, TreeIdType>
 * @extends NodeVisitableInterface<NodeIdType, NodeType>
 */
interface TreenodeInterface extends TreenodeCoreInterface, NodeVisitableInterface
{
    /**
     * methods necessary to implement the basic rules of creating and using
     * treenodes
     */

    /**
     * @return TreeType
     */
    public function getTree();

    /**
     * @return NodeType|null
     */
    public function getParent(): ?TreenodeInterface;

    /**
     * getChildren
     * @return SearchableChildrenInterface<NodeIdType, NodeType>
     */
    public function getChildren(): SearchableChildrenInterface;

    /**
     * @return array<NodeIdType, NodeType>
     */
    public function getDescendants(): array;

    /**
     * @return array<NodeIdType, NodeType>
     */
    public function getAncestors(): array;

    /**
     * methods describing the nature of the node.
     */

    /**
     * @param  NodeType  $node
     * @return bool
     */
    public function isChildOf(TreenodeInterface $node): bool;

    /**
     * @param  NodeType  $node
     * @return bool
     */
    public function isDescendantOf($node): bool;

    /**
     * @param  NodeType  $node
     *
     * @return bool
     */
    public function isAncestorOf($node): bool;

    public function isRoot(): bool;

    /**
     * methods related to children / siblings
     */

    /**
     * @return bool
     */
    public function hasChildren(): bool;

    /**
     * @function getChild
     * @param NodeIdType $nodeId
     * @return NodeType|null
     */
    public function getChild($nodeId);

    /**
     * @return CollectionInterface<NodeIdType, NodeType>|NodeType
     */
    public function getSiblings();

}
