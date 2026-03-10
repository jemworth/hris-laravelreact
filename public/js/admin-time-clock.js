/**
 * Admin Time Clock - Same implementation as ESS (modal + AJAX + toast).
 * Uses PIN for kiosk mode.
 */
(function () {
    'use strict';
    var csrf = document.querySelector('meta[name="csrf-token"]');
    var token = csrf ? csrf.getAttribute('content') : '';

    function post(url, body) {
        var opts = {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
        };
        if (body) {
            opts.body = JSON.stringify(body);
        }
        return fetch(url, opts).then(function (r) { return r.json(); });
    }

    function showToast(msg, type) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: type || 'success', text: msg, toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true });
        } else {
            alert(msg);
        }
    }

    /* Select employee + PIN: kiosk mode */
    var btnInPin = document.getElementById('btnClockInPin');
    var btnOutPin = document.getElementById('btnClockOutPin');
    var pinInput = document.getElementById('timeClockPin');
    var employeeSelect = document.getElementById('timeClockEmployee');

    function getEmployeeId() {
        return employeeSelect ? (employeeSelect.value || '').trim() : '';
    }

    function getPin() {
        return pinInput ? (pinInput.value || '').trim() : '';
    }

    if (btnInPin) {
        btnInPin.addEventListener('click', function () {
            var employeeId = getEmployeeId();
            var pin = getPin();
            if (!employeeId) {
                showToast('Please select an employee.', 'error');
                return;
            }
            if (!pin) {
                showToast('Please enter PIN.', 'error');
                return;
            }
            btnInPin.disabled = true;
            post('/time-clock/clock-in', { employee_id: parseInt(employeeId, 10), pin: pin }).then(function (res) {
                if (res.success) {
                    showToast(res.message, 'success');
                    if (pinInput) pinInput.value = '';
                } else {
                    showToast(res.message || 'Error', 'error');
                }
                btnInPin.disabled = false;
            }).catch(function () {
                showToast('Request failed.', 'error');
                btnInPin.disabled = false;
            });
        });
    }

    if (btnOutPin) {
        btnOutPin.addEventListener('click', function () {
            var employeeId = getEmployeeId();
            var pin = getPin();
            if (!employeeId) {
                showToast('Please select an employee.', 'error');
                return;
            }
            if (!pin) {
                showToast('Please enter PIN.', 'error');
                return;
            }
            btnOutPin.disabled = true;
            post('/time-clock/clock-out', { employee_id: parseInt(employeeId, 10), pin: pin }).then(function (res) {
                if (res.success) {
                    showToast(res.message + (res.overtime_hours > 0 ? ' Overtime: ' + res.overtime_hours + ' hrs' : ''), 'success');
                    if (pinInput) pinInput.value = '';
                } else {
                    showToast(res.message || 'Error', 'error');
                }
                btnOutPin.disabled = false;
            }).catch(function () {
                showToast('Request failed.', 'error');
                btnOutPin.disabled = false;
            });
        });
    }
})();
