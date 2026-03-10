import React from 'react';

function isEmployeeAccount(user) {
  const role = String(user?.role || '').toLowerCase();
  if (role === 'employee') return true;

  if (Array.isArray(user?.roles)) {
    return user.roles.some((item) => String(item?.name || item).toLowerCase() === 'employee');
  }

  return false;
}

export default function AppHeader({
  activeLabel,
  routes,
  unreadCount,
  notifications,
  csrfToken,
  user,
  onOpenSidebar,
}) {
  const employeeAccount = isEmployeeAccount(user);

  return (
    <header className="bg-white shadow-sm sticky-top">
      <div className="d-flex justify-content-between align-items-center px-4 py-3 gap-2">
        <button className="btn btn-outline-secondary d-lg-none" type="button" onClick={onOpenSidebar}>
          <i className="bi bi-list"></i>
        </button>
        <h6 className="mb-0 flex-grow-1">{activeLabel}</h6>

        <a href={routes.timeClock || '/time-clock'} className="btn btn-outline-primary btn-sm me-2">
          <i className="bi bi-stopwatch me-1"></i>Time Clock
        </a>

        <div className="dropdown me-2">
          <button className="btn btn-link text-dark text-decoration-none dropdown-toggle position-relative py-2" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <i className="bi bi-bell fs-5"></i>
            {unreadCount > 0 ? (
              <span className="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {unreadCount > 9 ? '9+' : unreadCount}
              </span>
            ) : null}
          </button>
          <ul className="dropdown-menu dropdown-menu-end shadow" aria-labelledby="notificationDropdown" style={{ minWidth: 320, maxHeight: 400, overflowY: 'auto' }}>
            <li className="dropdown-header d-flex justify-content-between align-items-center">
              <span>Notifications</span>
              {unreadCount > 0 && routes.markAllRead ? (
                <form action={routes.markAllRead} method="POST" className="d-inline">
                  <input type="hidden" name="_token" value={csrfToken} />
                  <button type="submit" className="btn btn-sm btn-link p-0">Mark all read</button>
                </form>
              ) : null}
            </li>
            <li><hr className="dropdown-divider" /></li>
            {notifications.length ? notifications.map((n) => (
              <li key={n.id}>
                <a className={`dropdown-item ${n.readAt ? '' : 'bg-light'}`} href={n.url || '#'} title={n.message || ''}>
                  <div className="small text-muted">{n.createdAtHuman || ''}</div>
                  <strong>{n.title}</strong>
                  {n.message ? <div className="small">{n.message}</div> : null}
                </a>
              </li>
            )) : (
              <li className="dropdown-item text-muted">No notifications</li>
            )}
          </ul>
        </div>

        <div className="dropdown">
          <button className="btn btn-link text-dark text-decoration-none dropdown-toggle d-flex align-items-center gap-2 py-2" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            {user.photoUrl ? (
              <img src={user.photoUrl} alt="" className="rounded-circle object-fit-cover" style={{ width: 32, height: 32 }} />
            ) : (
              <span className="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white" style={{ width: 32, height: 32, fontSize: '0.9rem' }}>
                <i className="bi bi-person"></i>
              </span>
            )}
            <span className="d-none d-md-inline">{user.fullName || 'User'}</span>
            <span className="badge bg-secondary">{user.role || 'User'}</span>
          </button>
          <ul className="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
            {employeeAccount ? <li><a className="dropdown-item" href="/ess"><i className="bi bi-grid me-2"></i>ESS</a></li> : null}
            {employeeAccount ? <li><hr className="dropdown-divider" /></li> : null}
            <li><a className="dropdown-item" href={routes.profileShow || '/profile'}><i className="bi bi-person me-2"></i>My Profile</a></li>
            <li><a className="dropdown-item" href={routes.profileEdit || '/profile/edit'}><i className="bi bi-pencil me-2"></i>Edit Profile</a></li>
            <li><a className="dropdown-item" href={routes.profileChangePassword || '/profile/change-password'}><i className="bi bi-key me-2"></i>Change Password</a></li>
            <li><hr className="dropdown-divider" /></li>
            <li>
              <form action={routes.logout || '/logout'} method="POST">
                <input type="hidden" name="_token" value={csrfToken} />
                <button type="submit" className="dropdown-item text-danger"><i className="bi bi-box-arrow-right me-2"></i>Logout</button>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </header>
  );
}
