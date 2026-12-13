<?php

namespace pvc\interfaces\factory;

/**
 * @template Type
 */
interface FactoryInterface
{
    /**
     * create
     * @param mixed ...$args
     * @return Type
     */
    public function create(...$args);
}