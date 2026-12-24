# FilmReviews

FilmReviews is a PHP coursework project for browsing films and cast members, writing reviews, and keeping a personal watchlist. Administrators can manage films, genres, and credits.

## Run locally on Windows 11

Start [Docker Desktop](https://docs.docker.com/desktop/setup/install/windows-install/) in Linux containers mode. Open PowerShell in the repository root. Compose runs PHP 8.3 with Apache and MySQL 8.4, so you can skip installing WAMP, PHP, and MySQL on Windows.

### First launch

Generate a local database password once, then build and start the app.

```powershell
if (-not (Test-Path -LiteralPath '.env')) {
    Set-Content -LiteralPath '.env' -Encoding ascii -Value "DB_PASSWORD=$([guid]::NewGuid().ToString('N'))"
}
docker compose up --build -d --wait
```

Open [FilmReviews](http://127.0.0.1:8080/) or [browse the catalog](http://127.0.0.1:8080/films). [Create an account](http://127.0.0.1:8080/users/register), then sign in to open film details, read reviews, and use the watchlist.

### Everyday commands

| Task | PowerShell command |
| --- | --- |
| Start and wait for MySQL | `docker compose up -d --wait` |
| Stop the project and keep your data | `docker compose stop` |
| Check service status | `docker compose ps` |
| Follow Apache and PHP logs | `docker compose logs -f web` |
| Rebuild after changing the Dockerfile | `docker compose up --build -d --wait` |

PHP, CSS, and JavaScript changes appear on refresh. The web container can write to `images/` for uploads. Changes to posters and avatars also affect the files in your checkout.

## How the database starts

On first launch, MySQL creates the `filmreviewapp` database and imports [the schema and sample catalog](database/init.sql). The seed includes 12 films, 27 cast and crew members, 29 stored procedures, and 6 triggers. Accounts, reviews, likes, and watchlists start empty. Register your own account to get the standard User role. There is no default administrator password.

Existing volumes keep their data. Updating the seed does not remove accounts or reviews from an installation that already has a database.

MySQL keeps changes in the `mysql_data` Docker volume. Restarting the project reuses that volume and leaves the SQL file untouched. **Avoid `docker compose down -v` unless you intend to delete the local database.** Keep the ignored `.env` file with this checkout. Changing its password alone will not update an existing MySQL account.

To inspect the data from PowerShell, open the MySQL client inside the container.

```powershell
docker compose exec db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysql -u "$MYSQL_USER" "$MYSQL_DATABASE"'
```

Run `SHOW TABLES;` or `SELECT Title, ReleaseDate FROM films;`. Type `exit` to leave the client.

## Troubleshooting

- **Docker cannot connect to the engine.** Start Docker Desktop and wait for the engine to finish starting. Run `docker compose up -d --wait` again.
- **Port 8080 is busy.** Add `APP_PORT=8081` on a new line in `.env`, rerun `docker compose up -d --wait`, and open [port 8081](http://127.0.0.1:8081/).
- **MySQL stays unhealthy.** Check `docker compose logs db` locally for import errors. Confirm that `database/init.sql` and the original `.env` are still present. Database logs may contain a generated root password, so redact them before sharing.

This setup is for local development. The web port binds to the Windows loopback address and MySQL has no published host port. Keep private backups outside the checkout. Only commit catalog data and schema changes to `database/init.sql`. Never replace it with a live database dump.
