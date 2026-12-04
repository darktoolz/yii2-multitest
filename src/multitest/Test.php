<?php

namespace yii\multitest;

class Test extends TestEntry {
  protected static ?string $type      = '';
  protected static ?string $item      = 'stage';
  protected static ?string $space     = '  ';
  protected static ?string $keyFilter = 'is_string';

  public function init() {
    parent::init();
    if (empty($this->data) && !empty(static::$test))
      $this->data = static::$test;
  }

  public static function list($ns = 'tests', $suffix = 'Test') {
    $namespace = (is_string($ns)) ? trim($ns, '\\').'\\' : static::$namespace;
    $result    = [];
    $skip      = [''];
    $dirs      = [];
    if (is_dir($ns)) $dirs[] = $ns;

    foreach ($dirs as $dir)
    foreach (scandir($dir) as $file) {
      $php = $suffix.'.php';
      if (!$suffix || str_contains($file, $php)) {
        $file  = str_replace($php, '', $file);
        $class = implode('', [$namespace, $file, $suffix]);
        if (is_subclass_of($class, self::class) && !in_array($file, $skip))
          $result[$file] = $class;
      }
    }
    return new TestList($result);
  }
  public function getDescribe(): string {
    return static::$describe ?: '::$describe undefined';
  }

  public function getId(): string {
    return array_last(explode('\\', $this::class));
  }
}
