<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

// Casos de prueba de la especificación 08_Efficient_Sort.md (11 filas).
//
// Adaptación PHP: `null` representa `absent` (el contrato usa ?array) y se
// distingue de `[]`, `[0]` y `[-1]`. Los arrays de PHP son valores: quick/heap
// reciben y devuelven por referencia (identidad observable); merge/rojo-negro
// dejan la entrada intacta y se verifica su contenido, no la identidad.
// Las invariantes de heap y árbol se comprueban aquí leyendo `heapBuild`,
// `siftDown` y `rbSnapshot`, nunca mediante un booleano opaco de `src/`.

final class EfficientSortTest extends TestCase
{
    /** @return array<string, array{list<array{list<int>, list<int>}>}> */
    public static function sortCases(): array
    {
        return [
            'unordered sequence' => [[[[12, 11, 13, 5, 6, 7], [5, 6, 7, 11, 12, 13]]]],
            'sequence with duplicates' => [[[[4, 10, 3, 5, 1, 4], [1, 3, 4, 4, 5, 10]]]],
            'all equal' => [[[[5, 5, 5], [5, 5, 5]]]],
            'ascending' => [[[[1, 2, 3, 4, 5], [1, 2, 3, 4, 5]]]],
            'reverse-ordered sequence' => [[[[9, 8, 7, 6, 5, 4], [4, 5, 6, 7, 8, 9]]]],
            'odd and even sized sequences' => [[
                [[3, 1, 2], [1, 2, 3]],
                [[4, 2, 1, 3], [1, 2, 3, 4]],
            ]],
            'sequence with negatives' => [[[[0, -5, 7, -2, 3], [-5, -2, 0, 3, 7]]]],
            'two elements' => [[
                [[2, 1], [1, 2]],
                [[1, 2], [1, 2]],
                [[1, 1], [1, 1]],
            ]],
            'repeated negatives' => [[[[-1, 0, -1], [-1, -1, 0]]]],
            'single element and empty' => [[
                [[1], [1]],
                [[], []],
            ]],
        ];
    }

    /** @param list<array{list<int>, list<int>}> $pairs */
    #[\PHPUnit\Framework\Attributes\DataProvider('sortCases')]
    public function testQuickSort(array $pairs): void
    {
        foreach ($pairs as [$standardInput, $standardOutput]) {
            $arr = $standardInput;
            $result = &EfficientSort::quickSort($arr);
            $this->assertSortedInPlace('quickSort', $arr, $result, $standardInput, $standardOutput);
        }
    }

    /** @param list<array{list<int>, list<int>}> $pairs */
    #[\PHPUnit\Framework\Attributes\DataProvider('sortCases')]
    public function testHeapSort(array $pairs): void
    {
        foreach ($pairs as [$standardInput, $standardOutput]) {
            $arr = $standardInput;
            $result = &EfficientSort::heapSort($arr);
            $this->assertSortedInPlace('heapSort', $arr, $result, $standardInput, $standardOutput);
        }
    }

    /** @param list<array{list<int>, list<int>}> $pairs */
    #[\PHPUnit\Framework\Attributes\DataProvider('sortCases')]
    public function testMergeSort(array $pairs): void
    {
        foreach ($pairs as [$standardInput, $standardOutput]) {
            $arr = $standardInput;
            $result = EfficientSort::mergeSort($arr);
            self::assertSame($standardOutput, $result, 'mergeSort should return ' . json_encode($standardOutput));
            self::assertSame($standardInput, $arr, 'mergeSort should not alter its input');
        }
    }

    /** @param list<array{list<int>, list<int>}> $pairs */
    #[\PHPUnit\Framework\Attributes\DataProvider('sortCases')]
    public function testRedBlackTreeSort(array $pairs): void
    {
        foreach ($pairs as [$standardInput, $standardOutput]) {
            $arr = $standardInput;
            $result = EfficientSort::redBlackTreeSort($arr);
            self::assertSame($standardOutput, $result, 'redBlackTreeSort should return ' . json_encode($standardOutput));
            self::assertSame($standardInput, $arr, 'redBlackTreeSort should not alter its input');
        }
    }

    public function testAbsentInputReturnsAbsentDistinctFromPresentValues(): void
    {
        $absent = null;
        self::assertNull(EfficientSort::quickSort($absent), 'quickSort should return absent for absent input');
        $absent = null;
        self::assertNull(EfficientSort::heapSort($absent), 'heapSort should return absent for absent input');
        self::assertNull(EfficientSort::mergeSort(null), 'mergeSort should return absent for absent input');
        self::assertNull(EfficientSort::redBlackTreeSort(null), 'redBlackTreeSort should return absent for absent input');

        foreach ([[], [0], [-1]] as $present) {
            $arr = $present;
            self::assertSame($present, EfficientSort::quickSort($arr), 'quickSort should keep present ' . json_encode($present) . ' distinct from absent');
            $arr = $present;
            self::assertSame($present, EfficientSort::heapSort($arr), 'heapSort should keep present ' . json_encode($present) . ' distinct from absent');
            self::assertSame($present, EfficientSort::mergeSort($present), 'mergeSort should keep present ' . json_encode($present) . ' distinct from absent');
            self::assertSame($present, EfficientSort::redBlackTreeSort($present), 'redBlackTreeSort should keep present ' . json_encode($present) . ' distinct from absent');
        }
    }

    /** @return array<string, array{list<int>}> */
    public static function heapInputs(): array
    {
        return [
            'unordered even size' => [[12, 11, 13, 5, 6, 7]],
            'unordered odd size' => [[4, 10, 3, 5, 1]],
            'duplicates and negatives' => [[0, -5, 7, -5, 3, 7, 0]],
            'ascending' => [[1, 2, 3, 4, 5, 6]],
            'reverse' => [[9, 8, 7, 6, 5]],
            'left child only' => [[1, 2, 3, 4]],
        ];
    }

    /** @param list<int> $standardInput */
    #[\PHPUnit\Framework\Attributes\DataProvider('heapInputs')]
    public function testHeapBuildProducesMaxHeap(array $standardInput): void
    {
        $arr = $standardInput;
        EfficientSort::heapBuild($arr);

        self::assertSame($this->sorted($standardInput), $this->sorted($arr), 'heapBuild should preserve the multiset of values');
        self::assertTrue($this->isMaxHeap($arr, count($arr)), 'heapBuild should leave parent >= children');
    }

    /** @param list<int> $standardInput */
    #[\PHPUnit\Framework\Attributes\DataProvider('heapInputs')]
    public function testSiftDownKeepsHeapAfterEachExtraction(array $standardInput): void
    {
        $arr = $standardInput;
        EfficientSort::heapBuild($arr);
        $total = count($arr);

        for ($active = $total; $active > 1; $active--) {
            [$arr[0], $arr[$active - 1]] = [$arr[$active - 1], $arr[0]];
            EfficientSort::siftDown($arr, $active - 1, 0);
            $step = "after extraction with {$active} active";

            self::assertTrue($this->isMaxHeap($arr, $active - 1), "siftDown should restore parent >= children {$step}");
            $suffix = array_slice($arr, $active - 1);
            self::assertSame($this->sorted($suffix), $suffix, "sorted suffix should hold {$step}");
            if ($active - 1 > 0) {
                self::assertLessThanOrEqual(
                    min($suffix),
                    max(array_slice($arr, 0, $active - 1)),
                    "prefix values should be <= suffix values {$step}",
                );
            }
        }
        self::assertSame($this->sorted($standardInput), $arr, 'extractions should end with the sorted sequence');
    }

    /** @return array<string, array{list<int>}> */
    public static function treeInputs(): array
    {
        return [
            'left rotation [1, 2]' => [[1, 2]],
            'right rotation and colors [3, 2, 1]' => [[3, 2, 1]],
            'combined rotations [3, 1, 2]' => [[3, 1, 2]],
            'propagation ascending' => [[1, 2, 3, 4, 5, 6, 7]],
            'propagation descending' => [[7, 6, 5, 4, 3, 2, 1]],
            'counts with duplicates' => [[2, 2, 1, 3, 2]],
        ];
    }

    /** @param list<int> $standardInput */
    #[\PHPUnit\Framework\Attributes\DataProvider('treeInputs')]
    public function testRedBlackInvariantsAfterEachInsertion(array $standardInput): void
    {
        $tree = RedBlackTree::rbEmpty();
        self::assertNotNull($tree, 'rbEmpty should return a present tree');
        self::assertNull($tree->rbSnapshot(), 'rbEmpty should have a NIL root');
        self::assertSame([], $tree->rbToSequence(), 'rbEmpty should emit an empty sequence');

        $inserted = [];
        foreach ($standardInput as $value) {
            $tree = $tree->rbInsert($value);
            self::assertNotNull($tree, "rbInsert should return a present tree after inserting {$value}");
            $inserted[] = $value;
            $step = 'after inserting ' . json_encode($inserted);

            $root = $tree->rbSnapshot();
            self::assertNotNull($root, "root should exist {$step}");
            self::assertFalse($root['isRed'], "root should be black {$step}");
            $total = $this->checkNode($root, null, null, $step);
            self::assertSame(count($inserted), $total['count'], "counts should sum to the insertions {$step}");
            self::assertSame($this->sorted($inserted), $tree->rbToSequence(), "in-order should emit sorted values {$step}");
        }
    }

    /** @param list<int> $arr */
    private function assertSortedInPlace(string $name, array &$arr, ?array &$result, array $input, array $expected): void
    {
        $label = $name . ' ' . json_encode($input);
        self::assertSame($expected, $arr, "{$label} should sort the argument in place to " . json_encode($expected));
        self::assertSame($expected, $result, "{$label} should return " . json_encode($expected));
        self::assertIsArray($result, "{$label} should return a present sequence");
        $result[] = 99;
        self::assertSame($arr, $result, "{$label} should return the same container it received");
    }

    /** @param list<int> $arr @return list<int> */
    private function sorted(array $arr): array
    {
        sort($arr);
        return $arr;
    }

    /** @param list<int> $arr */
    private function isMaxHeap(array $arr, int $n): bool
    {
        for ($child = 1; $child < $n; $child++) {
            if ($arr[intdiv($child - 1, 2)] < $arr[$child]) {
                return false;
            }
        }
        return true;
    }

    /**
     * @param array<string, mixed>|null $node
     * @return array{count: int, black: int}
     */
    private function checkNode(?array $node, ?int $low, ?int $high, string $step): array
    {
        if ($node === null) {
            return ['count' => 0, 'black' => 1];
        }
        $key = $node['key'];
        self::assertGreaterThan(0, $node['count'], "count should be positive for key {$key} {$step}");
        if ($low !== null) {
            self::assertGreaterThan($low, $key, "key {$key} should respect the ancestor lower bound {$step}");
        }
        if ($high !== null) {
            self::assertLessThan($high, $key, "key {$key} should respect the ancestor upper bound {$step}");
        }
        if ($node['isRed']) {
            foreach (['left', 'right'] as $side) {
                self::assertFalse($node[$side]['isRed'] ?? false, "red node {$key} should have no red {$side} child {$step}");
            }
        }
        self::assertFalse($node['right']['isRed'] ?? false, "node {$key} should have no red right link {$step}");

        $left = $this->checkNode($node['left'], $low, $key, $step);
        $right = $this->checkNode($node['right'], $key, $high, $step);
        self::assertSame($left['black'], $right['black'], "black height should match below key {$key} {$step}");

        return [
            'count' => $node['count'] + $left['count'] + $right['count'],
            'black' => $left['black'] + ($node['isRed'] ? 0 : 1),
        ];
    }
}
