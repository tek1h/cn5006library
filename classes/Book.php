<?php
declare(strict_types=1);

/**
 * Minimal data access for the `books` table (used by dashboard statistics in Part A).
 */
final class Book
{
    /** Total number of book copies. */
    public static function countAll(): int
    {
        return (int) Database::connection()->query('SELECT COUNT(*) FROM books')->fetchColumn();
    }

    /** Number of copies available for a new reservation. */
    public static function countAvailable(): int
    {
        return (int) Database::connection()->query("SELECT COUNT(*) FROM books WHERE status = 'available'")->fetchColumn();
    }
}
