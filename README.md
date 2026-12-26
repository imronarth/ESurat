# ESurat

ESurat is a web app for numbering and managing office documents. It covers meeting minutes, work orders, project charters, agreements, and payment requests. Users can attach files, import and export spreadsheets, and view document counts by department on the dashboard.

The app uses CodeIgniter 4.7 with PHP 8.5 and Apache inside a Podman container.
MariaDB stores the records. Host Nginx forwards requests from
`http://esurat.local` to the app.

## Install on Linux

You need Podman, `podman-compose`, and Nginx. The hostname setup requires `sudo` access.

1. Clone the project using the personal GitHub SSH alias configured on your machine.

   ```sh
   git clone -b main git@github-personal:imronarth/ESurat.git
   cd ESurat
   ```

2. Build and start the app and database.

   ```sh
   podman-compose up --build -d
   podman-compose ps
   ```

   On the first start with a new database volume, MariaDB runs [the schema file](docker/db/01-schema.sql) and adds the reference data. The schema was rebuilt from the application code. Historical records are unavailable.

3. Add the hostname and install the Nginx site config.

   ```sh
   grep -qE '^127\.0\.0\.1[[:space:]]+esurat\.local([[:space:]]|$)' /etc/hosts ||
     printf '127.0.0.1 esurat.local\n' | sudo tee -a /etc/hosts

   sudo install -m 644 docker/nginx/esurat.local.conf /etc/nginx/servers/esurat.local.conf
   sudo nginx -t && sudo systemctl start nginx && sudo systemctl reload nginx
   ```

   The example assumes your Nginx config includes `servers/*.conf`. On a different setup, install [the site config](docker/nginx/esurat.local.conf) in a directory your Nginx already includes.

4. On a fresh volume, sign in at [http://esurat.local](http://esurat.local) with username `admin` and password `admin`. Change the password immediately before sharing the application. The schema creates this first administrator automatically.

### Existing database volumes

MariaDB skips initialization on existing volumes. To add the initial administrator to an older local installation, run only the account insert from the project root. This leaves an existing `admin` account and its password unchanged.

```sh
sed -n '/^INSERT INTO users /,/;$/p' docker/db/01-schema.sql |
  podman-compose exec -T db sh -c 'mariadb -u"$MARIADB_USER" -p"$MARIADB_PASSWORD" "$MARIADB_DATABASE"'
```

## Troubleshooting

- **Nginx welcome page** — Check that Nginx loaded the `esurat.local` site and that you opened `http://esurat.local`.
- **502 Bad Gateway** — Run `podman-compose ps` and `podman-compose logs app db`. The app needs to be running on host port `8080`.
- **Database tables missing** — The schema runs only when MariaDB initializes a new database volume. Check `podman-compose logs db` before making any changes to an existing volume.

## Run the test suite

The test profile runs PHP 8.5 and PHPUnit 10.5 against a separate MariaDB 10.6
service named `test-db`. It creates `newsurat_test` from
[the application schema](docker/db/01-schema.sql) in memory. The health check
logs in as the test user and queries the schema before the suite runs.
Existing application volumes and MariaDB accounts are left untouched.

Run these commands from the project root. Rebuild after source changes.

```sh
podman-compose --profile test build test
podman-compose --profile test up -d --wait --wait-timeout 120 test-db
podman-compose --profile test run --rm --no-deps test
```

If startup fails, inspect `podman-compose --profile test logs test-db`.
If the schema changes, stop the test database with
`podman-compose --profile test stop test-db` and start it again to initialize
a fresh schema. Stopping this service discards its temporary test data.
Keep the application volume intact.

To run only the document page checks, use the following command.

```sh
podman-compose --profile test run --rm --no-deps test vendor/bin/phpunit --no-coverage tests/feature/ESuratPagesTest.php
```

ESurat database tests seed accounts with `UsersSeeder` inside a transaction
and roll back the fixtures after each test. The SPK detail record is synthetic.

## Document refactor

[The design](docs/superpowers/specs/2026-12-25-esurat-refactor-design.md)
describes the rollout. All eight types use the same controller and shared views
across the three divisions. Numbering and workbook tests use synthetic fixtures.
Compare the results with anonymized production samples before deployment.

- `app/Config/Documents.php` defines prefixes, organisation IDs, labels, tables,
  and folder mappings. `Routes.php` and `Filters.php` use the same registry.
- `Documents`, `DocumentModel`, and `DocumentNumber` handle all types. Number
  allocation locks the division row on MariaDB. Backdated inserts and any
  suffix changes share a transaction. The existing URLs still work.
- `app/Validation` contains form rules. On failed validation, redirected forms
  read errors through `FormErrors` and the field helpers. AJAX modals return JSON.
- `Backup`, `Clear`, and `Excel` handle the admin pages. The PDF archive uses
  relative paths. Excel downloads contain eight workbooks per division.
  Older POST aliases remain available for one release. Document cancellation
  and file removal require POST after a confirmation page.
- The dashboard counts registered uploads. The delete preview counts files
  present on disk. A failed file removal after commit is logged and reported.
- The reconstructed schema lacks the SP3 recipient organisation with
  `id_bo = 4`. The SP3 forms show a warning until that reference is available.
  The test suite creates a temporary recipient.

### Extending the registry

Before routing a type to the shared controller, capture its number and date
rules, schema casing, division fields, file locations and workbook examples.
Add the type to the registry and update its queries, validations, views and
export columns. Cover each division with list, create, import, edit, cancel,
file removal and export tests. Check the existing URLs and workbook output
before retiring the previous controller. Keep synthetic fixtures labelled
until checked against an anonymized production baseline.
