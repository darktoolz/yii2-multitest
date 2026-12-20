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
    'void'    => ['void'],
  ];
  protected static $call = [];

  // mod: method call modifiers
  // check: post-check actions
  protected array $opt = [
    'mod'     => [
      'iter'    => true,
      'not'     => false,   // move to checks
      'every'   => false,
      'all'     => false,
      'any'     => false,
    ],
    'check' => [
//      'truthy'  => false,
//      'falsy'   => false,
//      'true'    => false,
//      'false'   => false,
//      'null'    => false,
//      'empty'   => false,
    ],
  ];
  public function init() {
    parent::init();
    self::setup();
    assert(isset($this->data), 'method is undefined');
    assert(is_array($this->data) && !empty($this->data), 'bad $data');
    $check = &$this->opt['check'];
    $mod   = &$this->opt['mod'];
    foreach ($this->data as $k => $v) {
      if (is_string($k)) $this->id = $k;
      if (is_array($v))  $this->data = $v;
      foreach (get_called_class()::$checks as $id => $items) {
        if (in_array($v,$items,true)) $check[$id] = true;
        if (str_ends_with($this->id, '_'.$id))
          $this->id = str_replace('_'.$id, '', $this->id);
      }
      assert(count($check) <= 1, 'multiple checks');
      break;
    }
    array_map([$this, 'unfix'], ['not_','_all','_any','_every']);
    if ($mod['every'] || $mod['all'] || $mod['any']) $mod['iter'] = false;
  }
  // apply prefix+suffix
  public function unfix($fix) {
    assert(is_string($fix), '$fix is not a string');
    $call = &$this->id;
    $opt = &$this->opt['mod'];
    $mod = str_replace('_', '', $fix);
    return ($call = ($opt[$mod] =
      (str_starts_with($fix, '_') && str_ends_with($call, $fix) ||
      str_ends_with($fix, '_')   && str_starts_with($call, $fix)))
        ? str_replace($fix, '', $call) : $call);
  }
  public static function setup() {
    if (!empty($call = &get_called_class()::$call)) return $call;

    $call['new']        = fn($class, ...$arr) => new $class(...$arr);
    $call['eq']         = fn($a, $b, $strict = true) => ($strict) ? $a === $b : $a == $b;
    $call['[]']         = fn($arr, $k) => !is_array($arr) ?: @$arr[$k];
    $call['[]=']        = fn(array &$arr, $k, $v) => ($arr[$k]=$v);

    $call['gt']         = fn(int $a, int $b) => $a > $b;
    $call['ge']         = fn(int $a, int $b) => $a >= $b;
    $call['lt']         = fn(int $a, int $b) => $a < $b;
    $call['le']         = fn(int $a, int $b) => $a <= $b;

    $call['list']       = fn(...$arr) => $arr;

    $call['__get']      = fn(object|array $o,$k)    => (is_array($o)) ? $o[$k] : $o->{$k};
    $call['__set']      = fn(object|array &$o,$k,$v) => ((is_array($o)) ? ($o[$k]=$v) : ($o->{$k}=$v)) ? $o : $o;
    $call['__isset']    = fn(object|array $o,$k)    => (is_array($o)) ? isset($o[$k]) : isset($o->{$k});
    $call['__unset']    = function(object|array &$o,$k): void { if (is_array($o)) {unset($o[$k]);} else unset($o->{$k}); };
    $call['unset']      = function(object|array &$o,$k): void {
var_dump(['  UNSETTING'=>$o, 'k'=>$k]);
      if (is_array($o)) {unset($o[$k]);} else unset($o->{$k}); 
var_dump(['  AFTER'=>$o]);
};

    $call['returner']   = function($v) { return fn()=>$v; };
    $call['is_empty']   = fn($v) => $v === '';
    $call['is_false']   = fn($v) => $v === false;
    $call['is_true']    = fn($v) => $v === true;
    $call['is_truthy']  = fn($v) => !!$v;
    $call['is_falsy']   = fn($v) => !$v;
    $call['not']        = $call['is_falsy'];
    $call['notif']      = fn($r, $not): mixed => ($not) ? !$r: $r;
    return $call;
  }
  public static function callable(string $id) {
    assert(self::setup()); 
//var_dump(['id'=>$id,'r'=>@self::$call[$id],'callable'=>is_callable($id)]);
    return (is_callable($id)) ? $id : (@self::$call[$id] ?: null);
  }
  // get callable by name, no modifiers
  public function caller(string $id) {
    assert(self::setup());
    assert(is_string($id), 'bad $id');
    while (str_starts_with($id, '_') && !self::callable($id))
      $id = substr($id, 1);
    assert(is_callable($id = self::callable($id)), sprintf('not callable: [%s] (%s)', is_string($id) ? $id : '?', gettype($id)));
    return $id;
  }

  public function expected(array $r, array $args) {
    if (!empty($check = $this->opt['check']) && count($r)) {
      $returner = $this->caller('returner');
      if (@$check['void'])    $r = array_map($returner(true), $r);
      if (@$check['null'])    $r = array_map($returner(array_all($r, 'is_null')), $r);
      if (@$check['false'])   $r = array_map($returner(array_all($r, fn($v,$k)=>$v===false)), $r);
      if (@$check['falsy'])   $r = array_map($returner(array_all($r, fn($v,$k)=>!$v)), $r);

      if (@$check['empty'])   if (!array_all($r, fn($v,$k)=>$v===''))     $r = array_map($returner(false), $r);
      if (@$check['true'])    if (!array_all($r, fn($v,$k)=>$v===true))   $r = array_map($returner(false), $r);
      if (@$check['truthy'])  if (!array_all($r, fn($v,$k)=>!!$v))        $r = array_map($returner(false), $r);
    }
    return $r;
  }

//  public function getMethod(): string   { return trim(@$this->data['call'] ?: @$this->id ?: ''); }
  public function getBefore()           { return array_filter($this->data, 'is_int', ARRAY_FILTER_USE_KEY) ?: []; }
  public function getAfter()            { $r=@$this->data['after'] ?: []; return $r; }
  public function getDescribe(): string { assert(is_string(@$this->id), '$id is not a string'); return @$this->id; }
  public function getModifyArg()        { return @$this->data['modifyArgs'] ?? get_called_class()::$modifyArgz ?? false; }

  protected function modifyArgs($call, $combined) {
    if ($this->modifyArg)
    if (in_array($call, ['Yii::createObject']) && count($combined)>1 && isset($combined[1]) && ($config = $combined[1]))
      if (!is_null($config))
        $combined[1] = [$config];
    return $combined;
  }
  public function not($r): mixed { return ($this->opt['mod']['not']) ? !$r: $r; }
  public function __invoke($args): mixed {
    $opt = $this->opt['mod'];
    $call = $this->caller($this->id);
    $ii = null;
    try {
      $r = [];
      if ($opt['every']) {
        foreach ($this->before as $i => $arg) {
          $combined = array_filter(array_merge([$arg], $args), 'is_int', ARRAY_FILTER_USE_KEY);
          $combined = $this->modifyArgs($call, $combined);
          $r[] = $this->not(call_user_func_array($call, $combined));
        }
      } else {
        if ($opt['iter']) {
          foreach ($args as $i => $arg) {
            $ii = $i;
            $combined = array_filter(array_merge($this->before, [&$arg], $this->after), 'is_int', ARRAY_FILTER_USE_KEY);
            $combined = $this->modifyArgs($call, $combined);
            $r[] = $this->not(call_user_func_array($call, $combined));
          }
        } else {
          $combined = (empty($args))
            ? array_filter(array_merge($this->before, $this->after), 'is_int', ARRAY_FILTER_USE_KEY)
            : array_filter(array_merge($this->before, [$args], $this->after), 'is_int', ARRAY_FILTER_USE_KEY);
          $combined = $this->modifyArgs($call, $combined);

          if (!empty($combined)) $r[] = $this->not(call_user_func_array($call, $combined));
          else $r[] = $this->not(call_user_func($call));

#          if (count($args)>1 && count($r)===1 && is_array($r[0]))
          if ($opt['all'] && is_array(@$r[0]))
            $r = (array_is_list($args)) ? array_values($r[0]) : $r[0];
        }
      }
      $rr = $this->expected($r, $args);
      return $rr;
    } catch(\Throwable $e) {
      throw new \Exception(sprintf('Exception in Stage#%d: %s, method[%s], id %s, call #%s', $this->parent->id, $this->parent->describe, $this->id, is_string($call) ? $call : '?', $ii), 0, $e);
    }
    assert(false, 'never reached');
  }
}
