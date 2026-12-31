<?php

namespace pvc\interfaces\html\dom;

use pvc\interfaces\html\content_model\ContentModelInterface;
use pvc\interfaces\html\element\ElementInterface;
use pvc\interfaces\struct\collection\BaseCollectionInterface;
use pvc\interfaces\struct\collection\OrderedElementInterface;
use pvc\interfaces\struct\tree\TreeInterface;
use pvc\interfaces\struct\tree\TreenodeInterface;

/**
 * @template NodeIdType of array-key
 * @template NodeType of TreenodeInterface
 * @template TreeIdType of array-key
 * @template TreeType of TreeInterface
 * @template CollectionType of BaseCollectionInterface
 * @extends TreenodeInterface<NodeIdType, DomNodeInterface, NodeIdType, TreeInterface, CollectionType>
 */
interface DomNodeInterface extends ContentModelInterface, ElementInterface, OrderedElementInterface, TreenodeInterface
{
    /**
     * hasAncestorNamed
     * @param  string  $name
     * @return bool
     */
    public function hasAncestorNamed(string $name): bool;
}