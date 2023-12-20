import { Link } from 'react-router-dom';
import { confirmDelete, useApi } from '../hooks';
import { Empty, ErrorBox, Loading, PageHeader, RowActions } from '../components/ui';

export default function Filieres() {
  const [data, error, reload] = useApi('/filiere');

  return (
    <>
      <PageHeader title="Filieres" subtitle="Programs, their capacity and modules.">
        <Link to="/filieres/new" className="btn btn-primary"><i className="bi bi-plus-lg me-1" />Add Filiere</Link>
      </PageHeader>
      <ErrorBox error={error} />
      <div className="card">
        <div className="table-responsive">
          <table className="table table-hover align-middle mb-0">
            <thead><tr><th>Code</th><th>Libellé</th><th style={{ width: '28%' }}>Places</th><th>Modules</th><th className="text-end">Actions</th></tr></thead>
            <tbody>
              {!data && !error && <tr><td colSpan={5}><Loading /></td></tr>}
              {data?.length === 0 && <Empty cols={5}>No filieres yet.</Empty>}
              {data?.map((f) => (
                <tr key={f.id}>
                  <td><Link to={`/filieres/${f.codefiliere}`}><code>{f.codefiliere}</code></Link></td>
                  <td className="fw-medium">{f.libelle}</td>
                  <td>
                    <div className="d-flex align-items-center gap-2">
                      <div className="progress flex-grow-1" style={{ height: 8 }}><div className="progress-bar" style={{ width: `${Math.min(100, (f.inscriptions_count / f.effectif) * 100)}%` }} /></div>
                      <small className="text-secondary text-nowrap">{f.inscriptions_count} / {f.effectif}</small>
                    </div>
                  </td>
                  <td>{f.modules_count}</td>
                  <td><RowActions view={`/filieres/${f.codefiliere}`} edit={`/filieres/${f.codefiliere}/edit`} onDelete={() => confirmDelete(`/filiere/${f.codefiliere}`, `${f.codefiliere} with its modules, inscriptions and notes`, reload)} /></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </>
  );
}
