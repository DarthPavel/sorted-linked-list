<?php

use Pavelsholokh\SortedLinkedList\Exceptions\ListIsEmptyException;
use Pavelsholokh\SortedLinkedList\Exceptions\MismatchValueTypeException;
use Pavelsholokh\SortedLinkedList\Exceptions\ValueDoesNotExistException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Pavelsholokh\SortedLinkedList\SortedLinkedList;

class SortedLinkedListTest extends TestCase
{
    public function testEmptyList(): void
    {
        $linkedList = new SortedLinkedList();
        $this->assertEquals('The list is empty!', $linkedList->display());
    }

    public static function notEmptyListDataProvider(): array
    {
        return [
            'integers' => [
                'values' => [55, 1, 2, 0, -10, -2, 100],
                'expectedDisplayString' => '-10 => -2 => 0 => 1 => 2 => 55 => 100',
            ],
            'strings' => [
                'values' => ['act', 'cat', 'milk', 'acc', 'zebra', 'zeb ra', 'monkey', 'dog'],
                'expectedDisplayString' => 'acc => act => cat => dog => milk => monkey => zeb ra => zebra',
            ],
        ];
    }

    #[DataProvider('notEmptyListDataProvider')]
    public function testNotEmptyList(array $values, string $expectedDisplayString): void
    {
        $linkedList = new SortedLinkedList();
        foreach ($values as $value) {
            $linkedList->insert($value);
        }

        $this->assertEquals($expectedDisplayString, $linkedList->display());
    }

    public static function insertExceptionDataProvider(): array
    {
        return [
            'List of strings, insert integer' => [
                'headValue' => 'string',
                'newValue' => 1,
                'expectedException' => MismatchValueTypeException::class,
            ],
            'List of integers, insert string' => [
                'headValue' => 100,
                'newValue' => 'string',
                'expectedException' => MismatchValueTypeException::class,
            ],
        ];
    }

    #[DataProvider('insertExceptionDataProvider')]
    public function testInsertException(int|string $headValue, int|string $newValue, string $expectedException): void
    {
        $this->expectException($expectedException);

        $linkedList = new SortedLinkedList();
        $linkedList->insert($headValue);
        $linkedList->insert($newValue);
    }

    public static function searchDataProvider(): array
    {
        return [
            'integers' => [
                'values' => [1, 2, 3],
            ],
            'strings' => [
                'values' => ['a', 'b', 'c d e'],
            ],
        ];
    }

    #[DataProvider('searchDataProvider')]
    public function testSearch(array $values): void
    {
        $list = new SortedLinkedList();
        foreach ($values as $value) {
            $list->insert($value);
            $this->assertEquals($value, $list->search($value)->getValue());
        }
    }

    public function testSearchException(): void
    {
        $this->expectException(ValueDoesNotExistException::class);

        $list = new SortedLinkedList();
        $list->insert(1);
        $list->search(22);
    }

    public function testIsInList(): void
    {
        $list = new SortedLinkedList();
        $list->insert(1);
        $this->assertTrue($list->isInList(1));
        $this->assertFalse($list->isInList(2));
    }

    public function testDelete(): void
    {
        $list = new SortedLinkedList();
        $list->insert(1);
        $list->insert(2);
        $list->insert(3);
        $list->insert(4);

        $list->delete(2);
        $this->assertEquals('1 => 3 => 4', $list->display());

        $list->delete(1);
        $this->assertEquals('3 => 4', $list->display());

        $list->delete(4);
        $this->assertEquals('3', $list->display());

        $list->delete(3);
        $this->assertEquals('The list is empty!', $list->display());
    }

    public static function deleteExceptionDataProvider(): array
    {
        return [
            'Empty list' => [
                'value' => null,
                'expectedException' => ListIsEmptyException::class,
            ],
            'Mismatched values' => [
                'value' => 'some value',
                'expectedException' => MismatchValueTypeException::class,
            ],
            'Value does not exist' => [
                'value' => 1,
                'expectedException' => ValueDoesNotExistException::class,
            ],
        ];
    }

    #[DataProvider('deleteExceptionDataProvider')]
    public function testDeleteException(mixed $value, string $expectedException): void
    {
        $this->expectException($expectedException);

        $list = new SortedLinkedList();
        if (!\is_null($value)) {
            $list->insert($value);
        }

        $list->delete(33333);
    }
}
