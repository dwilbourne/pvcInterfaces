<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\range;

/**
 * @template RangeElementDataType of int|float
 */
interface RangeInterface
{
    /**
     * @param RangeElementDataType $min
     * @param RangeElementDataType $max
     */
    public function setRange(mixed $min, mixed $max): void;

    /**
     * @return array{RangeElementDataType, RangeElementDataType}
     */
    public function getRange(): array;

    /**
     * @return RangeElementDataType
     */
    public function getMin(): mixed;

    /**
     * @return RangeElementDataType
     */
    public function getMax(): mixed;

    /**
     * @param RangeElementDataType $x
     */
    public function isInRange(mixed $x): bool;
}
