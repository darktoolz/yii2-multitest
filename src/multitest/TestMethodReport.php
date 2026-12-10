<?php

namespace yii\multitest;

class TestMethodReport extends TestReport {
  protected static ?string $type = 'method';

  protected ?string $item = 'call';
  protected ?string $itemP = 'calls';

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

  public function setResult($a) {
    assert(is_null($a) || is_array($a), 'bad result type');
//    assert(count($a), 'bad count: '.count($a));
    $assign = count($a) && !array_any($a, fn($v,$k):bool=>is_null($v)||is_bool($v));

    if ($assign)
      $this->parent->setArgs($a);
    return ($this->data = $a);
  }
  public function &getItems() {
    assert(!is_null($this->parent), 'parent is null');

    $method = $this->test;
    if (!$this->ready)
      $this->setResult($method($this->args));
    return $this->data;
  }
}
