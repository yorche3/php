<?php

declare(strict_types=1);

final class EfficientSort
{
    /** @param ?list<int> $arr @return ?list<int> */
    public static function &quickSort(?array &$arr): ?array
    {
        $result = null;
        return $result;
    }

    /** @param ?list<int> $arr @return ?list<int> */
    public static function mergeSort(?array $arr): ?array
    {
        return null;
    }

    /** @param ?list<int> $arr @return ?list<int> */
    public static function &heapSort(?array &$arr): ?array
    {
        $result = null;
        return $result;
    }

    /** @param ?list<int> $arr @return ?list<int> */
    public static function redBlackTreeSort(?array $arr): ?array
    {
        return null;
    }

    /** @param ?list<int> $arr @return ?list<int> */
    public static function heapBuild(?array &$arr): ?array
    {
        return null;
    }

    /**
     * @param ?list<int> $arr
     * @return ?list<int>
     * Requires 0 <= $root < $n <= count($arr).
     */
    public static function siftDown(?array &$arr, int $n, int $root): ?array
    {
        return null;
    }
}

final class RedBlackNode
{
    public int $key;
    public int $count = 1;
    public bool $isRed = true;
    public ?self $left = null;
    public ?self $right = null;

    public function __construct(int $key)
    {
    }
}

final class RedBlackTree
{
    private ?RedBlackNode $root = null;

    public static function rbEmpty(): ?self
    {
        return null;
    }

    public function rbInsert(int $value): ?self
    {
        return null;
    }

    /** @return ?list<int> */
    public function rbToSequence(): ?array
    {
        return null;
    }

    /**
     * Returns null for a NIL node, otherwise a recursive snapshot with
     * key, count, isRed, left and right entries.
     */
    public function rbSnapshot(): ?array
    {
        return null;
    }
}
