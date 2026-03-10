import React from 'react';
import { useMainMenu } from './menu';
import AppHeader from './app-header';
import AppSidebar, { useSidebar } from './app-sidebar';

export default function AppLayout({
  currentPath,
  user,
  routes,
  csrfToken,
  unreadCount,
  notifications,
  children,
}) {
  const { mobileSidebarOpen, setMobileSidebarOpen } = useSidebar();

  const {
    isActive,
    getActiveLabel,
  } = useMainMenu();

  React.useEffect(() => {
    setMobileSidebarOpen(false);
  }, [currentPath, setMobileSidebarOpen]);

  const activeLabel = getActiveLabel(currentPath);

  return (
    <>
      <div className="d-flex">
        <AppSidebar
          mobileSidebarOpen={mobileSidebarOpen}
          currentPath={currentPath}
          isActive={isActive}
          onCloseSidebar={() => setMobileSidebarOpen(false)}
        />

        <div id="mainContent" className="flex-grow-1">
          <AppHeader
            activeLabel={activeLabel}
            routes={routes}
            unreadCount={unreadCount}
            notifications={notifications}
            csrfToken={csrfToken}
            user={user}
            onOpenSidebar={() => setMobileSidebarOpen(true)}
          />

          <main className="p-4 main-content">{children}</main>
        </div>
      </div>

      {mobileSidebarOpen ? (
        <div
          id="sidebarOverlay"
          className="position-fixed top-0 start-0 w-100 h-100 bg-dark opacity-50"
          onClick={() => setMobileSidebarOpen(false)}
        ></div>
      ) : null}
    </>
  );
}
