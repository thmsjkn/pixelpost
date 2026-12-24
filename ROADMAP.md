# PixelPost technical-debt roadmap

This roadmap is the plan for bringing this PixelPost fork from an abandoned PHP 4/5 photoblog to a maintainable, tested application that runs on **PHP 8.4 locally** and stays compatible with **PHP 8.6 on shared hosting**.

Functionality stays the current PixelPost photoblog. The first hosted release is **PixelPost 2.0**, a clean restart from the abandoned 1.7 line. The first public goal is a personal site that is safe to host. After that, the same tree becomes a publishable fork.

---

## 1. Decisions already locked

| Topic | Decision |
| --- | --- |
| Goal | Personal site first, then publish the fork |
| Architecture | Keep the current PixelPost structure. Introduce PDO and tests |
| Data | Fresh install is enough. No live-site migration is required for v1 |
| Features to keep | Core photoblog, comments, feeds, multi-language UI, addon system |
| Templates | PixelPost tags only. PHP execution inside templates is removed |
| Spam | Replace Akismet and Defensio with a simple captcha plus existing moderation and ban lists |
| Dev / test | Local Apache, MariaDB, PHP 8.4, PHPUnit, and Chromium. Testing is local |
| Runtime versions | Develop and test on PHP 8.4. Keep the code compatible with PHP 8.6 |
| Hosting | Shared hosting, FTP/SFTP upload, MySQL, HTTPS. No SSH on the server |
| Production tree | Self-contained. Upload the application files only |
| Pace | Security and PHP 8 compatibility first. Tests grow with each change |
| Package policy | Debian packages only. Composer and other foreign packages are out |
| Test runner | Debian PHPUnit for unit, integration, and acceptance tests |
| Browser tests | Chromium, already installed locally |

The uploaded site must run from the files in this tree plus PHP extensions the host already provides.

---

## 2. Current state

This workspace is PixelPost **1.7.1 / 1.7.2** from the abandoned upstream project [pixelpost/pixelpost](https://github.com/pixelpost/pixelpost), archived in 2019. The fork lives at `thmsjkn/pixelpost`. There is no installer config and no test suite.

| Area | Finding |
| --- | --- |
| Size | 81 PHP/INC files, about 35,000 lines |
| Documented runtime | PHP 4.3+, MySQL 3.24+, `mysql_*` |
| Database API | PDO via `includes/db.php`. Phase 0 counted 558 `mysql_*` call sites |
| Regex API | 161 `ereg*` call sites, plus `split()` |
| Other PHP 8 fatals | `each()`, `get_magic_quotes_gpc()`, `$string{0}` offsets |
| Auth | Admin passwords use `password_hash()`. Session stores a random token. Remember-me uses a selector/validator cookie |
| Templates | Templates are read as text. PixelPost tags are substituted and PHP in templates is neutralized |
| Front-end JS | Prototype and Scriptaculous in the Horizon template |
| Comment spam | Akismet and Defensio are removed. Comments use a token, image captcha, moderation, and ban lists |
| Local machine today | PHP 8.4.29, Apache 2.4 with `php8.4`, MariaDB 11.8, PHPUnit 11.5, Chromium 156. Required PHP extensions are installed: `pdo_mysql`, `gd`, `mbstring`, `xml`, `curl`, `exif`, `fileinfo`. Writable document root: `/var/www/html`. Local database: `test` |

The application cannot boot on PHP 8.4 until the removed APIs are gone. Security work and compatibility work therefore start together.

---

## 3. Constraints that shape the plan

- Shared hosting means the release artifact is a folder uploaded over FTP/SFTP.
- Production uses MySQL. Local tests use MariaDB. SQL stays in the common MySQL/MariaDB subset.
- HTTPS is available on the host, so cookies can be `Secure` in production.
- Hosting PHP is 8.6. Local PHP is 8.4. Local checks must fail on 8.4 issues that would also fail on 8.6, and must avoid 8.6-only syntax.
- GD is required for thumbnails and for a simple image captcha.
- `pdo_mysql` is required once the database layer moves to PDO.
- The addon system stays. Bundled addons that remain must be ported with the core.
- Fresh install is the supported path for 2.0. The old 1.3-to-1.7 upgrade ladder can be retired after a short compatibility note.
- Local package installs come from Debian only. Composer is unavailable.
- Quality tools that are absent from Debian, such as PHPStan, stay out of the required toolchain.
- Apache serves `/var/www/html`. The git workspace is `/home/tom/Workspace/pixelpost`. Local browser tests run against a copy or sync of the app in the document root.
- Local MariaDB database `test` is reserved for install and integration tests. Credentials belong in an untracked local config file.
- Local Exim delivers `mail()` to local users such as `tom@localhost`. Mail is stored in `/var/spool/mail/tom`. The mailbox path belongs in the same untracked local config file.

---

## 4. Target for the first safe release

Call the first hosted release **PixelPost 2.0**. The major version marks a clean restart from the abandoned 1.7 line.

A 2.0 install is successful when all of the following are true:

1. Fresh install completes on local PHP 8.4 and on hosting PHP 8.6.
2. Admin login, image upload, thumbnail generation, browse, tags, categories, EXIF display, comments, feeds, and language switching work.
3. Templates render through PixelPost tags. A template file that contains `<?php` is rejected or treated as plain text.
4. Database access uses PDO with bound parameters.
5. Admin passwords use `password_hash()` / `password_verify()`.
6. Admin state-changing requests require a CSRF token and a valid session.
7. Comment posts require the existing token **and** the new captcha.
8. Akismet and Defensio are gone from the default tree.
9. Production error pages hide filesystem paths and SQL errors.
10. Unit, integration, and acceptance tests run locally against PHP 8.4, Apache, MariaDB, PHPUnit, and Chromium.
11. The upload package contains only the application tree.

---

## 5. Working principles

- Change one seam at a time: boot, then database, then auth, then request handling, then product cuts.
- Keep URLs, admin screens, tag names, and the addon file layout stable unless a security fix requires a change.
- Add a failing or characterizing test with each security or compatibility fix.
- Prefer small wrappers around current functions over a framework rewrite.
- Treat remaining bundled addons as part of the product, because the addon system is in scope.
- Keep production self-contained. Copy a tiny helper into `includes/` if a runtime library is ever required.
- Hide internals in production. Local `?errors=1` style diagnostics can remain for the logged-in admin.
- Use tools already available from Debian: PHP, PHPUnit, Apache, MariaDB, Chromium.

---

## 6. Local environment gate

The local stack is in place. Confirm it before the first code change, then keep using it.

Confirmed local facts:

- PHP 8.4.29 CLI, with Apache module `php8.4`
- Apache PHP `display_errors = On` and `error_reporting = E_ALL`
- Extensions: `pdo_mysql`, `mysqli`, `gd`, `mbstring`, `xml`, `curl`, `exif`, `fileinfo`
- Apache 2.4, document root `/var/www/html`, writable by the local user
- MariaDB 11.8, database `test`, reachable on localhost
- PHPUnit 11.5.19 from Debian
- Chromium 156 for acceptance tests

Remaining setup work:

- Copy or sync the application into `/var/www/html` for browser tests
- Add an untracked local config with database credentials
- Add `phpunit.xml` and the test directories
- Confirm Apache executes a PHP script from `/var/www/html`
- Reset the `test` database between install and acceptance runs

Exit criteria:

- `php -v` reports 8.4
- `php -m` lists `pdo_mysql`, `gd`, `mbstring`, `xml`, `exif`, `fileinfo`
- `phpunit --version` reports PHPUnit 11
- Apache serves a PHP script from `/var/www/html`
- A MariaDB connection from PHP to database `test` succeeds
- Chromium can open `http://127.0.0.1/` and currently shows the PHP 8.4 parse error from the synced 1.7 tree

---

## 7. Test strategy

Tests grow with the repair work. The suite has three layers. PHPUnit runs all three.

### Unit tests

Fast tests with no HTTP server.

Cover:

- Language filename allow-list
- Tag replacement
- Filename sanitizing for uploads
- Password hashing helpers
- CSRF token create/check
- Captcha create/check
- Ban-list splitting after `split()` is removed
- Path allow-lists for language files, templates, and copy-folder

### Integration tests

PHP plus MariaDB database `test`.

Cover:

- Fresh schema install
- Config load
- PDO query helper
- Admin user create and password verify
- Image metadata insert
- Comment insert, moderation, and ban-list match
- Feed queries

Each integration test uses truncated tables or a cleaned `test` database.

### Acceptance tests

Chromium against Apache at `http://127.0.0.1/`, with the app deployed to `/var/www/html`.

Cover the user journeys:

1. Open installer, create admin, land on the empty photoblog
2. Log in, upload a JPEG, see it on the front page
3. Edit title, tags, and category
4. Post a comment with a valid captcha, then moderate it
5. Open RSS and Atom
6. Switch language
7. Confirm a forged admin POST without a CSRF token is rejected
8. Confirm a template containing PHP does not execute
9. Confirm installer is blocked after install

Acceptance tests are the definition of “functionality is still solid.”

Drive Chromium from PHPUnit. Prefer Chromium headless. If a WebDriver package is needed, use Debian `chromium-driver` only.

### Suggested layout

```text
phpunit.xml
tests/bootstrap.php
tests/Unit/
tests/Integration/
tests/Acceptance/
tests/fixtures/
tests/local-config.php.example
```

`tests/local-config.php` stays untracked and holds local database credentials.

Run locally with:

```text
phpunit
```

Optional filters:

```text
phpunit --testsuite Unit
phpunit --testsuite Integration
phpunit --testsuite Acceptance
```

A small `tests/sync-docroot.sh` can copy the workspace to `/var/www/html` before acceptance runs.

---

## 8. Phased plan

Each phase has a purpose, concrete work, tests, and an exit criterion. Later phases start only after the previous exit criterion is met, except that tests are added inside every phase.

### Phase 0 — Baseline and local runtime

**Purpose:** Make this machine able to run, measure, and test the app.

Work:

- Confirm the local stack in section 6
- Add `phpunit.xml`, bootstrap, and empty test suites
- Add untracked local DB config and an example file without secrets
- Add a sync step from the workspace to `/var/www/html`
- Record a short `SECURITY.md` that states the project is a maintained fork of abandoned upstream PixelPost
- Inventory remaining `mysql_*`, `ereg*`, `each()`, and `$var{0}` sites in a checklist used by later phases

Tests:

- Smoke test that PHPUnit runs
- Smoke test that Apache and Chromium show the PHP 8.4 parse error from `includes/functions.php` line 129 for `/` and `/admin/install.php`. Local Apache has `display_errors` On, so the parse error is visible in the HTTP body. Phase 1 replaces this baseline with installer and splash boot checks.

Exit: local stack matches section 6, and the PHPUnit harness runs.

### Phase 1 — Boot on PHP 8.4 and 8.6

**Purpose:** Remove language fatals so the current screens can load.

Work:

- Replace `ereg*` with `preg_*`
- Replace `split()` with `explode()` or `preg_split()`
- Replace `each()` with `foreach`
- Remove magic-quotes handling
- Replace `$string{0}` with `$string[0]`
- Replace PHP 4 class constructors in bundled libraries with `__construct()`
- Stop calling removed functions in Exifer, Markdown, install, and addons
- Turn on explicit error reporting in local development

This phase can keep a thin `mysql_*` compatibility shim **only** as a short-lived bridge if that is the fastest way to boot. The shim must disappear in Phase 2. Prefer jumping straight to PDO if the first screens can be moved quickly.

Phase 1 implementation uses `includes/php8_compat.php` for the regex and split helpers. The temporary `mysql_*` shim used during Phase 1 is removed in Phase 2.

Tests:

- Unit tests for the new regex and split helpers
- Acceptance: installer page and front splash/login page render without a fatal error

Exit: `php -l` is clean, and the installer or login page loads on PHP 8.4.

### Phase 2 — PDO and query safety

**Purpose:** Replace the removed MySQL API and close SQL injection at the source.

Work:

- Add one PDO connection helper used by front, admin, install, and addons
- Convert queries to prepared statements with bound parameters
- Set charset to `utf8mb4`
- Stop interpolating request data into SQL
- Keep the existing table prefix behaviour
- Update install and the schema creator to PDO
- Port remaining bundled addons to the same helper

Priority query surfaces:

- `index.php` front controller
- `includes/functions.php` and related includes
- `admin/*.php`
- `includes/functions_comments.php`
- `addons/copy_folder.php`, `addons/paged_archive.php`, `addons/calendar.php`, `addons/advanced_stat.php`

Tests:

- Integration tests for connect, install schema, and a sample prepared query
- Integration tests that hostile input in browse, search, comment, and admin filters is stored or rejected as data
- Acceptance: fresh install writes config and schema through PDO

Phase 2 implementation uses `includes/db.php` for the PDO connection, prepared statements, `utf8mb4`, and sanitized table prefixes. Fresh install writes `includes/pixelpost.php`, creates the `utf8mb4` schema including the localization table, and leaves the local database empty again after the acceptance run.

Exit: zero `mysql_*` calls remain, and a fresh install works on MariaDB locally.

### Phase 3 — Authentication, session, and admin request safety

**Purpose:** Make admin access fit for a public HTTPS host.

Work:

- Store passwords with `password_hash()`
- Verify with `password_verify()`
- Put a random session id in the session, and stop storing the password hash in `$_SESSION["pixelpost_admin"]`
- Regenerate the session id on login
- Replace the remember-me cookie with a random selector/validator pair, `HttpOnly`, `Secure`, `SameSite=Lax` or `Strict`
- Add CSRF tokens to every admin POST, including options, upload, comments, addons, and password change
- Replace the current admin guard, whose `||` / `AND` mix is unsafe, with one shared `require_admin()` check
- Rate-limit login and password recovery
- Replace emailed 6-character MD5 recovery passwords with a time-limited reset token
- Remove installer access after a successful install, or require a lock file plus admin auth for upgrades
- Set cookie flags on visitor and language cookies as well

Tests:

- Unit tests for hash, session, and CSRF helpers
- Integration: login success, login failure, password change
- Acceptance: remember-me, logout, CSRF rejection, installer lock

Phase 3 implementation uses `includes/auth.php` for `password_hash()` / `password_verify()`, a random admin session token, CSRF helpers, remember-me selector/validator cookies, login and recovery rate limits, and shared `pp_require_admin()`. Fresh install writes a password hash, creates remember/reset columns and the auth log table, and locks `admin/install.php` after install.

Exit: admin login, logout, password change, and recovery work, and unauthenticated admin POST requests fail.

### Phase 4 — Input, output, files, and templates

**Purpose:** Close the remaining public attack surface while keeping PixelPost tags.

Work:

- Escape HTML output in admin and front templates
- Replace `compile()` so templates are read as text and tags are substituted
- Reject or neutralize `<?php`, `<?=`, and `<script language="php">` in template files
- Allow-list language file names; keep the existing letter/digit rule and implement it with `preg_match`
- Harden image upload: extension allow-list, `finfo` MIME check, `getimagesize()`, random or sanitized stored names, no executable permissions
- Serve images from the images and thumbnails directories only
- Restrict `addons/copy_folder.php` to a configured import directory under the site, with no `..` traversal
- Disable direct web access to `includes/`, language internals where possible, and install leftovers through `.htaccess` plus directory `index.html` files
- Stop printing database errors, paths, and stack details to visitors
- Review `includes/ajax_request.php` so the date-format preview accepts a tight format allow-list and requires admin auth
- Review EXIF `unserialize()` usage and switch stored EXIF to JSON
- Add security headers where shared hosting allows them: `X-Content-Type-Options`, `Referrer-Policy`, a conservative `Content-Security-Policy` that still permits the current templates
- Replace `chmod(..., 0777)` with the least privilege the host needs, typically `0755` for directories and `0644` for files

Tests:

- Unit: template compiler, upload name sanitizer, path allow-list
- Acceptance: PHP in a template does not run; a non-image upload is rejected; visitor pages show no filesystem path

Phase 4 implementation reads templates as text, neutralizes PHP in template files, allow-lists language and template names, validates image uploads, stores EXIF as JSON, restricts copy-folder imports to `import/`, denies web access to `includes/` and `language/`, and hides visitor database errors.

Exit: public pages and admin pages survive the acceptance security checks in section 7.

Phase 5 implementation removes Akismet and Defensio, adds a session-bound image captcha to comment forms, requires the comment token and captcha, keeps moderation, ban lists, and flood delay, and leaves the ping addon present but disabled by default. XML-RPC pings can use HTTPS.

### Phase 5 — Product cuts that keep the photoblog usable

**Purpose:** Remove dead dependencies and keep the features already chosen.

Work:

- Delete Akismet and Defensio addons and their admin screens
- Add a simple captcha to the comment form, with refresh, session binding, and a unit-tested checker
- Keep comment moderation, token timeout, ban lists, and comment flood delay
- Keep RSS and Atom
- Keep the addon loader, and port remaining bundled addons:
  - calendar
  - paged archive
  - copy folder
  - current datetime
  - update EXIF
  - advanced stats
  - ping service
  - 12CropImage
- Decide ping-service protocol during implementation: keep XML-RPC only if it still works over HTTPS; otherwise leave the addon present and disabled by default
- Update bundled templates so comment forms include captcha and token tags
- Keep multi-language files, and add English strings first; other languages can fall back to English until updated

Tests:

- Unit: captcha
- Acceptance: comment without captcha fails; comment with captcha succeeds and can be moderated; each remaining addon page opens while logged in

Exit: a fresh 2.0 install can run the photoblog with comments protected by captcha and moderation.

### Phase 6 — Test coverage and quality gates

**Purpose:** Make regressions visible before upload.

Work:

- Fill unit tests around helpers extracted in Phases 1–5
- Fill integration tests for install, auth, posts, comments, and feeds
- Fill acceptance tests for the journeys in section 7
- Run `php -l` on every PHP file as the syntax gate
- Keep new and touched files readable and consistent with the surrounding PixelPost style
- Document the local test commands in the README

Phase 6 implementation fills unit, integration, and acceptance coverage for the section 7 journeys, adds a `php -l` syntax gate, documents the local test commands, and keeps a successful JPEG upload visible on the front page.

Exit: `phpunit` runs unit, integration, and acceptance suites locally and fails on a broken login, upload, or comment flow.

### Phase 7 — Shared-hosting release and fork publication

**Purpose:** Put the personal site online, then publish the fork.

Work:

- Write install notes for 2.0
- Confirm required host extensions: `pdo_mysql`, `gd`, `mbstring`, `exif`, `fileinfo`, `xml`
- Produce an upload checklist for FTP/SFTP
- Set production config permissions
- Force HTTPS in admin if the host does not already do so
- Verify the live installer, login, upload, comment, and feeds
- After the personal site is stable, publish the fork with README, SECURITY.md, license, and this roadmap
- Tag `v2.0.0`

Exit: the personal site runs on hosting PHP 8.6, and the fork is installable from a downloaded tree.

---

## 9. Security backlog

These items are the known PixelPost problem areas that 2.0 must close. The list is for planning and verification. Fixes belong in the phases above.

| Area | Current behaviour | 2.0 requirement | Phase |
| --- | --- | --- | --- |
| SQL injection | Request data is concatenated into `mysql_query()` strings | PDO bound parameters everywhere | 2 |
| Password storage | Unsalted MD5 | `password_hash()` | 3 |
| Session | Session value is the password hash | Random session auth flag plus regenerated id | 3 |
| Remember-me | Cookie derived from hash and IP | Random token, HttpOnly, Secure | 3 |
| Admin CSRF | State-changing admin forms have no CSRF token | CSRF token on admin POST | 3 |
| Admin guard | Repeated condition with mixed `||` and `AND` | One `require_admin()` helper | 3 |
| Password recovery | Emails a new short password | Time-limited reset token | 3 |
| XSS | Many values are echoed into HTML | Context-aware escaping | 4 |
| Template PHP | Templates are `require`d | Tag-only renderer | 4 |
| File include | Language and addon paths are built from request or DB values | Allow-lists and basename checks | 4 |
| Upload | Image check is incomplete | MIME, image, extension, and name checks | 4 |
| Copy folder | Admin can point at a server path | Configured import directory only | 4 |
| Info leak | DB errors and paths can reach the browser | Generic visitor errors | 4 |
| Direct file access | Include files can be requested as scripts | Deny web access to internals | 4 |
| Comment spam | Token is optional; Akismet/Defensio are obsolete | Token plus captcha plus moderation | 5 |
| Installer | `admin/install.php` remains reachable | Lock after install | 3 |

Known public advisories for PixelPost 1.7.x include SQL injection, XSS, CSRF, path issues, and authenticated code execution. 2.0 treats those classes as closed only when the matching acceptance or integration test exists.

---

## 10. PHP 8 compatibility backlog

| Removed or unsafe API | Where it still appears | Replacement |
| --- | --- | --- |
| `mysql_*` | Core, admin, install, addons | PDO |
| `ereg`, `eregi`, `ereg_replace`, `eregi_replace` | Front controller, templates, comments, EXIF, feeds | `preg_match`, `preg_replace` |
| `split()` | Ban lists, EXIF dates | `preg_split()` or `explode()` |
| `each()` | Magic-quotes loop in `includes/functions.php` | `foreach` |
| `get_magic_quotes_gpc()` | `includes/functions.php` | Delete the block |
| `$str{0}` | `includes/functions.php`, `includes/markdown.php` | `$str[0]` |
| PHP 4 constructors | `includes/IXR_Library.inc` and similar bundled libraries | `__construct()` |
| Unbound `unserialize()` | EXIF and language arrays | JSON for new writes; `allowed_classes` false if unserialize remains during transition |

Also watch PHP 8.1+ deprecations that 8.4 and 8.6 will still surface: passing `null` to string functions, undefined array keys, and dynamic properties in older classes.

---

## 11. Compatibility rules for 8.4 and 8.6

- Production syntax must run on PHP 8.4 and PHP 8.6.
- Use language features available in 8.4.
- Local test command uses PHP 8.4 and PHPUnit 11.
- Before tagging 2.0, run `php -l` and the test suite once on PHP 8.6, either on hosting or in a one-off 8.6 CLI if it becomes available later.
- Required extensions stay conservative so shared hosting can provide them.

---

## 12. Deployment model

Local:

1. Code in `/home/tom/Workspace/pixelpost`
2. Sync or copy to `/var/www/html`
3. Apache with PHP 8.4
4. MariaDB database `test`
5. PHPUnit for unit, integration, and acceptance tests
6. Chromium for browser journeys

Production:

1. Copy the self-contained tree
2. Upload over FTP/SFTP
3. Create MySQL database in the host panel
4. Run `admin/install.php` once
5. Confirm `includes/pixelpost.php` is not world-writable after install
6. Confirm HTTPS admin login

The host MySQL version should be noted during the first production deploy and added to this roadmap if it needs a compatibility tweak.

---

## 13. Out of scope for 2.0

- Framework rewrite
- New front-end design system
- Multi-admin roles
- REST API
- Docker as a required workflow
- Composer or other foreign packages
- PHPStan, unless it later appears as a Debian package
- Live migration from an old production PixelPost, unless a later decision adds it
- Rebuilding Prototype/Scriptaculous, unless a security or browser break forces a small fix

---

## 14. Suggested implementation order inside the repo

1. Finish the local environment gate, including docroot sync and PHPUnit harness
2. Make the installer and login boot on PHP 8.4
3. Move the database layer to PDO
4. Repair auth, CSRF, and installer lock
5. Switch templates to tag-only rendering
6. Harden upload, output escaping, and file access
7. Remove Akismet/Defensio and add captcha
8. Port remaining addons
9. Complete the three PHPUnit layers
10. Deploy the personal site
11. Publish the fork

---

## 15. Open questions for later in this work

These do not block Phase 0. They should be answered before the matching phase starts.

1. The XML-RPC ping addon stays in the tree and is disabled by default. Ping-O-Matic still accepts HTTPS `weblogUpdates.ping`.
2. Local `mail()` delivers to local users through Exim. Outbound delivery beyond this host is not configured here and still needs a host check before production.
3. Will the personal site sit in the domain root or in a subdirectory?
4. Which host MySQL version is actually provided?
5. Should unused bundled languages stay in 2.0, with English fallback, or be reduced to the languages you will maintain?
6. After 2.0, do you want a later phase that replaces Prototype/Scriptaculous?
7. For acceptance tests, is Chromium headless controlled from PHPUnit enough, or should Debian `chromium-driver` be installed as well?

---

## 16. Definition of done for the technical-debt program

The technical-debt program for 2.0 is done when:

- The personal site runs on hosting PHP 8.6 over HTTPS
- Local PHP 8.4 tests pass for unit, integration, and acceptance layers
- Known PixelPost 1.7 vulnerability classes in section 9 have fixes and tests
- The uploaded tree is self-contained
- README and SECURITY.md describe install, supported PHP versions, and how to report a problem
- The fork can be published from the same tree used for the personal site
