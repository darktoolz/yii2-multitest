<?php

namespace yii\multitest;

class TestStage extends TestEntry {
  protected static ?string $type      = 'stage';
  protected static ?string $item      = 'method';
  protected static ?string $space     = '  ';
  protected static ?string $keyFilter = 'is_int';

  public array $args = [];

  public function init() {
    parent::init();
    assert(!empty($this->data), 'TestStage is empty');
    if (!empty($this->data)) {
      assert(isset($this->data[0]) && is_string($this->data[0]), 'string describe not found');
      $this->_describe = array_shift($this->data);
      if (!empty($this->data)) {
        if (isset($this->data[0]) && is_array($this->data[0]) && array_is_list($this->data[0]))
          $this->args = array_shift($this->data);
      }
    }
  }
  protected $_report = null;
  public function getReport() {
    if (!$this->_report)
      $this->_report = parent::getReport();
    return $this->_report;
  }
  public function getDescribe(): string { return $this->_describe ?: $this->id; }
}
