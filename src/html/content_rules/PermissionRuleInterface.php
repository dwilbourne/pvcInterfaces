<?php

namespace pvc\interfaces\html\content_rules;

use pvc\interfaces\html\content_model\ContentPermission;
use pvc\interfaces\html\dom\DomNodeReadOnlyInterface;

interface PermissionRuleInterface extends AbstractRuleInterface
{
    /**
     * @param  DomNodeReadOnlyInterface  $content
     *
     * @return ContentPermission
     */
    public function test(DomNodeReadOnlyInterface $content): ContentPermission;
}