# darktoolz/yii2-multitest
PHP/Yii test suite using Yaml / PHP array:
```bash
composer require darktoolz/yii2-multitest
```

## usage
```bash
composer run-script test
```

## reason
* Yii
* Yaml and PHP array test definitions supported
* Use native PHP functions like `is_*`, `*_exists` and others
* Declarative
* Natural set operations
* Modifiers (currently only 'not_' is implemented)
* Colorized stat focusing on fails

## depends on php extensions
* ext-gettext: plurals
* ext-yaml: definitions format

## test definitions
See [tests/test.yml](included test) with comments

## see also
Original implementation using PHP classes: [../yii2-multitest](yii2-multitest).
