# PixelPost 2.0.0

PixelPost 2.0.0 is a maintained photoblog. It runs on PHP 8.4 or newer, including PHP 8.6, with MySQL or MariaDB.

## Requirements

- PHP 8.4 or newer
- PHP extensions: `pdo_mysql`, `gd`, `mbstring`, `exif`, `fileinfo`, `xml`
- MySQL or MariaDB
- A web server that can run PHP
- HTTPS for every host except the host name `localhost`

HTTP is accepted for `localhost`, including the admin pages. HTTPS is required for every other host name, and for the loopback addresses `127.0.0.1` and `::1`.

## Install

1. Create a database.
2. Upload the application files over FTP or SFTP.
3. Open `admin/install.php` and follow the installer.
4. Confirm `includes/pixelpost.php` is readable by PHP and is not writable by other accounts. The installer sets mode `0640` when the host allows it.
5. If the installer stops with a MySQL error, upload the current files again, log in with the admin account from the first attempt, and continue.
6. Copy the simple-template samples to the live page names, then edit the live files:
   - `templates/simple/about_template.sample.html` to `about_template.html`
   - `templates/simple/imprint_template.sample.html` to `imprint_template.html`
   - `templates/simple/privacy_template.sample.html` to `privacy_template.html`

The package ships the samples only. A later upload replaces the samples and leaves the edited live pages on the server. After an upload, read the new samples and copy any wording you want into the live pages. A mirror that deletes files missing from the package must keep those three live pages.

## Upload checklist

- Upload the application tree only.
- Keep the existing `includes/pixelpost.php` when updating a installed site.
- Keep the live about, imprint, and privacy pages.
- Leave `images/`, `thumbnails/`, and `includes/` writable only as far as the host needs for uploads and the first install.
- Open the site over HTTPS and confirm the admin login, one upload, one comment, and the RSS and Atom feeds.

## Tests

Tests are for development. Copy `tests/local-config.php.example` to `tests/local-config.php` and set the local database, site URL, and document root.

```text
phpunit
phpunit --testsuite Unit
phpunit --testsuite Integration
phpunit --testsuite Acceptance
```

Use `http://localhost` as the local site URL when the local server has no HTTPS certificate. Acceptance tests need the application served from the configured document root.

## Documentation

- Install: `doc/install.txt`
- Upgrade: `doc/upgrade.txt`
- Changelog: `doc/changelog.txt`
- Security: `SECURITY.md`
