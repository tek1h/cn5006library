<?php
/** User registration with role selection and special registration code. */
require_once __DIR__ . '/includes/bootstrap.php';

if (Auth::check()) {
    redirect('dashboard.php');
}

$errors = [];
$old = ['username' => '', 'email' => '', 'role_id' => (string) ROLE_MEMBER];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'username' => trim((string) ($_POST['username'] ?? '')),
        'email'    => trim((string) ($_POST['email'] ?? '')),
        'role_id'  => (string) ($_POST['role_id'] ?? ''),
    ];
    if (!csrf_valid()) {
        $errors['form'] = 'Μη έγκυρο αίτημα. Δοκιμάστε ξανά.';
    } else {
        $errors = Validator::registration($_POST);
        if (!$errors) {
            if (User::usernameExists($old['username'])) {
                $errors['username'] = 'Το username χρησιμοποιείται ήδη.';
            }
            if (User::emailExists($old['email'])) {
                $errors['email'] = 'Το email χρησιμοποιείται ήδη.';
            }
        }
        if (!$errors) {
            try {
                User::create($old['username'], $old['email'], (string) $_POST['password'], (int) $old['role_id']);
                redirect('login.php?registered=1');
            } catch (PDOException $ex) {
                // e.g. duplicate key created by a concurrent request
                $errors['form'] = 'Η εγγραφή απέτυχε. Δοκιμάστε ξανά.';
            }
        }
    }
}

$GLOBALS['extra_scripts'] = [url('assets/js/validation.js')];
render_header('Εγγραφή');
?>
<div class="container narrow">
    <div class="card form-card">
        <h1>Εγγραφή χρήστη</h1>
        <?php if (isset($errors['form'])): ?><div class="alert alert-error"><?= e($errors['form']) ?></div><?php endif; ?>
        <form method="post" action="" id="registerForm" data-validate="register" novalidate>
            <?= csrf_field() ?>
            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= e($old['username']) ?>" autocomplete="username" required>
                <span class="field-error" data-for="username"><?= e($errors['username'] ?? '') ?></span>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" autocomplete="email" required>
                <span class="field-error" data-for="email"><?= e($errors['email'] ?? '') ?></span>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <div class="pw-wrap">
                    <input type="password" id="password" name="password" autocomplete="new-password" required>
                    <button type="button" class="pw-toggle" data-target="password" aria-label="Εμφάνιση κωδικού">👁</button>
                </div>
                <div class="strength" id="strength" aria-hidden="true"><span></span></div>
                <span class="field-error" data-for="password"><?= e($errors['password'] ?? '') ?></span>
            </div>
            <div class="field">
                <label for="password_confirm">Επιβεβαίωση password</label>
                <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required>
                <span class="field-error" data-for="password_confirm"><?= e($errors['password_confirm'] ?? '') ?></span>
            </div>
            <div class="field">
                <label for="role_id">Ρόλος</label>
                <select id="role_id" name="role_id" required>
                    <?php foreach (ROLE_LABELS as $id => $label): ?>
                        <option value="<?= $id ?>" <?= $old['role_id'] === (string) $id ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="field-error" data-for="role_id"><?= e($errors['role_id'] ?? '') ?></span>
            </div>
            <div class="field">
                <label for="reg_code">Ειδικός κωδικός εγγραφής</label>
                <input type="text" id="reg_code" name="reg_code" autocomplete="off" required>
                <small class="muted" id="codeHint">Ο κωδικός δίνεται από τη Διεύθυνση της βιβλιοθήκης.</small>
                <span class="field-error" data-for="reg_code"><?= e($errors['reg_code'] ?? '') ?></span>
            </div>
            <button type="submit" class="btn btn-block">Δημιουργία λογαριασμού</button>
        </form>
        <p class="muted center">Έχετε ήδη λογαριασμό; <a href="<?= e(url('login.php')) ?>">Σύνδεση</a></p>
    </div>
</div>
<?php render_footer(); ?>
