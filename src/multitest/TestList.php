<?php

namespace yii\multitest;

class TestList extends TestEntry {
  protected static ?string $type  = 'list';
  protected static ?string $item  = '';
  protected static ?string $space = '';

  public function getDescribe(): string {
    return '';
  }
}
