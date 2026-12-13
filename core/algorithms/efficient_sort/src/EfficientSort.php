<?php

declare(strict_types=1);

/**
 * Ordenamientos por comparación del módulo 08 (spec `08_Efficient_Sort.md`).
 *
 * Contrato: una entrada ausente (`null`) devuelve ausencia; una entrada vacía devuelve una
 * secuencia vacía presente. Sin excepciones para validar las entradas.
 *
 * Adaptación PHP: los arrays son **valores** con copia al escribir, así que la identidad solo es
 * observable devolviendo **por referencia**. `quickSort` y `heapSort` reciben y devuelven el array
 * por referencia (misma secuencia, ordenada in-place); `mergeSort` y `redBlackTreeSort` reciben la
 * entrada por valor y devuelven un array nuevo, de modo que la entrada queda intacta.
 *
 * Costes: quick es Hoare con pivote central, `O(n log n)` en promedio y `O(n^2)` en el peor caso,
 * con pila `O(log n)` porque solo recurre la partición menor; merge es `O(n log n)` en todos los
 * casos, estable y con buffer auxiliar `O(n)`; heap es `O(n log n)` con `O(1)` auxiliar sobre el
 * array mutable y construcción bottom-up `O(n)`; el árbol rojo-negro LLRB 2-3 construye en
 * `O(n log(d + 1))` y emite en `Θ(n)` repitiendo el contador de cada clave.
 *
 * La superficie de prueba (`heapBuild`, `siftDown`, `rbSnapshot`) no es API de dominio adicional:
 * existe para que `test/` verifique las invariantes del heap y del árbol.
 */
final class EfficientSort
{
    /** @param ?list<int> $arr @return ?list<int> */
    public static function &quickSort(?array &$arr): ?array
    {
        if ($arr === null) {
            return $arr;
        }
        if (count($arr) > 1) {
            self::quickSortRange($arr, 0, count($arr) - 1);
        }
        return $arr;
    }

    /** Partición de Hoare. Devuelve una frontera $j con $low <= $j < $high. */
    private static function partition(array &$arr, int $low, int $high): int
    {
        $pivot = $arr[$low + (($high - $low) >> 1)];
        $i = $low;
        $j = $high;

        while (true) {
            while ($i < $high && $arr[$i] < $pivot) {
                $i++;
            }
            while ($j > $low && $arr[$j] > $pivot) {
                $j--;
            }
            if ($i >= $j) {
                return $j;
            }
            self::swap($arr, $i, $j);
            $i++;
            $j--;
        }
    }

    /** Recurre solo la partición menor e itera la mayor: pila O(log n). */
    private static function quickSortRange(array &$arr, int $low, int $high): void
    {
        while ($low < $high) {
            $p = self::partition($arr, $low, $high);
            if ($p - $low < $high - $p - 1) {
                self::quickSortRange($arr, $low, $p);
                $low = $p + 1;
            } else {
                self::quickSortRange($arr, $p + 1, $high);
                $high = $p;
            }
        }
    }

    private static function swap(array &$arr, int $i, int $j): void
    {
        $temp = $arr[$i];
        $arr[$i] = $arr[$j];
        $arr[$j] = $temp;
    }

    /** @param ?list<int> $arr @return ?list<int> */
    public static function mergeSort(?array $arr): ?array
    {
        if ($arr === null) {
            return null;
        }
        return self::mergeSortCopy($arr);
    }

    /**
     * Reconstruye por niveles; la copia base cubre los tamaños cero y uno.
     *
     * @param list<int> $arr
     * @return list<int>
     */
    private static function mergeSortCopy(array $arr): array
    {
        $n = count($arr);
        if ($n <= 1) {
            return array_values($arr);
        }
        $mid = intdiv($n, 2);
        return self::merge(
            self::mergeSortCopy(array_slice($arr, 0, $mid)),
            self::mergeSortCopy(array_slice($arr, $mid)),
        );
    }

    /**
     * Fusiona dos secuencias ordenadas; la izquierda gana en igualdad.
     *
     * @param list<int> $left
     * @param list<int> $right
     * @return list<int>
     */
    private static function merge(array $left, array $right): array
    {
        $result = [];
        $i = 0;
        $j = 0;
        $leftSize = count($left);
        $rightSize = count($right);

        while ($i < $leftSize && $j < $rightSize) {
            if ($left[$i] <= $right[$j]) {
                $result[] = $left[$i];
                $i++;
            } else {
                $result[] = $right[$j];
                $j++;
            }
        }
        while ($i < $leftSize) {
            $result[] = $left[$i];
            $i++;
        }
        while ($j < $rightSize) {
            $result[] = $right[$j];
            $j++;
        }
        return $result;
    }

    /** @param ?list<int> $arr @return ?list<int> */
    public static function &heapSort(?array &$arr): ?array
    {
        if ($arr === null) {
            return $arr;
        }
        $n = count($arr);
        if ($n > 1) {
            self::heapBuild($arr);
            for ($last = $n - 1; $last > 0; $last--) {
                self::swap($arr, 0, $last);
                self::siftDownImpl($arr, $last, 0);
            }
        }
        return $arr;
    }

    /**
     * Construcción bottom-up en O(n) sobre el array recibido.
     *
     * @param ?list<int> $arr
     * @return ?list<int>
     */
    public static function heapBuild(?array &$arr): ?array
    {
        if ($arr === null) {
            return null;
        }
        $n = count($arr);
        for ($i = intdiv($n, 2) - 1; $i >= 0; $i--) {
            self::siftDownImpl($arr, $n, $i);
        }
        return $arr;
    }

    /** Sift-down iterativo; requiere 0 <= $root < $n <= count($arr). */
    private static function siftDownImpl(array &$arr, int $n, int $root): void
    {
        $current = $root;
        $half = intdiv($n, 2);

        while ($current < $half) {
            $largest = $current;
            $left = 2 * $current + 1;
            if ($arr[$left] > $arr[$largest]) {
                $largest = $left;
            }
            if ($left + 1 < $n && $arr[$left + 1] > $arr[$largest]) {
                $largest = $left + 1;
            }
            if ($largest === $current) {
                return;
            }
            self::swap($arr, $current, $largest);
            $current = $largest;
        }
    }

    /**
     * @param ?list<int> $arr
     * @return ?list<int>
     * Requires 0 <= $root < $n <= count($arr).
     */
    public static function siftDown(?array &$arr, int $n, int $root): ?array
    {
        if ($arr === null || $n <= 0 || $n > count($arr) || $root < 0 || $root >= $n) {
            return null;
        }
        self::siftDownImpl($arr, $n, $root);
        return $arr;
    }

    /** @param ?list<int> $arr @return ?list<int> */
    public static function redBlackTreeSort(?array $arr): ?array
    {
        if ($arr === null) {
            return null;
        }
        $tree = RedBlackTree::rbEmpty();
        foreach ($arr as $value) {
            $tree = $tree->rbInsert($value);
        }
        return $tree->rbToSequence();
    }
}

/** Nodo propio del módulo; `count` es la multiplicidad de la clave. */
final class RedBlackNode
{
    public int $key;
    public int $count = 1;
    public bool $isRed = true;
    public ?self $left = null;
    public ?self $right = null;

    public function __construct(int $key)
    {
        $this->key = $key;
    }
}

/**
 * Árbol rojo-negro LLRB 2-3 del módulo.
 *
 * La raíz es opaca para la prueba, que la observa mediante `rbSnapshot()`; la inserción completa
 * repara el camino recorrido y pinta la raíz de negro.
 */
final class RedBlackTree
{
    private ?RedBlackNode $root = null;

    public static function rbEmpty(): ?self
    {
        return new self();
    }

    public function rbInsert(int $value): ?self
    {
        $root = self::insert($this->root, $value);
        $root->isRed = false;
        $this->root = $root;
        return $this;
    }

    /** @return ?list<int> */
    public function rbToSequence(): ?array
    {
        $result = [];
        self::appendInOrder($this->root, $result);
        return $result;
    }

    /**
     * Returns null for a NIL node, otherwise a recursive snapshot with
     * key, count, isRed, left and right entries.
     *
     * @return array<string, mixed>|null
     */
    public function rbSnapshot(): ?array
    {
        return self::snapshot($this->root);
    }

    /** `null` es la hoja conceptual negra: el resultado es falso y no se leen campos. */
    private static function isRed(?RedBlackNode $node): bool
    {
        return $node !== null && $node->isRed;
    }

    /** Rotación izquierda; transfiere el color del enlace y devuelve la nueva raíz. */
    private static function rotateLeft(RedBlackNode $h): RedBlackNode
    {
        $x = $h->right;
        $h->right = $x->left;
        $x->left = $h;
        $x->isRed = $h->isRed;
        $h->isRed = true;
        return $x;
    }

    /** Rotación derecha; transfiere el color del enlace y devuelve la nueva raíz. */
    private static function rotateRight(RedBlackNode $h): RedBlackNode
    {
        $x = $h->left;
        $h->left = $x->right;
        $x->right = $h;
        $x->isRed = $h->isRed;
        $h->isRed = true;
        return $x;
    }

    /** Cambia el color del nodo y de sus dos hijos rojos. */
    private static function flipColors(RedBlackNode $h): void
    {
        $h->isRed = !$h->isRed;
        $h->left->isRed = !$h->left->isRed;
        $h->right->isRed = !$h->right->isRed;
    }

    /**
     * Inserta reparando con las tres reglas en orden; puede devolver una raíz roja.
     */
    private static function insert(?RedBlackNode $node, int $value): RedBlackNode
    {
        if ($node === null) {
            return new RedBlackNode($value);
        }
        if ($value < $node->key) {
            $node->left = self::insert($node->left, $value);
        } elseif ($value > $node->key) {
            $node->right = self::insert($node->right, $value);
        } else {
            $node->count++;
        }

        $h = $node;
        if (self::isRed($h->right) && !self::isRed($h->left)) {
            $h = self::rotateLeft($h);
        }
        if (self::isRed($h->left) && self::isRed($h->left->left)) {
            $h = self::rotateRight($h);
        }
        if (self::isRed($h->left) && self::isRed($h->right)) {
            self::flipColors($h);
        }
        return $h;
    }

    /** @param list<int> $result */
    private static function appendInOrder(?RedBlackNode $node, array &$result): void
    {
        if ($node === null) {
            return;
        }
        self::appendInOrder($node->left, $result);
        for ($i = 0; $i < $node->count; $i++) {
            $result[] = $node->key;
        }
        self::appendInOrder($node->right, $result);
    }

    /** @return array<string, mixed>|null */
    private static function snapshot(?RedBlackNode $node): ?array
    {
        if ($node === null) {
            return null;
        }
        return [
            'key' => $node->key,
            'count' => $node->count,
            'isRed' => $node->isRed,
            'left' => self::snapshot($node->left),
            'right' => self::snapshot($node->right),
        ];
    }
}
