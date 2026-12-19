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
    $every = false;
    $iter = true;
    $not = false;
    $call = $this->method;
    assert(!is_null($call), sprintf('method %s is null', $call));
    if (is_string($call) && str_starts_with($call, 'not_')) {
      $not = true;
      $call = str_replace('not_', '', $call);
    }
    if (str_ends_with($call, '_all')) {
      $iter = false;
      $call = str_replace('_all', '', $call);
    }
    if (str_ends_with($call, '_every')) {
      $iter = false;
      $every = true;
      $call = str_replace('_every', '', $call);
    }
    if (in_array($call,['new'])) $call = function($class, ...$arr) { return new $class(...$arr); };
    if (in_array($call,['list'])) $call = function(...$arr) { return $arr; };

    if (in_array($call,['eq'])) $call = function($a, $b, $strict = true) { return ($strict) ? $a === $b : $a == $b; };
    if (in_array($call,['gt'])) $call = function($a, $b) {
      assert(is_int($a) && is_int($b), sprintf('gt type check failed: %s %s', gettype($a), gettype($b)));
      return $a > $b; };
    if (in_array($call,['ge'])) $call = function($a, $b) {
      assert(is_int($a) && is_int($b), sprintf('ge type check failed: %s %s', gettype($a), gettype($b)));
       return $a >= $b; };
    if (in_array($call,['lt'])) $call = function($a, $b) {
      assert(is_int($a) && is_int($b), sprintf('lt type check failed: %s %s', gettype($a), gettype($b)));
      return $a < $b; };
    if (in_array($call,['le'])) $call = function($a, $b) {
      assert(is_int($a) && is_int($b), sprintf('le type check failed: %s %s', gettype($a), gettype($b)));
      return $a <= $b; };

    assert(is_callable($call), sprintf('method %s is not callable (%s)', is_string($call) ? $call : '?', gettype($call)));
    $r = [];
    $ii = null;
    try {
      if ($every) {
        foreach ($this->before as $i => $arg) {
          $combined = array_filter(array_merge([$arg], $args), 'is_int', ARRAY_FILTER_USE_KEY);
          $combined = $this->modifyArgs($call, $combined);
          $r[] = $this->not(call_user_func_array($call, $combined), $not);
        }
      } else {
        if ($iter) {
          foreach ($args as $i => $arg) {
            $ii = $i;
            $combined = array_filter(array_merge($this->before, [$arg], $this->after), 'is_int', ARRAY_FILTER_USE_KEY);
            $combined = $this->modifyArgs($call, $combined);
//            if (is_string($call) && str_starts_with($call, 'array_')) {
//              if (isset($combined[0])) {
//                $vv = &$combined[0];
//                $combined[0] = &$vv;
//              }
//              if (isset($combined[1])) {
//                $cc = &$combined[1];
//                $combined[1] = &$cc;
//              }
//            }
            $r[] = $this->not(call_user_func_array($call, $combined), $not);
          }
        } else {
          $combined = (empty($args))
            ? array_filter(array_merge($this->before, $this->after), 'is_int', ARRAY_FILTER_USE_KEY)
            : array_filter(array_merge($this->before, [$args], $this->after), 'is_int', ARRAY_FILTER_USE_KEY);
          $combined = $this->modifyArgs($call, $combined);

          if (!empty($combined))
            $r[] = $this->not(call_user_func_array($call, $combined), $not);
          else
            $r[] = $this->not(call_user_func($call), $not);

          if (count($args)>1 && count($r)===1 && is_array($r[0])) {
            if (array_is_list($args)) $r = array_values($r[0]);
            else $r = $r[0];
          }
        }
      }
    } catch(\Throwable $e) {
      throw new \Exception(sprintf('Exception in Stage#%d: %s, method[%s], id %s, call #%s', $this->parent->id, $this->parent->describe, $this->id, is_string($call) ? $call : '?', $ii), 0, $e);
    }
    return $r;
  }
}
