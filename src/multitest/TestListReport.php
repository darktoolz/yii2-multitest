<?php

namespace yii\multitest;

class TestListReport extends TestReport {
  protected static ?string $type = 'list';
  protected ?string $item = 'test';

  public function getHeader() {
    if (!$this->status)
      return sprintf('Run %d tests', $this->total);
    return sprintf('All tests have completed successfully');
  }
}
