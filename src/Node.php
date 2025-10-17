<?php

namespace Pavelsholokh\SortedLinkedList;

class Node
{
    private ?Node $next = null;

    public function __construct(private readonly string|int $value) {}

    public function setNext(?Node $node): void
    {
        $this->next = $node;
    }

    public function getNext(): ?Node
    {
        return $this->next;
    }

    public function getValue(): string|int
    {
        return $this->value;
    }
}
