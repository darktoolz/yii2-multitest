<?php

namespace yii\multitest;

class TestStageReport extends TestReport {
  protected static ?string $type = 'stage';
  protected ?string $item = 'method';

  protected array $argz = [];

  public function init() {
    parent::init();
    $this->args = $this->test->args ?? [];
  }

  public function getArgs() {
    return $this->argz;
  }
  public function setArgs($v) {
    assert(is_array($v), 'bad result type');
    return ($this->argz = $v);
  }
}
