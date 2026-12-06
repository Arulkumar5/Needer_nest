<?php
/**
 * NEEDERS NEST - Example Configuration Template
 * Copy to config.php and fill in your local/production credentials.
 */
declare(strict_types=1);

define('APP_NAME', 'NEEDERS NEST');
define('APP_ENV', 'local');

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'needers_nest');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('SMTP_ENABLED', false);
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'YOUR_SMTP_EMAIL');
define('SMTP_PASS', 'YOUR_APP_PASSWORD');
define('SMTP_FROM_EMAIL', 'needersnest@gmail.com');
define('SMTP_FROM_NAME', 'NEEDERS NEST');
