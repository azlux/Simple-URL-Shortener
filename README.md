# Important Announcement
I don't really use this project anymore, so I will not improve this project.

For me, this project is finished and feature completed, since I want a REALLY simple URL shortener.

If you want improvements, fell free to fork it. If I see a new good fork, I will write it here.
If you want a better shortener, you can search on the [awesome-selfhosted page](https://github.com/awesome-selfhosted/awesome-selfhosted?tab=readme-ov-file#url-shorteners)

See https://github.com/azlux/Simple-URL-Shortener/issues/15 if you want to give me feedback.

# simple-shortener by Azlux

The source of this project is https://git.azlux.fr/azlux/Simple-URL-Shortener, **PR are accepted on the source only**.

Simple shortener working with MySQL, PostgreSQL or SQLite database in PHP.
The goal is to create a simple and KISS shortener without dependencies.
The user can add comments for the link to find it faster into its history.


Nice shortcut added. The shortcut will create a new short url of your current page when you click on it.
Writed to work into subfolder. (don't need to be at the root)


## Installation :
- clone this project
- Copy `inc/config.example.php` to `inc/config.php`
- Set you config file
- Call `installation.php` to setup the database. It disables itself once both tables exist.
- For an existing MySQL database, run `migration-comment-50.sql` once to migrate `comment` to `CHAR(50)`
- Create a user, the first one will be an admin (allow you to see no connected shorted links)

## Docker

Create `inc/config.php` from `inc/config.example.php`. The defaults are already configured for Docker.

```sh
mkdir -p database
docker build -t simple-url-shortener .
docker run --rm -p 8080:80 \
  -v "$PWD/inc/config.php:/var/www/html/inc/config.php:ro" \
  -v "$PWD/database:/var/lib/simple-url-shortener" \
  simple-url-shortener
```

Open `http://localhost:8080/installation.php` and follow the installation instructions. The SQLite database is stored in `./database/database.sqlite3`. Use HTTPS for authentication because session cookies are marked as Secure.

For PostgreSQL, set `DATABASE_TYPE=pgsql` and configure the `POSTGRES_*` variables below. The Docker image includes the PostgreSQL PDO driver.

### Environment variables

PHP reads these variables with `getenv()` when loading `inc/config.php`; no entrypoint or shell script is required. Pass them with Docker's `-e` option. Environment variables override the corresponding values in `inc/config.php`.

```sh
docker run --rm -p 8080:80 \
  -e DATABASE_TYPE=sqlite3 \
  -e SQLITE3_FILE=/var/lib/simple-url-shortener/database.sqlite3 \
  -e DEFAULT_URL=http://localhost:8080 \
  -v "$PWD/database:/var/lib/simple-url-shortener" \
  simple-url-shortener
```

| Variable | Default | Description |
| --- | --- | --- |
| `DATABASE_TYPE` | `sqlite3` | Database type: `mysql`, `pgsql` or `sqlite3` (`postgres` and `postgresql` are also accepted). |
| `MYSQL_HOST` | `localhost` | MySQL host. |
| `MYSQL_DATABASE` | `url` | MySQL database name. |
| `MYSQL_USER` | `url` | MySQL user. |
| `MYSQL_PASSWORD` | `******` | MySQL password. |
| `POSTGRES_HOST` | `localhost` | PostgreSQL host. |
| `POSTGRES_PORT` | `5432` | PostgreSQL port. |
| `POSTGRES_DATABASE` | `url` | PostgreSQL database name. |
| `POSTGRES_USER` | `url` | PostgreSQL user. |
| `POSTGRES_PASSWORD` | `******` | PostgreSQL password. |
| `SQLITE3_FILE` | `/var/lib/simple-url-shortener/database.sqlite3` | Path to the SQLite database. |
| `DEFAULT_URL` | `http://localhost:8080` | Public base URL, without a trailing slash. |
| `URL_SIZE` | `5` | Number of characters in generated short URLs. |
| `WEB_THEME` | `dark` | Theme: `dark` or `light`. |
| `PUBLIC_INSTANCE` | `false` | Set to `true` to allow unauthenticated link creation. |
| `ALLOW_SIGNIN` | `false` | Set to `true` to allow self-registration. |

**SQLite only:** if you switch to MySQL or PostgreSQL, delete `./database/database.sqlite3` if you no longer need the SQLite data. This file is not used by MySQL or PostgreSQL.

## Warning
For security reasons, the cookies are set on *https* only (cookie_secure mode)
Authentification will not for if your website isn't on HTTPS.
For testing purpose, you need an browser addons to disable this security [like this one on Firefox](https://addons.mozilla.org/en-US/firefox/addon/set-cookie-no-secure-httponly/).

### Nginx configuration :

```NGINX
location / {
    rewrite ^/(.*)$ /index.php?site=$1 last;
    try_files $uri $uri/ /index.php;
}
location /assets {
    try_files $uri =404;
}
location /favicon.ico {
    try_files $uri =404;
}
location ~ \.php$ {
    try_files $uri =404;
    fastcgi_split_path_info ^(.+\.php)(/.+)$;
    fastcgi_index index.php;
    fastcgi_pass unix:/var/run/php/php7.2-fpm.sock;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}
location ~* \.(sqlite3|ht)$ {
    deny all;
}

```
### Apache configuration (.htaccess) :

The Docker image enables `mod_rewrite`, `mod_expires` and `mod_headers`. See [.htaccess](.htaccess) for the rewrite rules, the 50 MB request limit, and static-file caching.

### Credit :
Based on code provided by [SilouFR](https://github.com/SilouFr)

Dev PHP : [Azlux](https://github.com/azlux)

Design  : [Spokeek](https://github.com/Spokeek)
