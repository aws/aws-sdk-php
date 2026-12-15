# Fuzz testing

Coverage-guided fuzz targets for the AWS SDK for PHP v4, run with
[nikic/php-fuzzer](https://github.com/nikic/PHP-Fuzzer), a development
dependency. The `fuzz/` directory is excluded from release archives
(`export-ignore`) and lives outside `src/`, so no split package contains it.

A target feeds mutated bytes to one part of the SDK. An input fails when the
code throws an exception outside the target's documented list, raises a PHP
warning or notice, runs longer than five seconds, runs out of memory, or
breaks a check the target makes.

## Run

```shell
composer fuzz                                       # every target, 60 seconds each
composer fuzz -- config-file-parser --max-duration=10m
php fuzz/run.php --list                             # target names
```

`--max-duration` takes seconds or a number with an `s`, `m` or `h` suffix and
applies to each target. The runner copies the seeds from `fuzz/corpus/<target>`
into `build/fuzz/<target>/corpus`, which grows while the fuzzer runs. Crash
inputs are written to `build/fuzz/<target>/crashes`, and the exit status is 1
when any target crashed. Replay one input with:

```shell
vendor/bin/php-fuzzer run-single fuzz/targets/<target>.php <input-file>
```

## Layout

| Path | Content |
| --- | --- |
| `fuzz/targets/<target>.php` | One target file per target. |
| `fuzz/Harness/Target.php` | Registers a target with the fuzzer and replays inputs. |
| `fuzz/corpus/<target>/` | Committed seed inputs. |
| `fuzz/crashes/<target>/` | Inputs that once crashed a target. |
| `fuzz/dict/<target>.dict` | Dictionary of tokens for the fuzzer. |
| `fuzz/seed.php` | Rebuilds the seeds from the configuration-file specification cases. |

`tests/Fuzz` replays every committed seed and crash input through its target as
part of `composer test`.

## Targets

| Target | Checks |
| --- | --- |
| `config-file-parser` | `ConfigFileParser::parse()` of a config or credentials file throws only `ConfigFileException`, gives the same result on a second parse, returns lower-case valid property keys, and returns the same profiles when its single-line properties are written back as a credentials file. |

## CI

`.github/workflows/fuzz-testing.yml` runs every target nightly at 02:00 UTC and
on manual dispatch. One job per target restores and saves its corpus through
the Actions cache, runs for the time budget (20 minutes on the schedule, 30
minutes by default on dispatch), and uploads crash inputs when it fails.
