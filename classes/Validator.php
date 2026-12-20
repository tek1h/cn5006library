<?php
declare(strict_types=1);

/**
 * Server-side validation (mirrors the client-side rules in assets/js/validation.js).
 */
final class Validator
{
    private const USERNAME_PATTERN = '/^[A-Za-z0-9_]{3,30}$/';

    /**
     * Validate registration input.
     *
     * @param array $d Raw POST data
     * @return array<string,string> Errors keyed by field name (empty when valid)
     */
    public static function registration(array $d): array
    {
        $errors = [];
        $username = trim((string) ($d['username'] ?? ''));
        $email    = trim((string) ($d['email'] ?? ''));
        $password = (string) ($d['password'] ?? '');
        $confirm  = (string) ($d['password_confirm'] ?? '');
        $roleId   = (int) ($d['role_id'] ?? 0);
        $code     = trim((string) ($d['reg_code'] ?? ''));

        if (!preg_match(self::USERNAME_PATTERN, $username)) {
            $errors['username'] = 'Το username πρέπει να έχει 3–30 χαρακτήρες (γράμματα, αριθμοί, _).';
        }
        $errors += self::emailError($email);
        $errors += self::passwordError($password);
        if (!isset($errors['password']) && $password !== $confirm) {
            $errors['password_confirm'] = 'Οι κωδικοί δεν ταιριάζουν.';
        }
        if (!isset(REGISTRATION_CODES[$roleId])) {
            $errors['role_id'] = 'Επιλέξτε έγκυρο ρόλο.';
        } elseif ($code === '' || !hash_equals(REGISTRATION_CODES[$roleId], $code)) {
            $errors['reg_code'] = 'Λανθασμένος ειδικός κωδικός εγγραφής για τον επιλεγμένο ρόλο.';
        }
        return $errors;
    }

    /**
     * Validate login input (format only; credentials are checked by Auth).
     *
     * @return array<string,string>
     */
    public static function login(array $d): array
    {
        $errors = self::emailError(trim((string) ($d['email'] ?? '')));
        if ((string) ($d['password'] ?? '') === '') {
            $errors['password'] = 'Συμπληρώστε τον κωδικό.';
        }
        return $errors;
    }

    /** @return array<string,string> */
    private static function emailError(string $email): array
    {
        if ($email === '' || strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['email' => 'Εισάγετε έγκυρο email.'];
        }
        return [];
    }

    /** @return array<string,string> */
    private static function passwordError(string $password): array
    {
        if (strlen($password) < 8 || strlen($password) > 72
            || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
            return ['password' => 'Ο κωδικός πρέπει να έχει 8–72 χαρακτήρες με τουλάχιστον ένα γράμμα και έναν αριθμό.'];
        }
        return [];
    }
}
