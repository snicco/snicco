<?php

declare(strict_types=1);

namespace Snicco\Component\BetterWPDB;

use mysqli;
use ReflectionException;
use ReflectionProperty;

use const PHP_VERSION_ID;

final class MysqliFactory
{
    /**
     * @throws ReflectionException
     */
    public static function fromWpdbConnection(): mysqli
    {
        $wpdb = $GLOBALS['wpdb'];

        $dbh = new ReflectionProperty($wpdb, 'dbh');
        // Private/protected properties are always accessible via reflection since PHP 8.1.
        // Calling setAccessible() is deprecated as of PHP 8.5.
        if (PHP_VERSION_ID < 80100) {
            $dbh->setAccessible(true);
        }

        /** @var mysqli $mysqli */
        $mysqli = $dbh->getValue($wpdb);

        return $mysqli;
    }
}
