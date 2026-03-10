/**
 * Performance Reviews - Add KPI row
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var btn = document.getElementById('add-kpi');
        var container = document.getElementById('kpi-container');
        if (!btn || !container) return;

        btn.addEventListener('click', function () {
            var inputs = container.querySelectorAll('input[name^="kpis["]');
            var maxIdx = -1;
            inputs.forEach(function (inp) {
                var m = inp.name.match(/kpis\[(\d+)\]/);
                if (m && parseInt(m[1], 10) > maxIdx) maxIdx = parseInt(m[1], 10);
            });
            var idx = maxIdx + 1;
            var row = document.createElement('div');
            row.className = 'kpi-row row g-2 mb-2';
            row.innerHTML =
                '<div class="col-4"><input type="text" name="kpis[' + idx + '][name]" class="form-control form-control-sm" placeholder="KPI Name"></div>' +
                '<div class="col-2"><input type="number" step="0.01" name="kpis[' + idx + '][target]" class="form-control form-control-sm" placeholder="Target"></div>' +
                '<div class="col-2"><input type="number" step="0.01" name="kpis[' + idx + '][actual]" class="form-control form-control-sm" placeholder="Actual"></div>' +
                '<div class="col-2"><input type="number" step="0.01" name="kpis[' + idx + '][score]" class="form-control form-control-sm" placeholder="Score"></div>';
            container.appendChild(row);
        });
    });
})();
