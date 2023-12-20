import { useState } from 'react';
import { NavLink, Outlet } from 'react-router-dom';
import { useAuth } from '../auth';

const links = [
  ['/', 'Dashboard', 'bi-grid-1x2'],
  ['/etudiants', 'Etudiants', 'bi-people'],
  ['/filieres', 'Filieres', 'bi-mortarboard'],
  ['/inscriptions', 'Inscriptions', 'bi-journal-check'],
  ['/modules', 'Modules', 'bi-book'],
  ['/notes', 'Notes EFM', 'bi-clipboard-data'],
];

export default function Layout() {
  const { user, logout } = useAuth();
  const [open, setOpen] = useState(false);

  return (
    <>
      <aside className={`sidebar d-flex flex-column p-3${open ? ' show' : ''}`}>
        <NavLink to="/" className="d-flex align-items-center gap-2 text-decoration-none mb-4 px-2 pt-1">
          <span className="brand-icon"><i className="bi bi-mortarboard-fill" /></span>
          <span className="lh-sm"><span className="d-block text-white fw-semibold">Gestion des Etudiants</span><small className="text-secondary">Front end · API</small></span>
        </NavLink>
        <nav className="nav flex-column gap-1">
          {links.map(([to, label, icon]) => (
            <NavLink key={to} to={to} end={to === '/'} className="nav-link" onClick={() => setOpen(false)}>
              <i className={`bi ${icon}`} />{label}
            </NavLink>
          ))}
        </nav>
        <div className="mt-auto border-top border-secondary border-opacity-25 pt-3 d-flex align-items-center gap-2 px-2">
          <span className="avatar" style={{ background: 'rgba(255,255,255,.1)', color: '#fff' }}>{user?.name?.[0]?.toUpperCase()}</span>
          <div className="flex-grow-1 small text-truncate">
            <div className="text-white">{user?.name}</div>
            <div className="text-secondary text-truncate">{user?.email}</div>
          </div>
          <button className="btn btn-sm btn-link text-secondary" title="Log out" onClick={logout}><i className="bi bi-box-arrow-right fs-5" /></button>
        </div>
      </aside>

      <div className="content">
        <nav className="navbar bg-white border-bottom d-lg-none no-print">
          <div className="container-fluid">
            <button className="btn btn-outline-secondary btn-sm" onClick={() => setOpen(!open)}><i className="bi bi-list" /></button>
            <span className="fw-semibold">Gestion des Etudiants</span>
          </div>
        </nav>
        <main className="container-fluid px-4 py-4" style={{ maxWidth: 1280 }}>
          <Outlet />
        </main>
      </div>
    </>
  );
}
