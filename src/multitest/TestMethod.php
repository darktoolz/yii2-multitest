<?php

namespace yii\multitest;

class TestMethod extends TestEntry {
  protected static ?string $type      = 'method';
  protected static ?string $item      = null;
  protected static ?string $space     = '    ';
  protected static ?string $keyFilter = 'is_string';
  protected static bool    $keepParent= true;

  protected static $modifyArgz = true;

  public function getMethod(): string   { return trim(@$this->data['call']) ?: trim(@$this->id) ?: ''; }
  public function getBefore()           { return array_filter($this->data, 'is_int', ARRAY_FILTER_USE_KEY) ?: []; }
  public function getAfter()            { return @$this->data['after'] ?: []; }
  public function getDescribe(): string { return @$this->id ?? ''; }
  public function getModifyArg()        { return @$this->data['modifyArgs'] ?? static::$modifyArgz ?? false; }

  protected function modifyArgs($call, $combined) {
    if ($this->modifyArg)
//    if (in_array($call, ['create', 'Yii::createObject']) && count($combined)>1) {
//      $class = array_shift($combined);
//      return [$class, [$combined]];
//    }
    if (in_array($call, ['create', 'Yii::createObject']) && count($combined)>1 && isset($combined[1]) && ($config = $combined[1]))
      if (!is_null($config))
        $combined[1] = [$config];
    return $combined;
  }

  public function __invoke($args): mixed {
    assert(is_array($args), sprintf('args type is not an array', $args));

    $call = $this->method;
    assert(!is_null($call), sprintf('method %s is null', $call));
    assert(is_callable($call), sprintf('method %s is not callable', $call));
    $r = [];
    $ii = null;
    try {
      foreach ($args as $i => $arg) {
        $ii = $i;
        $combined = array_filter(array_merge($this->before, [$arg], $this->after), 'is_int', ARRAY_FILTER_USE_KEY);
        $combined = $this->modifyArgs($call, $combined);
        $r[] = call_user_func_array($call, $combined);
      }
      if (!$args || empty($args)) {
        $combined = array_filter(array_merge($this->before, $this->after), 'is_int', ARRAY_FILTER_USE_KEY);
        $combined = $this->modifyArgs($call, $combined);

        if (!empty($combined))
          $r[] = call_user_func_array($call, $combined);
        else
          $r[] = call_user_func($call);
      }
    } catch(\Throwable $e) {
      throw new \Exception(sprintf('Exception in Stage#%d: %s, method[%s], id %s, call #%s', $this->parent->id, $this->parent->describe, $this->id, $call, $ii), 0, $e);
    }
    return $r;
  }
}
