<?php
return [
    /**
     * @see https://github.com/php/php-src/blob/PHP-8.3/UPGRADING
     * @see https://www.php.net/manual/en/migration83.deprecated.php
     */
    'functions' => [
        // @see Standard
        'assert_options' => 'zend.assertions INI setting + assert',
    ],
    'constants' => [
        // @see Standard
        'ASSERT_ACTIVE' => 'zend.assertions INI setting',
        'ASSERT_BAIL' => 'Deprecated, assert() throws by default',
        'ASSERT_CALLBACK' => 'Deprecated, catch AssertionError instead',
        'ASSERT_EXCEPTION' => 'Deprecated, assert() throws by default',
        'ASSERT_WARNING' => 'Deprecated, catch AssertionError instead',
        // @see Intl
        'U_MULTIPLE_DECIMAL_SEPERATORS' => 'U_MULTIPLE_DECIMAL_SEPARATORS',
        // @see Random
        'MT_RAND_PHP' => 'MT_RAND_MT19937',
        // @see Zip
        'FL_RECOMPRESS' => 'ZipArchive::FL_RECOMPRESS is deprecated',
    ],
    'ini_settings' => [
        // @see Standard
        'assert.active' => 'zend.assertions',
        'assert.bail' => 'zend.assertions',
        'assert.callback' => 'zend.assertions',
        'assert.exception' => 'zend.assertions',
        'assert.warning' => 'zend.assertions',
        // @see Opcache
        'opcache.consistency_checks' => 'Removed',
    ],
];
