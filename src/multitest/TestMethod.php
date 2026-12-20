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
      if (is_string($k)) $this->id = $k;
      if (is_array($v))  $this->data = $v;

      if ($v === 'truthy') {
        if (!str_ends_with($this->id, '_truthy'))
        $this->id = $this->id.'_truthy';
      }
      if ($v === 'falsy') {
        if (!str_ends_with($this->id, '_falsy'))
        $this->id = $this->id.'_falsy';
      }
      if ($v === true || $v === 'true') {
        if (!str_ends_with($this->id, '_true'))
        $this->id = $this->id.'_true';
      }
      if ($v === false || $v === 'false') {
        if (!str_ends_with($this->id, '_false'))
        $this->id = $this->id.'_false';
      }
      if ($v === 'null') {
        if (!str_ends_with($this->id, '_null'))
        $this->id = $this->id.'_null';
      }
      if ($v === '' || $v === 'empty') {
        if (!str_ends_with($this->id, '_empty'))
        $this->id = $this->id.'_empty';
      }
      break;
    }
  }

  public function getMethod(): string   { return trim(@$this->data['call'] ?: @$this->id ?: ''); }
  public function getBefore()           { return array_filter($this->data, 'is_int', ARRAY_FILTER_USE_KEY) ?: []; }
  public function getAfter()            { return @$this->data['after'] ?: []; }
  public function getDescribe(): string { return @$this->id ?? ''; }
  public function getModifyArg()        { return @$this->data['modifyArgs'] ?? get_called_class()::$modifyArgz ?? false; }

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
    $check = null;
    assert(!is_null($call), sprintf('method %s is null', $call));

    if (str_ends_with($call, '_null')) {
      $check = 'null';
      $call = str_replace('_null', '', $call);
      $this->id = str_replace('_null', '', $this->id);
    }
    if (str_ends_with($call, '_empty')) {
      $check = 'empty';
      $call = str_replace('_empty', '', $call);
      $this->id = str_replace('_empty', '', $this->id);
    }
    if (str_ends_with($call, '_false')) {
      $check = 'false';
      $call = str_replace('_false', '', $call);
      $this->id = str_replace('_false', '', $this->id);
    }
    if (str_ends_with($call, '_true')) {
      $check = 'true';
      $call = str_replace('_true', '', $call);
      $this->id = str_replace('_true', '', $this->id);
    }
    if (str_ends_with($call, '_falsy')) {
      $check = 'falsy';
      $call = str_replace('_falsy', '', $call);
      $this->id = str_replace('_falsy', '', $this->id);
    }
    if (str_ends_with($call, '_truthy')) {
      $check = 'truthy';
      $call = str_replace('_truthy', '', $call);
      $this->id = str_replace('_truthy', '', $this->id);
    }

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
    if (in_array($call,['[]','_[]','__[]'])) $call = function($arr, $k) { return !is_array($arr) ?: @$arr[$k]; };
#    if (in_array($call,['[]=','_[]=','__[]='])) $call = function($arr, $k, $v) { if (!is_array($arr)) { $arr[$k] = $v; }; return $arr; };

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
      if ($check && count($r)) {
        if ($check === 'null')    if (array_all($r, fn($v,$k)=>is_null($v)))  $r = array_map(fn()=>true, $r); else $r = array_map(fn()=>false, $r);
        if ($check === 'false')   if (array_all($r, fn($v,$k)=>$v===false))   $r = array_map(fn()=>true, $r); else $r = array_map(fn()=>false, $r);
        if ($check === 'falsy')   if (array_all($r, fn($v,$k)=>!$v))          $r = array_map(fn()=>true, $r); else $r = array_map(fn()=>false, $r);

        if ($check === 'empty')   if (!array_all($r, fn($v,$k)=>$v===''))     $r = array_map(fn()=>false, $r);
        if ($check === 'true')    if (!array_all($r, fn($v,$k)=>$v===true))   $r = array_map(fn()=>false, $r);
        if ($check === 'truthy')  if (!array_all($r, fn($v,$k)=>!!$v))        $r = array_map(fn()=>false, $r);
      }
    } catch(\Throwable $e) {
      throw new \Exception(sprintf('Exception in Stage#%d: %s, method[%s], id %s, call #%s', $this->parent->id, $this->parent->describe, $this->id, is_string($call) ? $call : '?', $ii), 0, $e);
    }
    return $r;
  }
}
