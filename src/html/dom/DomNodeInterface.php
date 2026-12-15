<?php

namespace pvc\interfaces\html\dom;

use pvc\interfaces\html\content_model\ContentModelInterface;
use pvc\interfaces\html\element\ElementInterface;
use pvc\interfaces\struct\collection\CollectionInterface;
use pvc\interfaces\struct\collection\IndexedElementInterface;
use pvc\interfaces\struct\tree\TreeInterface;
use pvc\interfaces\struct\tree\TreenodeInterface;

/**
 * @template NodeIdType of array-key
 * @template NodeType of TreenodeInterface
 * @template TreeIdType of array-key
 * @template TreeType of TreeInterface
 * @template CollectionType of CollectionInterface
 * @extends TreenodeInterface<NodeIdType, DomNodeInterface, NodeIdType, TreeInterface, CollectionType>
 */
interface DomNodeInterface extends ContentModelInterface, ElementInterface, IndexedElementInterface, TreenodeInterface
{
    /**
     * hasAncestorNamed
     * @param  string  $name
     * @return bool
     */
    public function hasAncestorNamed(string $name): bool;
}