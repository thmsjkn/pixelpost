# PixelPost 2.0

PixelPost 2.0 is a maintained photoblog fork. Local development uses PHP 8.4, Apache, MariaDB, PHPUnit, and Chromium.

## Local tests

Copy `tests/local-config.php.example` to `tests/local-config.php` and set the local database credentials.

Sync the tree to the Apache document root, then run the full suite:

```text
tests/sync-docroot.sh
phpunit
```

Or run both steps together:

```text
tests/run.sh
```

The suite has three layers:

```text
phpunit --testsuite Unit
phpunit --testsuite Integration
phpunit --testsuite Acceptance
```

Unit tests include a `php -l` syntax gate over every `.php` and `.inc` file. Acceptance tests expect the app at `http://127.0.0.1/` and leave the test database empty after each install journey.
