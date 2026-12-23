<?php
declare(strict_types=1);

/**
 * Copy this file to config.local.php and fill in the values.
 * config.local.php is ignored by Git so passwords stay off GitHub.
 *
 * Local XAMPP can keep using the defaults in config.php.
 * InfinityFree must use this file. Do not use localhost as the database host.
 *
 * InfinityFree values come from Control Panel → MySQL Databases:
 * - db_host looks like sql123.infinityfree.com
 * - db_name looks like if0_12345678_cake
 * - db_user looks like if0_12345678
 * - db_pass is the hosting account password, not the client-area password
 */

return [
    'db_host' => 'sql123.infinityfree.com',
    'db_name' => 'if0_12345678_cake',
    'db_user' => 'if0_12345678',
    'db_pass' => 'your-hosting-account-password',
    'admin_username' => 'Shameeha_Shiyam',
    'admin_password' => 'change-this-admin-password',
];
