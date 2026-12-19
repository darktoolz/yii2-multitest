<?php

namespace yii\multitest;

class Test extends TestEntry {
  protected static ?string $type      = '';
  protected static ?string $item      = 'stage';
  protected static ?string $space     = '';
  protected static ?string $keyFilter = 'is_string';

  public function init() {
    parent::init();
    assert(!empty($this->data), 'empty test');
    assert(!empty($this->data[0]), 'empty test[0]');
    assert(is_array($this->data[0]), 'test[0] is not array');
    assert(is_string($this->data[0][0]), 'test[0][0] is not string');

    $this->_describe = array_shift($this->data)[0];
  }

  public static function list($dirs = 'tests', $extensions = ['.yml', '.yaml', '.php'], $suffix = '') {
    $result    = [];
    $skip      = ['.', '..'];
    $sep       = '/';
    foreach ((array)$dirs as $dir)
    if (is_string($dir) && is_dir($dir))
    foreach (scandir($dir) as $file) {
      if (in_array($file,$skip)) continue;
      $path = $dir.$sep.$file;
      if (!is_file($path)) continue;
      foreach ((array)$extensions as $ext) {
        $ending = $suffix.$ext;
        if (str_ends_with($file, $ending)) {
          $k = $file;
          $content = null;
          if ($ext === '.php') {
            $content = require $path;
          } else if ($ext === '.yml' || $ext === '.yaml') {
            $content = yaml_parse(file_get_contents($path), -1);
          }
          assert(is_array($content), 'test content is not array');
          $result[$k] = new Test($content);
        }
      }
    }
    return new TestList($result);
  }
  public function getDescribe(): string {
    return $this->_describe ?: (isset(static::$describe) ? static::$describe: null) ?: '::$describe undefined';
  }
  public function getId(): string {
    return $this->id ?: array_last(explode('\\', $this::class));
  }
}
