<?php
declare(strict_types=1);

/**
 * Dashboard menu definition per role.
 */
final class Menu
{
    /**
     * @return array<int,array{label:string,path:string}>
     */
    public static function forRole(int $roleId): array
    {
        $common = [['label' => 'Αρχική Dashboard', 'path' => 'dashboard.php']];

        if ($roleId === ROLE_LIBRARIAN) {
            return array_merge($common, [
                ['label' => 'Διαχείριση Βιβλίων',   'path' => 'librarian/books.php'],
                ['label' => 'Διαχείριση Κρατήσεων', 'path' => 'librarian/reservations.php'],
                ['label' => 'Διαχείριση Δανεισμών', 'path' => 'librarian/loans.php'],
                ['label' => 'Μέλη',                 'path' => 'librarian/members.php'],
            ]);
        }
        return array_merge($common, [
            ['label' => 'Κατάλογος Βιβλίων', 'path' => 'member/catalog.php'],
            ['label' => 'Οι Κρατήσεις μου',  'path' => 'member/reservations.php'],
            ['label' => 'Οι Δανεισμοί μου',  'path' => 'member/loans.php'],
        ]);
    }
}
