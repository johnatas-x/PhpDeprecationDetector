<?php
return [
    /**
     * @see https://github.com/php/php-src/blob/PHP-8.4/UPGRADING
     * @see https://www.php.net/manual/en/migration84.deprecated.php
     */
    'functions' => [
        // @see MySQLi
        'mysqli_ping' => 'nothing (auto-reconnect removed in PHP 8.2), or a test query with mysqli_query',
        'mysqli_kill' => 'SQL "KILL" command via mysqli_query',
        'mysqli_refresh' => 'SQL "FLUSH" command via mysqli_query',
        // @see Random
        'lcg_value' => '\Random\Randomizer::getFloat',
        // @see XML
        'xml_set_object' => 'callables like [$object, \'method\'] passed to xml_set_*_handler',
    ],
    'constants' => [
        // @see Core
        'E_STRICT' => 'Deprecated, the E_STRICT error level was removed',
        // @see Curl
        'CURLOPT_BINARYTRANSFER' => 'Deprecated, it has no effect',
        // @see Date
        'SUNFUNCS_RET_TIMESTAMP' => 'date_sun_info()',
        'SUNFUNCS_RET_STRING' => 'date_sun_info()',
        'SUNFUNCS_RET_DOUBLE' => 'date_sun_info()',
        // @see DOM
        'DOM_PHP_ERR' => 'Deprecated',
        // @see MySQLi
        'MYSQLI_REFRESH_GRANT' => 'SQL "FLUSH" command',
        'MYSQLI_REFRESH_LOG' => 'SQL "FLUSH" command',
        'MYSQLI_REFRESH_TABLES' => 'SQL "FLUSH" command',
        'MYSQLI_REFRESH_HOSTS' => 'SQL "FLUSH" command',
        'MYSQLI_REFRESH_STATUS' => 'SQL "FLUSH" command',
        'MYSQLI_REFRESH_THREADS' => 'SQL "FLUSH" command',
        'MYSQLI_REFRESH_REPLICA' => 'SQL "FLUSH" command',
        'MYSQLI_REFRESH_SLAVE' => 'SQL "FLUSH" command',
        'MYSQLI_REFRESH_MASTER' => 'SQL "FLUSH" command',
        'MYSQLI_REFRESH_BACKUP_LOG' => 'SQL "FLUSH" command',
        'MYSQLI_SET_CHARSET_DIR' => 'Removed',
        'MYSQLI_STMT_ATTR_PREFETCH_ROWS' => 'Removed',
        'MYSQLI_CURSOR_TYPE_FOR_UPDATE' => 'Removed',
        'MYSQLI_CURSOR_TYPE_SCROLLABLE' => 'Removed',
        'MYSQLI_TYPE_INTERVAL' => 'Removed',
        // @see SOAP
        'SOAP_FUNCTIONS_ALL' => 'Flatten get_defined_functions() and pass the names to SoapServer::addFunction()',
    ],
    'ini_settings' => [
        // @see Session
        'session.sid_length' => 'Deprecated, use the default 32 character session IDs',
        'session.sid_bits_per_character' => 'Deprecated, use the default 32 character session IDs',
        'session.use_only_cookies' => 'Deprecated, keep cookie-only sessions',
        'session.use_trans_sid' => 'Deprecated, keep cookie-only sessions',
        'session.trans_sid_tags' => 'Deprecated, keep cookie-only sessions',
        'session.trans_sid_hosts' => 'Deprecated, keep cookie-only sessions',
        'session.referer_check' => 'Deprecated, keep cookie-only sessions',
    ],
    'identifiers' => [
        // @see Core
        '_',
    ],
];
