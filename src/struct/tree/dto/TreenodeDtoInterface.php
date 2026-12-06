<?php

namespace pvc\interfaces\struct\tree\dto;

use pvc\interfaces\struct\tree\core\TreenodeCoreInterface;

/**
 * @template NodeIdType of array-key
 * @template TreeIdType of array-key
 * @extends TreenodeCoreInterface<NodeIdType, TreeIdType>
 *
 * Dtos have setters which correpsond to the getters defined in TreenodeCoreInterface.
 */
interface TreenodeDtoInterface extends TreenodeCoreInterface
{
    /**
     * @param  array{nodeId:NodeIdType, parentid:NodeIdType|null, treeId:TreeIdType}  $dtoArray
     * @return void
     */
    public function hydrate(array $dtoArray): void;
}