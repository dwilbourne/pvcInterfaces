<?php

namespace pvc\interfaces\html\dom;

use pvc\interfaces\html\content_model\ContentModelInterface;
use pvc\interfaces\html\element\ElementInterface;
use pvc\interfaces\struct\collection\BaseCollectionInterface;
use pvc\interfaces\struct\collection\OrderedElementInterface;
use pvc\interfaces\struct\tree\TreeInterface;
use pvc\interfaces\struct\tree\TreenodeReadOnlyInterface;

/**
 * @template NodeIdType of array-key
 * @template NodeType of TreenodeReadOnlyInterface
 * @template TreeIdType of array-key
 * @template TreeType of TreeInterface
 * @template CollectionType of BaseCollectionInterface
 * @extends TreenodeReadOnlyInterface<NodeIdType, DomNodeReadOnlyInterface, NodeIdType, TreeInterface, CollectionType>
 */
interface DomNodeReadOnlyInterface extends ContentModelInterface, ElementInterface, OrderedElementInterface, TreenodeReadOnlyInterface
{
    /**
     * hasAncestorNamed
     * @param  string  $name
     * @return bool
     */
    public function hasAncestorNamed(string $name): bool;
}