<?php

namespace yii\multitest;

class TestMethod extends TestEntry {
  protected static ?string $type      = 'method';
  protected static ?string $item      = null;
  protected static ?string $space     = '    ';
  protected static ?string $keyFilter = '';
  protected static bool    $keepParent= true;
  protected static $modifyArgz = true;
  protected static $checks = [
    'truthy'  => ['truthy'],
    'falsy'   => ['falsy'],
    'true'    => ['true', true],
    'false'   => ['false',false],
    'null'    => ['null'],
    'empty'   => ['empty',''],
  ];
  protected static $call = [];

  public function init() {
    parent::init();
    assert(isset($this->data), 'method is undefined');
    foreach ($this->data as $k => $v) {
      if (is_string($k)) $this->id = $k;
      if (is_array($v))  $this->data = $v;
      foreach (get_called_class()::$checks as $id => $items) {
        if (in_array($v,$items,true))
        if (!str_ends_with($this->id, '_'.$id))
        $this->id = $this->id.'_'.$id;
      }
      break;
    }
    $this->setup();
  }

  public function setup() {
    $call = &get_called_class()::$call;
    if (!empty($call)) return;
    $call['new']  = function($class, ...$arr) { return new $class(...$arr); };
    $call['list'] = function(...$arr) { return $arr; };
    $call['[]']   = function($arr, $k) { return !is_array($arr) ?: @$arr[$k]; };
    $call['[]=']  = function(array &$arr, $k, $v) { return ($arr[$k]=$v); };
    $call['eq']   = function($a, $b, $strict = true) { return ($strict) ? $a === $b : $a == $b; };
    $call['gt']   = function(int $a, int $b) { return $a > $b; };
    $call['ge']   = function(int $a, int $b) { return $a >= $b; };
    $call['lt']   = function(int $a, int $b) { return $a < $b; };
    $call['le']   = function(int $a, int $b) { return $a <= $b; };

    $call['__get']   = function($o, $k)     { assert(is_object($o)||is_array($o),'req object/array'); return (is_array($o)) ? $o[$k] : $o->{$k}; };
    $call['__isset'] = function($o, $k)     { assert(is_object($o)||is_array($o),'req object/array'); return (is_array($o)) ? isset($o[$k]) : isset($o->{$k}); };
    $call['__unset'] = function($o, $k)     { assert(is_object($o)||is_array($o),'req object/array'); if (is_array($o)) unset($o[$k]); else unset($o->{$k}); };
    $call['__set']   = function($o, $k, $v) { assert(is_object($o)||is_array($o),'req object/array'); return (is_array($o)) ? ($o[$k]=$v) : ($o->{$k}=$v); };

    $call['returner']= function($v) { return fn()=>$v; };
  }
  public function caller($call) {
    if (is_string($call)) {
      while (str_starts_with($call, '_') && (!(@get_called_class()::$call[$call]) && !is_callable($call)))
        $call = substr($call, 1);
      if (!is_callable($call))
        $call = get_called_class()::$call[$call];
    }
    assert(is_callable($call), sprintf('method %s is not callable (%s)', is_string($call) ? $call : '?', gettype($call)));
    return $call;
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
  public function unfix($call, $fix, array &$opt = []) {
    $suffix = str_starts_with($fix, '_') && str_ends_with($call, $fix);
    $prefix = str_ends_with($fix, '_')   && str_starts_with($call, $fix);
//    $fix = str_replace('_', '', $fix);
//    $opt[$fix] = (bool)($suffix || $prefix);
//    if ($suffix || $prefix) $opt[str_replace('_', '', $fix)] = true;
    $opt[str_replace('_', '', $fix)] = (bool)($suffix || $prefix);
    if ($suffix) return str_replace($fix, '', $call);
    if ($prefix) return str_replace($fix, '', $call);
    return $call;
  }
  public function not($r, $not): mixed { return ($not) ? !$r: $r; }
  public function __invoke($args): mixed {
    assert(is_array($args), sprintf('args type is not an array', $args));
    $opt = [];
    $every = false;
    $iter = true;
    $not = false;
    $call = $this->method;
    $check = null;
    assert(!is_null($call), sprintf('method %s is null', $call));

    if (is_string($call))
    foreach (get_called_class()::$checks as $id => $items) {
      if (str_ends_with($call, '_'.$id)) {
        $check = $id;
        $call = str_replace('_'.$id, '', $call);
        $this->id = str_replace('_'.$id, '', $this->id);
      }
    }

    $call = $this->unfix($call, 'not_', $opt);
    $call = $this->unfix($call, '_all', $opt);
    $call = $this->unfix($call, '_every', $opt);
    $not = $opt['not'];
    $every = $opt['every'];
    if ($opt['every'] || $opt['all']) $iter = false;

    $call = $this->caller($call);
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
        $returner = $this->caller('returner');
        if ($check === 'null')    $r = array_map($returner(array_all($r, fn($v,$k)=>is_null($v))), $r);
        if ($check === 'false')   $r = array_map($returner(array_all($r, fn($v,$k)=>$v===false)), $r);
        if ($check === 'falsy')   $r = array_map($returner(array_all($r, fn($v,$k)=>!$v)), $r);
        if ($check === 'empty')   if (!array_all($r, fn($v,$k)=>$v===''))     $r = array_map($returner(false), $r);
        if ($check === 'true')    if (!array_all($r, fn($v,$k)=>$v===true))   $r = array_map($returner(false), $r);
        if ($check === 'truthy')  if (!array_all($r, fn($v,$k)=>!!$v))        $r = array_map($returner(false), $r);
      }
    } catch(\Throwable $e) {
      throw new \Exception(sprintf('Exception in Stage#%d: %s, method[%s], id %s, call #%s', $this->parent->id, $this->parent->describe, $this->id, is_string($call) ? $call : '?', $ii), 0, $e);
    }
    return $r;
  }
}
