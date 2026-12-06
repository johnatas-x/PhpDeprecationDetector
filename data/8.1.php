<?php
return [
    /**
     * @see https://github.com/php/php-src/blob/PHP-8.1/UPGRADING
     * @see https://www.php.net/manual/en/migration81.deprecated.php
     */
    'functions' => [
        // @see Date
        'date_sunrise' => 'date_sun_info',
        'date_sunset' => 'date_sun_info',
        'strftime' => 'date()/DateTime::format() or IntlDateFormatter::format',
        'gmstrftime' => 'date()/DateTime::format() or IntlDateFormatter::format',

        // @see Hash
        'mhash' => 'hash_*() APIs, e.g. hash',
        'mhash_keygen_s2k' => 'hash_*() APIs, e.g. hash',
        'mhash_count' => 'hash_*() APIs, e.g. hash',
        'mhash_get_block_size' => 'hash_*() APIs, e.g. hash',
        'mhash_get_hash_name' => 'hash_*() APIs, e.g. hash',

        // @see ODBC
        'odbc_result_all' => 'odbc_fetch_array',

        // @see Standard
        'strptime' => 'date_parse_from_format() or IntlDateFormatter::parse',
    ],
    'constants' => [
        'MYSQLI_STMT_ATTR_UPDATE_MAX_LENGTH' => 'No longer has an effect',
        'MYSQLI_STORE_RESULT_COPY_DATA' => 'No longer has an effect',
        'FILTER_SANITIZE_STRING' => 'htmlspecialchars() or FILTER_UNSAFE_RAW',
        'FILTER_SANITIZE_STRIPPED' => 'htmlspecialchars() or FILTER_UNSAFE_RAW',
        'NIL' => 'Use 0 instead',
        'FILE_BINARY' => 'Deprecated, it already had no effect',
        'FILE_TEXT' => 'Deprecated, it already had no effect',
        'FETCH_SERIALIZE' => 'PDO::FETCH_SERIALIZE is deprecated, use __serialize()/__unserialize()',
    ],
    'ini_settings' => [
        'mysqlnd.fetch_data_copy' => 'Removed',
        'filter.default' => 'Deprecated',
        'oci8.old_oci_close_semantics' => 'Deprecated',
        'auto_detect_line_endings' => 'Deprecated, handle "\r" line breaks manually',
        'log_errors_max_len' => 'Removed, no effect since PHP 8.0',
    ],
];
