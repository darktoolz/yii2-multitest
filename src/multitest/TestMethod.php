<?php

namespace yii\multitest;

class TestMethod extends TestEntry {
  protected static ?string $type      = 'method';
  protected static ?string $item      = null;
  protected static ?string $space     = '    ';
  protected static ?string $keyFilter = 'is_string';

  protected static bool    $keepParent= true;

  public function getBefore() {
    return array_filter($this->data, 'is_int', ARRAY_FILTER_USE_KEY) ?: [];
  }

  public function getAfter() {
    return isset($this->data['after']) ? $this->data['after'] : [];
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
      try {
    foreach ($args as $i => $arg) {
      $combined = array_filter(array_merge($this->before, [$arg], $this->after), 'is_int', ARRAY_FILTER_USE_KEY);
      if (in_array($call, ['create', 'Yii::createObject']) && count($combined)>1 && isset($combined[1]) && ($config = $combined[1]))
        if (!is_null($config)) if (!is_array($config) || !array_any($config, fn($v,$k):bool=>is_string($k))) $combined[1] = [$config];
      $r[] = call_user_func_array($call, $combined);
    }
    if (!$args || empty($args)) {
      $combined = array_filter(array_merge($this->before, $this->after), 'is_int', ARRAY_FILTER_USE_KEY);
      if (!empty($combined))
        $r[] = call_user_func_array($call, $combined);
    }
      } catch(\Throwable $e) {
        throw new \Exception(sprintf('Exception in Stage#%d: %s, method[%s], call #%s', $this->parent->id, $this->parent->describe, $call, $i), 0, $e);
      }
    return $r;
  }
}
