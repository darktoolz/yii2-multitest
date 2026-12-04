<?php

namespace tests;

use yii\multitest\Test;

class TestTest extends Test {
  public static string $describe = 'Test* implementation tests';
  public static array  $test     = [
    [
      'Test classes exist',
      [
        'yii\multitest\Test',
      ],
      'class_exists' => [],
    ],
  ];
}
