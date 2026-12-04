<?php

namespace yii\multitest;

class TestStage extends TestEntry {
  protected static ?string $type      = 'stage';
  protected static ?string $item      = 'method';
  protected static ?string $space     = '    ';
  protected static ?string $keyFilter = 'is_int';

  protected $_report = null;
  public function getReport() {
    if (!$this->_report)
      $this->_report = parent::getReport();
    return $this->_report;
  }

  public function getDescribe(): string {
    if (isset(static::$describe) && is_string(static::$describe)) return static::$describe;
    if (isset($this[0]) && is_string($this[0])) return $this[0];
    assert(false, '$describe not defined in class '.static::class);
  }

  public function getArgs() {
    if (isset($this[1])) return $this[1];
  }
}
