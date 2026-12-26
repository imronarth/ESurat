# PHP 8.5 and CodeIgniter 4.7.7 Upgrade Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Move ESurat from PHP 7.4 + CodeIgniter 4.1.4 to PHP 8.5 + CodeIgniter 4.7.7. Keep every URL, database table, and document rule unchanged.

**Architecture:** Keep the current Podman Compose stack: Apache, MariaDB 10.6, and the existing `public/` web root. Replace the PHP base image, upgrade Composer packages, merge the CodeIgniter 4.2–4.7 project files, then make the app code and the PHPUnit harness compatible. The existing feature tests are the acceptance gate.

**Tech Stack:** PHP 8.5, Apache, CodeIgniter 4.7.7, MariaDB 10.6, PHPUnit 10.5, PhpSpreadsheet 5.13, Podman Compose.

**Spec / sources:**
- CodeIgniter 4.7.7 release (2026-12-06) and server requirements.
- CodeIgniter upgrade guides: 4.2, 4.3, 4.4, 4.5, 4.6, 4.7.
- Repository inventory on 2026-12-26 (current versions, config customizations, test suite).
- No separate design document. This plan is the design.

## Decisions made before coding

1. **Target PHP 8.5, not 8.6.**
   - PHP 8.5 is the newest PHP version CodeIgniter 4.7.7 lists as supported.
   - PHP 8.6 exists, but the CodeIgniter requirements page does not list it yet.
   - Do not use PHP 8.6 in this plan. Revisit after CodeIgniter announces support.

2. **Target CodeIgniter 4.7.7.**
   - It is the newest stable release.
   - It contains the security fixes from 4.7.5–4.7.7, including the SQL injection fix in query placeholders.

3. **Keep the runtime shape.**
   - Keep Apache inside the container.
   - Keep MariaDB 10.6.
   - Keep host Nginx on `http://esurat.local` to `127.0.0.1:8080`.
   - Keep the existing `writable/` volumes.

4. **Keep validation behavior.**
   - Do **not** copy the 4.7 `app/Config/Validation.php` file.
   - The 4.7 default switches to `StrictRules`. That would change form validation.
   - Keep the current non-strict rule sets and the app's `CustomRules`, `$pdf`, `$excel`, and `$date` rules.

5. **Keep CSRF enabled in tests.**
   - CodeIgniter 4.1 skipped the CSRF filter for every CLI request. The tests relied on that.
   - CodeIgniter 4.7 does not skip CSRF for `IncomingRequest`, so the feature tests must send a token.
   - Add one shared header token in `ESuratTestCase`. Do not disable CSRF.

6. **Use PHPUnit 10.5.**
   - The 4.7 app starter uses `^10.5.16`.
   - PHPUnit 10.5 supports the current `@dataProvider` annotations.
   - PHPUnit 11 would add annotation deprecations that are not needed for this upgrade.

7. **No database changes.**
   - No migration, seeder, schema edit, or data edit in this plan.
   - Tests already open a transaction and roll it back.

## Global Constraints

- PHP runtime is `8.5.x` from `docker.io/library/php:8.5-apache`.
- Framework constraint is `codeigniter4/framework: ^4.7` (lock to 4.7.7).
- `phpoffice/phpspreadsheet` is `^5.13`.
- `hermawan/codeigniter4-datatables` is `^0.8.0`.
- `phpunit/phpunit` is `^10.5.16`.
- `fakerphp/faker` is `^1.24`.
- `mikey179/vfsstream` stays `^1.6`.
- All PHP, Composer, Spark, and PHPUnit commands run inside Podman. Never run PHP on the host.
- Do not change public routes, action names, redirect targets, document prefixes, folder names, workbook names, or numbering rules.
- Do not remove tests. If a test must change, change only the compatibility detail named in its task.
- Work on the personal branch `imron-php85-ci47-upgrade`. Never commit on `main`.
- Do not create a pull request. The Jira key is unknown. The repository rule needs a Jira key and PR title first.
- Follow the repository commit style: `P0:`, `P1:`, `P2:` prefixes.

## Review Focus

These are the inputs most likely to break while the framework changes. Each line names the test that protects it.

1. **Wrong, empty, or CSRF-less login.** A failed login must not create `id_user`. A valid login must still redirect to `home` after the filter order change. Test: `tests/feature/AuthTest.php`, plus the rewritten token test in `tests/unit/RoutesTest.php`.
2. **Excel import and export.** All 8 document types × 3 divisions must produce the same 24 workbook files, headers, dates, and currency formats. Test: `tests/feature/ExportTest.php`.
3. **Number allocation and backdating.** Backdated inserts, suffix changes, and division locks must not create duplicate or skipped numbers. Test: `tests/feature/DocumentWorkflowTest.php`, `tests/feature/RefactorTest.php`.
4. **File upload, download, and delete.** Uploaded files, confirmation POSTs, cancelled numbers, and removed files must keep the same paths and status codes. Test: `tests/feature/BeritaAcaraTest.php`, `tests/feature/ClearTest.php`.
5. **Session and CSRF across requests.** AJAX modal requests and repeated downloads must stay logged in and keep a valid token after session config moves to `Config\Session`. Test: `tests/feature/DocumentLoginTest.php`, `tests/feature/ESuratPagesTest.php`, `tests/unit/FieldHelperTest.php`.

## File Structure

Create:
- `app/Config/Routing.php`
- `app/Config/Session.php`
- `app/Config/Feature.php`
- `app/Config/Hostnames.php`
- `phpunit.dist.xml`

Replace with 4.7.7 defaults:
- `app/Config/Cache.php`
- `app/Config/ContentSecurityPolicy.php`
- `app/Config/Email.php`
- `app/Config/Encryption.php`
- `app/Config/Events.php`
- `app/Config/Exceptions.php`
- `app/Config/Format.php`
- `app/Config/Honeypot.php`
- `app/Config/Kint.php`
- `app/Config/Migrations.php`
- `app/Config/Modules.php`
- `app/Config/Toolbar.php`
- `app/Config/View.php`
- `app/Config/Boot/production.php`
- `app/Views/errors/html/*`
- `app/Views/errors/cli/*`
- `public/index.php`
- `spark`

Modify:
- `Dockerfile`
- `composer.json`
- `composer.lock`
- `app/Config/App.php`
- `app/Config/Security.php`
- `app/Config/Filters.php`
- `app/Config/Paths.php`
- `app/Config/Autoload.php`
- `app/Controllers/BaseController.php`
- `tests/_support/ESuratTestCase.php`
- `tests/_support/SessionTestCase.php`
- `tests/unit/RoutesTest.php`
- `README.md`
- `tests/README.md`

Delete:
- `phpunit.xml.dist`

Do not touch:
- `app/Config/Validation.php`
- `app/Config/Routes.php` (keep the explicit route list)
- `app/Config/Database.php`
- `app/Config/Services.php`
- `app/Config/Documents.php`
- `app/Config/Constants.php`
- `app/Views/errors/view404.php`
- `compose.yaml` (the runtime shape stays the same)

---

### Task 1: Capture the PHP 7.4 baseline and make a branch

**Files:**
- Create: `/tmp/esurat-baseline-php74.txt` (outside the repo)

**Interfaces:**
- Consumes: nothing.
- Produces: the list of tests that already fail before the upgrade, and the current dependency versions.

- [ ] **Step 1: Confirm a clean tree**

Run:

```bash
git status --short
```

Expected: no output. If there is output, stop and ask the user before touching their work.

- [ ] **Step 2: Create the personal branch**

Run:

```bash
git switch -c imron-php85-ci47-upgrade
```

Expected: `Switched to a new branch 'imron-php85-ci47-upgrade'`.

- [ ] **Step 3: Start the current app stack**

Run:

```bash
podman-compose up -d --wait
podman-compose ps
```

Expected: `app` and `db` are `Up` and healthy.

- [ ] **Step 4: Record current versions**

Run:

```bash
podman-compose exec -T app composer show --direct > /tmp/esurat-baseline-php74.txt
podman-compose exec -T app php -v >> /tmp/esurat-baseline-php74.txt
```

Expected: `codeigniter4/framework v4.1.4`, `phpoffice/phpspreadsheet 1.19.x`, `hermawan/codeigniter4-datatables 0.5.2`, `phpunit/phpunit 9.x`, and `PHP 7.4.x`.

- [ ] **Step 5: Run the current test suite**

Run:

```bash
podman-compose --profile test build test
podman-compose --profile test up -d --wait --wait-timeout 120 test-db
podman-compose --profile test run --rm --no-deps test >> /tmp/esurat-baseline-php74.txt 2>&1
```

Expected: the suite result is saved in the baseline file. If tests fail, record the names. Do not fix them in this task.

- [ ] **Step 6: No commit yet**

The branch is ready. The baseline file stays in `/tmp`.

---

### Task 2: Build the image on PHP 8.5

**Files:**
- Modify: `Dockerfile`

**Interfaces:**
- Consumes: nothing.
- Produces: the `esurat-php85` base image with PHP 8.5 and the extensions the app needs.

- [ ] **Step 1: Replace the PHP base image**

Change:

```dockerfile
FROM docker.io/library/composer:2.2 AS composer_stage
```

to:

```dockerfile
FROM docker.io/library/composer:2 AS composer_stage
```

Change:

```dockerfile
FROM php:7.4-apache-bullseye AS base
```

to:

```dockerfile
FROM php:8.5-apache AS base
```

- [ ] **Step 2: Replace the old Debian archive block**

The Bullseye archive workaround is no longer needed. Replace the whole first `RUN` block with:

```dockerfile
RUN apt-get -o Acquire::Retries=3 update \
    && apt-get -o Acquire::Retries=3 install -y --no-install-recommends \
        libfreetype6-dev libicu-dev libjpeg62-turbo-dev libonig-dev libpng-dev libzip-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" gd intl mbstring mysqli zip \
    && a2enmod rewrite \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && rm -rf /var/lib/apt/lists/*
```

Keep the existing `WORKDIR`, `COPY`, `test`, and `app` stages.

- [ ] **Step 3: Build only the base stage**

Run:

```bash
podman build --target base -t esurat-php85 .
```

Expected: the build finishes without errors.

- [ ] **Step 4: Verify PHP and extensions**

Run:

```bash
podman run --rm esurat-php85 php -v
podman run --rm esurat-php85 php -m
```

Expected:
- `PHP 8.5.x`.
- `php -m` includes `gd`, `intl`, `mbstring`, `mysqli`, `zip`.

- [ ] **Step 5: Commit**

```bash
git add Dockerfile
git commit -m "P0: Build ESurat on PHP 8.5"
```

---

### Task 3: Upgrade Composer dependencies

**Files:**
- Modify: `composer.json`
- Modify: `composer.lock` (generated)

**Interfaces:**
- Consumes: the `esurat-php85` image from Task 2.
- Produces: `vendor/` and `composer.lock` for CodeIgniter 4.7.7 and the new libraries.

- [ ] **Step 1: Update the constraint block**

Set the `require` section to:

```json
"require": {
    "php": "^8.2",
    "codeigniter4/framework": "^4.7",
    "hermawan/codeigniter4-datatables": "^0.8.0",
    "phpoffice/phpspreadsheet": "^5.13"
},
"require-dev": {
    "fakerphp/faker": "^1.24",
    "mikey179/vfsstream": "^1.6",
    "phpunit/phpunit": "^10.5.16"
},
```

Keep the existing `suggest`, `autoload`, `autoload-dev`, and `scripts` blocks.

- [ ] **Step 2: Run Composer against PHP 8.5**

Run from the project root:

```bash
podman run --rm \
  --user "$(id -u):$(id -g)" \
  -e COMPOSER_HOME=/tmp/composer \
  -v "$PWD":/var/www/html \
  -w /var/www/html \
  esurat-php85 \
  composer update --with-all-dependencies --no-interaction
```

Expected: `composer.lock` and `vendor/` are updated. No platform conflict.

- [ ] **Step 3: Validate and check the platform**

Run:

```bash
podman run --rm --user "$(id -u):$(id -g)" \
  -v "$PWD":/var/www/html -w /var/www/html esurat-php85 \
  composer validate --no-check-publish

podman run --rm --user "$(id -u):$(id -g)" \
  -v "$PWD":/var/www/html -w /var/www/html esurat-php85 \
  composer check-platform-reqs
```

Expected: `composer validate` says the file is valid; `check-platform-reqs` says every requirement is successful.

- [ ] **Step 4: Confirm the versions**

Run:

```bash
for p in codeigniter4/framework phpoffice/phpspreadsheet \
         hermawan/codeigniter4-datatables phpunit/phpunit; do
  podman run --rm --user "$(id -u):$(id -g)" \
    -v "$PWD":/var/www/html -w /var/www/html esurat-php85 \
    composer show "$p"
done
```

Expected:
- `codeigniter4/framework 4.7.7`
- `phpoffice/phpspreadsheet 5.13.0`
- `hermawan/codeigniter4-datatables 0.8.0`
- `phpunit/phpunit 10.5.x`

- [ ] **Step 5: Commit**

```bash
git add composer.json composer.lock
git commit -m "P0: Upgrade CodeIgniter to 4.7.7 and refresh libraries"
```

Do not add `vendor/`. It is ignored.

---

### Task 4: Refresh the framework project files

**Files:**
- Replace: `public/index.php`
- Replace: `spark`
- Create: `app/Config/Routing.php`
- Create: `app/Config/Session.php`
- Create: `app/Config/Feature.php`
- Create: `app/Config/Hostnames.php`
- Replace: `app/Config/Cache.php`
- Replace: `app/Config/ContentSecurityPolicy.php`
- Replace: `app/Config/Email.php`
- Replace: `app/Config/Encryption.php`
- Replace: `app/Config/Events.php`
- Replace: `app/Config/Exceptions.php`
- Replace: `app/Config/Format.php`
- Replace: `app/Config/Honeypot.php`
- Replace: `app/Config/Kint.php`
- Replace: `app/Config/Migrations.php`
- Replace: `app/Config/Modules.php`
- Replace: `app/Config/Toolbar.php`
- Replace: `app/Config/View.php`
- Replace: `app/Config/Boot/production.php`
- Replace: `app/Views/errors/html/*`
- Replace: `app/Views/errors/cli/*`

**Interfaces:**
- Consumes: `vendor/codeigniter4/framework/app/` from Task 3.
- Produces: `Config\Routing`, `Config\Session`, `Config\Feature`, `Config\Hostnames`, and the new bootstrap entry points.

- [ ] **Step 1: Copy the new bootstrap files**

Run:

```bash
cp vendor/codeigniter4/framework/public/index.php public/index.php
cp vendor/codeigniter4/framework/spark spark
chmod +x spark
```

- [ ] **Step 2: Copy the new config classes**

Run:

```bash
for f in Routing Session Feature Hostnames; do
  cp "vendor/codeigniter4/framework/app/Config/$f.php" "app/Config/$f.php"
done
```

- [ ] **Step 3: Copy the default config files that gained new properties**

Run:

```bash
for f in Cache ContentSecurityPolicy Email Encryption Events Exceptions \
         Format Honeypot Kint Migrations Modules Toolbar View; do
  cp "vendor/codeigniter4/framework/app/Config/$f.php" "app/Config/$f.php"
done
cp vendor/codeigniter4/framework/app/Config/Boot/production.php app/Config/Boot/production.php
```

- [ ] **Step 4: Keep the old session lifetime**

Open `app/Config/Session.php`. Change:

```php
public int $expiration = 7200;
```

to:

```php
public int $expiration = 3600;
```

The old `Config\App` used 3600 seconds. Keep that behavior.

- [ ] **Step 5: Copy the new error views**

Run:

```bash
cp -R vendor/codeigniter4/framework/app/Views/errors/html/. app/Views/errors/html/
cp -R vendor/codeigniter4/framework/app/Views/errors/cli/. app/Views/errors/cli/
```

Do not remove `app/Views/errors/view404.php`. It is app-specific.

- [ ] **Step 6: Check syntax**

Run:

```bash
podman run --rm --user "$(id -u):$(id -g)" \
  -v "$PWD":/var/www/html -w /var/www/html esurat-php85 \
  sh -lc 'find app/Config app/Views/errors -name "*.php" -print0 | xargs -0 -n1 php -l'
```

Expected: every file prints `No syntax errors detected`.

- [ ] **Step 7: Commit**

```bash
git add app/Config app/Views/errors public/index.php spark
git commit -m "P1: Refresh CodeIgniter 4.7 project files"
```

---

### Task 5: Merge the app-specific config files

**Files:**
- Modify: `app/Config/App.php`
- Modify: `app/Config/Security.php`
- Modify: `app/Config/Filters.php`
- Modify: `app/Config/Paths.php`
- Modify: `app/Config/Autoload.php`

**Interfaces:**
- Consumes: `Config\Routing`, `Config\Session`, and `Config\Feature` from Task 4.
- Produces: `Config\App::$proxyIPs` as an array, `Config\Filters::$required`, `Config\Security::$csrfProtection`, and the project path/autoload values the framework reads.

- [ ] **Step 1: Update `app/Config/App.php`**

Keep the custom constructor that reads `ESURAT_BASE_URL`. Make these changes:

1. Change the proxy property to an array:

```php
public array $proxyIPs = [];
```

2. Add these two properties near the other URL properties:

```php
public array $allowedHostnames = [];
public string $permittedURIChars = 'a-z 0-9~%.:_\-';
```

3. Delete the deprecated cookie, session, and CSRF blocks. The property list to remove is:

```text
sessionDriver, sessionCookieName, sessionExpiration, sessionSavePath,
sessionMatchIP, sessionTimeToUpdate, sessionRegenerateDestroy,
cookiePrefix, cookieDomain, cookiePath, cookieSecure, cookieHTTPOnly, cookieSameSite,
CSRFTokenName, CSRFHeaderName, CSRFCookieName, CSRFExpire, CSRFRegenerate,
CSRFRedirect, CSRFSameSite
```

Keep `baseURL`, `indexPage`, `uriProtocol`, `defaultLocale`, `negotiateLocale`, `supportedLocales`, `appTimezone`, `charset`, `forceGlobalSecureRequests`, `proxyIPs`, `CSPEnabled`, and the constructor.

- [ ] **Step 2: Replace `app/Config/Security.php` with the 4.7 file**

Run:

```bash
cp vendor/codeigniter4/framework/app/Config/Security.php app/Config/Security.php
```

Then set the two app values:

```php
public bool $regenerate = false;
public bool $redirect = true;
```

Keep the default `csrfProtection = 'cookie'` and `tokenRandomize = false`.

Add a short comment above `$regenerate`:

```php
// Keep forms valid across AJAX modal requests and repeated downloads.
```

- [ ] **Step 3: Rewrite `app/Config/Filters.php`**

Use this structure, and keep the existing constructor body that builds `$login` and `$admin`:

```php
<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use App\Filters\LoginFilter;
use App\Filters\UserFilter;

class Filters extends BaseFilters
{
    public array $aliases = [
        'csrf'        => CSRF::class,
        'toolbar'     => DebugToolbar::class,
        'honeypot'    => Honeypot::class,
        'forcehttps'  => ForceHTTPS::class,
        'pagecache'   => PageCache::class,
        'performance' => PerformanceMetrics::class,
        'isLoggedIn'  => LoginFilter::class,
        'UserFilter'  => UserFilter::class,
    ];

    public array $required = [
        'before' => [
            'forcehttps',
            'pagecache',
        ],
        'after' => [
            'pagecache',
            'performance',
            'toolbar',
        ],
    ];

    public array $globals = [
        'before' => [
            'csrf',
        ],
        'after' => [],
    ];

    public array $methods = [];

    public array $filters = [];

    public function __construct()
    {
        parent::__construct();

        // Keep the existing $admin/$login construction here.
        // Keep the existing $this->filters assignment here.
    }
}
```

Do not add route filters. The app does not use them.

- [ ] **Step 4: Add the environment path**

Open `app/Config/Paths.php`. Keep the custom `systemDirectory` that points to `vendor/codeigniter4/framework/system`. Add:

```php
public $envDirectory = __DIR__ . '/../../';
```

- [ ] **Step 5: Add the helpers property**

Open `app/Config/Autoload.php`. Keep the existing `$psr4` mapping, including `'Config' => APPPATH . 'Config'`. Add after `$files`:

```php
public $helpers = [];
```

- [ ] **Step 6: Boot the CLI**

Run:

```bash
podman run --rm --user "$(id -u):$(id -g)" \
  -v "$PWD":/var/www/html -w /var/www/html esurat-php85 \
  php spark routes
```

Expected: exit code 0 and a route table. No `Class "Config\..." not found` error.

- [ ] **Step 7: Commit**

```bash
git add app/Config/App.php app/Config/Security.php app/Config/Filters.php \
        app/Config/Paths.php app/Config/Autoload.php
git commit -m "P1: Merge CodeIgniter 4.7 application configuration"
```

---

### Task 6: Make the app code PHP 8.5 safe

**Files:**
- Modify: `app/Controllers/BaseController.php`

**Interfaces:**
- Consumes: the framework from Tasks 4–5.
- Produces: one declared `$db` property for every controller.

- [ ] **Step 1: Declare the shared database property**

In `app/Controllers/BaseController.php`, add after `protected $request;`:

```php
protected $db;
```

Do not change the `initController()` body.

- [ ] **Step 2: Audit dynamic properties**

Run:

```bash
grep -rnE '\$this->[A-Za-z_][A-Za-z0-9_]*[[:space:]]*=' app --include='*.php' \
  | grep -vE '=>|//'
```

Expected: every assignment targets a declared property. The controllers already declare their model properties. Libraries and models already declare their properties. Only `$db` was missing.

If the command reports another undeclared property, add a `protected` or `private` declaration in that class. Do not use `#[\AllowDynamicProperties]`.

- [ ] **Step 3: Check syntax**

Run:

```bash
podman run --rm --user "$(id -u):$(id -g)" \
  -v "$PWD":/var/www/html -w /var/www/html esurat-php85 \
  php -l app/Controllers/BaseController.php
```

Expected: `No syntax errors detected`.

- [ ] **Step 4: Commit**

```bash
git add app/Controllers/BaseController.php
git commit -m "P2: Declare the shared database property for PHP 8.5"
```

---

### Task 7: Move the test harness to PHPUnit 10.5 and CodeIgniter 4.7

**Files:**
- Create: `phpunit.dist.xml`
- Delete: `phpunit.xml.dist`
- Modify: `tests/_support/ESuratTestCase.php`
- Modify: `tests/_support/SessionTestCase.php`
- Modify: `tests/unit/RoutesTest.php`

**Interfaces:**
- Consumes: `Config\Session` from Task 4 and the CSRF service.
- Produces: a test suite that boots on 4.7 and sends a valid CSRF token on every feature POST.

- [ ] **Step 1: Write the new PHPUnit config**

Create `phpunit.dist.xml`:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="vendor/codeigniter4/framework/system/Test/bootstrap.php"
         backupGlobals="false"
         colors="true"
         cacheDirectory="build/.phpunit.cache">
    <coverage>
        <report>
            <clover outputFile="build/logs/clover.xml"/>
            <html outputDirectory="build/logs/html"/>
            <php outputFile="build/logs/coverage.serialized"/>
            <text outputFile="php://stdout" showUncoveredFiles="false"/>
        </report>
    </coverage>
    <testsuites>
        <testsuite name="App">
            <directory>./tests</directory>
        </testsuite>
    </testsuites>
    <logging>
        <testdoxHtml outputFile="build/logs/testdox.html"/>
        <testdoxText outputFile="build/logs/testdox.txt"/>
        <junit outputFile="build/logs/logfile.xml"/>
    </logging>
    <source>
        <include>
            <directory suffix=".php">./app</directory>
        </include>
        <exclude>
            <directory suffix=".php">./app/Views</directory>
            <file>./app/Config/Routes.php</file>
        </exclude>
    </source>
    <php>
        <server name="app.baseURL" value="http://example.com/"/>
        <server name="CODEIGNITER_SCREAM_DEPRECATIONS" value="0"/>
        <const name="HOMEPATH" value="./"/>
        <const name="CONFIGPATH" value="./app/Config/"/>
        <const name="PUBLICPATH" value="./public/"/>
    </php>
</phpunit>
```

Delete the old file:

```bash
rm phpunit.xml.dist
```

Do not add `failOnRisky` or `failOnWarning`. Keep the old suite behavior.

- [ ] **Step 2: Fix the session test support**

In `tests/_support/SessionTestCase.php`, replace:

```php
$config        = config('App');
$this->session = new MockSession(new ArrayHandler($config, '0.0.0.0'), $config);
```

with:

```php
$config        = config('Session');
$this->session = new MockSession(new ArrayHandler($config, '0.0.0.0'), $config);
```

Why: CodeIgniter 4.7 session handlers require `Config\Session`. `Config\App` no longer holds session settings.

- [ ] **Step 3: Add the shared CSRF header to feature tests**

At the top of `tests/_support/ESuratTestCase.php`, add:

```php
use CodeIgniter\Test\FeatureTestTrait;
```

Inside the class, add:

```php
use FeatureTestTrait;
```

In `setUp()`, after `parent::setUp();` and before `$this->db->transBegin();`, add:

```php
$this->withHeaders(['X-CSRF-TOKEN' => csrf_token()]);
```

Update the old comment `CI 4.1 shares the previous request's router between feature tests.` to:

```php
// Reset shared services between feature tests.
```

Keep the existing transaction and seeding steps.

Why this works: `FeatureTestTrait::withHeaders()` stores the token for the next request. `Security::verify()` reads the `X-CSRF-TOKEN` header. Both use the same `Security` service instance, so the token matches.

- [ ] **Step 4: Rewrite the direct CSRF unit test**

In `tests/unit/RoutesTest.php`, replace `testPostWithoutTokenIsRejected()` with:

```php
public function testPostWithoutTokenIsRejected(): void
{
    $request = new \CodeIgniter\HTTP\IncomingRequest(
        config('App'),
        new \CodeIgniter\HTTP\URI('http://localhost/login'),
        '',
        new \CodeIgniter\HTTP\UserAgent()
    );
    $request->setMethod('POST');

    $oldPost = $_POST;
    $_POST   = [];

    try {
        $this->expectException(\CodeIgniter\Security\Exceptions\SecurityException::class);
        service('security')->verify($request);
    } finally {
        $_POST = $oldPost;
    }
}
```

Keep the other tests in `RoutesTest` unchanged.

Why: `Security::verify()` now needs an `IncomingRequest`. `service('request')` is a `CLIRequest` in unit tests. The old test would throw `TypeError`, not `SecurityException`.

- [ ] **Step 5: Build the test image and run the suite**

Run:

```bash
podman-compose --profile test build test
podman-compose --profile test up -d --wait --wait-timeout 120 test-db
podman-compose --profile test run --rm --no-deps test
```

Expected: the suite passes, or only the baseline failures from Task 1 remain.

- [ ] **Step 6: Commit**

```bash
git add phpunit.dist.xml tests/_support/ESuratTestCase.php \
        tests/_support/SessionTestCase.php tests/unit/RoutesTest.php
git add -u
git commit -m "P2: Move tests to PHPUnit 10.5 and send CSRF tokens"
```

---

### Task 8: Run the full suite and clear app-owned PHP 8.5 deprecations

**Files:**
- Modify: only files under `app/` that the deprecation report names.

**Interfaces:**
- Consumes: Tasks 1–7.
- Produces: a full suite that passes on PHP 8.5, independent of the baseline.

- [ ] **Step 1: Run the suite with deprecation output**

Run:

```bash
podman-compose --profile test run --rm --no-deps test \
  vendor/bin/phpunit --no-coverage --display-deprecations
```

Expected: the suite passes. The output may list deprecations from `vendor/` packages.

- [ ] **Step 2: Fix only app-owned deprecations**

For each line in the report whose file starts with `app/`:
- Add an explicit cast at the reported call.
- Prefer `(string)`, `(int)`, or `(array)` over changing validation rules.
- Do not edit files under `vendor/`.

Known candidates to check:
- `app/Libraries/ExcelImport.php`: wrap cell values in `(string)` before `stripos()` or `createFromFormat()`.
- `app/Controllers/Documents.php`: wrap `getPost('jumlah')` in `(string)` before `str_replace()`.
- `app/Controllers/User.php` and `app/Controllers/Profil.php`: wrap password fields in `(string)` before `password_hash()`.

Only change a line if the report names it. Do not cast every line in advance.

- [ ] **Step 3: Re-run the suite**

Run:

```bash
podman-compose --profile test run --rm --no-deps test
```

Expected: pass, with no app-owned deprecations.

If a test fails for a reason not listed in this plan, stop and report the failure. Do not change document behavior to make it pass.

- [ ] **Step 4: Commit**

If Step 2 changed files:

```bash
git add app
git commit -m "P2: Remove PHP 8.5 deprecations from app code"
```

If Step 2 changed nothing, skip the commit.

---

### Task 9: Smoke test the running app and update the docs

**Files:**
- Modify: `README.md`
- Modify: `tests/README.md`

**Interfaces:**
- Consumes: the finished image and test suite.
- Produces: a running app on PHP 8.5 and documentation that matches it.

- [ ] **Step 1: Rebuild and start the app**

Run:

```bash
podman-compose build app
podman-compose up -d --wait
podman-compose ps
```

Expected: `app` and `db` are healthy.

- [ ] **Step 2: Check the login page and the PHP version**

Run:

```bash
curl -s -o /dev/null -w '%{http_code}\n' http://127.0.0.1:8080/login
curl -sI http://127.0.0.1:8080/login | grep -i '^x-powered-by'
```

Expected:
- `200`
- `X-Powered-By: PHP/8.5.x`

If the header is hidden by Apache, confirm the runtime with:

```bash
podman-compose exec -T app php -v
```

Expected: `PHP 8.5.x`.

- [ ] **Step 3: Check the app log**

Run:

```bash
podman-compose exec -T app sh -lc \
  'file=$(ls -1 writable/logs 2>/dev/null | tail -n 1); test -n "$file" && tail -n 100 "writable/logs/$file"'
```

Expected: no `ERROR` or `CRITICAL` entry from the login request. Old entries from before this upgrade can be ignored.

- [ ] **Step 4: Confirm Spark boots in the running container**

Run:

```bash
podman-compose exec -T app php spark routes
```

Expected: exit code 0 and the route table.

- [ ] **Step 5: Update the main README**

Change the runtime line to:

```markdown
The app uses CodeIgniter 4.7 with PHP 8.5 and Apache inside a Podman container.
MariaDB stores the records. Host Nginx forwards requests from
`http://esurat.local` to the app.
```

Change the test section line to:

```markdown
The test profile runs PHP 8.5 and PHPUnit 10.5 against a separate MariaDB 10.6
service named `test-db`.
```

- [ ] **Step 6: Update the test README**

In `tests/README.md`, change the PHPUnit version sentence to:

```markdown
At the time of this writing we are running PHPUnit 10.5. Support for this has
been built into the **composer.json** file.
```

- [ ] **Step 7: Commit**

```bash
git add README.md tests/README.md
git commit -m "P3: Document and verify the PHP 8.5 runtime"
```

- [ ] **Step 8: Stop before the pull request**

Do not push and do not open a pull request. The Jira key is unknown. Ask the user for the story key and title first.

---

## Definition of Done

- [ ] `composer check-platform-reqs` exits 0 on PHP 8.5.
- [ ] `php spark routes` exits 0.
- [ ] The full PHPUnit suite passes on PHP 8.5.
- [ ] The suite has no app-owned deprecations.
- [ ] `curl http://127.0.0.1:8080/login` returns 200.
- [ ] The app container reports PHP 8.5.x (`php -v` or `X-Powered-By`).
- [ ] No database schema, migration, or data change was made.
- [ ] `README.md` and `tests/README.md` show the new versions.
- [ ] All work is on `imron-php85-ci47-upgrade`.
- [ ] No pull request was created.

## Follow-ups (not in this plan)

1. **Adopt `Validation::getValidated()`.**
   - CodeIgniter 4.4 added a security note for `$this->validate()`.
   - The app still reads `getPost()` after validation.
   - Do this as a separate change with its own tests.

2. **Move to PHP 8.6 later.**
   - Wait for CodeIgniter to list PHP 8.6 as supported.
   - Then repeat only the Dockerfile and dependency steps, plus a full suite run.

3. **Convert `@dataProvider` annotations to attributes.**
   - Needed before PHPUnit 12.
   - Not needed for this upgrade.

## Rollback

- The database is untouched.
- Switch back to `main` and rebuild the old image:
  ```bash
  git switch main
  podman-compose build app
  podman-compose up -d --wait
  ```
