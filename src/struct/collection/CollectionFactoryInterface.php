<?php

namespace pvc\interfaces\struct\collection;

use ArrayIterator;

interface CollectionFactoryInterface
{
    public function create(?ArrayIterator $iterator = null): CollectionInterface;
}