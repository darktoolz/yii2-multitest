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
```php
namespace tests;
use yii\multitest\Test;
class TestTest extends Test {
  public static string $describe = 'Test* implementation tests';
  public static array  $test     = [
    [
      'Empty definition is silently truthy',
    ],
    [
      'Empty arg calls are correct',
      'class_exists' => ['yii\multitest\Test'],
    ],
    [
      'Call with args return correct value',
      [
        'yii\multitest\Test',
        'yii\multitest\TestList',
        'DirectoryIterator',
      ],
      'class_exists' => [],
    ],
    [
      'Concat Test class names and test existence works',
      [
        ['Test'],
        ['TestList'],
        ['TestEntry'],
        ['TestStage'],
        ['TestMethod'],
        ['TestReport'],
        ['TestListReport'],
        ['TestMethodReport'],
        ['TestStageReport'],
      ],
      'array_merge'  => [['yii\multitest']],
      'implode'      => ['\\'],
      'class_exists' => [],
    ],
    [
      'Array args assigns with multiple method calls are correct',
      [
        [],
        [''],
        ['a'],
        ['a','b'],
      ],
      'Yii::createObject' => ['ArrayObject'],
      'get_class' => [],
      'is_string' => [],
      'str_contains' => ['after'=>['ArrayObject']],
      'str_contains' => ['ArrayObject'],
    ],
    [
      'Another args assign with multiple method calls are correct',
      [
        [0],
        [1],
        [2,2],
        [3,3,3],
      ],
      'Yii::createObject' => ['ArrayObject'],
      'count' => [],
      'is_int' => [],
    ],
    [
      'Args assign with reversed arg order is correct',
      [
        'ArrayObject',
      ],
      'Yii::createObject' => ['after'=>[['a','b']]],
      'get_class' => [],
      'is_string' => [],
      'str_contains' => ['ArrayObject'],
    ],
  ];
}
```

## composer.json
```json
  "scripts": {
    "test": "./vendor/bin/yii test"
  }
```

## run test
Yii console controller is included (coloring supported):
```
 ✔ All tests have completed successfully: (1 of 1 test successful)
 ✔   Test* implementation tests: (7 of 7 stage successful)
 ✔     Empty definition is silently truthy: (0 of 0 method successful)
 ✔     Empty arg calls are correct: (1 of 1 method successful)
 ✔       class_exists: (1 of 1 call successful)
 ✔     Call with args return correct value: (1 of 1 method successful)
 ✔       class_exists: (3 of 3 call successful)
 ✔     Concat Test class names and test existence works: (3 of 3 method successful)
 ✔       array_merge: (9 of 0 call successful)
 ✔       implode: (9 of 0 call successful)
 ✔       class_exists: (9 of 0 call successful)
 ✔     Array args assigns with multiple method calls are correct: (4 of 4 method successful)
 ✔       Yii::createObject: (4 of 0 call successful)
 ✔       get_class: (4 of 0 call successful)
 ✔       is_string: (4 of 0 call successful)
 ✔       str_contains: (4 of 0 call successful)
 ✔     Another args assign with multiple method calls are correct: (3 of 3 method successful)
 ✔       Yii::createObject: (4 of 0 call successful)
 ✔       count: (4 of 0 call successful)
 ✔       is_int: (4 of 0 call successful)
 ✔     Args assign with reversed arg order is correct: (4 of 4 method successful)
 ✔       Yii::createObject: (1 of 0 call successful)
 ✔       get_class: (1 of 0 call successful)
 ✔       is_string: (1 of 0 call successful)
 ✔       str_contains: (1 of 0 call successful)
```
