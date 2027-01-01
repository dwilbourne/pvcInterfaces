<?php

namespace pvc\interfaces\html\dom;

interface DocumentInterface
{
    /**
     * creation methods
     */
    public function createElement(string $name): DomNodeReadOnlyInterface;

    public function createComment(): DomNodeReadOnlyInterface;

    public function createTextNode(): DomNodeReadOnlyInterface;

    /**
     * tree oriented methods
     */
    //public function setNode(DomNodeInterface $node, DomNodeInterface $parent): void;

    //public function deleteNode(DomNodeInterface $node): void;

    //public function render(): string;

    /**
     * element selectors
     */
    //public function getElementById(string $id): ?DomNodeInterface;

    /**
     * @param  string  $name
     *
     * @return array<DomNodeReadOnlyInterface>
     */
    //public function getElementsByName(string $name): array;

    /**
     * @param  string  $className
     *
     * @return array<DomNodeReadOnlyInterface>
     */
    //public function getElementsByClass(string $className): array;

    /**
     * @param  string  $tagName
     *
     * @return array<DomNodeReadOnlyInterface>
     */
    //public function getElementsByTagName(string $tagName): array;

    //public function getElementByQuerySelector(string $selector): ?DomNodeInterface;

    /**
     * @param  string  $tagName
     *
     * @return array<DomNodeReadOnlyInterface>
     */
    //public function getElementsByQuerySelectorAll(string $tagName): array;
}