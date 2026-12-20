<?php
/** User login: validates credentials and creates the session. */
require_once __DIR__ . '/includes/bootstrap.php';

if (Auth::check()) {
    redirect('dashboard.php');
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    if (!csrf_valid()) {
        $errors['form'] = 'Μη έγκυρο αίτημα. Δοκιμάστε ξανά.';
    } else {
        $errors = Validator::login($_POST);
        if (!$errors) {
            if (Auth::attempt($email, (string) $_POST['password'])) {
                redirect('dashboard.php');
            }
            $errors['form'] = 'Λανθασμένο email ή password.';
        }
    }
}

$GLOBALS['extra_scripts'] = [url('assets/js/validation.js')];
render_header('Σύνδεση');
?>
<div class="container narrow">
    <div class="card form-card">
        <h1>Σύνδεση</h1>
        <?php if (isset($_GET['registered'])): ?><div class="alert alert-success">Η εγγραφή ολοκληρώθηκε. Μπορείτε να συνδεθείτε.</div><?php endif; ?>
        <?php if (isset($errors['form'])): ?><div class="alert alert-error"><?= e($errors['form']) ?></div><?php endif; ?>
        <form method="post" action="" id="loginForm" data-validate="login" novalidate>
            <?= csrf_field() ?>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
                <span class="field-error" data-for="email"><?= e($errors['email'] ?? '') ?></span>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <div class="pw-wrap">
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                    <button type="button" class="pw-toggle" data-target="password" aria-label="Εμφάνιση κωδικού">👁</button>
                </div>
                <span class="field-error" data-for="password"><?= e($errors['password'] ?? '') ?></span>
            </div>
            <button type="submit" class="btn btn-block">Σύνδεση</button>
        </form>
        <p class="muted center">Δεν έχετε λογαριασμό; <a href="<?= e(url('register.php')) ?>">Εγγραφή</a></p>
    </div>
</div>
<?php render_footer(); ?>
