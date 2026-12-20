<?php
declare(strict_types=1);

/**
 * Session-based authentication and role-based access control (RBAC).
 */
final class Auth
{
    /**
     * Try to log a user in. On success a session with user_id, username and role_id is created.
     */
    public static function attempt(string $email, string $password): bool
    {
        $user = User::findByEmail($email);
        // Always run password_verify to keep response time similar for unknown emails.
        $hash = $user['password_hash'] ?? '$2y$10$usesomesillystringforsaltuQ3m1Tj0xk5q1d8Pq0yq5oYw0Zk1aG';
        if (!password_verify($password, $hash) || $user === null) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['user_id']  = (int) $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id']  = (int) $user['role_id'];
        return true;
    }

    /** Destroy the session completely (including the cookie). */
    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function check(): bool
    {
        return isset($_SESSION['user_id'], $_SESSION['role_id']);
    }

    public static function id(): int       { return (int) ($_SESSION['user_id'] ?? 0); }
    public static function username(): string { return (string) ($_SESSION['username'] ?? ''); }
    public static function roleId(): int   { return (int) ($_SESSION['role_id'] ?? 0); }

    /** Redirect guests to the login page. */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect('login.php');
        }
    }

    /**
     * Allow only users with the given role; others get a 403 "Forbidden Action" page.
     */
    public static function requireRole(int $roleId): void
    {
        self::requireLogin();
        if (self::roleId() !== $roleId) {
            self::forbidden();
        }
    }

    /** Render the "Forbidden Action" error page and stop. */
    public static function forbidden(): never
    {
        http_response_code(403);
        render_header('Forbidden Action', true);
        echo '<h1>Forbidden Action</h1>';
        echo '<div class="alert alert-error">Forbidden Action — δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.</div>';
        echo '<p><a class="btn" href="' . e(url('dashboard.php')) . '">Επιστροφή στο dashboard</a></p>';
        render_footer(true);
        exit;
    }
}
