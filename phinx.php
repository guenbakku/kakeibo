<?php

use Dotenv\Dotenv;

// Load dotenv file
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

define('PHINX_DIRNAME', 'db');
define('PHINX_DDL_DIR_PATH', implode(DIRECTORY_SEPARATOR, [__DIR__, PHINX_DIRNAME, 'ddl']));

// Get config of data from application config file's
function get_db_config()
{
    require __DIR__.'/application/config/database.php';

    return $db['default'];
}

$db = get_db_config();

return [
    'paths' => [
        'migrations' => implode(DIRECTORY_SEPARATOR, ['%%PHINX_CONFIG_DIR%%', PHINX_DIRNAME, 'migrations']),
        'seeds' => implode(DIRECTORY_SEPARATOR, ['%%PHINX_CONFIG_DIR%%', PHINX_DIRNAME, 'seeds']),
    ],

    'environments' => [
        'default_migration_table' => 'phinxlog',
        'default_environment' => 'production',
        'production' => [
            'adapter' => 'mysql',
            'host' => $db['hostname'],
            'port' => $db['port'],
            'name' => $db['database'],
            'user' => $db['username'],
            'pass' => $db['password'],
            'charset' => $db['char_set'],
            'collation' => $db['dbcollat'],
        ],
    ],

    'version_order' => 'creation',
];
