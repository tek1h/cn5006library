<?php
/** Destroys the session and returns the user to the public page. */
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    Auth::logout();
}
redirect('index.php');
