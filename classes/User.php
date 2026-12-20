<?php
declare(strict_types=1);

/**
 * Data access for the `users` table.
 */
final class User
{
    /** Find a user by email, or null. */
    public static function findByEmail(string $email): ?array
    {
        $st = Database::connection()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $st->execute(['email' => $email]);
        return $st->fetch() ?: null;
    }

    public static function emailExists(string $email): bool
    {
        return self::findByEmail($email) !== null;
    }

    public static function usernameExists(string $username): bool
    {
        $st = Database::connection()->prepare('SELECT 1 FROM users WHERE username = :u LIMIT 1');
        $st->execute(['u' => $username]);
        return (bool) $st->fetchColumn();
    }

    /**
     * Create a user. The password is stored only as a hash.
     *
     * @return int The new user id
     */
    public static function create(string $username, string $email, string $password, int $roleId): int
    {
        $st = Database::connection()->prepare(
            'INSERT INTO users (username, email, password_hash, role_id) VALUES (:u, :e, :p, :r)'
        );
        $st->execute([
            'u' => $username,
            'e' => $email,
            'p' => password_hash($password, PASSWORD_DEFAULT),
            'r' => $roleId,
        ]);
        return (int) Database::connection()->lastInsertId();
    }
}
