<?php

namespace yii\multitest;

use yii\base\BaseObject;

class TestEntry extends BaseObject implements \ArrayAccess, \Countable, \IteratorAggregate {
  protected static ?string $base      = 'Test';
  protected static ?string $type      = '';
  protected static ?string $item      = null;
  protected static ?string $space     = '';
  protected static ?string $keyFilter = '';
  protected static bool    $keepParent= false;

  public array $data = [];
  public $_parent = null;
  public $_describe = null;
  public $id = null;

  public static function failed($v) { return is_null($v) || $v===false; }

  public function __construct($data = [], array $config = []) {
    if (is_array($data) || $data instanceof \ArrayAccess) $this->data = $data;
    parent::__construct($config);
  }
  public function count(): int { return (is_null(get_called_class()::$item)) ? 0 : count($this->filtered); }
  public function getNamespace($item = null) { return (new \ReflectionClass($item ?? $this))->getNamespaceName().'\\'; }
  public function getBaseClass() { return $this->namespace.ucfirst(get_called_class()::$base).ucfirst('Entry'); }
  public function getClassName() { return ucfirst(get_called_class()::$base).ucfirst(get_called_class()::$type); }

  public function getFilter() { return $this->itemClass::$keyFilter; }
  public function getFiltered() { return $this->filter ? array_filter($this->data, $this->filter, ARRAY_FILTER_USE_KEY) : $this->data; }

  public function getItemClass() { return $this->namespace.ucfirst(get_called_class()::$base).ucfirst(get_called_class()::$item); }
  public function getItemName() { return ucfirst(get_called_class()::$base).ucfirst(get_called_class()::$item); }
  public function setParent($v) { if ($this::$keepParent) $this->_parent = $v; }
  public function getParent()   { return ($this::$keepParent) ? $this->_parent : null; }
  public function getItems() {
    $r = [];
    foreach ($this->filtered as $i => $v) {
      if (is_object($v) && is_subclass_of($v, TestEntry::class))
        $r[] = $v;
      else {
        $ok   = is_string($v) && class_exists($v) && is_subclass_of($v, TestEntry::class);
        $args = ['data' => $v];
        if (is_string($i)) $args['id'] = trim($i);
        $item = $ok ? \Yii::createObject($v) : \Yii::createObject($this->itemClass, $args);
        if (is_null($item->id))
        $item->id = is_string($i) ? trim($i) : $i;
        $item->setParent($this);
        $r[] = $item;
      }
    }
    return $r;
  }
  public function getIterator(): \Traversable { return new \ArrayIterator($this->items); }
  public function getReport() { return new $this->reportClass($this); }
  public function getReportClass() { return $this->testClass.ucfirst('Report'); }
  public function getSpace() { return get_called_class()::$space; }
  public function getTestClass() { return $this->namespace.ucfirst(get_called_class()::$base).ucfirst(get_called_class()::$type); }
  public function getTotal() { return count($this); }
  public function getType() { return get_called_class()::$type; }

  public function offsetUnset(mixed $key): void { unset($this->data[$key]); }

#[\ReturnTypeWillChange]
  public function offsetExists(mixed $key): bool { return isset($this->data[$key]); }
  public function offsetGet(mixed $key): mixed { return $this->data[$key]; }
  public function offsetSet(mixed $key, mixed $value): void {
    if (is_int($key) && $key > count($this->data)) $this->data[] = $value;
    else $this->data[$key] = $value;
  }
  public function setData($data = []) {
    assert(is_array($data) || $data instanceof \ArrayAccess, sprintf('wrong type setting %s::%s to (%s)', get_called_class(), '$data', gettype($data)));
    if ($data instanceof \ArrayAccess) {
      $this->data = [];
      if ($data instanceof \Countable) { for ($i = 0; $i < count($data); $i++) $this->data[] = $data[$i];
      } else if (is_iterable($data)) { foreach ($data as $i => $v) $this->data[] = $v;
      } else { for ($i = 0; $i < count($data); $i++) if (isset($data[$i])) $this->data[] = $data[$i]; }
    } else if (is_array($data)) { $this->data = $data; }
    return $this->data;
  }
  public function __toString() { return (!$this->total)
    ? sprintf('%s%.10s: %s', get_called_class()::$space, $this->className, $this->describe)
    : sprintf('%s%.10s: %s containing %2d of %s', get_called_class()::$space, $this->className, $this->describe, $this->total, $this->itemName);
  }
}
