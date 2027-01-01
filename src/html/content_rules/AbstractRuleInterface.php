<?php

namespace pvc\interfaces\html\content_rules;

use pvc\interfaces\html\dom\DomNodeReadOnlyInterface;

interface AbstractRuleInterface
{
    public function getContainingDomNode(): DomNodeReadOnlyInterface;
}