<?php

namespace yii\multitest;

class TestMethod extends TestEntry {
  protected static ?string $type      = 'method';
  protected static ?string $item      = null;
  protected static ?string $space     = '    ';
  protected static ?string $keyFilter = '';
  protected static bool    $keepParent= true;

  protected static $modifyArgz = true;

  public function init() {
    parent::init();
    assert(isset($this->data), 'method is undefined');
    foreach ($this->data as $k => $v) {
      if (is_string($k))
        $this->id = $k;
      if (is_array($v))
        $this->data = $v;
      if ($v === true)
        $this->data = [];
      if ($v === false) {
        $this->data = [];
        $this->id = 'not_'.$this->id;
      }
      break;
    }
  }

  public function getMethod(): string   { return trim(@$this->data['call'] ?: @$this->id ?: ''); }
  public function getBefore()           { return array_filter($this->data, 'is_int', ARRAY_FILTER_USE_KEY) ?: []; }
  public function getAfter()            { return @$this->data['after'] ?: []; }
  public function getDescribe(): string { return @$this->id ?? ''; }
  public function getModifyArg()        { return @$this->data['modifyArgs'] ?? static::$modifyArgz ?? false; }

  protected function modifyArgs($call, $combined) {
    if ($this->modifyArg)
    if (in_array($call, ['Yii::createObject']) && count($combined)>1 && isset($combined[1]) && ($config = $combined[1]))
      if (!is_null($config))
        $combined[1] = [$config];
    return $combined;
  }

  public function not($r, $not): mixed { return ($not) ? !$r: $r; }

  public function __invoke($args): mixed {
    assert(is_array($args), sprintf('args type is not an array', $args));

    $not = false;
    $call = $this->method;
    assert(!is_null($call), sprintf('method %s is null', $call));
    if (is_string($call) && str_starts_with($call, 'not_')) {
      $not = true;
      $call = str_replace('not_', '', $call);
    }
    assert(is_callable($call), sprintf('method %s is not callable (%s)', $call, gettype($call)));
    $r = [];
    $ii = null;
    try {
      foreach ($args as $i => $arg) {
        $ii = $i;
        $combined = array_filter(array_merge($this->before, [$arg], $this->after), 'is_int', ARRAY_FILTER_USE_KEY);
        $combined = $this->modifyArgs($call, $combined);
        $r[] = $this->not(call_user_func_array($call, $combined), $not);
      }
      if (!$args || empty($args)) {
        $combined = array_filter(array_merge($this->before, $this->after), 'is_int', ARRAY_FILTER_USE_KEY);
        $combined = $this->modifyArgs($call, $combined);

        if (!empty($combined))
          $r[] = $this->not(call_user_func_array($call, $combined), $not);
        else
          $r[] = $this->not(call_user_func($call), $not);
      }
    } catch(\Throwable $e) {
      throw new \Exception(sprintf('Exception in Stage#%d: %s, method[%s], id %s, call #%s', $this->parent->id, $this->parent->describe, $this->id, $call, $ii), 0, $e);
    }
    return $r;
  }
}
