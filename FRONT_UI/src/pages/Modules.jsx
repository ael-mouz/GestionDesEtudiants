import { useState } from 'react';
import { Link } from 'react-router-dom';
import { confirmDelete, useApi } from '../hooks';
import { Empty, ErrorBox, FiliereBadge, Loading, PageHeader, RowActions } from '../components/ui';

export default function Modules() {
  const [filiere, setFiliere] = useState('');
  const [data, error, reload] = useApi(`/module${filiere ? `?filiere_id=${filiere}` : ''}`);
  const [filieres] = useApi('/filiere');

  return (
    <>
      <PageHeader title="Modules" subtitle="Modules of each filiere and their coefficient.">
        <Link to="/modules/new" className="btn btn-primary"><i className="bi bi-plus-lg me-1" />Add Module</Link>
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
            <thead><tr><th>Code</th><th>Libellé</th><th>Filiere</th><th>Coef</th><th className="text-end">Actions</th></tr></thead>
            <tbody>
              {!data && !error && <tr><td colSpan={5}><Loading /></td></tr>}
              {data?.length === 0 && <Empty cols={5}>No modules yet.</Empty>}
              {data?.map((m) => (
                <tr key={m.id}>
                  <td><code>{m.codemodule}</code></td>
                  <td className="fw-medium">{m.libellemodule}</td>
                  <td><FiliereBadge filiere={m.filiere} /></td>
                  <td>× {m.coef}</td>
                  <td><RowActions edit={`/modules/${m.id}/edit`} onDelete={() => confirmDelete(`/module/${m.id}`, `${m.codemodule} and its notes`, reload)} /></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </>
  );
}
