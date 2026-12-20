/**
 * Client-side form validation for the login and registration forms.
 * The same rules are enforced on the server by classes/Validator.php.
 */
(function () {
    'use strict';

    var REG_CODES_HINT = { '1': 'Κωδικός μελών', '2': 'Κωδικός βιβλιοθηκονόμων' };

    /** @type {Object<string, function(string, HTMLFormElement): string>} each rule returns an error message or '' */
    var rules = {
        username: function (v) {
            return /^[A-Za-z0-9_]{3,30}$/.test(v.trim()) ? '' : 'Το username πρέπει να έχει 3–30 χαρακτήρες (γράμματα, αριθμοί, _).';
        },
        email: function (v) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()) && v.length <= 100 ? '' : 'Εισάγετε έγκυρο email.';
        },
        password: function (v, form) {
            if (form.dataset.validate === 'login') {
                return v ? '' : 'Συμπληρώστε τον κωδικό.';
            }
            var ok = v.length >= 8 && v.length <= 72 && /[A-Za-z]/.test(v) && /\d/.test(v);
            return ok ? '' : 'Ο κωδικός πρέπει να έχει 8–72 χαρακτήρες με τουλάχιστον ένα γράμμα και έναν αριθμό.';
        },
        password_confirm: function (v, form) {
            return v === form.elements.password.value ? '' : 'Οι κωδικοί δεν ταιριάζουν.';
        },
        role_id: function (v) {
            return v === '1' || v === '2' ? '' : 'Επιλέξτε έγκυρο ρόλο.';
        },
        reg_code: function (v) {
            return v.trim() ? '' : 'Συμπληρώστε τον ειδικό κωδικό εγγραφής.';
        }
    };

    function showError(form, name, message) {
        var box = form.querySelector('.field-error[data-for="' + name + '"]');
        var input = form.elements[name];
        if (box) { box.textContent = message; }
        if (input) { input.classList.toggle('invalid', message !== ''); }
    }

    function validateField(form, name) {
        var input = form.elements[name];
        if (!input || !rules[name]) { return true; }
        var message = rules[name](input.value, form);
        showError(form, name, message);
        return message === '';
    }

    function fieldNames(form) {
        return Array.prototype.map.call(form.elements, function (el) { return el.name; })
            .filter(function (n) { return n && rules[n]; });
    }

    function strengthScore(v) {
        var s = 0;
        if (v.length >= 8) { s++; }
        if (v.length >= 12) { s++; }
        if (/[A-Z]/.test(v) && /[a-z]/.test(v)) { s++; }
        if (/\d/.test(v)) { s++; }
        if (/[^A-Za-z0-9]/.test(v)) { s++; }
        return Math.min(s, 4);
    }

    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        var names = fieldNames(form);

        form.addEventListener('submit', function (ev) {
            var valid = true;
            names.forEach(function (n) { if (!validateField(form, n)) { valid = false; } });
            if (!valid) {
                ev.preventDefault();
                var firstBad = form.querySelector('.invalid');
                if (firstBad) { firstBad.focus(); }
            }
        });

        names.forEach(function (n) {
            var input = form.elements[n];
            input.addEventListener('blur', function () { validateField(form, n); });
            input.addEventListener('input', function () {
                if (input.classList.contains('invalid')) { validateField(form, n); }
            });
        });

        // Dynamic UI (registration only): password strength meter and role-dependent code hint.
        var pw = form.elements.password;
        var meter = document.getElementById('strength');
        if (pw && meter && form.dataset.validate === 'register') {
            pw.addEventListener('input', function () {
                var bar = meter.firstElementChild;
                var score = pw.value ? strengthScore(pw.value) : 0;
                bar.style.width = (score * 25) + '%';
                bar.className = 's' + score;
            });
        }
        var role = form.elements.role_id;
        var hint = document.getElementById('codeHint');
        if (role && hint) {
            role.addEventListener('change', function () {
                hint.textContent = (REG_CODES_HINT[role.value] || 'Ειδικός κωδικός') + ' — δίνεται από τη Διεύθυνση της βιβλιοθήκης.';
            });
        }
    });
})();
