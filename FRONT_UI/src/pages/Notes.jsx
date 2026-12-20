import { useState } from 'react';
import { Link } from 'react-router-dom';
import { confirmDelete, useApi } from '../hooks';
import { Avatar, Empty, ErrorBox, FiliereBadge, Loading, Note, PageHeader, RowActions } from '../components/ui';

export default function Notes() {
  const [filiere, setFiliere] = useState('');
  const [data, error, reload] = useApi(`/efm${filiere ? `?filiere_id=${filiere}` : ''}`);
  const [filieres] = useApi('/filiere');

  return (
    <>
      <PageHeader title="Notes EFM" subtitle="Final exam notes, out of 20.">
        <Link to="/notes/new" className="btn btn-primary"><i className="bi bi-plus-lg me-1" />Add Note</Link>
      </PageHeader>
      <ErrorBox error={error} />
      <div className="card">
        <div className="card-header">
          <select className="form-select" style={{ maxWidth: 220 }} value={filiere} onChange={(e) => setFiliere(e.target.value)}>
            <option value="">All filieres</option>
            {filieres?.map((f) => <option key={f.id} value={f.id}>{f.codefiliere}</option>)}
          </select>
        </div>
        <div className="table-responsive">
          <table className="table table-hover align-middle mb-0">
            <thead><tr><th>Etudiant</th><th>Module</th><th>Filiere</th><th>Note</th><th className="text-end">Actions</th></tr></thead>
            <tbody>
              {!data && !error && <tr><td colSpan={5}><Loading /></td></tr>}
              {data?.length === 0 && <Empty cols={5}>No notes yet.</Empty>}
              {data?.map((n) => (
                <tr key={n.id}>
                  <td><Link to={`/etudiants/${n.etudiant.id}`} className="d-flex align-items-center gap-2 text-decoration-none text-body"><Avatar etudiant={n.etudiant} /><span className="fw-medium">{n.etudiant.prenom} {n.etudiant.nom}</span></Link></td>
                  <td><code className="me-2">{n.module.codemodule}</code>{n.module.libellemodule}</td>
                  <td><FiliereBadge filiere={n.module.filiere} /></td>
                  <td><Note note={n.note} /></td>
                  <td><RowActions edit={`/notes/${n.id}/edit`} onDelete={() => confirmDelete(`/efm/${n.id}`, 'this note', reload)} /></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </>
  );
}
