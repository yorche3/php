# Efficient Sort — PHP

Implementación de la especificación [08_Efficient_Sort](https://yorche3.github.io/programming_languages/core/algorithms/08_Efficient_Sort/) en **PHP**, con un enfoque manual y minimalista.

**ES:** Cuatro ordenamientos por comparación (`quickSort`, `mergeSort`, `heapSort`, `redBlackTreeSort`) y un árbol rojo-negro LLRB con nodo propio, ejecutados con **PHPUnit** (gestionado con Composer).

**EN:** Four comparison sorts (`quickSort`, `mergeSort`, `heapSort`, `redBlackTreeSort`) plus a counted LLRB red-black tree with its own node, run with **PHPUnit** (managed via Composer).

---

## 📂 Archivos y estructura / Files & Structure

| Archivo / Directorio | Propósito / Purpose |
|---|---|
| [`composer.json`](composer.json) | Manifiesto: PHPUnit como dependencia de desarrollo y autoload por *classmap* de `src/` y `test/`. / Manifest: PHPUnit as dev dependency and *classmap* autoload for `src/` and `test/`. |
| [`phpunit.xml`](phpunit.xml) | Configuración de PHPUnit: bootstrap del autoload y suite `efficient_sort` sobre `test/`. / PHPUnit configuration: autoload bootstrap and `efficient_sort` suite over `test/`. |
| [`src/EfficientSort.php`](src/EfficientSort.php) | Clase `final` `EfficientSort` (los cuatro ordenamientos y los helpers de paso) y las clases `final` `RedBlackNode` y `RedBlackTree`. / `final` `EfficientSort` class (the four sorts and the step helpers) plus the `final` `RedBlackNode` and `RedBlackTree` classes. |
| [`test/EfficientSortTest.php`](test/EfficientSortTest.php) | Suite con 9 tests parametrizados y 59 casos, 798 aserciones: orden, propiedad, ausencia, invariantes del heap y del árbol. / Suite with 9 parameterized tests and 59 cases, 798 assertions: ordering, ownership, absence, heap and tree invariants. |
| [`.gitignore`](.gitignore) | Ignora `vendor/`, `composer.lock` y las cachés de PHPUnit. / Ignores `vendor/`, `composer.lock` and PHPUnit caches. |

```text
efficient_sort/
├── composer.json                    # PHPUnit (dev) + autoload classmap
├── phpunit.xml                      # bootstrap + suite sobre test/
├── src/
│   └── EfficientSort.php            # EfficientSort, RedBlackNode, RedBlackTree
├── test/
│   └── EfficientSortTest.php        # 9 tests, 59 casos, 798 aserciones
├── .gitignore
└── README.md
```

**ES:** Desviación respecto a la ubicación esperada por la especificación: el pseudocódigo propone `efficient_sort.ext` y `efficient_sort_test.ext`, pero PHP sigue PSR-4 (un archivo por clase, en `PascalCase`); las tres clases comparten archivo porque forman una sola unidad de dominio (los cuatro algoritmos y el árbol interno que uno de ellos usa). No hay `run_tests.ext` porque PHPUnit aporta el runner nativo. `vendor/` y `composer.lock` quedan excluidos del repositorio.

**EN:** Deviation from the specification's expected location: the pseudocode proposes `efficient_sort.ext` and `efficient_sort_test.ext`, but PHP follows PSR-4 (one file per class, in `PascalCase`); the three classes share a file because they form a single domain unit (the four algorithms and the internal tree one of them uses). There is no `run_tests.ext` because PHPUnit provides the native runner. `vendor/` and `composer.lock` are excluded from the repository.

---

## 🛠️ Enfoque y construcción / Approach & Build

**ES:** Librería PHP con la implementación en `src/`, la suite en `test/` y PHPUnit como runner. Los cuatro algoritmos y el árbol están escritos a mano: no se usa `sort`, `min`, `max` ni ninguna rutina de ordenamiento de la biblioteca para el paso interno. Los arrays de PHP se usan solo como almacenamiento plano con acceso e intercambio `O(1)`; el árbol usa nodos propios con enlaces, nunca un contenedor asociativo.

**EN:** PHP library with the implementation under `src/`, the suite under `test/`, and PHPUnit as the runner. The four algorithms and the tree are written by hand: no `sort`, `min`, `max`, or any library sorting routine is used for the internal step. PHP arrays are used only as flat storage with `O(1)` access and swapping; the tree uses its own linked nodes, never an associative container.

### Inicialización / Initialization

```bash
mkdir -p php/core/algorithms/efficient_sort/{src,test}
cd php/core/algorithms/efficient_sort
composer require --dev phpunit/phpunit
```

Después se añaden las clases en `src/`, la suite en `test/`, el manifiesto `composer.json` y la configuración `phpunit.xml`.

---

## 📄 Configuración clave / Key Configuration

### `composer.json`

```json
{
    "require-dev": {
        "phpunit/phpunit": "^13.4"
    },
    "autoload": {
        "classmap": [
            "src/"
        ]
    },
    "autoload-dev": {
        "classmap": [
            "test/"
        ]
    },
    "scripts": {
        "test": "phpunit"
    }
}
```

**ES:** El autoload por *classmap* publica `src/` y `test/` para que la suite no necesite `require`. `composer test` es el comando canónico de la suite.

**EN:** The *classmap* autoload publishes `src/` and `test/` so the suite needs no `require`. `composer test` is the suite's canonical command.

### `phpunit.xml`

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true"
         failOnEmptyTestSuite="true"
         cacheDirectory=".phpunit.cache">
    <testsuites>
        <testsuite name="efficient_sort">
            <directory>test</directory>
        </testsuite>
    </testsuites>
</phpunit>
```

**ES:** `failOnEmptyTestSuite="true"` hace fallar el proceso si el descubrimiento deja la suite vacía, de modo que un fallo de descubrimiento no se lea como éxito.

**EN:** `failOnEmptyTestSuite="true"` makes the process fail if discovery leaves the suite empty, so a discovery failure cannot read as success.

---

## 🚀 Compilación y ejecución / Build & Run

### Requisitos / Requirements

- **PHP 8.5.10**.
- **Composer 2.10.3** para instalar la dependencia de desarrollo.

### Instalar las dependencias / Install dependencies

```bash
cd php/core/algorithms/efficient_sort
composer install
```

### Verificar sintaxis sin ejecutar / Check syntax without running

```bash
php -l src/EfficientSort.php
php -l test/EfficientSortTest.php
```

**Salida real / Actual output:**

```text
No syntax errors detected in src/EfficientSort.php
No syntax errors detected in test/EfficientSortTest.php
```

### Ejecutar las pruebas / Run tests

```bash
cd php/core/algorithms/efficient_sort
composer test
```

**Salida real / Actual output:**

```text
PHPUnit 13.5.2 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.5.10
Configuration: ~/programming_languages/php/core/algorithms/efficient_sort/phpunit.xml

...........................................................       59 / 59 (100%)

Time: 00:00.007, Memory: 22.00 MB

OK (59 tests, 798 assertions)
```

**ES:** PHP no tiene paso de compilación separado: `php -l` verifica la sintaxis y PHPUnit carga el código con `declare(strict_types=1)` en ambos archivos, con todas las advertencias y deprecaciones activadas durante la ejecución.

**EN:** PHP has no separate compile step: `php -l` checks syntax, and PHPUnit loads the code with `declare(strict_types=1)` in both files, with all warnings and deprecations enabled during the run.

---

## 🧠 Algoritmos y operaciones / Algorithms & Operations

| Operación / Operation | Entrada → salida / Input → output | Complejidad / Complexity | Notas / Notes |
|---|---|---|---|
| `quickSort(?array &$arr): ?array` | `?list<int> → ?list<int>` | `O(n log n)` promedio, `O(n²)` peor / average, worst | Hoare con pivote central; **in-place**, devuelve por referencia el mismo contenedor. Pila `O(log n)` al recurrir solo la partición menor. / Hoare with middle pivot; **in-place**, returns the same container by reference. `O(log n)` stack by recursing only on the smaller partition. |
| `mergeSort(?array $arr): ?array` | `?list<int> → ?list<int>` | `O(n log n)` en todos los casos / in all cases | Top-down, fusión manual estable (la izquierda gana en igualdad). **No muta** la entrada: devuelve un array nuevo. Buffer auxiliar `O(n)`. / Top-down, stable manual merge (left wins on ties). **Does not mutate** input: returns a new array. `O(n)` merge buffer. |
| `heapSort(?array &$arr): ?array` | `?list<int> → ?list<int>` | `O(n log n)` peor / worst | Max-heap plano en el propio array; construcción bottom-up `O(n)` y extracción sucesiva con `sift_down` iterativo, `O(1)` auxiliar. **In-place**, devuelve por referencia. / Flat max-heap in the array itself; `O(n)` bottom-up build and successive extraction with iterative `sift_down`, `O(1)` auxiliary. **In-place**, returns by reference. |
| `redBlackTreeSort(?array $arr): ?array` | `?list<int> → ?list<int>` | `O(n log(d + 1))` construcción, `Θ(n)` emisión / build, emission | LLRB 2-3 con nodo propio y contador de duplicados; in-order. **No muta** la entrada. Memoria `O(d)` nodos más `O(n)` salida. / Counted 2-3 LLRB with its own node; in-order. **Does not mutate** input. `O(d)` nodes plus `O(n)` output. |
| `heapBuild(?array &$arr): ?array` | `?list<int> → ?list<int>` | `O(n)` | Superficie de prueba: construye el max-heap bottom-up sobre el array recibido. Devuelve `absent` si la entrada es ausente. / Test surface: builds the max-heap bottom-up on the received array. Returns `absent` for absent input. |
| `siftDown(?array &$arr, int $n, int $root): ?array` | `?list<int>, int, int → ?list<int>` | `O(log n)` | Superficie de prueba: restaura la propiedad desde `root` en el heap activo `[0, n)`. Valida `0 <= root < n <= size(arr)` antes de mutar; una llamada inválida devuelve `absent` sin tocar el array. / Test surface: restores the property from `root` in the active heap `[0, n)`. Validates `0 <= root < n <= size(arr)` before mutating; an invalid call returns `absent` without touching the array. |
| `RedBlackTree::rbEmpty()` | `→ ?RedBlackTree` | `O(1)` | Superficie de prueba: árbol vacío con raíz `NIL`. / Test surface: empty tree with a `NIL` root. |
| `RedBlackTree::rbInsert(int $value)` | `int → ?RedBlackTree` | `O(log(d + 1))` | Superficie de prueba: inserción **completa** que repara y pinta la raíz de negro; un duplicado solo incrementa `count`. / Test surface: **completed** insertion that repairs and blackens the root; a duplicate only increments `count`. |
| `RedBlackTree::rbToSequence()` | `→ ?list<int>` | `Θ(n)` | Superficie de prueba: emisión in-order repitiendo cada clave según su contador. / Test surface: in-order emission repeating each key by its count. |
| `RedBlackTree::rbSnapshot()` | `→ ?array` | `O(d)` | Superficie de prueba: instantánea estructural de solo lectura (`key`, `count`, `isRed`, `left`, `right`) o `absent` para `NIL`. / Test surface: read-only structural snapshot (`key`, `count`, `isRed`, `left`, `right`) or `absent` for `NIL`. |

**ES:** `d` es el número de claves distintas y `n` el de valores. La tabla anterior separa la API de dominio (las cuatro primeras filas) de la superficie de prueba que la especificación autoriza en su «Vía B»; el resto de métodos (`partition`, `quickSortRange`, `merge`, `mergeSortCopy`, `siftDownImpl`, `insert`, `rotateLeft`, `rotateRight`, `flipColors`, `appendInOrder`, `snapshot`) son `private`.

**EN:** `d` is the number of distinct keys and `n` the number of values. The table separates the domain API (first four rows) from the test surface the specification authorises under its "Path B"; the remaining methods (`partition`, `quickSortRange`, `merge`, `mergeSortCopy`, `siftDownImpl`, `insert`, `rotateLeft`, `rotateRight`, `flipColors`, `appendInOrder`, `snapshot`) are `private`.

### Quick Sort: separar antes de ordenar / Separate before sorting

**ES:** El pivote no conoce la posición final de ningún elemento; solo permite separar. La partición de Hoare mantiene una región izquierda con valores `<= pivot`, una derecha con valores `>= pivot` y una región pendiente en medio; los dos índices avanzan buscando elementos fuera de su lado y los intercambian. Tras cada intercambio **ambos índices avanzan**, incluso si los valores son iguales: así una entrada con todos los elementos repetidos no detiene el proceso. La invariante es «todo lo situado a la izquierda de `i` es `<= pivot` y todo lo situado a la derecha de `j` es `>= pivot`»; cuando `i >= j` no queda región pendiente y `partition` devuelve `j`, una **frontera** (`low <= j < high`), no la posición final del pivote. Ese detalle es el que impide copiar los límites de Lomuto: aquí el subproblema derecho empieza en `j + 1`, no en `j`.

**EN:** The pivot knows no element's final position; it only separates. Hoare's partition keeps a left region with values `<= pivot`, a right region with values `>= pivot`, and an unprocessed region in between; the two indices advance looking for items on the wrong side and swap them. After each swap **both indices advance**, even for equal values, so an all-duplicates input cannot stall the process. The invariant is "everything left of `i` is `<= pivot` and everything right of `j` is `>= pivot`"; when `i >= j` no unprocessed region remains and `partition` returns `j`, a **boundary** (`low <= j < high`), not the pivot's final position. That detail is what prevents copying Lomuto's bounds: here the right subproblem starts at `j + 1`, not at `j`.

**ES:** Terminación: cada llamada recursiva recibe un rango estrictamente menor que `[low, high]`, porque `partition` garantiza `low <= p < high`, y los rangos de tamaño cero o uno no hacen nada. Coste: una partición cuesta `O(n)`; si las divisiones son comparables hay unos `log₂ n` niveles y `O(n log n)`; si una parte conserva tamaño `n - 1`, la suma llega a `O(n²)`. El pivote central es un **índice**, no la mediana de los valores, así que no corrige el peor caso; sí acota la pila, porque `quickSortRange` recurre solo sobre la partición menor e itera sobre la mayor: la profundidad queda en `O(log n)`. Ejemplo razonado con `[2, 3, 1]`: el pivote es `arr[1] = 3`; el índice izquierdo se detiene en `2` (`2 < 3`), el derecho ya está en `3`; como `0 < 2` se intercambian y quedan `[3, 2, 1]`, `i = 1`, `j = 1`; en la siguiente vuelta `i >= j` y la frontera es `1`, con `[3]` a la izquierda y `[2, 1]` a la derecha. No hay fusión: lo izquierdo ya es `<=` lo derecho. El subproblema `[2, 1]` toma pivote `1`, intercambia y termina en `[1, 2]`, de modo que el array queda `[1, 2, 3]`.

**EN:** Termination: every recursive call receives a strictly smaller range than `[low, high]`, because `partition` guarantees `low <= p < high`, and ranges of size zero or one do nothing. Cost: one partition costs `O(n)`; comparable splits give about `log₂ n` levels and `O(n log n)`; if one part keeps size `n - 1`, the sum reaches `O(n²)`. The middle pivot is an **index**, not the value median, so it does not fix the worst case; it does bound the stack, because `quickSortRange` recurses only on the smaller partition and iterates over the larger: depth stays `O(log n)`. Worked example with `[2, 3, 1]`: the pivot is `arr[1] = 3`; the left index stops at `2` (`2 < 3`), the right index is already at `3`; since `0 < 2` they swap and the array becomes `[3, 2, 1]`, `i = 1`, `j = 1`; on the next round `i >= j` and the boundary is `1`, with `[3]` on the left and `[2, 1]` on the right. No merge is needed: everything on the left is already `<=` everything on the right. The `[2, 1]` subproblem takes pivot `1`, swaps, and ends as `[1, 2]`, so the array is `[1, 2, 3]`.

### Merge Sort: ordenar antes de unir / Sort before joining

**ES:** Merge no adivina un pivote: divide por tamaño hasta obtener piezas trivialmente ordenadas y resuelve el problema de **unir dos secuencias ya ordenadas**. Como cada cabeza es el mínimo de su propia parte, la menor de las dos cabezas es el mínimo pendiente global. La invariante de `merge` es «la salida escrita está ordenada y contiene exactamente los elementos consumidos»: añadir la menor cabeza la conserva, y agotar ambas partes prueba orden y multiplicidad. Cuando las cabezas son iguales se elige la izquierda, lo que preserva el orden relativo de las apariciones iguales (estabilidad); con enteros idénticos la salida no lo muestra, pero la regla está en el código (`$left[$i] <= $right[$j]`).

**EN:** Merge guesses no pivot: it divides by size until pieces are trivially sorted, then solves **joining two already sorted sequences**. Since each head is its own part's minimum, the smaller of the two heads is the global remaining minimum. `merge`'s invariant is "written output is ordered and contains exactly the consumed items": appending the smaller head preserves it, and exhausting both parts proves order and multiplicity. When heads tie, the left one is chosen, preserving the relative order of equal occurrences (stability); with identical integers the output does not show it, but the rule is in the code (`$left[$i] <= $right[$j]`).

**ES:** Terminación: la división por la mitad reduce estrictamente el tamaño hasta cero o uno, que se devuelven como copia (`array_values`). Coste: cada nivel consume `O(n)` valores y hay `O(log n)` niveles independientemente del orden inicial, así que el total es `O(n log n)` en todos los casos; el buffer de fusión añade `O(n)` memoria auxiliar y la asignación acumulada de los niveles intermedios es `O(n log n)`. Ejemplo con `[4, 1, 3, 2]`: se divide en `[4, 1]` y `[3, 2]`, que se convierten en `[1, 4]` y `[2, 3]`; la fusión elige `1`, luego `2` (`2 <= 4`), luego `3` (`3 <= 4`) y finalmente `4`, produciendo `[1, 2, 3, 4]` sin tocar la entrada.

**EN:** Termination: halving strictly reduces size down to zero or one, returned as a copy (`array_values`). Cost: each level consumes `O(n)` values and there are `O(log n)` levels regardless of initial order, so the total is `O(n log n)` in all cases; the merge buffer adds `O(n)` auxiliary memory and cumulative intermediate allocation is `O(n log n)`. Example with `[4, 1, 3, 2]`: it splits into `[4, 1]` and `[3, 2]`, becoming `[1, 4]` and `[2, 3]`; the merge chooses `1`, then `2` (`2 <= 4`), then `3` (`3 <= 4`), and finally `4`, producing `[1, 2, 3, 4]` without touching the input.

### Heap Sort: conservar solo el orden necesario / Retain only the needed order

**ES:** Un heap no ordena todos los valores entre sí: solo garantiza que cada padre sea `>=` sus hijos, y por transitividad la raíz es un máximo global. Los hermanos no tienen orden obligatorio. El árbol es **completo** y por eso cabe implícito en el array, con hijos `2i + 1` y `2i + 2`; `heapBuild` lo construye de abajo arriba empezando en el último padre (`div(n, 2) - 1`), de modo que los subárboles hijos ya son heaps cuando se los necesita. `siftDownImpl` recibe esa garantía: si el padre es menor que el **mayor** de sus hijos, lo intercambia con él, arregla ese nivel y deja un posible defecto solo más abajo; elegir el menor no lo arreglaría. Cada paso desciende un nivel y termina en una hoja o en un padre suficientemente grande.

**EN:** A heap does not order all values against one another: it only ensures each parent is `>=` its children, and transitivity makes the root a global maximum. Siblings need no particular order. The tree is **complete**, hence it fits implicitly in the array with children `2i + 1` and `2i + 2`; `heapBuild` builds it bottom-up starting at the last parent (`div(n, 2) - 1`), so child subtrees are already heaps when needed. `siftDownImpl` relies on that guarantee: if the parent is smaller than its **larger** child, it swaps with it, repairs that level, and leaves any defect only below; choosing the smaller child would not repair it. Each step descends one level and stops at a leaf or a sufficiently large parent.

**ES:** Al ordenar, se intercambia la raíz máxima con el último elemento activo y se reduce el heap en uno. La invariante es «prefijo es un max-heap, sufijo está ordenado y todo valor del prefijo es `<=` todo valor del sufijo»; la extracción la conserva porque el máximo se coloca justo antes del sufijo ya ordenado. Terminación: `for` con contador decreciente sobre un tamaño que baja de `n - 1` a `1`. Coste: construir cuesta `O(n)` porque cerca de la mitad de los nodos son hojas, un cuarto baja como mucho un nivel, etc.; cada una de las `n - 1` extracciones cuesta `O(log n)`, así que el total es `O(n log n)` con `O(1)` auxiliar (solo variables de índice). Ejemplo con `[2, 1, 3]`: `heapBuild` produce `[3, 1, 2]`; se intercambia la raíz con el último activo y queda `[2, 1 | 3]`; `siftDown` sobre `[0, 2)` intercambia `2` con `1` y deja `[1 | 2, 3]`. No se usa in-order: el heap `[3, 1, 2]` daría `1, 3, 2`.

**EN:** When sorting, the maximum root is swapped with the last active item and the heap shrinks by one. The invariant is "the prefix is a max-heap, the suffix is sorted, and every prefix value is `<=` every suffix value"; extraction preserves it because the maximum is placed just before the already sorted suffix. Termination: a decreasing `for` loop over a size that drops from `n - 1` to `1`. Cost: building costs `O(n)` because roughly half the nodes are leaves, a quarter descend at most one level, and so on; each of the `n - 1` extractions costs `O(log n)`, so the total is `O(n log n)` with `O(1)` auxiliary (index variables only). Example with `[2, 1, 3]`: `heapBuild` yields `[3, 1, 2]`; the root swaps with the last active item, giving `[2, 1 | 3]`; `siftDown` over `[0, 2)` swaps `2` with `1`, leaving `[1 | 2, 3]`. In-order is not used: heap `[3, 1, 2]` would yield `1, 3, 2`.

### Rojo-negro LLRB: ordenar enlaces sin formar una cadena / Order links without forming a chain

**ES:** Un árbol binario de búsqueda impone orden entre subárboles: toda clave izquierda es menor y toda derecha mayor, sobre el **subárbol completo**. Insertar una secuencia creciente en un ABB sin balance puede formar una cadena y costar `O(n²)`. El rojo-negro añade reglas que acotan la altura: la raíz es negra, las hojas ausentes (`NIL`) son negras, ningún nodo rojo tiene hijo rojo y todo camino de un nodo a una hoja ausente tiene el mismo número de nodos negros. LLRB 2-3 interpreta un enlace rojo izquierdo como la unión de dos nodos binarios en un nodo lógico de dos claves; además prohíbe enlaces rojos derechos al terminar la inserción. Las tres reparaciones se aplican **en orden** y preservan el orden ABB porque las claves conservan la misma secuencia in-order: rotar izquierda normaliza un enlace derecho rojo, rotar derecha reorganiza dos rojos izquierdos consecutivos, y cambiar colores divide un nodo lógico temporal de tres claves y propaga la reparación hacia arriba. La raíz se pinta negra al cerrar la inserción completa.

**EN:** A binary search tree imposes order between subtrees: every left key is smaller and every right key larger, over the **entire subtree**. Inserting an increasing sequence into an unbalanced BST can form a chain and cost `O(n²)`. Red-black rules bound height: the root is black, absent leaves (`NIL`) are black, no red node has a red child, and every path from a node to an absent leaf has the same number of black nodes. LLRB 2-3 treats a red left link as joining two binary nodes into a logical two-key node; it also forbids right-leaning red links once insertion completes. The three repairs run **in order** and preserve BST order because keys keep the same in-order sequence: left rotation normalises a red right link, right rotation reorganises consecutive left reds, and colour flipping splits a temporary three-key logical node and propagates repair upward. The root is blackened when the completed insertion closes.

**ES:** El nodo propio `RedBlackNode` guarda `key`, `count` (multiplicidad positiva, **no** tamaño del subárbol), `isRed` (el color del enlace entrante) y `left`/`right`, que valen `null` para `NIL`; no hay puntero al padre porque la inserción recursiva no lo necesita. Cada clave distinta crea un nodo y un duplicado solo incrementa `count`, de modo que hay `O(d)` nodos para `n` valores. `appendInOrder` emite izquierda, la clave repetida `count` veces y derecha; por inducción sobre los subárboles la salida queda ordenada y conserva todas las apariciones. Coste: cada inserción recorre `O(log(d + 1))` nodos, así que construir cuesta `O(n log(d + 1))`; emitir cuesta `Θ(n)` porque cada valor se escribe una vez con `append` amortizado `O(1)`, **no** `O(log n)`.

**EN:** The module's own `RedBlackNode` stores `key`, `count` (positive multiplicity, **not** subtree size), `isRed` (the incoming link's colour), and `left`/`right`, which are `null` for `NIL`; there is no parent pointer because recursive insertion does not need one. Each distinct key creates a node and a duplicate only increments `count`, so there are `O(d)` nodes for `n` values. `appendInOrder` emits left, the key repeated `count` times, then right; by induction over subtrees the output is sorted and keeps every occurrence. Cost: each insertion walks `O(log(d + 1))` nodes, so building costs `O(n log(d + 1))`; emission costs `Θ(n)` because each value is written once with amortised `O(1)` `append`, **not** `O(log n)`.

**ES:** Ejemplo razonado con `[1, 2]`: insertar `1` crea una raíz roja; al insertar `2` aparece un enlace derecho rojo, la rotación izquierda lo normaliza y deja raíz `2` con hijo izquierdo rojo `1`; al cerrar, la raíz se pinta negra. Con `[3, 2, 1]` la inserción de `1` produce dos rojos izquierdos consecutivos y la rotación derecha reorganiza; el cambio de colores reparte después el color. Con `[2, 2, 1, 3, 2]` el segundo `2` y el cuarto no crean nodo: `count` sube a `3`, y la emisión produce `[1, 2, 2, 2, 3]` con cuatro valores desde tres nodos.

**EN:** Worked example with `[1, 2]`: inserting `1` creates a red root; inserting `2` produces a red right link, left rotation normalises it, leaving root `2` with red left child `1`; on closing, the root is blackened. With `[3, 2, 1]`, inserting `1` produces two consecutive left reds and right rotation reorganises; colour flipping then distributes colour. With `[2, 2, 1, 3, 2]` the second `2` and the fourth create no node: `count` rises to `3`, and emission yields `[1, 2, 2, 2, 3]`, four values from three nodes.

### Qué significa «eficiente» aquí / What "efficient" means here

**ES:** En un modelo basado solo en comparaciones, `n` valores distintos pueden llegar en `n!` órdenes y cualquier decisión binaria necesita en el peor caso `log₂(n!) = Ω(n log n)` comparaciones. Merge, heap y árbol balanceado alcanzan ese orden asintótico; quick lo alcanza en promedio, no en todo caso. La cota no dice qué algoritmo gana en tiempo real: accesos, copias y asignaciones cuentan, y por eso el README declara la mutabilidad y la memoria de cada uno.

**EN:** In a comparison-only model, `n` distinct values can arrive in `n!` orders and any binary decision needs `log₂(n!) = Ω(n log n)` comparisons in the worst case. Merge, heap, and balanced-tree sorting attain that asymptotic order; quick attains it on average, not always. The bound does not say which algorithm wins in real time: access, copies, and allocation matter, which is why the README states each one's mutability and memory.

---

## 🧩 Decisiones de diseño / Design decisions

| Decisión / Decision | Alternativa considerada / Alternative | Razón / Reason |
|---|---|---|
| Quick y heap devuelven **por referencia** (`&quickSort`, `&heapSort`) | Devolver un array por valor | Los arrays de PHP se copian al asignar, así que devolver por valor ocultaría la identidad que el contrato exige para in-place: el llamador no podría comprobar que recibe el mismo contenedor. / PHP arrays are copied on assignment, so returning by value would hide the identity the in-place contract requires: the caller could not verify it receives the same container. |
| Merge y rojo-negro reciben la entrada **por valor** | Recibir por referencia y no mutar | Al recibir por valor, la copia al escribir garantiza que la entrada del llamador quede intacta aunque el algoritmo reutilice nombres intermedios; el contrato se cumple sin depender de la disciplina del código. / Receiving by value makes copy-on-write guarantee the caller's input stays intact even if the algorithm reuses intermediate names; the contract holds without relying on code discipline. |
| Pivote en el índice central con Hoare | Lomuto o mediana de tres | Es la referencia de la especificación y conserva la frontera `low <= p < high`; la mediana de tres o el pivote aleatorio no garantizan peor caso y no aportan nada verificable aquí. / It is the specification's reference and preserves the `low <= p < high` boundary; median-of-three or random pivots guarantee no worst case and add nothing verifiable here. |
| Recurrir solo la partición menor e iterar la mayor | Recurrir ambas | Es lo que mantiene la pila en `O(log n)` pese al peor caso `O(n²)` de tiempo. / It is what keeps the stack at `O(log n)` despite the `O(n²)` worst-case time. |
| Árbol LLRB con `count` por clave | Un nodo por aparición | `count` reduce los nodos a `O(d)` y la emisión a `Θ(n)`; con un nodo por valor la emisión seguiría siendo `O(n)` pero el árbol crecería sin ganancia. / `count` reduces nodes to `O(d)` and emission to `Θ(n)`; with one node per value emission would still be `O(n)` but the tree would grow for no gain. |
| Superficie de prueba `heapBuild`, `siftDown`, `rbEmpty`, `rbInsert`, `rbToSequence`, `rbSnapshot` | Un único `isValid()` booleano en `src/` | La especificación exige que la comprobación de invariantes viva en `test/` leyendo la estructura; un booleano opaco no permitiría verificar orden ABB con límites, alturas negras ni contadores. / The specification requires invariant checking to live in `test/` reading the structure; an opaque boolean could not verify BST order with bounds, black heights, or counts. |
| Un solo archivo `EfficientSort.php` | Un archivo por clase (PSR-4 estricto) | Las tres clases forman una unidad de dominio y el árbol solo existe para uno de los cuatro algoritmos; un archivo mantiene la cohesión sin fragmentar. / The three classes form one domain unit and the tree exists only for one of the four algorithms; a single file keeps cohesion without fragmentation. |
| Suite con `DataProvider` y helpers privados de comprobación | Una prueba por caso y algoritmo | El agrupamiento es por operación e invariante, y los helpers (`isMaxHeap`, `checkNode`) recorren la estructura sin duplicar lógica en cada caso; el runner ejecuta todos los grupos. / Grouping is by operation and invariant, and the helpers (`isMaxHeap`, `checkNode`) traverse the structure without duplicating logic per case; the runner executes every group. |

---

## 🔀 Adaptaciones idiomáticas / Idiomatic adaptations

| Especificación / Specification | Adaptación / Adaptation | Justificación / Justification |
|---|---|---|
| `quick_sort(arr)` / `heap_sort(arr)` **in-place** devuelven la misma secuencia | `public static function &quickSort(?array &$arr): ?array` y `&heapSort(...)` devuelven el array **por referencia** | En PHP un array es un valor con copia al escribir; la única forma de que la identidad sea observable es recibir el argumento por referencia y devolver la referencia. La entrada y la salida son el mismo contenedor, como exige la especificación. / In PHP an array is a value with copy-on-write; the only way for identity to be observable is to receive the argument by reference and return the reference. Input and output are the same container, as the specification requires. |
| `merge_sort(arr)` devuelve una secuencia nueva sin modificar la entrada | Recibe `?array $arr` por valor y devuelve un array nuevo | La copia al escribir de PHP hace que la entrada del llamador nunca se modifique; el resultado es un contenedor distinto incluso para cero o un elemento. / PHP's copy-on-write means the caller's input is never modified; the result is a different container even for zero or one element. |
| `red_black_tree_sort(arr)` devuelve una secuencia nueva sin modificar la entrada | Recibe `?array $arr` por valor y construye un `RedBlackTree` propio | Igual que merge: la entrada no se toca y la salida se reconstruye desde los nodos del árbol, no desde el array recibido. / Same as merge: the input is untouched and the output is rebuilt from the tree's nodes, not from the received array. |
| `absent` como ausencia conceptual, distinta de `[]`, `[0]` y `[-1]` | `?array` con `null` (`?list<int>` en el contrato) | PHP distingue de forma nativa `null` de un array vacío o con valores; `null` no es la cadena `"absent"`, ni `-1`, ni un código de éxito/fallo. No se necesita `Option`/`Maybe` ni representación etiquetada. / PHP natively distinguishes `null` from an empty or non-empty array; `null` is neither the string `"absent"`, nor `-1`, nor a success/failure code. No `Option`/`Maybe` or tagged representation is needed. |
| Helpers indexados (`sift_down`) validan límites antes de mutar y devuelven `absent` si la llamada es inválida | `siftDown(?array &$arr, int $n, int $root)` comprueba `0 <= root < n <= size(arr)` y devuelve `null` sin tocar el array | La especificación exige validar antes de indexar o mutar; `null` es el indicador de ausencia del módulo, coherente con el resto de operaciones. / The specification requires validating before indexing or mutating; `null` is the module's absence indicator, consistent with the other operations. |
| Inspección del heap y del árbol para verificar invariantes | «Vía B»: `heapBuild`, `siftDown`, `RedBlackTree::rbEmpty/rbInsert/rbToSequence/rbSnapshot` | `test/` es una unidad separada y `src/` encapsula nodos y helpers; la especificación autoriza esta superficie mínima de paso e inspección, que no añade API de dominio. / `test/` is a separate unit and `src/` encapsulates nodes and helpers; the specification authorises this minimal step and inspection surface, which adds no domain API. |
| Nombres en `snake_case` (`quick_sort`, `red_black_tree_sort`) | `camelCase` (`quickSort`, `redBlackTreeSort`) | PHP sigue PSR-12 para métodos; `camelCase` es la convención del lenguaje. / PHP follows PSR-12 for methods; `camelCase` is the language convention. |
| `color = RED`/`BLACK` del pseudocódigo | Propiedad `bool $isRed` en `RedBlackNode` | El color LLRB describe el enlace entrante; un booleano lo representa con dos estados y evita una enumeración sin tercer caso. / LLRB colour describes the incoming link; a boolean represents it with two states and avoids an enumeration with no third case. |
| `NIL` como hoja conceptual negra | `null` en `left`, `right` y en la raíz; `isRed(null)` es `false` | PHP usa `?RedBlackNode` con `null` para el enlace ausente; no se leen campos de `null` y la altura negra lo cuenta como una hoja negra. / PHP uses `?RedBlackNode` with `null` for an absent link; no fields of `null` are read and black height counts it as one black leaf. |
| Ubicación esperada: `efficient_sort.ext` y `efficient_sort_test.ext` | `src/EfficientSort.php` y `test/EfficientSortTest.php` | PHP sigue PSR-4: un archivo por clase, en `PascalCase`, y el módulo agrupa sus tres clases en uno. / PHP follows PSR-4: one file per class, in `PascalCase`, and the module groups its three classes in one. |
| Ubicación esperada: `run_tests.ext` | No existe; PHPUnit aporta el runner (`composer test`) | PHPUnit descubre `test/` por `phpunit.xml`; no se necesita un script de entrada. / PHPUnit discovers `test/` via `phpunit.xml`; no entry script is needed. |

---

## 🚨 Indicadores de fallo / Failure indicators

| Operación / Operation | Situación de fallo / Failure situation | Indicador / Indicator | Ejemplo / Example |
|---|---|---|---|
| `quickSort` | Entrada ausente | `null` | `$absent = null; EfficientSort::quickSort($absent)` devuelve `null`. / `$absent = null; EfficientSort::quickSort($absent)` returns `null`. |
| `mergeSort` | Entrada ausente | `null` | `EfficientSort::mergeSort(null)` devuelve `null`. / `EfficientSort::mergeSort(null)` returns `null`. |
| `heapSort` | Entrada ausente | `null` | `$absent = null; EfficientSort::heapSort($absent)` devuelve `null`. / `$absent = null; EfficientSort::heapSort($absent)` returns `null`. |
| `redBlackTreeSort` | Entrada ausente | `null` | `EfficientSort::redBlackTreeSort(null)` devuelve `null`. / `EfficientSort::redBlackTreeSort(null)` returns `null`. |
| `heapBuild` | Entrada ausente | `null` | `EfficientSort::heapBuild(null)` devuelve `null`. / `EfficientSort::heapBuild(null)` returns `null`. |
| `siftDown` | Llamada indexada inválida (`null`, `n <= 0`, `n > size(arr)`, `root < 0` o `root >= n`) | `null`, sin mutar el array | `EfficientSort::siftDown($arr, 0, 0)` devuelve `null` y deja `$arr` intacto. / `EfficientSort::siftDown($arr, 0, 0)` returns `null` and leaves `$arr` untouched. |
| Caso ausente frente a vacío/cero/negativo | `null` frente a `[]`, `[0]` y `[-1]` | `null` frente a arrays presentes | Los tres valores presentes se devuelven tal cual y no se confunden con `null`. / The three present values are returned unchanged and are not confused with `null`. |

**ES:** No se usa `false` ni un código numérico como estado de éxito: el éxito devuelve la colección (presente, posiblemente vacía) y el fallo devuelve `null`, que es el opcional nativo de PHP para un tipo `?array`. No hay excepciones de validación en ninguna operación.

**EN:** `false` or a numeric code is never used as a success state: success returns the collection (present, possibly empty) and failure returns `null`, PHP's native optional for a `?array` type. No operation raises validation exceptions.

---

## ✅ Cobertura de pruebas / Test coverage

**ES:** Agrupamiento real: la suite vive en `test/EfficientSortTest.php` y el runner `composer test` ejecuta todos los grupos. Los casos de ordenamiento son un `DataProvider` (`sortCases`) compartido por las cuatro operaciones del **mismo contrato**; los casos de heap y de árbol son `DataProvider` propios porque verifican invariantes de unidades distintas. Cada caso usa una entrada aislada.

**EN:** Actual grouping: the suite lives in `test/EfficientSortTest.php` and the `composer test` runner executes every group. Sorting cases are one `DataProvider` (`sortCases`) shared by the four operations of the **same contract**; heap and tree cases have their own `DataProvider` because they verify invariants of different units. Every case uses an isolated input.

| Caso de la especificación / Specification case | Cubierto / Covered | Prueba / Test | Notas / Notes |
|---|---|:--:|---|
| Secuencia desordenada / Unordered sequence `[12, 11, 13, 5, 6, 7]` | Sí / Yes | `test/EfficientSortTest.php:47` (`testQuickSort`), `:58`, `:69`, `:81` | Grupo `sortCases`; quick/heap in-place, merge/árbol sin mutar. / `sortCases` group; quick/heap in-place, merge/tree preserve input. |
| Secuencia con duplicados / Sequence with duplicates `[4, 10, 3, 5, 1, 4]` | Sí / Yes | `test/EfficientSortTest.php:47`, `:58`, `:69`, `:81` | Grupo `sortCases`; frecuencia `4` dos veces. / `sortCases` group; `4` appears twice. |
| Todos iguales / All equal `[5, 5, 5]` | Sí / Yes | `test/EfficientSortTest.php:47`, `:58`, `:69`, `:81` | Grupo `sortCases`; cubre que los índices avanzan en igualdad. / `sortCases` group; covers indices advancing on ties. |
| Ascendente / Ascending `[1, 2, 3, 4, 5]` | Sí / Yes | `test/EfficientSortTest.php:47`, `:58`, `:69`, `:81` | Grupo `sortCases`. / `sortCases` group. |
| Secuencia ordenada inversamente / Reverse-ordered `[9, 8, 7, 6, 5, 4]` | Sí / Yes | `test/EfficientSortTest.php:47`, `:58`, `:69`, `:81` | Grupo `sortCases`. / `sortCases` group. |
| Tamaño impar y par / Odd and even sizes `[3, 1, 2]`, `[4, 2, 1, 3]` | Sí / Yes | `test/EfficientSortTest.php:47`, `:58`, `:69`, `:81` | Grupo `sortCases`, dos pares entrada/salida. / `sortCases` group, two input/output pairs. |
| Secuencia con negativos / Sequence with negatives `[0, -5, 7, -2, 3]` | Sí / Yes | `test/EfficientSortTest.php:47`, `:58`, `:69`, `:81` | Grupo `sortCases`. / `sortCases` group. |
| Dos elementos / Two elements `[2, 1]`, `[1, 2]`, `[1, 1]` | Sí / Yes | `test/EfficientSortTest.php:47`, `:58`, `:69`, `:81` | Grupo `sortCases`, tres pares. / `sortCases` group, three pairs. |
| Negativos repetidos / Repeated negatives `[-1, 0, -1]` | Sí / Yes | `test/EfficientSortTest.php:47`, `:58`, `:69`, `:81` | Grupo `sortCases`. / `sortCases` group. |
| Un solo elemento y vacía / Single element and empty `[1]`, `[]` | Sí / Yes | `test/EfficientSortTest.php:47`, `:58`, `:69`, `:81` | Grupo `sortCases`; verifica que merge/árbol devuelven contenedor nuevo incluso vacío/singleton. / `sortCases` group; checks merge/tree return a new container even for empty/singleton. |
| Entrada ausente / Absent input | Sí / Yes | `test/EfficientSortTest.php:91` (`testAbsentInputReturnsAbsentDistinctFromPresentValues`) | Ausencia separada de `[]`, `[0]` y `[-1]` en las cuatro operaciones. / Absence separated from `[]`, `[0]`, and `[-1]` in all four operations. |
| Heap: `padre >= hijos` tras construir / parent >= children after build | Sí / Yes | `test/EfficientSortTest.php:125` (`testHeapBuildProducesMaxHeap`) | `heapInputs`: tamaños pares e impares, duplicados, negativos, ascendente, inverso y `[1, 2, 3, 4]` (solo hijo izquierdo). / `heapInputs`: even and odd sizes, duplicates, negatives, ascending, reverse, and `[1, 2, 3, 4]` (left child only). |
| Heap: sufijo ordenado, prefijo `<=` sufijo y heap tras cada extracción / sorted suffix, prefix <= suffix, heap after each extraction | Sí / Yes | `test/EfficientSortTest.php:136` (`testSiftDownKeepsHeapAfterEachExtraction`) | Recorre todas las extracciones de cada entrada de `heapInputs` y termina comparando con la secuencia ordenada. / Walks every extraction of each `heapInputs` entry and ends comparing with the sorted sequence. |
| Árbol `[1, 2]` (rotación izquierda) / left rotation | Sí / Yes | `test/EfficientSortTest.php:176` (`testRedBlackInvariantsAfterEachInsertion`) | Grupo `treeInputs`, caso `left rotation [1, 2]`. / `treeInputs` group, case `left rotation [1, 2]`. |
| Árbol `[3, 2, 1]` (rotación derecha y colores) / right rotation and colours | Sí / Yes | `test/EfficientSortTest.php:176` | Grupo `treeInputs`, caso `right rotation and colors [3, 2, 1]`. / `treeInputs` group, case `right rotation and colors [3, 2, 1]`. |
| Árbol `[3, 1, 2]` (rotaciones combinadas) / combined rotations | Sí / Yes | `test/EfficientSortTest.php:176` | Grupo `treeInputs`, caso `combined rotations [3, 1, 2]`. / `treeInputs` group, case `combined rotations [3, 1, 2]`. |
| Árbol `[1, 2, 3, 4, 5, 6, 7]` (propagación) / propagation | Sí / Yes | `test/EfficientSortTest.php:176` | Grupo `treeInputs`, caso `propagation ascending`. / `treeInputs` group, case `propagation ascending`. |
| Árbol inverso `[7, 6, 5, 4, 3, 2, 1]` / reverse | Sí / Yes | `test/EfficientSortTest.php:176` | Grupo `treeInputs`, caso `propagation descending`. / `treeInputs` group, case `propagation descending`. |
| Árbol `[2, 2, 1, 3, 2]` (contadores) / counts | Sí / Yes | `test/EfficientSortTest.php:176` | Grupo `treeInputs`, caso `counts with duplicates`; `checkNode` suma `count` y la compara con las inserciones. / `treeInputs` group, case `counts with duplicates`; `checkNode` sums `count` and compares it with the insertions. |

**ES:** Cada inserción completa del árbol se verifica con `checkNode` antes de la siguiente: raíz negra, orden ABB con límites de ancestros, ausencia de rojo-rojo, ausencia de enlace rojo derecho (LLRB), igual altura negra, `count` positivo y suma de contadores igual al número de inserciones. `rbEmpty` se comprueba aparte: raíz `NIL`, instantánea `null` y secuencia vacía. Los tests no leen ningún booleano opaco de `src/`.

**EN:** Every completed tree insertion is verified with `checkNode` before the next one: black root, BST order with ancestor bounds, no red-red links, no right-leaning red link (LLRB), equal black height, positive `count`, and count sum equal to the number of insertions. `rbEmpty` is checked separately: `NIL` root, `null` snapshot, and empty sequence. The tests read no opaque boolean from `src/`.

---

## ⚠️ Limitaciones conocidas / Known limitations

| Limitación / Limitation | Impacto / Impact | Alternativa o plan / Workaround or plan |
|---|---|---|
| El pivote central determinista de quick admite `O(n²)` en el peor caso / Quick's deterministic middle pivot admits `O(n²)` in the worst case | Entradas adversas pueden tardar cuadráticamente / Adversarial inputs can take quadratic time | Es la referencia de la especificación; la pila sigue en `O(log n)`. Mediana de tres o pivote aleatorio son alternativas para el lector, no garantías. / It is the specification's reference; the stack stays `O(log n)`. Median-of-three or random pivots are reader alternatives, not guarantees. |
| La recursión de quick y merge no tiene TCO garantizado en PHP / Quick and merge recursion has no guaranteed TCO in PHP | Una pila de `O(log n)` en quick y de `O(log n)` niveles en merge; no hay riesgo cuadrático de pila / `O(log n)` stack in quick and `O(log n)` levels in merge; no quadratic stack risk | Quick ya acota la pila recurriendo solo la partición menor; merge divide por mitades, así que su profundidad también es logarítmica. / Quick already bounds the stack by recursing only the smaller partition; merge halves, so its depth is logarithmic too. |
| No se implementan búsqueda, borrado ni cola de prioridad completa / No search, deletion, or full priority-queue API | El árbol y `sift_down` solo sirven a este módulo / The tree and `sift_down` only serve this module | La especificación lo excluye explícitamente; son ejercicios futuros. / The specification explicitly excludes them; they are future exercises. |

---

## 📝 Notas de implementación / Implementation Notes

- **ES:** Mutabilidad y propiedad. `quickSort` y `heapSort` reciben `?array &$arr` y devuelven `&` la misma referencia: la suite comprueba la identidad añadiendo `99` al resultado y viendo que el argumento cambia. `mergeSort` y `redBlackTreeSort` reciben el array por valor y devuelven un array nuevo; la suite verifica que la entrada queda idéntica, incluso para `[]` y `[1]`.
- **EN:** Mutability and ownership. `quickSort` and `heapSort` receive `?array &$arr` and return `&` the same reference: the suite checks identity by appending `99` to the result and observing the argument change. `mergeSort` and `redBlackTreeSort` receive the array by value and return a new array; the suite verifies the input stays identical, even for `[]` and `[1]`.
- **ES:** Ausencia. `null` es el indicador de ausencia del módulo y se comprueba **antes** de leer tamaño o contenido en las cuatro operaciones y en `heapBuild`. No se usa truthiness: `[]`, `[0]` y `[-1]` son entradas presentes y se devuelven como tales.
- **EN:** Absence. `null` is the module's absence indicator and is checked **before** reading size or content in all four operations and in `heapBuild`. Truthiness is not used: `[]`, `[0]`, and `[-1]` are present inputs and are returned as such.
- **ES:** Recursión e iteración. Quick y merge son recursivos; `quickSortRange` itera sobre la partición mayor para acotar la pila y `siftDownImpl` es iterativo para mantener `O(1)` auxiliar en heap. El árbol usa inserción recursiva sin punteros al padre.
- **EN:** Recursion and iteration. Quick and merge are recursive; `quickSortRange` iterates over the larger partition to bound the stack, and `siftDownImpl` is iterative to keep `O(1)` auxiliary memory in heap. The tree uses recursive insertion with no parent pointers.
- **ES:** Memoria y copias. Merge usa `array_slice` en cada nivel (copia `O(n)` por nivel, `O(n log n)` acumulada) más el buffer de fusión `O(n)`. El árbol reserva `O(d)` nodos y una salida `O(n)`. Los valores compartidos son enteros inmutables, así que no se clona nada.
- **EN:** Memory and copies. Merge uses `array_slice` at each level (`O(n)` copy per level, `O(n log n)` cumulative) plus the `O(n)` merge buffer. The tree allocates `O(d)` nodes and `O(n)` output. Shared values are immutable integers, so nothing is cloned.
- **ES:** Superficie de prueba autorizada. `heapBuild` y `siftDown` existen para que `test/` construya el heap y verifique `padre >= hijos`, `prefijo <= sufijo` y sufijo ordenado tras cada extracción; `rbEmpty`, `rbInsert`, `rbToSequence` y `rbSnapshot` permiten verificar las invariantes del árbol. Ninguna de ellas amplía la API de dominio, y las rotaciones y el cambio de colores siguen `private` para que no se puedan llamar con precondiciones incumplidas.
- **EN:** Authorised test surface. `heapBuild` and `siftDown` exist so `test/` can build the heap and verify `parent >= children`, `prefix <= suffix`, and sorted suffix after each extraction; `rbEmpty`, `rbInsert`, `rbToSequence`, and `rbSnapshot` allow tree invariants to be verified. None of them extends the domain API, and rotations and colour flipping stay `private` so they cannot be called with unmet preconditions.
- **ES:** Organización de la suite. `test/EfficientSortTest.php` contiene 9 tests: cuatro de ordenamiento (uno por operación, sobre `sortCases`), uno de ausencia, dos de heap y dos de árbol, con `DataProvider` de atributos de PHPUnit 13. Cada caso construye su propia entrada; el runner ejecuta los 59 casos y propaga cualquier fallo al proceso.
- **EN:** Suite organisation. `test/EfficientSortTest.php` holds 9 tests: four sorting tests (one per operation, over `sortCases`), one absence test, two heap tests, and two tree tests, using PHPUnit 13 attribute `DataProvider`s. Every case builds its own input; the runner executes all 59 cases and propagates any failure to the process.
- **ES:** Este proyecto también está implementado en otros lenguajes. Explora el repositorio principal para consultar las demás versiones.
- **EN:** This project is also implemented in other languages. Explore the main repository to see the other versions.

---

## 🔍 Checklist de validación / Validation checklist

- [x] **ES:** La suite nativa se ejecutó y su salida real está copiada en este README. / **EN:** The native suite ran and its real output is copied in this README.
- [x] **ES:** _Algoritmos y operaciones_ incluye explicación teórica (idea, invariantes, terminación, coste) y ejemplo razonado. / **EN:** _Algorithms & Operations_ includes theoretical explanation (idea, invariants, termination, cost) and a worked example.
- [x] **ES:** Cada caso de la especificación tiene su fila en _Cobertura de pruebas_. / **EN:** Every specification case has its row in _Test coverage_.
- [x] **ES:** Cada desviación del pseudocódigo, representación o ubicación esperada está en _Adaptaciones idiomáticas_. / **EN:** Every deviation from pseudocode, representation, or expected location is in _Idiomatic adaptations_.
- [x] **ES:** Cada operación con fallo posible y su coste real/mutabilidad están en _Indicadores de fallo_ y _Algoritmos y operaciones_. / **EN:** Every fallible operation and its actual cost/mutability are in _Failure indicators_ and _Algorithms & Operations_.
- [x] **ES:** No hay rutas absolutas del autor, credenciales ni salidas inventadas. / **EN:** No author absolute paths, credentials, or invented outputs.
- [x] **ES:** Los enlaces relativos resuelven dentro del repositorio y el documento es bilingüe. / **EN:** Relative links resolve inside the repository and the document is bilingual.
- [x] **ES:** Ninguna sección repite en bloque lo que ya dice la especificación. / **EN:** No section copies the specification verbatim.

---

## 📚 Referencias / References

| Tipo / Kind | Referencia / Reference |
|---|---|
| Especificación / Specification | [`08_Efficient_Sort.md`](https://yorche3.github.io/programming_languages/core/algorithms/08_Efficient_Sort/) |
| Guía por familias / Family guide | [`implementations/08_Efficient_Sort.md`](https://yorche3.github.io/programming_languages/implementations/08_Efficient_Sort) |
| Primera base del lenguaje / First language reference | `data_structures_basics` — [`../data_structures_basics/`](../data_structures_basics/) |
| Segunda base del lenguaje / Second language reference | `numbers` — [`../../foundations/numbers/`](../../foundations/numbers/) |
| Guía de inicialización / Initialisation guide | [`core/00_Project_Initialization_Guide.md`](https://yorche3.github.io/programming_languages/core/00_Project_Initialization_Guide.html) |
| Adaptaciones idiomáticas / Idiomatic adaptations | [`AGENT_Template.md`](https://yorche3.github.io/programming_languages/docs/AGENT_Template.html) |
| Validación de la documentación / Documentation validation | [`WORKFLOW.md`](https://yorche3.github.io/programming_languages/docs/WORKFLOW.html) |
| Documentación oficial del lenguaje / Language official docs | [PHP: Hypertext Preprocessor](https://www.php.net/) |

---

## 🌐 Otras implementaciones / Other implementations

Este proyecto también está implementado en otros lenguajes. Explora el [repositorio principal](https://github.com/yorche3/programming_languages) para ver todas las versiones.

---

*🌐 [github.com/yorche3/programming_languages](https://github.com/yorche3/programming_languages) · [GitHub Pages](https://github.com/yorche3/programming_languages)*
