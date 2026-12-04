<?php

namespace yii\multitest;

class TestListReport extends TestReport {
  protected static ?string $type = 'list';
  protected ?string $item = 'test';
  protected ?string $itemP = 'tests';

  public function getHeader() {
    if (!$this->status)
      return sprintf('Run %d %s', $this->total, ngettext($this->item, $this->itemP, $this->total));
    return sprintf('All tests have completed successfully');
  }
}
