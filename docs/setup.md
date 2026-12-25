# Run locally on Windows 11

Start [Docker Desktop](https://docs.docker.com/desktop/setup/install/windows-install/) in Linux containers mode. Open PowerShell in the repository root. Compose runs PHP 8.3 with Apache and MySQL 8.4, so you can skip installing WAMP, PHP, and MySQL on Windows.

## Coursework demo

Run this command to start the populated demo, including on a fresh checkout.

```powershell
.\demo.ps1
```

Open [the demo](http://127.0.0.1:8081/). Find `DEMO_PASSWORD` in the local `.env.demo` file and use it with any of the seven demo usernames. Each checkout generates its own shared demo password. Keep this setup local.

| Sign in as | What to show |
| --- | --- |
| `demo_member` | Open [Parasite](http://127.0.0.1:8081/films/details?id=5) to see a liked review with two likes. Open [Dune](http://127.0.0.1:8081/films/details?id=6) to see your own rating and review. |
| `demo_admin` | Open the [admin panel](http://127.0.0.1:8081/admin) to manage films, genres, and credits. The [watchlist](http://127.0.0.1:8081/lists/watchlist) has seven films across two pages. |
| `demo_newcomer` | Start with an empty watchlist and write a first review. |

The demo uses aliases for the original accounts and recreates 21 reviews, nine likes, and 13 watchlist entries. The remaining usernames are `demo_critic`, `demo_alex`, `demo_sam`, and `demo_iris`. The demo keeps its own database and a separate copy of the images in `.demo-images/`. Rerunning the script preserves your changes.

Stop only the demo with `docker compose --env-file .env.demo -p filmreview-demo stop`.

## Standard development setup

Generate a local database password once, then build and start the app.

```powershell
if (-not (Test-Path -LiteralPath '.env')) {
    Set-Content -LiteralPath '.env' -Encoding ascii -Value "DB_PASSWORD=$([guid]::NewGuid().ToString('N'))"
}
docker compose up --build -d --wait
```

Open [FilmReviews](http://127.0.0.1:8080/) or [browse the catalog](http://127.0.0.1:8080/films). [Create an account](http://127.0.0.1:8080/users/register), then sign in to open film details, read reviews, and use the watchlist.

## Everyday commands for the standard setup

| Task | PowerShell command |
| --- | --- |
| Start and wait for MySQL | `docker compose up -d --wait` |
| Stop the project and keep your data | `docker compose stop` |
| Check service status | `docker compose ps` |
| Follow Apache and PHP logs | `docker compose logs -f web` |
| Rebuild after changing the Dockerfile | `docker compose up --build -d --wait` |

PHP, CSS, and JavaScript changes appear on refresh. Apache serves only `public/`. In the standard setup, changes to posters and avatars affect `public/images/` in your checkout.

## How the database starts

The regular setup reads `DB_PASSWORD` from the ignored `.env` file. [Compose](../compose.yaml) passes it to MySQL as `MYSQL_PASSWORD` and to PHP as `DB_PASSWORD`. The [PHP configuration](../config/database.php) reads these connection settings from the environment. The demo uses its own `.env.demo` file. The database password connects PHP to MySQL and is separate from the password you enter on the website.

On first launch, MySQL creates the `filmreviewapp` database and imports [the schema and sample catalog](../database/init.sql). The seed includes 12 films, 27 cast and crew members, 29 stored procedures, and 6 triggers. Accounts, reviews, likes, and watchlists start empty. Register your own account to get the standard User role. There is no default administrator password.

Existing volumes keep their data. Updating the seed does not remove accounts or reviews from an installation that already has a database.

MySQL keeps changes in the `mysql_data` Docker volume. Restarting the project reuses that volume and leaves the SQL file untouched. **Avoid `docker compose down -v` unless you intend to delete the local database.** Keep the ignored `.env` file with this checkout. Changing its password alone will not update an existing MySQL account.

To inspect the data from PowerShell, open the MySQL client inside the container.

```powershell
docker compose exec db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysql -u "$MYSQL_USER" "$MYSQL_DATABASE"'
```

Run `SHOW TABLES;` or `SELECT Title, ReleaseDate FROM films;`. Type `exit` to leave the client.

## Running the tests

With Docker Desktop running, use `.\test.ps1` from the repository root. No local PHP or Composer installation is required. The test configuration uses Docker Compose 2.24.4 or later for `!override`.

The first run downloads the dependencies pinned in `composer.lock`. The unit suite checks film and person validation. The integration suite sends HTTP requests to Apache inside the test container, using a new MySQL database in memory. The test stack publishes no host port and is removed on exit.

For just the unit tests on a machine with PHP 8.3 and Composer, run `composer install` followed by `composer test -- --testsuite unit`.

## Troubleshooting

- **Docker cannot connect to the engine.** Start Docker Desktop and wait for the engine to finish starting. Run `docker compose up -d --wait` again.
- **Port 8080 is busy.** Add `APP_PORT=8082` on a new line in `.env`, rerun `docker compose up -d --wait`, and open [port 8082](http://127.0.0.1:8082/).
- **MySQL stays unhealthy.** Check `docker compose logs db` locally for import errors. Confirm that `database/init.sql` and the original `.env` are still present. Database logs may contain a generated root password, so redact them before sharing.

This setup is for local development. The web port binds to the Windows loopback address and MySQL has no published host port. Keep private backups outside the checkout. Only commit catalog data and schema changes to `database/init.sql`. Never replace it with a live database dump.
