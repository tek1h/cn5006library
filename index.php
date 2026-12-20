<?php
/** Public home page of the library. */
require_once __DIR__ . '/includes/bootstrap.php';

$GLOBALS['extra_scripts'] = [
    'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js',
    url('assets/js/map.js'),
];
render_header('Αρχική');
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css">

<section class="hero">
    <div class="container hero-inner">
        <h1>Καλώς ήρθατε στη <?= e(LIBRARY['name']) ?></h1>
        <p>Ένας χώρος γνώσης, ανάγνωσης και δημιουργίας για όλη την πόλη. Δανειστείτε, κρατήστε και ανακαλύψτε χιλιάδες τίτλους.</p>
        <div class="hero-actions">
            <?php if (Auth::check()): ?>
                <a class="btn" href="<?= e(url('dashboard.php')) ?>">Μετάβαση στο Dashboard</a>
            <?php else: ?>
                <a class="btn" href="<?= e(url('register.php')) ?>">Εγγραφή</a>
                <a class="btn btn-outline btn-light" href="<?= e(url('login.php')) ?>">Σύνδεση</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="container section">
    <h2>Σχετικά με τη βιβλιοθήκη</h2>
    <div class="grid grid-3">
        <article class="card">
            <img src="<?= e(url('pictures/reading-room.jpg')) ?>" alt="Αναγνωστήριο της βιβλιοθήκης">
            <h3>Αναγνωστήριο</h3>
            <p>Ήσυχος και φωτεινός χώρος με 60 θέσεις μελέτης, δωρεάν Wi-Fi και πρίζες σε κάθε τραπέζι.</p>
        </article>
        <article class="card">
            <img src="<?= e(url('pictures/collection.jpg')) ?>" alt="Ράφια με βιβλία">
            <h3>Συλλογή</h3>
            <p>Λογοτεχνία, επιστήμες, ιστορία και παιδικά βιβλία. Κάθε εγγραφή του καταλόγου αντιστοιχεί σε ένα αντίτυπο.</p>
        </article>
        <article class="card">
            <img src="<?= e(url('pictures/events.jpg')) ?>" alt="Εκδήλωση της βιβλιοθήκης">
            <h3>Εκδηλώσεις</h3>
            <p>Παρουσιάσεις βιβλίων, εργαστήρια και λέσχες ανάγνωσης για όλες τις ηλικίες κάθε μήνα.</p>
        </article>
    </div>
</section>

<section class="container section">
    <div class="grid grid-2">
        <div>
            <h2>Πληροφορίες επικοινωνίας</h2>
            <ul class="info-list">
                <li><strong>Διεύθυνση:</strong> <?= e(LIBRARY['address']) ?></li>
                <li><strong>Τηλέφωνο:</strong> <?= e(LIBRARY['phone']) ?></li>
                <li><strong>Email:</strong> <?= e(LIBRARY['email']) ?></li>
                <li><strong>Ωράριο:</strong> Δευτέρα–Παρασκευή 09:00–20:00</li>
                <li>Σάββατο 09:00–14:00 · Κυριακή: κλειστά</li>
            </ul>
            <h3>Πρόσβαση στις υπηρεσίες</h3>
            <p>Συνδεθείτε ως <strong>Μέλος</strong> για να δείτε τον κατάλογο και να κάνετε κρατήσεις, ή ως <strong>Βιβλιοθηκονόμος</strong> για τη διαχείριση της βιβλιοθήκης.</p>
        </div>
        <div>
            <h2>Πού βρισκόμαστε</h2>
            <div id="map" class="map"
                 data-lat="<?= e((string) LIBRARY['lat']) ?>"
                 data-lng="<?= e((string) LIBRARY['lng']) ?>"
                 data-name="<?= e(LIBRARY['name']) ?>"
                 data-address="<?= e(LIBRARY['address']) ?>"></div>
        </div>
    </div>
</section>
<?php render_footer(); ?>
