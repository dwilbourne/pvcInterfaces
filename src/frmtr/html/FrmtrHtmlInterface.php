<?php

namespace pvc\interfaces\frmtr\html;

use pvc\interfaces\frmtr\FrmtrGenericInterface;
use pvc\interfaces\html\dom\DomNodeReadOnlyInterface;

/**
 * @extends FrmtrGenericInterface<DomNodeReadOnlyInterface>
 */
interface FrmtrHtmlInterface extends FrmtrGenericInterface
{
    /**
     * format
     *
     * @param  DomNodeReadOnlyInterface  $value
     *
     * @return string
     */
    public function format($value): string;

}