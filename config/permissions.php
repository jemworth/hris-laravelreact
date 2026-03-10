<?php

/**
 * Permission modules for RBAC display.
 * Groups permissions for the Roles & Permissions matrix and forms.
 */
return [
    'modules' => [
        'dashboard' => ['view dashboard'],
        'employees' => ['view employees', 'create employees', 'edit employees', 'delete employees'],
        'departments' => ['view departments', 'create departments', 'edit departments', 'delete departments'],
        'positions' => ['view positions', 'create positions', 'edit positions', 'delete positions'],
        'sss ranges' => ['view sss ranges', 'create sss ranges', 'edit sss ranges', 'delete sss ranges'],
        'philhealth ranges' => ['view philhealth ranges', 'create philhealth ranges', 'edit philhealth ranges', 'delete philhealth ranges'],
        'pagibig ranges' => ['view pagibig ranges', 'create pagibig ranges', 'edit pagibig ranges', 'delete pagibig ranges'],
        'leave types' => ['view leave types', 'create leave types', 'edit leave types', 'delete leave types'],
        'leave requests' => ['view leave requests', 'create leave requests', 'edit leave requests', 'approve leave requests'],
        'attendance' => ['view attendance', 'create attendance', 'delete attendance'],
        'holidays' => ['view holidays', 'create holidays', 'edit holidays', 'delete holidays'],
        'allowances' => ['view allowances', 'create allowances', 'edit allowances', 'delete allowances'],
        'deductions' => ['view deductions', 'create deductions', 'edit deductions', 'delete deductions'],
        'payroll' => ['view payroll periods', 'create payroll periods', 'edit payroll periods', 'process payroll', 'view payroll'],
        'job postings' => ['view job postings', 'create job postings', 'edit job postings', 'manage applicants'],
        'announcements' => ['view announcements', 'create announcements', 'edit announcements', 'delete announcements'],
        'users' => ['manage users'],
        'roles' => ['manage roles'],
        'permissions' => ['manage permissions'],
        'ess' => ['view ess'],
    ],
];
