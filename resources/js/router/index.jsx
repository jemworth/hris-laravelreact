import * as React from "react";

/**
 * Simple routing context for client-side navigation
 * Avoids react-router complexity; works with Laravel routes
 */

const RouteContext = React.createContext();

export function useRoute() {
  const context = React.useContext(RouteContext);
  if (!context) {
    throw new Error("useRoute must be used within RouteProvider");
  }
  return context;
}

export function RouteProvider({ children }) {
  const [currentPath, setCurrentPath] = React.useState(window.location.pathname);

  React.useEffect(() => {
    const handlePopState = () => {
      setCurrentPath(window.location.pathname);
    };

    window.addEventListener("popstate", handlePopState);
    return () => window.removeEventListener("popstate", handlePopState);
  }, []);

  const navigate = (path) => {
    window.history.pushState({}, "", path);
    setCurrentPath(path);
  };

  const value = {
    currentPath,
    navigate,
  };

  return (
    <RouteContext.Provider value={value}>{children}</RouteContext.Provider>
  );
}

export function Route({ path, component: Component }) {
  const { currentPath } = useRoute();

  const pattern = path
    .replace(/\//g, "\\/")
    .replace(/:(\w+)/g, (_, paramName) => {
      const isIdLike = /id$/i.test(paramName);
      return isIdLike ? `(?<${paramName}>[0-9]+)` : `(?<${paramName}>[^/]+)`;
    });

  const pathRegex = new RegExp(`^${pattern}\\/?$`);
  const match = currentPath.match(pathRegex);

  if (match) {
    const params = match.groups || {};
    return <Component params={params} />;
  }

  return null;
}

export function Link({ to, href, children, className, ...props }) {
  const { navigate } = useRoute();
  const target = to || href || "#";

  const handleClick = (e) => {
    e.preventDefault();
    navigate(target);
  };

  return (
    <a href={target} onClick={handleClick} className={className} {...props}>
      {children}
    </a>
  );
}
