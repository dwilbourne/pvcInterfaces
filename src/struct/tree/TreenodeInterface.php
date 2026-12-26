<?php

/**
 * @author: Doug Wilbourne (dougwilbourne@gmail.com)
 */

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

use pvc\interfaces\struct\collection\CollectionInterface;
use pvc\interfaces\struct\tree\core\TreenodeCoreInterface;
use pvc\interfaces\struct\treesearch\NodeVisitableInterface;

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
     * dehydrate
     * @return TreenodeDtoType
     */
    public function dehydrate(): TreenodeDtoInterface;

    /**
     * there is no hydrate method, nodes are created in a hydrated state
     */

    /**
     * There is no setNodeId method, nodes are created such that all
     * required properties are set simultaneously
     * @return NodeIdType
     */
    public function getNodeId();

    /**
     * @param NodeIdType|null $parentId
     * parent node must be in the same tree.
     *
     * @return void
     */
    public function setParent($parentId): void;

    /**
     * @return NodeType|null
     */
    public function getParent(): ?TreenodeInterface;

    /**
     * getChildren
     * @return CollectionInterface<NodeIdType, NodeType>
     */
    public function getChildren(): CollectionInterface;

    /**
     * @return array<NodeIdType, NodeType>
     */
    public function getDescendants(): array;


    /**
     * nodes can move between trees
     * @param TreeType $tree
     * @param NodeIdType $parentId
     */
    public function setTree(TreeInterface $tree, int|string $parentId): void;

    /**
     * @return TreeType
     */
    public function getTree();

    /**
     * methods describing the nature of the node.
     */

    /**
     * @param  NodeType  $node
     *
     * @return bool
     *
     * In order to ensure we do not create a circular graph when setting a parent,
     * we need this method.
     *
     * The obvious way to implement this is via recursion.  That implementation
     * is going to involve a call to parent->isDescendantOf, which means it must be
     * part of the interface, even if it seems a little out of place.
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
