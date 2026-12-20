<?php
/** Common dashboard skeleton: different menu per role. */
require_once __DIR__ . '/includes/bootstrap.php';

Auth::requireLogin();
$isLibrarian = Auth::roleId() === ROLE_LIBRARIAN;

render_header('Dashboard', true);
?>
        <h1>Dashboard</h1>
        <p class="lead">Γεια σου, <strong><?= e(Auth::username()) ?></strong>! Συνδέθηκες ως
            <span class="badge"><?= e(ROLE_LABELS[Auth::roleId()] ?? '') ?></span></p>

        <div class="grid grid-3 stats">
            <div class="card stat"><span class="stat-num"><?= Book::countAll() ?></span><span>Αντίτυπα στον κατάλογο</span></div>
            <div class="card stat"><span class="stat-num"><?= Book::countAvailable() ?></span><span>Διαθέσιμα αντίτυπα</span></div>
            <div class="card stat"><span class="stat-num">—</span><span><?= $isLibrarian ? 'Ανοιχτά αιτήματα (Μέρος Β΄)' : 'Ενεργές κρατήσεις (Μέρος Β΄)' ?></span></div>
        </div>

        <h2>Γρήγορη πρόσβαση</h2>
        <div class="grid grid-3">
            <?php foreach (array_slice(Menu::forRole(Auth::roleId()), 1) as $item): ?>
                <a class="card quick" href="<?= e(url($item['path'])) ?>"><?= e($item['label']) ?></a>
            <?php endforeach; ?>
        </div>
<?php render_footer(true); ?>
