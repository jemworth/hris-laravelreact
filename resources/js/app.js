import React from 'react';
import { createRoot } from 'react-dom/client';
import './bootstrap';
import '../css/app.css';

import { RouteProvider, Route, useRoute } from './router';
import AppLayout from './layouts/app-layout';
import {
  AllowanceTypesCreate,
  AllowanceTypesEdit,
  AllowanceTypesList,
  AllowanceTypesShow,
  AnnouncementsCreate,
  AnnouncementsEdit,
  AnnouncementsList,
  AnnouncementsShow,
  ApplicantInterviewsCreate,
  ApplicantInterviewsEdit,
  ApplicantInterviewsList,
  ApplicantInterviewsShow,
  ApplicantsCreate,
  ApplicantsEdit,
  ApplicantsList,
  ApplicantsShow,
  AssetsCreate,
  AssetsEdit,
  AssetsList,
  AssetsShow,
  AttendanceCreate,
  AttendanceEdit,
  AttendanceList,
  AttendanceMonthly,
  AttendanceShow,
  AuthCreate,
  AuthEdit,
  AuthList,
  AuthShow,
  ChartOfAccountsCreate,
  ChartOfAccountsEdit,
  ChartOfAccountsList,
  ChartOfAccountsShow,
  ComplianceCreate,
  ComplianceEdit,
  ComplianceList,
  ComplianceShow,
  DashboardCreate,
  DashboardEdit,
  DashboardList,
  DashboardShow,
  DeductionTypesCreate,
  DeductionTypesEdit,
  DeductionTypesList,
  DeductionTypesShow,
  DepartmentsCreate,
  DepartmentsEdit,
  DepartmentsList,
  DepartmentsShow,
  DtrCreate,
  DtrEdit,
  DtrList,
  DtrShow,
  EmployeeDocumentsCreate,
  EmployeeDocumentsEdit,
  EmployeeDocumentsList,
  EmployeeDocumentsShow,
  EmployeeLeavesCreate,
  EmployeeLeavesEdit,
  EmployeeLeavesList,
  EmployeeLeavesShow,
  EmployeesCreate,
  EmployeesEdit,
  EmployeesList,
  EmployeesShow,
  EssAnnouncements,
  EssAttendance,
  EssCreate,
  EssDashboard,
  EssEdit,
  EssLeaveRequestsCreate,
  EssLeaveRequestsList,
  EssList,
  EssPayslipShow,
  EssPayslips,
  EssProfileEdit,
  EssProfileShow,
  EssShow,
  HolidaysCreate,
  HolidaysEdit,
  HolidaysList,
  HolidaysShow,
  JobPostingsCreate,
  JobPostingsEdit,
  JobPostingsList,
  JobPostingsShow,
  JournalEntriesCreate,
  JournalEntriesEdit,
  JournalEntriesList,
  JournalEntriesShow,
  LeaveBalancesCreate,
  LeaveBalancesEdit,
  LeaveBalancesList,
  LeaveBalancesShow,
  LeaveTypesCreate,
  LeaveTypesEdit,
  LeaveTypesList,
  LeaveTypesShow,
  OfferLettersCreate,
  OfferLettersEdit,
  OfferLettersList,
  OfferLettersShow,
  PagibigRangesCreate,
  PagibigRangesEdit,
  PagibigRangesList,
  PagibigRangesShow,
  PayrollCreate,
  PayrollEdit,
  PayrollList,
  PayrollPeriodsCreate,
  PayrollPeriodsEdit,
  PayrollPeriodsList,
  PayrollPeriodsShow,
  PayrollShow,
  PerformanceGoalsCreate,
  PerformanceGoalsEdit,
  PerformanceGoalsList,
  PerformanceGoalsShow,
  PerformanceReviewsCreate,
  PerformanceReviewsEdit,
  PerformanceReviewsList,
  PerformanceReviewsShow,
  PermissionsCreate,
  PermissionsEdit,
  PermissionsList,
  PermissionsShow,
  PhilhealthRangesCreate,
  PhilhealthRangesEdit,
  PhilhealthRangesList,
  PhilhealthRangesShow,
  PositionsCreate,
  PositionsEdit,
  PositionsList,
  PositionsShow,
  ProfileCreate,
  ProfileEdit,
  ProfileList,
  ProfileShow,
  ReportsCreate,
  ReportsEdit,
  ReportsList,
  ReportsShow,
  RolesCreate,
  RolesEdit,
  RolesList,
  RolesShow,
  ShiftsCreate,
  ShiftsEdit,
  ShiftsList,
  ShiftsShow,
  SssRangesCreate,
  SssRangesEdit,
  SssRangesList,
  SssRangesShow,
  TimeClockCreate,
  TimeClockEdit,
  TimeClockList,
  TimeClockShow,
  TrainingsCreate,
  TrainingsEdit,
  TrainingsList,
  TrainingsShow,
  UsersCreate,
  UsersEdit,
  UsersList,
  UsersShow
} from './pages/index.js';

const appContext = window.__HRIS_CONTEXT__ || {};

function AppShell() {
  const { currentPath } = useRoute();
  const csrfToken = appContext.csrfToken || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  const user = appContext.user || null;
  const unreadCount = Number(appContext.notificationUnreadCount || 0);
  const notifications = Array.isArray(appContext.recentNotifications) ? appContext.recentNotifications : [];
  const routes = appContext.routes || {};

  React.useEffect(() => {
    if (!user && currentPath !== '/auth') {
      window.location.href = '/auth';
    }
  }, [user, currentPath]);

  React.useEffect(() => {
    if (user && currentPath.startsWith('/auth')) {
      window.location.href = routes.dashboard || '/dashboard';
    }
  }, [user, currentPath, routes.dashboard]);

  if (!user) {
    return (
      <div className="min-vh-100 bg-light">
        <Route path="/auth" component={AuthList} />
        <Route path="/auth/create" component={AuthCreate} />
        <Route path="/auth/:id/edit" component={AuthEdit} />
        <Route path="/auth/:id" component={AuthShow} />
      </div>
    );
  }

  return (
    <AppLayout
      currentPath={currentPath}
      user={user}
      routes={routes}
      csrfToken={csrfToken}
      unreadCount={unreadCount}
      notifications={notifications}
    >
      <div className="max-w-7xl mx-auto">
          <Route path="/" component={DashboardList} />
      <Route path="/allowance-types" component={AllowanceTypesList} />
      <Route path="/allowance-types/create" component={AllowanceTypesCreate} />
      <Route path="/allowance-types/:id/edit" component={AllowanceTypesEdit} />
      <Route path="/allowance-types/:id" component={AllowanceTypesShow} />

      <Route path="/announcements" component={AnnouncementsList} />
      <Route path="/announcements/create" component={AnnouncementsCreate} />
      <Route path="/announcements/:id/edit" component={AnnouncementsEdit} />
      <Route path="/announcements/:id" component={AnnouncementsShow} />

      <Route path="/applicant-interviews" component={ApplicantInterviewsList} />
      <Route path="/applicant-interviews/create" component={ApplicantInterviewsCreate} />
      <Route path="/applicant-interviews/:id/edit" component={ApplicantInterviewsEdit} />
      <Route path="/applicant-interviews/:id" component={ApplicantInterviewsShow} />

      <Route path="/applicants" component={ApplicantsList} />
      <Route path="/applicants/create" component={ApplicantsCreate} />
      <Route path="/applicants/:id/edit" component={ApplicantsEdit} />
      <Route path="/applicants/:id" component={ApplicantsShow} />

      <Route path="/assets" component={AssetsList} />
      <Route path="/assets/create" component={AssetsCreate} />
      <Route path="/assets/:id/edit" component={AssetsEdit} />
      <Route path="/assets/:id" component={AssetsShow} />

      <Route path="/attendance" component={AttendanceList} />
      <Route path="/attendance/create" component={AttendanceCreate} />
      <Route path="/attendance/:id/edit" component={AttendanceEdit} />
      <Route path="/attendance/monthly" component={AttendanceMonthly} />
      <Route path="/attendance/:id" component={AttendanceShow} />

      <Route path="/auth" component={AuthList} />
      <Route path="/auth/create" component={AuthCreate} />
      <Route path="/auth/:id/edit" component={AuthEdit} />
      <Route path="/auth/:id" component={AuthShow} />

      <Route path="/chart-of-accounts" component={ChartOfAccountsList} />
      <Route path="/chart-of-accounts/create" component={ChartOfAccountsCreate} />
      <Route path="/chart-of-accounts/:id/edit" component={ChartOfAccountsEdit} />
      <Route path="/chart-of-accounts/:id" component={ChartOfAccountsShow} />

      <Route path="/compliance" component={ComplianceList} />
      <Route path="/compliance/create" component={ComplianceCreate} />
      <Route path="/compliance/:id/edit" component={ComplianceEdit} />
      <Route path="/compliance/:id" component={ComplianceShow} />

      <Route path="/dashboard" component={DashboardList} />
      <Route path="/dashboard/create" component={DashboardCreate} />
      <Route path="/dashboard/:id/edit" component={DashboardEdit} />
      <Route path="/dashboard/:id" component={DashboardShow} />

      <Route path="/deduction-types" component={DeductionTypesList} />
      <Route path="/deduction-types/create" component={DeductionTypesCreate} />
      <Route path="/deduction-types/:id/edit" component={DeductionTypesEdit} />
      <Route path="/deduction-types/:id" component={DeductionTypesShow} />

      <Route path="/departments" component={DepartmentsList} />
      <Route path="/departments/create" component={DepartmentsCreate} />
      <Route path="/departments/:id/edit" component={DepartmentsEdit} />
      <Route path="/departments/:id" component={DepartmentsShow} />

      <Route path="/dtr" component={DtrList} />
      <Route path="/dtr/create" component={DtrCreate} />
      <Route path="/dtr/:id/edit" component={DtrEdit} />
      <Route path="/dtr/:id" component={DtrShow} />

      <Route path="/employee-documents" component={EmployeeDocumentsList} />
      <Route path="/employee-documents/create" component={EmployeeDocumentsCreate} />
      <Route path="/employee-documents/:id/edit" component={EmployeeDocumentsEdit} />
      <Route path="/employee-documents/:id" component={EmployeeDocumentsShow} />
      <Route path="/employees/:id/documents" component={EmployeeDocumentsList} />
      <Route path="/employees/:id/documents/create" component={EmployeeDocumentsCreate} />
      <Route path="/employees/:employeeId/documents/:id/edit" component={EmployeeDocumentsEdit} />

      <Route path="/employee-leaves" component={EmployeeLeavesList} />
      <Route path="/employee-leaves/create" component={EmployeeLeavesCreate} />
      <Route path="/employee-leaves/:id/edit" component={EmployeeLeavesEdit} />
      <Route path="/employee-leaves/:id" component={EmployeeLeavesShow} />

      <Route path="/employees" component={EmployeesList} />
      <Route path="/employees/create" component={EmployeesCreate} />
      <Route path="/employees/:id/edit" component={EmployeesEdit} />
      <Route path="/employees/:id" component={EmployeesShow} />

      <Route path="/ess" component={EssList} />
      <Route path="/ess/dashboard" component={EssDashboard} />
      <Route path="/ess/announcements" component={EssAnnouncements} />
      <Route path="/ess/attendance" component={EssAttendance} />
      <Route path="/ess/payslips" component={EssPayslips} />
      <Route path="/ess/payslips/:id" component={EssPayslipShow} />
      <Route path="/ess/leave-requests" component={EssLeaveRequestsList} />
      <Route path="/ess/leave-requests/create" component={EssLeaveRequestsCreate} />
      <Route path="/ess/profile" component={EssProfileShow} />
      <Route path="/ess/profile/edit" component={EssProfileEdit} />
      <Route path="/ess/create" component={EssCreate} />
      <Route path="/ess/:id/edit" component={EssEdit} />
      <Route path="/ess/:id" component={EssShow} />

      <Route path="/holidays" component={HolidaysList} />
      <Route path="/holidays/create" component={HolidaysCreate} />
      <Route path="/holidays/:id/edit" component={HolidaysEdit} />
      <Route path="/holidays/:id" component={HolidaysShow} />

      <Route path="/job-postings" component={JobPostingsList} />
      <Route path="/job-postings/create" component={JobPostingsCreate} />
      <Route path="/job-postings/:id/edit" component={JobPostingsEdit} />
      <Route path="/job-postings/:id" component={JobPostingsShow} />

      <Route path="/journal-entries" component={JournalEntriesList} />
      <Route path="/journal-entries/create" component={JournalEntriesCreate} />
      <Route path="/journal-entries/:id/edit" component={JournalEntriesEdit} />
      <Route path="/journal-entries/:id" component={JournalEntriesShow} />

      <Route path="/leave-balances" component={LeaveBalancesList} />
      <Route path="/leave-balances/create" component={LeaveBalancesCreate} />
      <Route path="/leave-balances/:id/edit" component={LeaveBalancesEdit} />
      <Route path="/leave-balances/:id" component={LeaveBalancesShow} />

      <Route path="/leave-types" component={LeaveTypesList} />
      <Route path="/leave-types/create" component={LeaveTypesCreate} />
      <Route path="/leave-types/:id/edit" component={LeaveTypesEdit} />
      <Route path="/leave-types/:id" component={LeaveTypesShow} />

      <Route path="/offer-letters" component={OfferLettersList} />
      <Route path="/offer-letters/create" component={OfferLettersCreate} />
      <Route path="/offer-letters/:id/edit" component={OfferLettersEdit} />
      <Route path="/offer-letters/:id" component={OfferLettersShow} />

      <Route path="/pagibig-ranges" component={PagibigRangesList} />
      <Route path="/pagibig-ranges/create" component={PagibigRangesCreate} />
      <Route path="/pagibig-ranges/:id/edit" component={PagibigRangesEdit} />
      <Route path="/pagibig-ranges/:id" component={PagibigRangesShow} />

      <Route path="/payroll" component={PayrollList} />
      <Route path="/payroll/create" component={PayrollCreate} />
      <Route path="/payroll/:id/edit" component={PayrollEdit} />
      <Route path="/payroll/:id" component={PayrollShow} />

      <Route path="/payroll-periods" component={PayrollPeriodsList} />
      <Route path="/payroll-periods/create" component={PayrollPeriodsCreate} />
      <Route path="/payroll-periods/:id/edit" component={PayrollPeriodsEdit} />
      <Route path="/payroll-periods/:id" component={PayrollPeriodsShow} />

      <Route path="/performance-goals" component={PerformanceGoalsList} />
      <Route path="/performance-goals/create" component={PerformanceGoalsCreate} />
      <Route path="/performance-goals/:id/edit" component={PerformanceGoalsEdit} />
      <Route path="/performance-goals/:id" component={PerformanceGoalsShow} />

      <Route path="/performance-reviews" component={PerformanceReviewsList} />
      <Route path="/performance-reviews/create" component={PerformanceReviewsCreate} />
      <Route path="/performance-reviews/:id/edit" component={PerformanceReviewsEdit} />
      <Route path="/performance-reviews/:id" component={PerformanceReviewsShow} />

      <Route path="/permissions" component={PermissionsList} />
      <Route path="/permissions/create" component={PermissionsCreate} />
      <Route path="/permissions/:id/edit" component={PermissionsEdit} />
      <Route path="/permissions/:id" component={PermissionsShow} />

      <Route path="/philhealth-ranges" component={PhilhealthRangesList} />
      <Route path="/philhealth-ranges/create" component={PhilhealthRangesCreate} />
      <Route path="/philhealth-ranges/:id/edit" component={PhilhealthRangesEdit} />
      <Route path="/philhealth-ranges/:id" component={PhilhealthRangesShow} />

      <Route path="/positions" component={PositionsList} />
      <Route path="/positions/create" component={PositionsCreate} />
      <Route path="/positions/:id/edit" component={PositionsEdit} />
      <Route path="/positions/:id" component={PositionsShow} />

      <Route path="/profile" component={ProfileList} />
      <Route path="/profile/edit" component={ProfileEdit} />
      <Route path="/profile/change-password" component={ProfileCreate} />
      <Route path="/profile/create" component={ProfileCreate} />
      <Route path="/profile/:id/edit" component={ProfileEdit} />
      <Route path="/profile/:id" component={ProfileShow} />

      <Route path="/reports" component={ReportsList} />
      <Route path="/reports/create" component={ReportsCreate} />
      <Route path="/reports/:reportKey/edit" component={ReportsEdit} />
      <Route path="/reports/:reportKey" component={ReportsShow} />

      <Route path="/roles" component={RolesList} />
      <Route path="/roles/create" component={RolesCreate} />
      <Route path="/roles/:id/edit" component={RolesEdit} />
      <Route path="/roles/:id" component={RolesShow} />

      <Route path="/shifts" component={ShiftsList} />
      <Route path="/shifts/create" component={ShiftsCreate} />
      <Route path="/shifts/:id/edit" component={ShiftsEdit} />
      <Route path="/shifts/:id" component={ShiftsShow} />

      <Route path="/sss-ranges" component={SssRangesList} />
      <Route path="/sss-ranges/create" component={SssRangesCreate} />
      <Route path="/sss-ranges/:id/edit" component={SssRangesEdit} />
      <Route path="/sss-ranges/:id" component={SssRangesShow} />

      <Route path="/time-clock" component={TimeClockList} />
      <Route path="/time-clock/create" component={TimeClockCreate} />
      <Route path="/time-clock/:id/edit" component={TimeClockEdit} />
      <Route path="/time-clock/:id" component={TimeClockShow} />

      <Route path="/trainings" component={TrainingsList} />
      <Route path="/trainings/create" component={TrainingsCreate} />
      <Route path="/trainings/:id/edit" component={TrainingsEdit} />
      <Route path="/trainings/:id" component={TrainingsShow} />

      <Route path="/users" component={UsersList} />
      <Route path="/users/create" component={UsersCreate} />
      <Route path="/users/:id/edit" component={UsersEdit} />
      <Route path="/users/:id" component={UsersShow} />

      </div>
    </AppLayout>
  );
}

function App() {
  return (
    <RouteProvider>
      <AppShell />
    </RouteProvider>
  );
}

const container = document.getElementById('react-root');
if (container) {
  const root = createRoot(container);
  root.render(<App />);
}
