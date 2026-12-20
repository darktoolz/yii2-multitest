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

  public static function failed($v) { return Test::class::failed($v) || (is_object($v) && is_a($v, TestEntry::class) && !$v->status); }

  public function getIterator(): \Traversable { return new \ArrayIterator($this->items); }
  public function count(): int      { return count($this->items); }
  public function getReady()        { return $this->data && is_array($this->data) && (count($this->data) || !$this->total); }
  public function getFails()        { return count($this->failedItems); }
  public function getFailedItems()  { return array_filter($this->items, [get_called_class(),'failed']); }
  public function &getItems()       { if (!$this->ready) foreach ($this->test as $i => $item) $this->data[] = $item->report; return $this->data; }
  public function getStatus()       { return !$this->fails; }
  public function getTest()         { return $this->test; }
  public function getTotal()        { return count($this->test); }
  public function getType()         { return (get_called_class())::$type; }
  public function getHeader()       { return $this->test->describe; }
  public function getSpace()        { return $this->test->space; }

#[\ReturnTypeWillChange]
  public function offsetExists(mixed $k): bool        { return isset($this->items[$k]); }
  public function offsetGet(mixed $k): mixed          { return $this->items[$k]; }
  public function offsetUnset(mixed $k): void         { unset($this->items[$k]); }
  public function offsetSet(mixed $k, mixed $v): void { $this->items[$k] = $v; }

  public function getStat() { return $this->status ? (count($this)
        ? sprintf('(%.2d %s%s)',
          count($this), '',
          ngettext($this->item, $this->itemP, count($this)))
          : '(empty)')
        : (($this->total)
          ? sprintf('%.2d/%.2d failed', $this->fails, $this->total)
          : sprintf('%.2d failed', $this->fails));
  }
}
