# darktoolz/yii2-multitest
PHP/Yii test suite alternative:
```bash
composer require darktoolz/yii2-multitest
```

## reason
* Yii
* Use native PHP functions like `is_*`, `*_exists` and others
* Declarative
* Natural set operations
* Modifiers and mappers conventions

## test definitions
See [tests/TestTest.php](included test)

## composer.json
```json
  "scripts": {
    "test": "./vendor/bin/yii test"
  }
```

## run test
Yii console controller is included (coloring supported):
```
 ✔ All tests have completed successfully (1 of 1 test)
 ✔ Test* implementation tests (9 of 9 stages)
   ✔ Empty definition is silently truthy (0 methods)
   ✔ Empty arg calls are correct (1 of 1 method)
     ✔ class_exists (1 call)
   ✔ Setting empty args to array() works (4 of 4 methods)
     ✔ get_declared_classes (1 call)
     ✔ is_array (1 call)
     ✔ count (1 call)
     ✔ boolval (1 call)
   ✔ Call with args return correct value (1 of 1 method)
     ✔ class_exists (3 calls)
   ✔ Concat Test class names and test existence works (3 of 3 methods)
     ✔ array_merge (9 calls)
     ✔ implode (9 calls)
     ✔ class_exists (9 calls)
   ✔ Array args assigns with multiple method calls are correct (4 of 4 methods)
     ✔ Yii::createObject (4 calls)
     ✔ get_class (4 calls)
     ✔ is_string (4 calls)
     ✔ str_contains (4 calls)
   ✔ Another args assign with multiple method calls are correct (3 of 3 methods)
     ✔ Yii::createObject (4 calls)
     ✔ count (4 calls)
     ✔ is_int (4 calls)
   ✔ Args assign with reversed arg order is correct (4 of 4 methods)
     ✔ Yii::createObject (1 call)
     ✔ get_class (1 call)
     ✔ is_string (1 call)
     ✔ str_contains (1 call)
   ✔ Array args assigns with !modifyArgs calls are correct (4 of 4 methods)
     ✔ Yii::createObject (4 calls)
     ✔ get_class (4 calls)
     ✔ is_string (4 calls)
     ✔ str_contains (4 calls)
```
