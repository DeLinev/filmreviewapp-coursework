# FilmReviews

A PHP 8.3 and MySQL 8.4 coursework app for browsing films, reviewing them and managing a watchlist. Administrators can edit films, genres and credits.

[![Browse the film catalog](docs/screenshots/catalog.png)](docs/screenshots/catalog.png)

## Try the demo

Start Docker Desktop in Linux containers mode. From the repository root in PowerShell, run

```powershell
.\demo.ps1
```

Open [FilmReviews](http://127.0.0.1:8081/). Use `DEMO_PASSWORD` from the local `.env.demo` file with either account.

| Account | Try it |
| --- | --- |
| `demo_member` | Check the likes on *Parasite*, edit your review of *Dune*, or add a film to your watchlist. |
| `demo_admin` | Open the admin panel to manage films, cast and genres. |

The demo has its own database and image copies. Relaunching it keeps your changes.

## Tests

Run `.\test.ps1` from PowerShell. It starts an isolated PHP and MySQL environment, runs PHPUnit and removes the test containers. [GitHub Actions](.github/workflows/tests.yml) runs the same command on pushes and pull requests.

[Setup and troubleshooting](docs/setup.md) · [Architecture and database diagram](docs/architecture.md) · [Screenshots](docs/screenshots.md)
