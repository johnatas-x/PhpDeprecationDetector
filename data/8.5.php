<?php
return [
    /**
     * @see https://github.com/php/php-src/blob/PHP-8.5/UPGRADING
     * @see https://www.php.net/manual/en/migration85.deprecated.php
     */
    'functions' => [
        // @see Curl
        'curl_close' => 'unset',
        'curl_share_close' => 'unset',
        // @see FileInfo
        'finfo_close' => 'unset',
        // @see GD
        'imagedestroy' => 'unset',
        // @see LDAP
        'ldap_connect_wallet' => 'ldap_connect',
        // @see MySQLi
        'mysqli_execute' => 'mysqli_stmt_execute',
        // @see Standard
        'socket_set_timeout' => 'stream_set_timeout',
        // @see XML
        'xml_parser_free' => 'unset',
    ],
    'constants' => [
        // @see Date
        'DATE_RFC7231' => 'DATE_RFC7231 ignores the timezone, format with gmdate() instead',
        'RFC7231' => 'DateTimeInterface::RFC7231 ignores the timezone, format with gmdate() instead',
        // @see Hash
        'MHASH_CRC32' => 'Use the hash_*() APIs instead',
        'MHASH_MD5' => 'Use the hash_*() APIs instead',
        'MHASH_SHA1' => 'Use the hash_*() APIs instead',
        'MHASH_HAVAL256' => 'Use the hash_*() APIs instead',
        'MHASH_RIPEMD160' => 'Use the hash_*() APIs instead',
        'MHASH_TIGER' => 'Use the hash_*() APIs instead',
        'MHASH_GOST' => 'Use the hash_*() APIs instead',
        'MHASH_CRC32B' => 'Use the hash_*() APIs instead',
        'MHASH_HAVAL224' => 'Use the hash_*() APIs instead',
        'MHASH_HAVAL192' => 'Use the hash_*() APIs instead',
        'MHASH_HAVAL160' => 'Use the hash_*() APIs instead',
        'MHASH_HAVAL128' => 'Use the hash_*() APIs instead',
        'MHASH_TIGER128' => 'Use the hash_*() APIs instead',
        'MHASH_TIGER160' => 'Use the hash_*() APIs instead',
        'MHASH_MD4' => 'Use the hash_*() APIs instead',
        'MHASH_SHA256' => 'Use the hash_*() APIs instead',
        'MHASH_ADLER32' => 'Use the hash_*() APIs instead',
        'MHASH_SHA224' => 'Use the hash_*() APIs instead',
        'MHASH_SHA512' => 'Use the hash_*() APIs instead',
        'MHASH_SHA384' => 'Use the hash_*() APIs instead',
        'MHASH_WHIRLPOOL' => 'Use the hash_*() APIs instead',
        'MHASH_RIPEMD128' => 'Use the hash_*() APIs instead',
        'MHASH_RIPEMD256' => 'Use the hash_*() APIs instead',
        'MHASH_RIPEMD320' => 'Use the hash_*() APIs instead',
        'MHASH_SNEFRU256' => 'Use the hash_*() APIs instead',
        'MHASH_MD2' => 'Use the hash_*() APIs instead',
        'MHASH_FNV132' => 'Use the hash_*() APIs instead',
        'MHASH_FNV1A32' => 'Use the hash_*() APIs instead',
        'MHASH_FNV164' => 'Use the hash_*() APIs instead',
        'MHASH_FNV1A64' => 'Use the hash_*() APIs instead',
        'MHASH_JOAAT' => 'Use the hash_*() APIs instead',
        'MHASH_CRC32C' => 'Use the hash_*() APIs instead',
        'MHASH_MURMUR3A' => 'Use the hash_*() APIs instead',
        'MHASH_MURMUR3C' => 'Use the hash_*() APIs instead',
        'MHASH_MURMUR3F' => 'Use the hash_*() APIs instead',
        'MHASH_XXH32' => 'Use the hash_*() APIs instead',
        'MHASH_XXH64' => 'Use the hash_*() APIs instead',
        'MHASH_XXH3' => 'Use the hash_*() APIs instead',
        'MHASH_XXH128' => 'Use the hash_*() APIs instead',
        // @see LDAP
        'GSLC_SSL_NO_UATH' => 'Deprecated (Oracle LDAP only)',
        'GSLC_SSL_ONEWAY_UATH' => 'Deprecated (Oracle LDAP only)',
        'GSLC_SSL_TWOWAY_UATH' => 'Deprecated (Oracle LDAP only)',
        // @see PDO (driver specific constants of the PDO class)
        'DBLIB_ATTR_CONNECTION_TIMEOUT' => 'Pdo\\Dblib::ATTR_CONNECTION_TIMEOUT',
        'DBLIB_ATTR_QUERY_TIMEOUT' => 'Pdo\\Dblib::ATTR_QUERY_TIMEOUT',
        'DBLIB_ATTR_STRINGIFY_UNIQUEIDENTIFIER' => 'Pdo\\Dblib::ATTR_STRINGIFY_UNIQUEIDENTIFIER',
        'DBLIB_ATTR_VERSION' => 'Pdo\\Dblib::ATTR_VERSION',
        'DBLIB_ATTR_TDS_VERSION' => 'Pdo\\Dblib::ATTR_TDS_VERSION',
        'DBLIB_ATTR_SKIP_EMPTY_ROWSETS' => 'Pdo\\Dblib::ATTR_SKIP_EMPTY_ROWSETS',
        'DBLIB_ATTR_DATETIME_CONVERT' => 'Pdo\\Dblib::ATTR_DATETIME_CONVERT',
        'FB_ATTR_DATE_FORMAT' => 'Pdo\\Firebird::ATTR_DATE_FORMAT',
        'FB_ATTR_TIME_FORMAT' => 'Pdo\\Firebird::ATTR_TIME_FORMAT',
        'FB_ATTR_TIMESTAMP_FORMAT' => 'Pdo\\Firebird::ATTR_TIMESTAMP_FORMAT',
        'MYSQL_ATTR_USE_BUFFERED_QUERY' => 'Pdo\\Mysql::ATTR_USE_BUFFERED_QUERY',
        'MYSQL_ATTR_LOCAL_INFILE' => 'Pdo\\Mysql::ATTR_LOCAL_INFILE',
        'MYSQL_ATTR_LOCAL_INFILE_DIRECTORY' => 'Pdo\\Mysql::ATTR_LOCAL_INFILE_DIRECTORY',
        'MYSQL_ATTR_INIT_COMMAND' => 'Pdo\\Mysql::ATTR_INIT_COMMAND',
        'MYSQL_ATTR_MAX_BUFFER_SIZE' => 'Pdo\\Mysql::ATTR_MAX_BUFFER_SIZE',
        'MYSQL_ATTR_READ_DEFAULT_FILE' => 'Pdo\\Mysql::ATTR_READ_DEFAULT_FILE',
        'MYSQL_ATTR_READ_DEFAULT_GROUP' => 'Pdo\\Mysql::ATTR_READ_DEFAULT_GROUP',
        'MYSQL_ATTR_COMPRESS' => 'Pdo\\Mysql::ATTR_COMPRESS',
        'MYSQL_ATTR_DIRECT_QUERY' => 'Pdo\\Mysql::ATTR_DIRECT_QUERY',
        'MYSQL_ATTR_FOUND_ROWS' => 'Pdo\\Mysql::ATTR_FOUND_ROWS',
        'MYSQL_ATTR_IGNORE_SPACE' => 'Pdo\\Mysql::ATTR_IGNORE_SPACE',
        'MYSQL_ATTR_SSL_KEY' => 'Pdo\\Mysql::ATTR_SSL_KEY',
        'MYSQL_ATTR_SSL_CERT' => 'Pdo\\Mysql::ATTR_SSL_CERT',
        'MYSQL_ATTR_SSL_CA' => 'Pdo\\Mysql::ATTR_SSL_CA',
        'MYSQL_ATTR_SSL_CAPATH' => 'Pdo\\Mysql::ATTR_SSL_CAPATH',
        'MYSQL_ATTR_SSL_CIPHER' => 'Pdo\\Mysql::ATTR_SSL_CIPHER',
        'MYSQL_ATTR_SSL_VERIFY_SERVER_CERT' => 'Pdo\\Mysql::ATTR_SSL_VERIFY_SERVER_CERT',
        'MYSQL_ATTR_SERVER_PUBLIC_KEY' => 'Pdo\\Mysql::ATTR_SERVER_PUBLIC_KEY',
        'MYSQL_ATTR_MULTI_STATEMENTS' => 'Pdo\\Mysql::ATTR_MULTI_STATEMENTS',
        'ODBC_ATTR_USE_CURSOR_LIBRARY' => 'Pdo\\Odbc::ATTR_USE_CURSOR_LIBRARY',
        'ODBC_ATTR_ASSUME_UTF8' => 'Pdo\\Odbc::ATTR_ASSUME_UTF8',
        'ODBC_SQL_USE_IF_NEEDED' => 'Pdo\\Odbc::SQL_USE_IF_NEEDED',
        'ODBC_SQL_USE_DRIVER' => 'Pdo\\Odbc::SQL_USE_DRIVER',
        'ODBC_SQL_USE_ODBC' => 'Pdo\\Odbc::SQL_USE_ODBC',
        'PGSQL_ATTR_DISABLE_PREPARES' => 'Pdo\\Pgsql::ATTR_DISABLE_PREPARES',
        'SQLITE_ATTR_EXTENDED_RESULT_CODES' => 'Pdo\\Sqlite::ATTR_EXTENDED_RESULT_CODES',
        'SQLITE_ATTR_OPEN_FLAGS' => 'Pdo\\Sqlite::ATTR_OPEN_FLAGS',
        'SQLITE_ATTR_READONLY_STATEMENT' => 'Pdo\\Sqlite::ATTR_READONLY_STATEMENT',
        'SQLITE_DETERMINISTIC' => 'Pdo\\Sqlite::DETERMINISTIC',
        'SQLITE_OPEN_READONLY' => 'Pdo\\Sqlite::OPEN_READONLY',
        'SQLITE_OPEN_READWRITE' => 'Pdo\\Sqlite::OPEN_READWRITE',
        'SQLITE_OPEN_CREATE' => 'Pdo\\Sqlite::OPEN_CREATE',
    ],
    'ini_settings' => [
        // @see Core
        'report_memleaks' => 'Deprecated',
        'disable_classes' => 'Removed',
        // @see Intl
        'intl.error_level' => 'Check errors manually or enable intl.use_exceptions',
    ],
    'variables' => [
        // @see Standard
        '$http_response_header' => 'http_get_last_response_headers()',
    ],
];
