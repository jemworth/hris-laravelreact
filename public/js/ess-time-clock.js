/**
 * ESS Time Clock - AJAX clock in/out.
 */
(function () {
    'use strict';
    var csrf = document.querySelector('meta[name="csrf-token"]');
    var token = csrf ? csrf.getAttribute('content') : '';

    function post(url) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
        }).then(function (r) { return r.json(); });
    }

    function showToast(msg, type) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: type || 'success', text: msg, toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true });
        } else {
            alert(msg);
        }
    }

    function updateModal(data) {
        var status = document.getElementById('timeClockStatus');
        var btnIn = document.getElementById('btnClockIn');
        var btnOut = document.getElementById('btnClockOut');
        if (!status) return;

        if (data.clocked_in) {
            status.innerHTML = '<div class="alert alert-success mb-0"><strong>Clocked in</strong> at ' + data.time_in + '</div>';
            if (btnIn) btnIn.remove();
            if (btnOut) {
                btnOut.style.display = '';
                btnOut.classList.remove('d-none');
            }
        } else         if (data.clocked_out) {
            var html = '<div class="alert alert-info mb-0"><strong>Clocked out for today</strong><br>Time In: ' + (data.time_in || '—') + '<br>Time Out: ' + (data.time_out || '—') + '<br>Total: ' + (data.total_hours || '—') + ' hrs';
            if (data.overtime_hours > 0) html += '<br>Overtime: ' + data.overtime_hours + ' hrs';
            html += '</div>';
            status.innerHTML = html;
            if (btnOut) btnOut.remove();
        }
    }

    var btnIn = document.getElementById('btnClockIn');
    if (btnIn) {
        btnIn.addEventListener('click', function () {
            btnIn.disabled = true;
            post('/ess/clock-in').then(function (res) {
                if (res.success) {
                    showToast(res.message, 'success');
                    var timeIn = res.time_in;
                    if (timeIn) {
                        var d = new Date('2000-01-01 ' + timeIn);
                        timeIn = d.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
                    }
                    updateModal({ clocked_in: true, time_in: timeIn || res.time_in });
                } else {
                    showToast(res.message || 'Error', 'error');
                    btnIn.disabled = false;
                }
            }).catch(function () {
                showToast('Request failed.', 'error');
                btnIn.disabled = false;
            });
        });
    }

    var btnOut = document.getElementById('btnClockOut');
    if (btnOut) {
        btnOut.addEventListener('click', function () {
            btnOut.disabled = true;
            post('/ess/clock-out').then(function (res) {
                if (res.success) {
                    showToast(res.message + (res.overtime_hours > 0 ? ' Overtime: ' + res.overtime_hours + ' hrs' : ''), 'success');
                    var timeOut = res.time_out;
                    var timeIn = '';
                    if (timeOut && res.time_in) {
                        var d = new Date('2000-01-01 ' + res.time_out);
                        timeOut = d.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
                    }
                    updateModal({
                        clocked_out: true,
                        time_in: timeIn,
                        time_out: timeOut || res.time_out,
                        total_hours: res.total_hours || '—',
                        overtime_hours: res.overtime_hours || 0,
                    });
                } else {
                    showToast(res.message || 'Error', 'error');
                    btnOut.disabled = false;
                }
            }).catch(function () {
                showToast('Request failed.', 'error');
                btnOut.disabled = false;
            });
        });
    }
})();
