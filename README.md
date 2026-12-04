# darktoolz/yii2-multitest
phpunit alternative:
```bash
composer require darktoolz/yii2-multitest
```

## reason
Set operations using PHP functions like `is_*`, `*_exists` and others.
```
namespace tests;

use yii\multitest\Test;

class TestTest extends Test {
  public static string $describe = 'Test* implementation tests';
  public static array  $test     = [
    [
      'Test classes exist',
      [
        'yii\multitest\Test',
        'yii\multitest\TestList',
        'yii\multitest\TestEntry',
        'yii\multitest\TestStage',
        'yii\multitest\TestMethod',
      ],
      'class_exists' => [],
      'is_a' => ['yii\multitest\TestEntry'],
    ],
  ];
}
```
