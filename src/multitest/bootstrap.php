<?php

function create($arg, $args = []) {
  assert(is_null($args) && is_array($arg) && count($arg) === 2
    || is_array($args) && (is_array($arg)
    || is_string($arg) && class_exists($arg)), 'count($args) is not equal to 2');
  $class = null;
  if (is_string($arg)) $class = $arg;
  elseif (is_array($arg) && isset($arg['class'])) $class = $arg['class'];
  elseif (is_array($args) && isset($args['class'])) $class = $args['class'];

  assert(class_exists($class), sprintf('%s is not a class: %s', '$class', gettype($class)));
  $a = (is_array($args)) ? $args : $arg;
  assert(is_array($a), '$a is not an array');
  $a['class'] = $class;
  return \Yii::createObject($a);
}
