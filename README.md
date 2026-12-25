# ESurat

ESurat is a web app for numbering and managing office documents. It covers meeting minutes, work orders, project charters, agreements, and payment requests. Users can attach files, import and export spreadsheets, and view document counts by department on the dashboard.

The app uses CodeIgniter 4 with PHP 7.4 and Apache inside a Podman container. MariaDB stores the records. Host Nginx forwards requests from `http://esurat.local` to the app.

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

4. Once the app and database are running, create the sample users. Run this once per fresh database.

   ```sh
   podman-compose exec app php spark db:seed UsersSeeder
   ```

   Open [http://esurat.local](http://esurat.local) and sign in with `admin1` as both the username and password. Change the sample passwords before sharing the app.

## Troubleshooting

- **Nginx welcome page** — Check that Nginx loaded the `esurat.local` site and that you opened `http://esurat.local`.
- **502 Bad Gateway** — Run `podman-compose ps` and `podman-compose logs app db`. The app needs to be running on host port `8080`.
- **Database tables missing** — The schema runs only when MariaDB initializes a new database volume. Check `podman-compose logs db` before making any changes to an existing volume.

## Run the test suite

The test image includes PHPUnit and runs with PHP 7.4 and `CI_ENVIRONMENT=testing`.
The `tests` connection uses a separate MariaDB account restricted to `newsurat_test`.
A fresh database volume runs [the test database initializer](docker/db/02-test-db.sql)
automatically. It reuses the application schema and reference data.

Start MariaDB and wait for the health check to pass.

```sh
podman-compose up -d db
podman-compose ps
```

If your local volume predates the test service and `newsurat_test` is absent,
run this once. Keep the existing volume.

```sh
podman-compose exec db sh -c 'mariadb -uroot -p"$MARIADB_ROOT_PASSWORD" < /docker-entrypoint-initdb.d/02-test-db.sql'
```

Build and run the suite from the project root. Rebuild after changing code
because the image contains a copy of the source.

```sh
podman-compose --profile test build test
podman-compose --profile test run --rm test
```

To run only the document page checks, use the following command.

```sh
podman-compose --profile test run --rm test vendor/bin/phpunit --no-coverage tests/feature/ESuratPagesTest.php
```

ESurat database tests seed accounts with `UsersSeeder` inside a transaction
and roll back the fixtures after each test. The SPK detail record is synthetic.
