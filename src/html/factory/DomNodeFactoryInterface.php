<?php

namespace pvc\interfaces\html\factory;

use pvc\interfaces\html\dom\DomNodeReadOnlyInterface;

interface DomNodeFactoryInterface
{
    public function makeElement(string $name): DomNodeReadOnlyInterface;

    public function makeComment(): DomNodeReadOnlyInterface;

    public function makeTextNode(): DomNodeReadOnlyInterface;
}