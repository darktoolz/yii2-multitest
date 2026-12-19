<?php

namespace yii\console\controllers;

use yii\multitest\Test;
use Yii;

class TestController extends CommandController {
  protected $compact  = true;

  protected $ns = null;
  protected $_tests   = null;
  protected $_report  = null;

  public function getTests($ns = null) {
    if (!$this->_tests) $this->_tests = Test::list();
    return $this->_tests;
  }
  public function getReport() {
    if (is_null($this->_report)) $this->_report = $this->tests->report;
    return $this->_report;
  }

  public function getCount() { return count($this->tests); }
  public function getFails() { return $this->report->fails; }
  public function getStatus() { return $this->report->status; }

  public function say($ok, $msg, $header = null, $prefix = null) {
    if (!$ok || !$prefix || !$this->compact || (is_int($this->compact) && ($this->compact >= strlen("$prefix"))))
      if ($ok) $this->print('ok', $msg, $header, $prefix); else $this->print('failed', $msg, $header, $prefix);
    return true;
  }

  public function testItems($test) {
    $r = [];
    if ($text = "$test")
      $r[] = $text;

    foreach ($test as $i => $item)
      if ($contents = $this->testItems($item))
        $r[] = $contents;
    return implode("\n", $r);
  }

  public function printReport($report) {
    $ok = $report->status;
    $this->say($ok, $report->stat, $report->header, $report->space);
    if (!$ok || $this->compact !== true)
    foreach ($report as $i => $item)
      $this->printReport($item);
  }

  public function actionIndex() {
    if (!$this->count)
      return $this->print('ok', 'No tests found');

    $this->printReport($this->report);
    return $this->status;
  }
  public function actionDump() {
    echo var_dump($this->tests);
    echo "\n";
  }
  public function actionList() {
    echo $this->testItems($this->tests);
    echo "\n";
  }
}
