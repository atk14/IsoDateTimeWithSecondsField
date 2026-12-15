# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

`atk14/iso-date-time-with-seconds-field` is a single-field PHP library adding `IsoDateTimeWithSecondsField` to [ATK14 Forms](https://github.com/atk14/Forms) (`atk14/forms`). It validates that a submitted value is a date/time and normalizes it to ISO format (`YYYY-mm-dd HH:ii:ss`), accepting date-only or seconds-less input and filling the missing time parts with zeros. The entire implementation is one file: `src/app/fields/iso_date_time_with_seconds_field.php`.

Autoloading is classmap-based (`composer.json` → `"autoload": {"classmap": ["src/app/fields"]}`), not PSR-4 — there is no namespace, just the global `IsoDateTimeWithSecondsField` class.

Unlike the sibling package `atk14/iso-date-field`, this field has no dependency on `atk14/dates` — parsing and formatting is done with plain PHP `strtotime()`/`date()`.

## Commands

Install dependencies (dev deps pull in `atk14/forms` and `atk14/core` for the `CharField` base class and test harness):

```
composer update --dev
```

Run the test suite:

```
cd test && ../vendor/bin/run_unit_tests
```

Run a single test case / method (via `atk14/tester`'s runner, see `vendor/atk14/tester/CLAUDE.md`):

```
cd test && ../vendor/bin/run_unit_tests tc_iso_date_time_with_seconds_field
cd test && ../vendor/bin/run_unit_tests tc_iso_date_time_with_seconds_field.php::test
```

CI (`.github/workflows/tests.yml`) runs this exact command across a PHP matrix from 7.1 through 8.5, via `composer update --dev`. `composer.json` pins `"php": ">=7.1"` — avoid syntax newer than that.

## Architecture

`IsoDateTimeWithSecondsField` (`src/app/fields/iso_date_time_with_seconds_field.php`) extends `CharField` (from `atk14/forms`, vendored at `vendor/atk14/forms/src/fields/char_field.php`):

- `__construct()` reads `min_date`/`max_date` options (plain date or date-time strings) and forces `null_empty_output => true` as the `CharField` default, so an empty value cleans to `null` rather than `""`.
- `clean($value)` first delegates to `CharField::clean()` (trimming, empty handling), then parses the result with `strtotime()`. The parsed timestamp is re-formatted with `Y-m-d`, `Y-m-d H:i`, `Y-m-d H:i:s`, `Y-m-d\TH:i`, and `Y-m-d\TH:i:s`, and compared back against the original value — if none of the five match, the input is rejected as invalid. The `\T`-separated formats mean an ISO 8601-style value like `2026-12-14T21:22:33` is accepted alongside the space-separated form. If `min_date`/`max_date` are set, the parsed timestamp is compared against `strtotime($this->min_date)`/`strtotime($this->max_date)` directly — unlike `atk14/iso-date-field`, there is no `Date` object involved, so this field has no dependency on `atk14/dates`. On success `clean()` returns `date("Y-m-d H:i:s", $time)` — always the full normalized format with a space separator, regardless of whether the input omitted the time, the seconds, or used `T` instead of a space.
- The "not a valid date" error message is a plain English string wrapped in `_()` (gettext-style) — there is no `lang`/i18n option here, unlike sibling packages such as `atk14/country-field`. If adding i18n, follow that package's pattern.

### Tests (`test/`)

- `initialize.php` just loads `vendor/autoload.php`.
- `tc_base.php` defines `TcBase extends TcAtk14Field` (from `atk14/core`, see `vendor/atk14/core/src/tc_atk14_field.php`) — the base class every field test case should extend. It gives you `$this->field`, `assertValid($value)` (returns the cleaned value, fails the test if the field rejects it) and `assertInvalid($value)` (returns the error message, fails the test if the field accepts it).
- `tc_iso_date_time_with_seconds_field.php` is the single test case; add new assertions there rather than creating new test files unless testing something structurally different (e.g. a new option).
