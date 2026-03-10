import React from 'react';
import { Link } from '../router';
import MainMenu from './menu';

export function useSidebar() {
  const [mobileSidebarOpen, setMobileSidebarOpen] = React.useState(false);

  return {
    mobileSidebarOpen,
    setMobileSidebarOpen,
  };
}

export default function AppSidebar({ mobileSidebarOpen, currentPath, isActive, onCloseSidebar }) {
  return (
    <aside id="sidebar" className={`sidebar position-fixed text-white shadow-lg ${mobileSidebarOpen ? 'show' : ''}`}>
      <div className="p-3 border-bottom border-white border-opacity-25">
        <div className="d-flex justify-content-between align-items-center gap-2">
          <Link href="/" className="d-flex align-items-center gap-2 text-decoration-none text-white">
            <img src="/images/logo.png" alt="HRIS" className="sidebar-logo" style={{ width: 28, height: 28 }} />
            <small className="text-white-50" style={{ lineHeight: 1.2 }}>Human Resource Information System</small>
          </Link>
          <button className="btn btn-sm btn-light d-lg-none" type="button" onClick={onCloseSidebar}>
            <i className="bi bi-x-lg"></i>
          </button>
        </div>
      </div>

      <div className="sidebar-nav-scroll">
        <MainMenu isActive={(href) => isActive(href, currentPath)} />
      </div>
    </aside>
  );
}
