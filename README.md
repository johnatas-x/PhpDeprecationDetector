# PhpDeprecationDetector

[![CI](https://github.com/johnatas-x/PhpDeprecationDetector/actions/workflows/ci.yml/badge.svg)](https://github.com/johnatas-x/PhpDeprecationDetector/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/johnatas-x/php-deprecation-detector)](https://packagist.org/packages/johnatas-x/php-deprecation-detector)
[![License](https://img.shields.io/packagist/l/johnatas-x/php-deprecation-detector)](LICENSE)

Analyzer of PHP code searching usages of functionality **deprecated or removed** in newer PHP versions:
it helps you find code that can fail after migrating to a newer PHP version.

> [!NOTE]
> This is the maintained fork of [wapmorgan/PhpDeprecationDetector](https://github.com/wapmorgan/PhpDeprecationDetector):
> Symfony 7 / 8 support, PHP 8.2 to 8.5 targets, fewer false positives. Same `phpdd` binary and namespace, and it
> replaces `wapmorgan/php-deprecation-detector` in Composer.

PhpDeprecationDetector detects:

- usage of deprecated or removed **functions, constants, variables and ini directives**;
- usage of deprecated **function behaviours** (e.g. call-time pass-by-reference);
- usage of **reserved identifiers** (e.g. a class named `match` since PHP 8.0).

Detection is based on names: a function, constant or ini directive deprecated only with some arguments, or a deprecated
method, is not reported. For a complete compatibility check, also use
[PHPCompatibility](https://github.com/PHPCompatibility/PHPCompatibility).

## Installation

```sh
composer require --dev johnatas-x/php-deprecation-detector
```

Requires PHP 7.1+ and the `tokenizer` extension.

## Usage

```sh
vendor/bin/phpdd [options] <files>...
```

| Option                   | Description                                                                              | Default            |
|--------------------------|------------------------------------------------------------------------------------------|--------------------|
| `-t`, `--target`         | Target PHP version: 5.3 → 8.5. A version includes the checks of all previous ones.     | `8.5`              |
| `-a`, `--after`          | Initial PHP version for checks (skip older checks).                                      | `5.3`              |
| `-e`, `--exclude`        | Files or directories to exclude, separated by `,` (e.g. `vendor`).                       |                    |
| `-s`, `--max-size`       | Skip files larger than this size.                                                        | `1mb`              |
| `--file-extensions`      | File extensions to analyse, separated by `,`.                                            | `php, php5, phtml` |
| `--skip-checks`          | Skip the checks containing any of the given values, separated by `,`.                    |                    |
| `--output`               | Output format: `stdout`, `json` or `junit`.                                              | `stdout`           |
| `--output-file`          | File to write the `json` / `junit` report to.                                            |                    |

The exit code is `1` when issues are found, `0` otherwise.

Example, for a Drupal project migrating to PHP 8.4:

```sh
vendor/bin/phpdd --target=8.4 --after=8.1 --file-extensions=php,module,inc,install,theme web/modules/custom
```

With [GrumPHP](https://github.com/phpro/grumphp), use [grumphp-phpdd](https://github.com/johnatas-x/grumphp-phpdd).

## Migrating from wapmorgan/php-deprecation-detector

```sh
composer remove --dev wapmorgan/php-deprecation-detector
composer require --dev johnatas-x/php-deprecation-detector
```

## JSON report format
Also, you can store analyze result in json format for automatic check. Pass `--output-file=FILENAME` to write result to **FILENAME** file or do not set to output to *stdout*.

## Junit report format
Also, you can store analyze result in junit format for automatic check. Pass `--output-file=FILENAME` to write result to **FILENAME** file or do not set to output to *stdout*.

**Format of json** - dictionary with items:
- InfoMessage[] **info_messages** - list of information messages about analyzing process.
- Issue[] **problems** - list of issues found in your code.
- ReplaceSuggestion[] **replace_suggestions** - list of replacement suggestions based on your code.
- Note[] **notes** - list of notes about new functions behaviour.

Items description:
- **InfoMessage** structure:
  - string **type** - message type - any of (info | warning)
  - string **message** - message text
- **Issue** structure:
  - string **version** - interpreter version which has current issue (*like 7.2*)
  - string **file** - relative path to file in which issue found (*like src/ProblemClass.php*)
  - string **path** - absolute path to file in which issue found (*like /var/www/html/project/src/ProblemClass.php*)
  - int **line** - line in file in which issue found
  - int **column** - column in line in which issue found
  - string **category** - issue category - any of (changed | removed | violation)
  - string **type** - concrete issue type (*like "constant" or "identifier"*)
  - string **checker** - concrete issue object which may cause problem (*like `magic_quotes_runtime` or `preg_replace() (@preg_replace_e_modifier)`*)
- **ReplaceSuggestion** structure:
  - string **type** - replacement object type (*like variable or ini*)
  - string **problem** - replacement object (*like mcrypt_generic_end() or each()*)
  - string **replacement** - suggestion to replace with (*like mcrypt_generic_deinit() or foreach()*)
- **Note** structure:
  - string **type** - type of note (*like function_usage or deprecated_feature*)
  - string **problem** - note object (*like `preg_replace() (@preg_replace_e_modifier)` or `parse_str() (@parse_str_without_argument)`*)
  - string **note** - note text (*like `Usage of "e" modifier in preg_replace is deprecated: "asdasdsd~ie"` or `Call to parse_str() without second argument is deprecated`*)

# Build

```shell
docker run --rm --interactive --tty --volume $PWD:/app composer:2.2.4 sh
# and inside a container:
docker-php-ext-install bcmath
composer require macfja/phar-builder
echo phar.readonly=0 >> /usr/local/etc/php/php-cli.ini
composer run-script build
```

## Contributing

Checks live in `data/<version>.php` (functions, constants, ini directives, identifiers, variables, …). Each entry flags
every usage of a name, so only add names that can't cause false positives. Sample files in `tests/` are scanned by
`tests/run.sh`, which compares the number of issues with `tests/expected.txt`:

```sh
composer install
tests/run.sh
```

## License

BSD-3-Clause, see [LICENSE](LICENSE).
