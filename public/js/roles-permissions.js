/**
 * Roles & Permissions matrix - Select All per role.
 */
(function () {
    'use strict';
    function updateSelectAll(roleId) {
        var checkboxes = document.querySelectorAll('.role-perm-checkbox[data-role-id="' + roleId + '"]');
        var allChecked = checkboxes.length && Array.from(checkboxes).every(function (cb) { return cb.checked; });
        var selectAll = document.querySelector('.role-select-all[data-role-id="' + roleId + '"]');
        if (selectAll) selectAll.checked = allChecked;
    }
    document.querySelectorAll('.role-select-all').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            var roleId = this.dataset.roleId;
            document.querySelectorAll('.role-perm-checkbox[data-role-id="' + roleId + '"]').forEach(function (cb) {
                cb.checked = checkbox.checked;
            });
        });
    });
    document.querySelectorAll('.role-perm-checkbox').forEach(function (cb) {
        cb.addEventListener('change', function () { updateSelectAll(this.dataset.roleId); });
    });
    document.querySelectorAll('.role-select-all').forEach(function (sa) { updateSelectAll(sa.dataset.roleId); });
})();
