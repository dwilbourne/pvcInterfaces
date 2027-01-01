I am building a PHP 8.4+ `pvc\struct` data-structures library with matching interfaces in `pvc\interfaces\struct` and PHPUnit 11/12 unit tests in `pvcTests\struct\unit_tests`, analyzed at strict PHPStan levels.

### Key Architectural Decisions & Conventions
1. **Decoupled Persistence:** Hydration, dehydration, and transport DTOs live in external hydrator/snapshot/repository classes (e.g., `pvc\struct\collection\persistence\*`), never on the core collection or tree interfaces.
2. **Exception Pattern:** Custom exceptions carry a typed enum `$e->xCode` (e.g., `CollectionExceptionCode::DuplicateKey`, `NonExistentKey`, `InvalidIndex`). Tests assert `self::assertSame(SomeExceptionCode::Case, $e->xCode);`.
3. **PHPStan Generic Style:**
   - Bounded template parameters use `@template TNode of object` (with `TreenodeInterface<NodeIdType, covariant object>` at call sites) to avoid recursive template errors.
   - In unit tests, generic properties are initialized via a locally `@var`-typed variable before assigning to `$this->...` (e.g., `/** @var OrderedCollection<non-negative-int, mixed> $c */ $c = new OrderedCollection(); $this->collection = $c;`).
4. **Completed Collection Layer (`pvc\struct\collection`):**
   - Interfaces: `BaseCollectionInterface`, `CollectionInterface`, `OrderedCollectionInterface` (all extending `Countable, IteratorAggregate`).
   - Implementations: `AbstractCollection`, `Collection`, `OrderedCollection` (single native PHP ordered `$items` array; `null` is a valid element value so key checks use `array_key_exists()`, and getters throw on missing keys/indexes).
   - Persistence: `CollectionHydrator`, `AbstractCollectionRepository`, `OrderedCollectionHydrator`, `OrderedCollectionSnapshot`, `AbstractOrderedCollectionRepository`.
   - Tests: `AbstractCollectionTestCase`, `CollectionTest`, `OrderedCollectionTest`, plus persistence unit tests.

### Current Status & Next Steps (Trees & Nodes)
We just finished refactoring the tree interfaces into three sub-namespaces under `pvc\interfaces\struct\tree`:
- `node`: `TreenodeInterface`, `OrderedTreenodeInterface`, `MutableTreenodeInterface`, `MutableOrderedTreenodeInterface`
- `tree`: `BaseTreeInterface`, `TreeInterface`, `OrderedTreeInterface`
- `factory`: `TreeFactoryInterface`, `OrderedTreeFactoryInterface`

Next, I want to:
1. Verify/finalize any remaining PHPStan check on the tree interfaces (if needed).
2. Implement the concrete classes in `pvc\struct\tree` (`Treenode`, `OrderedTreenode`, `TreeFactory`, `OrderedTreeFactory`, `AbstractTree`, `Tree`, `OrderedTree`) and their PHPUnit test suites.
3. Build the external `TreeHydrator` / `OrderedTreeHydrator` and snapshot/repository classes.

(I will paste my current `pvc\interfaces\struct\tree\*` interface files when we start.)

