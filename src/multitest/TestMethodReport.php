<?php

namespace yii\multitest;

class TestMethodReport extends TestReport {
  protected static ?string $type = 'method';
  protected ?string $item = 'call';

  public function getIterator(): \Traversable {
    return new \ArrayIterator([]);
  }

  public function init() {
    parent::init();
    $this->parent = $this->test->parent->report;
  }

  public function getArgs() {
    return $this->parent->args;
  }

  public function setResult($v) {
    assert(is_array($v), 'bad result type');
    assert(count($v), 'bad count: '.count($v));
    $assign = false;
    foreach ($v as $i => $r)
      if (!is_null($r) && !is_bool($r)) {
        $assign = true;
        break;
      }
    if ($assign)
      $this->parent->setArgs($v);
    return ($this->data = $v);
  }
  public function &getItems() {
    assert(!is_null($this->parent), 'parent is null');

    $method = $this->test;
    if (!$this->ready)
      $this->setResult($method($this->args));
    return $this->data;
  }
}
