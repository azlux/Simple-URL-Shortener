<?php
if (!function_exists('simple_url_shortener_env')) {
    function simple_url_shortener_env($name, $default) {
        $value = getenv($name);
        return $value === false ? $default : $value;
    }
}

define('DATABASE_TYPE', simple_url_shortener_env('DATABASE_TYPE', 'sqlite3')); // mysql, pgsql or sqlite3

// useless if SQLite or PostgreSQL is selected
define('MYSQL_HOST', simple_url_shortener_env('MYSQL_HOST', 'localhost'));
define('MYSQL_DATABASE', simple_url_shortener_env('MYSQL_DATABASE', 'url'));
define('MYSQL_USER', simple_url_shortener_env('MYSQL_USER', 'url'));
define('MYSQL_PASSWORD', simple_url_shortener_env('MYSQL_PASSWORD', '******'));

// useless if MySQL or SQLite is selected
define('POSTGRES_HOST', simple_url_shortener_env('POSTGRES_HOST', 'localhost'));
define('POSTGRES_PORT', (int) simple_url_shortener_env('POSTGRES_PORT', 5432));
define('POSTGRES_DATABASE', simple_url_shortener_env('POSTGRES_DATABASE', 'url'));
define('POSTGRES_USER', simple_url_shortener_env('POSTGRES_USER', 'url'));
define('POSTGRES_PASSWORD', simple_url_shortener_env('POSTGRES_PASSWORD', '******'));

// useless if MySQL or PostgreSQL is selected
define('SQLITE3_FILE', simple_url_shortener_env('SQLITE3_FILE', '/var/lib/simple-url-shortener/database.sqlite3'));

define('DEFAULT_URL', simple_url_shortener_env('DEFAULT_URL', 'http://localhost:8080')); // omit the trailing slash!
define('URL_SIZE', (int) simple_url_shortener_env('URL_SIZE', 5)); // The lenght of your short created links
define('WEB_THEME', simple_url_shortener_env('WEB_THEME', 'dark')); // dark or light
define('PUBLIC_INSTANCE', simple_url_shortener_env('PUBLIC_INSTANCE', 'false')); // true to allow no connected people to create short url. The admin can see no connected short URL created.
define('ALLOW_SIGNIN', simple_url_shortener_env('ALLOW_SIGNIN', 'false')); // true to allow people to signin on there own, the first user created will be an admin.


