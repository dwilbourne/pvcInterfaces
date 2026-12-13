<?php

namespace pvc\interfaces\struct\collection;

/**
 * @template CollectionType of CollectionInterface
 */
interface CollectionFactoryInterface
{
    /**
     * @return CollectionType
     */
    public function create(): CollectionInterface;
}