/**
 * HRIS - Human Resource Information System
 * Main application JavaScript (sidebar, delete confirmations, flash messages)
 */
(function () {
    'use strict';

    function init() {
        initSidebar();
        initSidebarAccordion();
        initDeleteConfirmations();
        initFlashMessages();
        initRequiredFieldValidation();
        initOpenModalOnValidationError();
        initCreateLoginToggle();
    }

    function initCreateLoginToggle() {
        var cb = document.getElementById('create_login');
        var fields = document.getElementById('login-password-fields');
        if (!cb || !fields) return;
        var passwordInput = document.getElementById('login_password');
        var confirmInput = document.getElementById('login_password_confirmation');
        function updateRequired() {
            var required = cb.checked;
            if (passwordInput) passwordInput.required = required;
            if (confirmInput) confirmInput.required = required;
        }
        cb.addEventListener('change', function () {
            fields.classList.toggle('d-none', !cb.checked);
            updateRequired();
            if (!cb.checked) {
                fields.querySelectorAll('input').forEach(function (el) { el.value = ''; });
            }
        });
        updateRequired();
    }

    function initOpenModalOnValidationError() {
        var modalId = document.body.getAttribute('data-open-modal');
        if (modalId && document.getElementById(modalId)) {
            var modal = new bootstrap.Modal(document.getElementById(modalId));
            modal.show();
        }
    }

    function initRequiredFieldValidation() {
        var forms = document.querySelectorAll('form:not([data-confirm]):not([data-no-validate])');
        forms.forEach(function (form) {
            var requiredFields = form.querySelectorAll('input[required], select[required], textarea[required]');
            if (requiredFields.length === 0) return;

            form.setAttribute('novalidate', 'novalidate');
            form.addEventListener('submit', function (e) {
                var invalid = false;
                requiredFields.forEach(function (el) {
                    el.classList.remove('is-invalid');
                    var val = (el.value || '').toString().trim();
                    if (val === '' || (el.tagName === 'SELECT' && !val)) {
                        el.classList.add('is-invalid');
                        invalid = true;
                    }
                });
                if (invalid) {
                    e.preventDefault();
                    var first = form.querySelector('.is-invalid');
                    if (first) first.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });

            requiredFields.forEach(function (el) {
                el.addEventListener('input', clearInvalid);
                el.addEventListener('change', clearInvalid);
            });
        });
    }

    function clearInvalid() {
        var val = (this.value || '').toString().trim();
        if (val !== '' || (this.tagName === 'SELECT' && val !== '')) {
            this.classList.remove('is-invalid');
        }
    }

    function initSidebar() {
        var sidebar = document.getElementById('sidebar');
        var overlay = document.getElementById('sidebarOverlay');
        var toggle = document.getElementById('sidebarToggle');
        var close = document.getElementById('sidebarClose');

        if (toggle) {
            toggle.addEventListener('click', function () {
                sidebar.classList.add('show');
                if (overlay) overlay.classList.remove('d-none');
            });
        }
        if (close) {
            close.addEventListener('click', function () {
                sidebar.classList.remove('show');
                if (overlay) overlay.classList.add('d-none');
            });
        }
        if (overlay) {
            overlay.addEventListener('click', function () {
                sidebar.classList.remove('show');
                this.classList.add('d-none');
            });
        }
    }

    function initSidebarAccordion() {
        var buttons = document.querySelectorAll('.sidebar-menu-btn');
        buttons.forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var targetId = btn.getAttribute('data-toggle');
                var target = document.getElementById(targetId);
                var group = btn.closest('.sidebar-menu-group');
                if (!target || !group) return;
                if (group.classList.contains('open')) {
                    if (group.querySelector('.nav-link.active')) return;
                    target.classList.remove('show');
                    group.classList.remove('open');
                } else {
                    target.classList.add('show');
                    group.classList.add('open');
                }
            });
        });
    }

    function initDeleteConfirmations() {
        var forms = document.querySelectorAll('form[data-confirm]');
        var types = {
            submit: { color: '#fd7e14', text: 'Yes, submit', icon: 'question' },
            approve: { color: '#198754', text: 'Yes, approve', icon: 'question' },
            reject: { color: '#d33', text: 'Yes, Reject', icon: 'warning' },
            release: { color: '#198754', text: 'Yes, release', icon: 'question' },
            generate: { color: '#198754', text: 'Yes, generate', icon: 'question' },
            confirm: { color: '#0d6efd', text: 'Yes, confirm', icon: 'question' },
            delete: { color: '#d33', text: 'Yes, delete', icon: 'warning' }
        };
        forms.forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var msg = form.getAttribute('data-confirm') || 'Are you sure?';
                var type = form.getAttribute('data-confirm-type') || 'delete';
                var opts = types[type] || types.delete;
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Confirm',
                        text: msg,
                        icon: opts.icon,
                        showCancelButton: true,
                        confirmButtonColor: opts.color,
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: opts.text
                    }).then(function (r) {
                        if (r.isConfirmed) form.submit();
                    });
                } else if (confirm(msg)) {
                    form.submit();
                }
            });
        });
    }

    function initFlashMessages() {
        var success = document.body.getAttribute('data-flash-success');
        var error = document.body.getAttribute('data-flash-error');
        if (typeof Swal === 'undefined') return;
        if (success) {
            Swal.fire({
                icon: 'success',
                text: success,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        }
        if (error) {
            Swal.fire({
                icon: 'error',
                text: error,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
