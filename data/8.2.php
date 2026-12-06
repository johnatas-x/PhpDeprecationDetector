<?php
return [
    /**
     * @see https://github.com/php/php-src/blob/PHP-8.2/UPGRADING
     * @see https://www.php.net/manual/en/migration82.deprecated.php
     */
    'functions' => [
        // @see Standard
        'utf8_encode' => 'mb_convert_encoding',
        'utf8_decode' => 'mb_convert_encoding',
    ],
    'constants' => [
        // @see MySQLi
        'MYSQLI_IS_MARIADB' => 'Deprecated, always false with mysqlnd',
    ],
    'ini_settings' => [
        // @see MySQLi
        'mysqli.reconnect' => 'Removed',
    ],
];
