import React from 'react';
import { Link } from '../router';

const mainMenuSections = [
  {
    title: 'Core',
    links: [
      { href: '/dashboard', label: 'Dashboard' },
      { href: '/reports', label: 'Reports' },
    ],
  },
  {
    title: 'People',
    links: [
      { href: '/employees', label: 'Employees' },
      { href: '/departments', label: 'Departments' },
      { href: '/positions', label: 'Positions' },
      { href: '/shifts', label: 'Shifts' },
      { href: '/trainings', label: 'Trainings' },
      { href: '/employee-documents', label: 'Employee Documents' },
    ],
  },
  {
    title: 'Time & Leave',
    links: [
      { href: '/attendance', label: 'Attendance' },
      { href: '/dtr', label: 'DTR' },
      { href: '/holidays', label: 'Holidays' },
      { href: '/leave-types', label: 'Leave Types' },
      { href: '/leave-balances', label: 'Leave Balances' },
      { href: '/employee-leaves', label: 'Employee Leaves' },
    ],
  },
  {
    title: 'Payroll',
    links: [
      { href: '/payroll', label: 'Payroll' },
      { href: '/payroll-periods', label: 'Payroll Periods' },
      { href: '/allowance-types', label: 'Allowance Types' },
      { href: '/deduction-types', label: 'Deduction Types' },
      { href: '/sss-ranges', label: 'SSS Ranges' },
      { href: '/philhealth-ranges', label: 'PhilHealth Ranges' },
      { href: '/pagibig-ranges', label: 'Pag-IBIG Ranges' },
    ],
  },
  {
    title: 'Recruitment',
    links: [
      { href: '/job-postings', label: 'Job Postings' },
      { href: '/applicants', label: 'Applicants' },
      { href: '/applicant-interviews', label: 'Applicant Interviews' },
      { href: '/offer-letters', label: 'Offer Letters' },
    ],
  },
  {
    title: 'Performance',
    links: [
      { href: '/performance-goals', label: 'Performance Goals' },
      { href: '/performance-reviews', label: 'Performance Reviews' },
    ],
  },
  {
    title: 'Finance & Assets',
    links: [
      { href: '/chart-of-accounts', label: 'Chart of Accounts' },
      { href: '/journal-entries', label: 'Journal Entries' },
      { href: '/assets', label: 'Assets' },
      { href: '/compliance', label: 'Compliance' },
    ],
  },
  {
    title: 'Admin',
    links: [
      { href: '/users', label: 'Users' },
      { href: '/roles', label: 'Roles' },
      { href: '/permissions', label: 'Permissions' },
      { href: '/announcements', label: 'Announcements' },
    ],
  },
];

export function useMainMenu() {
  const isActive = React.useCallback((href, currentPath) => {
    if (href === '/') return currentPath === '/';
    return currentPath === href || currentPath.startsWith(`${href}/`);
  }, []);

  const getActiveLabel = React.useCallback((currentPath) => {
    return mainMenuSections
      .flatMap((section) => section.links)
      .find((link) => isActive(link.href, currentPath))?.label || 'HRIS';
  }, [isActive]);

  return {
    isActive,
    getActiveLabel,
  };
}

export default function MainMenu({ isActive }) {
  return (
    <nav className="nav flex-column py-2">
      {mainMenuSections.map((section) => (
        <div key={section.title} className="mb-2">
          <div className="px-3 py-1 text-uppercase text-white-50" style={{ fontSize: '0.72rem', letterSpacing: '0.05em' }}>
            {section.title}
          </div>
          {section.links.map((item) => (
            <Link
              key={item.href}
              href={item.href}
              className={`nav-link text-white py-2 px-3 ${isActive(item.href) ? 'active' : ''}`}
            >
              {item.label}
            </Link>
          ))}
        </div>
      ))}
    </nav>
  );
}
