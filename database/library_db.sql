-- Municipal Library — database schema and seed data (MySQL / MariaDB)
-- Covers the whole application (Part A: roles/users, Part B: books, reservations, loans).
-- Import:  mysql -u root -p < library_db.sql

CREATE DATABASE IF NOT EXISTS library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS loans;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;
SET FOREIGN_KEY_CHECKS = 1;

-- Roles: 1 = member, 2 = librarian
CREATE TABLE roles (
    role_id   TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    role_name VARCHAR(30) NOT NULL,
    PRIMARY KEY (role_id),
    UNIQUE KEY uq_roles_name (role_name)
) ENGINE=InnoDB;

CREATE TABLE users (
    user_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username      VARCHAR(30)  NOT NULL,
    email         VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role_id       TINYINT UNSIGNED NOT NULL,
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email),
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles (role_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- One row = one physical copy of a book
CREATE TABLE books (
    book_id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title            VARCHAR(200) NOT NULL,
    author           VARCHAR(120) NOT NULL,
    isbn             VARCHAR(20)  NULL,
    category         VARCHAR(60)  NOT NULL,
    publication_year SMALLINT UNSIGNED NULL,
    description      TEXT NULL,
    status           ENUM('available','reserved','borrowed') NOT NULL DEFAULT 'available',
    created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (book_id),
    KEY idx_books_title (title),
    KEY idx_books_category (category),
    KEY idx_books_status (status)
) ENGINE=InnoDB;

CREATE TABLE reservations (
    reservation_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id        INT UNSIGNED NOT NULL,
    book_id        INT UNSIGNED NOT NULL,
    reserved_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expires_at     DATETIME NOT NULL,
    status         ENUM('active','fulfilled','cancelled','expired') NOT NULL DEFAULT 'active',
    PRIMARY KEY (reservation_id),
    KEY idx_res_user (user_id),
    KEY idx_res_book_status (book_id, status),
    CONSTRAINT fk_res_user FOREIGN KEY (user_id) REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_res_book FOREIGN KEY (book_id) REFERENCES books (book_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE loans (
    loan_id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id     INT UNSIGNED NOT NULL,
    book_id     INT UNSIGNED NOT NULL,
    loan_date   DATE NOT NULL,
    due_date    DATE NOT NULL,
    return_date DATE NULL,
    status      ENUM('active','returned','overdue') NOT NULL DEFAULT 'active',
    PRIMARY KEY (loan_id),
    KEY idx_loans_user (user_id),
    KEY idx_loans_book_status (book_id, status),
    CONSTRAINT fk_loans_user FOREIGN KEY (user_id) REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_loans_book FOREIGN KEY (book_id) REFERENCES books (book_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- Seed data
INSERT INTO roles (role_id, role_name) VALUES (1, 'member'), (2, 'librarian');

INSERT INTO books (title, author, isbn, category, publication_year, description) VALUES
('Ο Φόνος του Ρότζερ Άκροϊντ', 'Agatha Christie', '9780007527540', 'Αστυνομικό', 1926, 'Κλασικό αστυνομικό μυθιστόρημα με τον Ηρακλή Πουαρό.'),
('1984', 'George Orwell', '9780451524935', 'Λογοτεχνία', 1949, 'Δυστοπικό μυθιστόρημα για την επιτήρηση και τον ολοκληρωτισμό.'),
('Ο Μικρός Πρίγκιπας', 'Antoine de Saint-Exupéry', '9780156012195', 'Παιδικό', 1943, 'Φιλοσοφικό παραμύθι για μικρούς και μεγάλους.'),
('Μια Σύντομη Ιστορία του Χρόνου', 'Stephen Hawking', '9780553380163', 'Επιστήμη', 1988, 'Εισαγωγή στην κοσμολογία για το ευρύ κοινό.'),
('Σάπιενς', 'Yuval Noah Harari', '9780062316097', 'Ιστορία', 2011, 'Σύντομη ιστορία της ανθρωπότητας.'),
('Ο Άρχοντας των Δαχτυλιδιών', 'J.R.R. Tolkien', '9780618640157', 'Φαντασία', 1954, 'Το έπος της Μέσης Γης.'),
('Clean Code', 'Robert C. Martin', '9780132350884', 'Πληροφορική', 2008, 'Οδηγός για την συγγραφή καθαρού κώδικα.'),
('Η Ζωή του Γαλιλαίου', 'Bertolt Brecht', '9780802130204', 'Θέατρο', 1943, 'Θεατρικό έργο για την επιστήμη και την εξουσία.'),
('Ο Καπετάν Μιχάλης', 'Νίκος Καζαντζάκης', '9789600307610', 'Λογοτεχνία', 1953, 'Μυθιστόρημα για την Κρήτη και τον αγώνα της ελευθερίας.'),
('Harry Potter and the Philosopher''s Stone', 'J.K. Rowling', '9780747532699', 'Φαντασία', 1997, 'Η αρχή της περιπέτειας του Χάρι Πότερ.'),
('Learning PHP, MySQL & JavaScript', 'Robin Nixon', '9781491978917', 'Πληροφορική', 2018, 'Εισαγωγή στην ανάπτυξη web εφαρμογών.'),
('Το Ημερολόγιο της Άνν Φρανκ', 'Anne Frank', '9780553296983', 'Βιογραφία', 1947, 'Το ημερολόγιο ενός κοριτσιού την περίοδο του Β΄ Παγκοσμίου Πολέμου.');
