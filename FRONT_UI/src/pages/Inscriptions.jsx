import { useState } from 'react';
import { Link } from 'react-router-dom';
import { confirmDelete, useApi } from '../hooks';
import { Avatar, Empty, ErrorBox, FiliereBadge, Loading, PageHeader, RowActions } from '../components/ui';

export default function Inscriptions() {
  const [filiere, setFiliere] = useState('');
  const [data, error, reload] = useApi(`/inscription${filiere ? `?filiere_id=${filiere}` : ''}`);
  const [filieres] = useApi('/filiere');

  return (
    <>
      <PageHeader title="Inscriptions" subtitle="Who is enrolled in which filiere.">
        <Link to="/inscriptions/new" className="btn btn-primary"><i className="bi bi-plus-lg me-1" />Enroll a Student</Link>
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
            <thead><tr><th>Etudiant</th><th>Filiere</th><th>Date</th><th className="text-end">Actions</th></tr></thead>
            <tbody>
              {!data && !error && <tr><td colSpan={4}><Loading /></td></tr>}
              {data?.length === 0 && <Empty cols={4}>No inscriptions yet.</Empty>}
              {data?.map((i) => (
                <tr key={i.id}>
                  <td><Link to={`/etudiants/${i.etudiant.id}`} className="d-flex align-items-center gap-2 text-decoration-none text-body"><Avatar etudiant={i.etudiant} /><span className="fw-medium">{i.etudiant.prenom} {i.etudiant.nom}</span></Link></td>
                  <td><FiliereBadge filiere={i.filiere} /> <span className="ms-1 text-secondary">{i.filiere.libelle}</span></td>
                  <td>{i.dateinscription}</td>
                  <td><RowActions edit={`/inscriptions/${i.id}/edit`} onDelete={() => confirmDelete(`/inscription/${i.id}`, 'this inscription', reload)} /></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </>
  );
}
