<?php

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
      'Setting empty args to array() works',
      'get_declared_classes' => [],
      'is_array' => [],
      'count' => [],
      'boolval' => [],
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
    [
      'Array args assigns with !modifyArgs calls are correct',
      [
        [[]],
        [['']],
        [['a']],
        [['a','b']],
      ],
      'Yii::createObject' => [
        'ArrayObject',
        'modifyArgs'=>false,
      ],
      'get_class' => [],
      'is_string' => [],
      'str_contains' => ['after'=>['ArrayObject']],
      'str_contains' => ['ArrayObject'],
    ],
  ];
}
