<?php
/**
 * Application configuration.
 * Database credentials can be overridden with environment variables.
 */
declare(strict_types=1);

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'library_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

// Optional: force the URL path of the app, e.g. '/prototype'. Leave commented for auto-detection.
// define('BASE_PATH', '/prototype');

// Role identifiers (must match the `roles` table)
define('ROLE_MEMBER', 1);
define('ROLE_LIBRARIAN', 2);

// Registration codes provided by the library management (assignment values)
const REGISTRATION_CODES = [
    ROLE_MEMBER    => 'MEMB2026',
    ROLE_LIBRARIAN => 'LIBR2026',
];

const ROLE_LABELS = [
    ROLE_MEMBER    => 'Μέλος',
    ROLE_LIBRARIAN => 'Βιβλιοθηκονόμος',
];

// Library information used by the public page and the Leaflet map
const LIBRARY = [
    'name'    => 'Δημοτική Βιβλιοθήκη',
    'address' => 'Πανεπιστημίου 10, Αθήνα 106 79',
    'phone'   => '+30 210 000 0000',
    'email'   => 'info@dimotiki-vivliothiki.example',
    'lat'     => 37.9805,
    'lng'     => 23.7330,
];
