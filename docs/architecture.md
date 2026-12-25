# How FilmReviews works

Apache serves [public/](../public) on the loopback interface. CSS, JavaScript and images are served directly. The [rewrite rules](../public/.htaccess) send application routes to [index.php](../public/index.php). PHP source, configuration and SQL live outside the web root.

## A film details request

```mermaid
flowchart LR
    Browser -->|GET /films/details?id=5| Apache
    Apache --> Entry["public/index.php"]
    Entry --> Core["Core routes and checks roles"]
    Core --> Controller["FilmsController"]
    Controller --> Model["Film"]
    Model -->|PDO| DB[(MySQL)]
    Controller --> View["View and layout"]
    View -->|HTML| Browser
    Core -->|JSON for AJAX| Browser
```

1. [Core](../app/classes/Core.php) resolves the controller and action from the URL. It uses the session and `Authorize` attributes to check access.
2. [FilmsController](../app/controllers/FilmsController.php) retrieves the film, genres and crew through the [Film model](../app/models/Film.php). [DbContext](../app/classes/DbContext.php) handles SQL and stored procedure calls.
3. The [details view](../app/views/films/details.php) renders inside the shared layout. [Browser JavaScript](../public/js/films/details.js) requests reviews and watchlist status separately as JSON.

## Database diagram

These diagrams use the table names in [database/init.sql](../database/init.sql). Each line reads from one parent to zero or more related rows.

### Catalog and credits

```mermaid
erDiagram
    films ||--o{ filmgenres : has
    genres ||--o{ filmgenres : classifies
    films ||--o{ filmcredits : includes
    people ||--o{ filmcredits : receives
    roletypes ||--o{ filmcredits : defines
```

A credit links a film, a person and a role type. The same person can hold several credits on one film. Role types such as Actor are separate from account permissions.

### Membership and activity

```mermaid
erDiagram
    roles ||--o{ userroles : grants
    users ||--o{ userroles : holds
    users ||--o{ reviews : writes
    films ||--o{ reviews : receives
    reviews ||--o{ reviewlikes : receives
    users ||--o{ reviewlikes : gives
    users ||--o{ userwatchlist : saves
    films ||--o{ userwatchlist : appears_in
```

- A unique key limits each user to one review per film. Review triggers call `UpdateFilmRatings` to refresh the average and count.
- The composite keys on `reviewlikes` and `userwatchlist` prevent duplicate likes and watchlist entries. Triggers maintain the like count and assign new accounts the User role.
- The schema also contains two unused MyISAM tables, `lists` and `listitems`. They have no declared foreign keys. The watchlist feature uses `userwatchlist` directly.
