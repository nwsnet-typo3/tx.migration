<?php

namespace In2code\Migration\Utility;

use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Class DatabaseUtility (downgraded for TYPO3 < 8)
 */
class DatabaseUtility
{
    protected static $fieldsExisting = [];

    /**
     * TYPO3_DB hat keinen QueryBuilder — Dummy für Kompatibilität
     */
    public static function getQueryBuilderForTable(string $tableName, bool $removeRestrictions = false)
    {
        throw new \RuntimeException('getQueryBuilderForTable is not supported in TYPO3 7.6. Use direct access via $GLOBALS[\'TYPO3_DB\']', 1624454866);
    }

    /**
     * TYPO3_DB: Direkter Zugriff über $GLOBALS['TYPO3_DB']
     */
    public static function getConnectionForTable(string $tableName)
    {
        throw new \RuntimeException('getConnectionForTable is not supported in TYPO3 7.6. Use direct access via $GLOBALS[\'TYPO3_DB\']', 1624454867);
    }

    public static function isTableExisting(string $tableName): bool
    {
        $existing = false;
        $res = $GLOBALS['TYPO3_DB']->sql_query('SHOW TABLES;');
        while ($row = $GLOBALS['TYPO3_DB']->sql_fetch_assoc($res)) {
            if (in_array($tableName, $row)) {
                $existing = true;
                break;
            }
        }
        return $existing;
    }

    public static function isFieldExistingInTable(string $fieldName, string $tableName): bool
    {
        $found = false;
        if (!isset(self::$fieldsExisting[$tableName][$fieldName])) {
            $res = $GLOBALS['TYPO3_DB']->sql_query('DESCRIBE ' . $tableName . ';');
            while ($row = $GLOBALS['TYPO3_DB']->sql_fetch_assoc($res)) {
                if ($row['Field'] === $fieldName) {
                    $found = true;
                    break;
                }
            }
            self::$fieldsExisting[$tableName][$fieldName] = $found;
        } else {
            $found = self::$fieldsExisting[$tableName][$fieldName];
        }
        return $found;
    }

    public static function getFilePathAndNameByStorageAndIdentifier(int $storage,string $identifier): string
    {
        return self::getPathFromStorage($storage) . ltrim($identifier, '/');
    }

    protected static function getPathFromStorage($storage)
    {
        $sql = 'SELECT ExtractValue(configuration, \'//T3FlexForms/data/sheet[@index="sDEF"]/language/field[@index="basePath"]/value\') AS path
                FROM sys_file_storage
                WHERE uid = ' . (int)$storage;
        $res = $GLOBALS['TYPO3_DB']->sql_query($sql);
        $row = $GLOBALS['TYPO3_DB']->sql_fetch_assoc($res);
        return (string)$row['path'];
    }
}