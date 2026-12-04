<?php

namespace yii\multitest;

use yii\base\BaseObject;

class TestReport extends BaseObject implements \ArrayAccess, \Countable, \IteratorAggregate {
  protected static ?string $type = 'test';
  protected array $data = [];
  protected $test = null;
  protected $parent = null;
  protected ?string $item = 'stage';
  protected ?string $itemP = 'stages';

  public function __construct($test, $config = []) {
    $this->test = $test;
    parent::__construct($config);
  }

  public function count(): int {
    return count($this->items);
  }

  public function getFailedItems() {
    $r = [];
    foreach ($this->items as $i => $item)
      if (!$item || (is_object($item) && is_a($item, TestReport::class) && !$item->status))
        $r[] = $item;
    return $r;
  }

  public function getFails() {
    return count($this->failedItems);
  }
  public function &getItems() {
    if (!$this->ready)
      foreach ($this->test as $i => $item)
        $this->data[] = $item->report;
    return $this->data;
  }
  public function getIterator(): \Traversable {
    return new \ArrayIterator($this->items);
  }
  public function getReady() {
    return $this->data && is_array($this->data) && (count($this->data) || !$this->total);
  }

  public function getStat() {
    return $this->status
      ? sprintf('(%.2d %s%s)',
          count($this),
          ($this->total) ? sprintf('of %.2d ', $this->total) : '',
          ngettext($this->item, $this->itemP, count($this)))
      : sprintf('%.2d/%.2d failed', $this->fails, $this->total);
  }
  public function getStatus() {
    return !$this->fails;
  }
  public function getTest() {
    return $this->test;
  }
  public function getTotal() {
    return count($this->test);
  }
  public function getType() {
    return static::$type;
  }
  public function getHeader() {
    return $this->test->describe;
  }
  public function getSpace() {
    return $this->test->space;
  }

  public function offsetExists(mixed $key): bool {
    return isset($this->items[$key]);
  }
  public function offsetGet(mixed $key): mixed {
    return $this->items[$key];
  }
  public function offsetSet(mixed $key, mixed $value): void {
    $this->items[$key] = $value;
  }
  public function offsetUnset(mixed $key): void {
    unset($this->items[$key]);
  }
}
