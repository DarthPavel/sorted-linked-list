<?php

namespace Pavelsholokh\SortedLinkedList;

use Pavelsholokh\SortedLinkedList\Exceptions\ListIsEmptyException;
use Pavelsholokh\SortedLinkedList\Exceptions\MismatchValueTypeException;
use Pavelsholokh\SortedLinkedList\Exceptions\ValueDoesNotExistException;

class SortedLinkedList
{
    private ?Node $head = null;

    public function __construct() {}

    /**
     * @throws MismatchValueTypeException
     */
    public function insert(int|string $value): void
    {
        $head = $this->head;
        if (\is_null($head)) {
            $this->head = new Node($value);

            return;
        }

        if (!$this->validate($head->getValue(), $value)) {
            throw new MismatchValueTypeException(
                'Value type in the head does not match the expected new value type',
            );
        }

        $queue = [$this->head];
        $previousNode = null;

        // While the queue is not empty, try to insert a new Node.
        while ($currentNode = \array_shift($queue)) {
            $nextNode = $currentNode->getNext();
            /*
             * Case, when the value if greater or equal than the current value,
             * adding the next node to the queue and moving forward.
             */
            if ($currentNode->getValue() <= $value) {
                $queue[] = $nextNode;
                $previousNode = $currentNode;

                continue;
            }

            // If the previous node is null => we at the head of the list. Adding a new head of the list.
            if (\is_null($previousNode)) {
                $this->head = new Node($value);
                $this->head->setNext($currentNode);

                return;
            }

            /*
             * Inserting the new Node in the middle of the previous and the current.
             */
            $newNode = new Node($value);
            $previousNode->setNext($newNode);
            $newNode->setNext($currentNode);

            return;
        }

        // Insert at the end of the list because it's the greatest value
        $previousNode?->setNext(new Node($value));
    }

    /**
     * @throws ValueDoesNotExistException
     */
    public function search(int|string $value): Node
    {
        return $this->innerSearch($this->head, $value);
    }

    public function isInList(int|string $value): bool
    {
        try {
            $node = $this->innerSearch($this->head, $value);

            return true;
        } catch (ValueDoesNotExistException $e) {
            return false;
        }
    }

    public function display(): string
    {
        if (!$currentNode = $this->head) {
            return 'The list is empty!';
        }

        $values[] = $currentNode->getValue();

        while ($currentNode = $currentNode->getNext()) {
            $values[] = $currentNode->getValue();
        }

        return \implode(' => ', $values);
    }

    /**
     * @throws ListIsEmptyException|MismatchValueTypeException|ValueDoesNotExistException
     */
    public function delete(int|string $value): void
    {
        if (!$head = $this->head) {
            throw new ListIsEmptyException('The list is empty!');
        }

        if (!$this->validate($head->getValue(), $value)) {
            throw new MismatchValueTypeException('Value type in the head does not match the expected new value type.');
        }

        $queue = [$this->head];
        $previousNode = null;

        while ($currentNode = \array_shift($queue)) {
            /*
             * When we find a Node with a needed value
             */
            if ($currentNode->getValue() === $value) {
                // It means, that we're at the head of the list - we need just replace it with the next.
                if (\is_null($previousNode)) {
                    $this->head = $currentNode->getNext();

                    return;
                }

                // Otherwise - just replace the next Node in the previous Node
                $previousNode->setNext($currentNode->getNext());

                return;
            }

            $queue[] = $currentNode->getNext();
            $previousNode = $currentNode;
        }

        throw new ValueDoesNotExistException('Value does not exist.');
    }

    /**
     * Validate the value if it matches with the already existing values (value from the head is enough).
     */
    protected function validate(int|string $headValue, int|string $newValue): bool
    {
        return gettype($headValue) === gettype($newValue);
    }

    /**
     * @throws ValueDoesNotExistException
     */
    protected function innerSearch(?Node $node, int|string $value): Node
    {
        if (!$node) {
            throw new ValueDoesNotExistException("Value {$value} does not exist in the list.");
        }

        if ($node->getValue() !== $value) {
            return $this->innerSearch($node->getNext(), $value);
        }

        return $node;
    }
}
