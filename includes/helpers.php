<?php
/**
 * Small reusable helper functions (escaping, URLs, CSRF, layout rendering).
 */
declare(strict_types=1);

/** Escape a value for safe HTML output. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** URL path of the application root (auto-detected unless BASE_PATH is defined). */
function base_path(): string
{
    if (defined('BASE_PATH')) {
        return rtrim((string) BASE_PATH, '/');
    }
    $root = realpath(__DIR__ . '/..');
    $doc  = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    if ($root && $doc && strpos($root, $doc) === 0) {
        return rtrim(str_replace('\\', '/', substr($root, strlen($doc))), '/');
    }
    return '';
}

/** Build an application URL from a relative path. */
function url(string $path = ''): string
{
    return base_path() . '/' . ltrim($path, '/');
}

/** Redirect to an application path and stop the script. */
function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/** Return (and create if needed) the CSRF token of the current session. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Hidden input holding the CSRF token. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/** Validate the CSRF token sent with a POST request. */
function csrf_valid(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
}

/**
 * Print the page header (and the sidebar for dashboard pages).
 *
 * @param string $title     Page title
 * @param bool   $dashboard Whether to render the dashboard layout with the role menu
 */
function render_header(string $title, bool $dashboard = false): void
{
    $loggedIn = Auth::check();
    $current  = basename($_SERVER['SCRIPT_NAME']);
    ?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | <?= e(LIBRARY['name']) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url('index.php')) ?>"><?= e(LIBRARY['name']) ?></a>
        <button class="nav-toggle" id="navToggle" aria-label="Μενού" aria-expanded="false">☰</button>
        <nav class="main-nav" id="mainNav">
            <a href="<?= e(url('index.php')) ?>" <?= $current === 'index.php' ? 'class="active"' : '' ?>>Αρχική</a>
            <?php if ($loggedIn): ?>
                <a href="<?= e(url('dashboard.php')) ?>">Dashboard</a>
                <span class="nav-user"><?= e(Auth::username()) ?></span>
                <form method="post" action="<?= e(url('logout.php')) ?>" class="inline-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-sm">Αποσύνδεση</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('login.php')) ?>" <?= $current === 'login.php' ? 'class="active"' : '' ?>>Σύνδεση</a>
                <a href="<?= e(url('register.php')) ?>" class="btn btn-sm">Εγγραφή</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<?php if ($dashboard): ?>
<div class="container dash-layout">
    <aside class="sidebar">
        <p class="sidebar-role"><?= e(ROLE_LABELS[Auth::roleId()] ?? '') ?></p>
        <ul>
            <?php foreach (Menu::forRole(Auth::roleId()) as $item): ?>
                <li><a href="<?= e(url($item['path'])) ?>" <?= basename($item['path']) === $current ? 'class="active"' : '' ?>><?= e($item['label']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </aside>
    <main class="dash-content">
<?php else: ?>
<main>
<?php endif;
}

/** Print the page footer and close the layout opened by render_header(). */
function render_footer(bool $dashboard = false): void
{
    echo $dashboard ? "    </main>\n</div>\n" : "</main>\n";
    ?>
<footer class="site-footer">
    <div class="container">© <?= date('Y') ?> <?= e(LIBRARY['name']) ?> — CN5006 Coursework (Part A)</div>
</footer>
<script src="<?= e(url('assets/js/main.js')) ?>"></script>
<?php
    foreach ($GLOBALS['extra_scripts'] ?? [] as $src) {
        echo '<script src="' . e($src) . '"></script>' . "\n";
    }
    echo "</body>\n</html>";
}

/**
 * Render an empty placeholder page for a role-protected menu item (Part B will fill them).
 */
function render_placeholder(int $role, string $title, string $description): void
{
    Auth::requireRole($role);
    render_header($title, true);
    ?>
        <h1><?= e($title) ?></h1>
        <div class="card placeholder">
            <p>Placeholder — η λειτουργικότητα θα υλοποιηθεί στο Μέρος Β΄.</p>
            <p class="muted"><?= e($description) ?></p>
        </div>
    <?php
    render_footer(true);
}
