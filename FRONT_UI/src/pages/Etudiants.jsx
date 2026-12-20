import { useState } from 'react';
import { Link } from 'react-router-dom';
import { confirmDelete, useApi } from '../hooks';
import { Avatar, Empty, ErrorBox, FiliereBadge, Loading, PageHeader, RowActions } from '../components/ui';

const PER_PAGE = 10;

export default function Etudiants() {
  const [search, setSearch] = useState('');
  const [filiere, setFiliere] = useState('');
  const [page, setPage] = useState(1);
  const query = new URLSearchParams({ per_page: PER_PAGE, page, ...(search && { search }), ...(filiere && { filiere_id: filiere }) });
  const [data, error, reload] = useApi(`/etudiant?${query}`);
  const [filieres] = useApi('/filiere');

  const filter = (setter) => (e) => { setter(e.target.value); setPage(1); };

  return (
    <>
      <PageHeader title="Etudiants" subtitle="All registered students.">
        <Link to="/etudiants/new" className="btn btn-primary"><i className="bi bi-plus-lg me-1" />Add Etudiant</Link>
      </PageHeader>
      <ErrorBox error={error} />
      <div className="card">
        <div className="card-header d-flex flex-wrap gap-2">
          <div className="input-group" style={{ maxWidth: 320 }}>
            <span className="input-group-text bg-white"><i className="bi bi-search" /></span>
            <input className="form-control" placeholder="Search name, CNE, email" value={search} onChange={filter(setSearch)} />
          </div>
          <select className="form-select" style={{ maxWidth: 200 }} value={filiere} onChange={filter(setFiliere)}>
            <option value="">All filieres</option>
            {filieres?.map((f) => <option key={f.id} value={f.id}>{f.codefiliere}</option>)}
          </select>
        </div>
        <div className="table-responsive">
          <table className="table table-hover align-middle mb-0">
            <thead><tr><th>Etudiant</th><th>CNE</th><th>Ville</th><th>Filieres</th><th className="text-end">Actions</th></tr></thead>
            <tbody>
              {!data && <tr><td colSpan={5}><Loading /></td></tr>}
              {data?.data.length === 0 && <Empty cols={5}>No students found.</Empty>}
              {data?.data.map((e) => (
                <tr key={e.id}>
                  <td>
                    <Link to={`/etudiants/${e.id}`} className="d-flex align-items-center gap-2 text-decoration-none text-body">
                      <Avatar etudiant={e} />
                      <span><span className="fw-medium d-block">{e.prenom} {e.nom}</span><small className="text-secondary">{e.email}</small></span>
                    </Link>
                  </td>
                  <td><code>{e.cne}</code></td>
                  <td>{e.ville || <span className="text-secondary">—</span>}</td>
                  <td><div className="d-flex gap-1 flex-wrap">{e.filieres?.map((f) => <FiliereBadge key={f.id} filiere={f} />)}</div></td>
                  <td><RowActions view={`/etudiants/${e.id}`} edit={`/etudiants/${e.id}/edit`} onDelete={() => confirmDelete(`/etudiant/${e.id}`, `${e.prenom} ${e.nom}`, reload)} /></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
        {data?.meta && data.meta.last_page > 1 && (
          <div className="card-footer bg-white d-flex justify-content-between align-items-center">
            <small className="text-secondary">{data.meta.from}–{data.meta.to} of {data.meta.total}</small>
            <div className="btn-group">
              <button className="btn btn-sm btn-outline-secondary" disabled={page <= 1} onClick={() => setPage(page - 1)}><i className="bi bi-chevron-left" /></button>
              <button className="btn btn-sm btn-outline-secondary" disabled={page >= data.meta.last_page} onClick={() => setPage(page + 1)}><i className="bi bi-chevron-right" /></button>
            </div>
          </div>
        )}
      </div>
    </>
  );
}
