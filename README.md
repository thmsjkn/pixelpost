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

## Site pages

The simple template ships these samples:

- `templates/simple/about_template.sample.html`
- `templates/simple/imprint_template.sample.html`
- `templates/simple/privacy_template.sample.html`

Copy each sample to the live page name before editing it:

- `about_template.html`
- `imprint_template.html`
- `privacy_template.html`

The first visit copies a sample when the live page is missing and the template directory is writable. Edit the live files. Leave the sample files unchanged.

The repository ships the samples only. A later upload replaces the sample files and leaves the live `about_template.html`, `imprint_template.html`, and `privacy_template.html` files on the server. After the upload, read the new samples and copy any wording you want into the live pages. A mirror that deletes files missing from the package must keep those three live pages.
