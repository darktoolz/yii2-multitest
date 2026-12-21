# darktoolz/yii2-over-tester
PHP/Yii test suite using Yaml / PHP array:
```bash
composer require darktoolz/yii2-over-tester
```

## usage
To run all suites in `tests` dir:
```bash
composer run-script test
```

## reason
* Yii
* Yaml and PHP array test definitions supported
* Colorized stat focusing on fails
* Use native PHP functions like `is_*`, `*_exists` and others
* Declarative
* Natural set operations
* Modifiers:
  - `not_` prefix: negate every test call
  - `_all` suffux: use callable args as 1 array argument in 1 call instead of iterating stage args
  - `_every` suffix: iter callable args instead of iterating stage args (see examples)
* Operators as usual:
  - `eq`, `gt`, `ge`, `lt`, `le`
  - combine to get `not_lt_every`, `not_eq_all`, or with natives like `not_file_exists`
  - `new`: php `new` operator alias (vararg callable)
  - `list`: php `list` operator as callable (also vararg)

## depends on php extensions
* `ext-gettext`: plurals
* `ext-yaml`: definitions format

## test definitions
See included [test.yml](tests/test.yml) with comments
