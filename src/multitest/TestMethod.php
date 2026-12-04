<?php

namespace yii\multitest;

include_once(__DIR__.'/bootstrap.php');

class TestMethod extends TestEntry {
  protected static ?string $type      = 'method';
  protected static ?string $item      = null;
  protected static ?string $space     = '      ';
  protected static ?string $keyFilter = 'is_string';

  protected static bool    $keepParent= true;

  public function getBefore() {
    return $this->data;
  }

  public function getAfter() {
    return isset($this->data['after']) ? $this->data['after'] : null;
  }

  public function getDescribe(): string {
    return $this->id ?? '';
  }

  public function __invoke($args): mixed {
    assert(is_array($args), sprintf('args type is not an array', $args));

    $call = $this->id;
    assert(!is_null($call), sprintf('method %s is null', $call));
    assert(is_callable($call), sprintf('method %s is not callable', $call));
    $r = [];
    foreach ($args as $i => $arg)
      $r[] = call_user_func_array($call, $this->combineArgs($arg));
    return $r;
  }

  // combine args
  public function combineArgs(...$args) {
    $r = [];
    foreach ([$this->before, $args, $this->after] as $i => $a)
    if (is_int($i) && is_array($a))
      foreach ($a as $ii => $v)
        if (is_int($ii)) $r[] = $v;
    return $r;
  }
}
