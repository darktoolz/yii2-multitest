<?php

namespace yii\multitest;

class TestListReport extends TestReport {
  protected static ?string $type = 'list';
  protected ?string $item = 'test';
  protected ?string $itemP = 'tests';
  public function getHeader() { return ($this->status)
    ? sprintf('All tests have completed successfully')
    : sprintf('Run %d %s', $this->total, ngettext($this->item, $this->itemP, $this->total));
  }
}
