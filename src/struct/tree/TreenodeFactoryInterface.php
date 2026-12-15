<?php

declare(strict_types=1);

namespace pvc\interfaces\struct\tree;

/**
 * @template NodeType of TreenodeInterface
 * @template DtoType of TreenodeDtoInterface
 */
interface TreenodeFactoryInterface
{
    /**
     * @param  DtoType $dto
     * @return NodeType
     */
    public function create(TreenodeDtoInterface $dto);
}