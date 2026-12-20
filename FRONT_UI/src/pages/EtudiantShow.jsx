import { Link, useParams } from 'react-router-dom';
import { useApi } from '../hooks';
import { Avatar, Decision, ErrorBox, FiliereBadge, Loading, Note, PageHeader } from '../components/ui';

export default function EtudiantShow() {
  const { id } = useParams();
  const [data, error] = useApi(`/releve/${id}`);

  if (error) return <ErrorBox error={error} />;
  if (!data) return <Loading />;

  const e = data.etudiant;

  return (
    <>
      <PageHeader title="Relevé de notes" subtitle={`${e.prenom} ${e.nom}`}>
        <button className="btn btn-outline-secondary" onClick={() => window.print()}><i className="bi bi-printer me-1" />Print</button>
        <Link to={`/etudiants/${id}/edit`} className="btn btn-primary"><i className="bi bi-pencil me-1" />Edit</Link>
      </PageHeader>

      <div className="row g-3">
        <div className="col-lg-4">
          <div className="card"><div className="card-body text-center">
            <Avatar etudiant={e} large />
            <h2 className="h5 mt-3 mb-0">{e.prenom} {e.nom}</h2>
            <code>{e.cne}</code>
            <ul className="list-unstyled text-start small mt-3 mb-0 d-grid gap-2">
              <li><i className="bi bi-envelope me-2 text-secondary" />{e.email}</li>
              <li><i className="bi bi-geo-alt me-2 text-secondary" />{e.ville || '—'}</li>
              <li><i className="bi bi-calendar me-2 text-secondary" />{e.datenaissance}</li>
              <li><i className="bi bi-file-earmark-pdf me-2 text-secondary" />{e.cv_url ? <a href={e.cv_url} target="_blank" rel="noreferrer">Open the CV</a> : 'No CV'}</li>
            </ul>
          </div></div>
        </div>
        <div className="col-lg-8 d-grid gap-3 align-content-start">
          {data.releve.length === 0 && <div className="card"><div className="card-body text-secondary">Not enrolled in any filiere yet.</div></div>}
          {data.releve.map((r) => (
            <div className="card" key={r.filiere.id}>
              <div className="card-header d-flex justify-content-between align-items-center">
                <span><FiliereBadge filiere={r.filiere} /> <span className="ms-1">{r.filiere.libelle}</span></span>
                <small className="text-secondary">Inscrit le {r.dateinscription}</small>
              </div>
              <table className="table align-middle mb-0">
                <thead><tr><th>Module</th><th>Coef</th><th className="text-end">Note</th></tr></thead>
                <tbody>
                  {r.efms.map((n) => (
                    <tr key={n.id}><td><code className="me-2">{n.module.codemodule}</code>{n.module.libellemodule}</td><td>× {n.module.coef}</td><td className="text-end"><Note note={n.note} /></td></tr>
                  ))}
                  {r.efms.length === 0 && <tr><td colSpan={3} className="text-secondary">No notes yet.</td></tr>}
                </tbody>
                <tfoot><tr><th colSpan={2}>Moyenne · <Decision decision={r.decision} /></th><th className="text-end"><Note note={r.moyenne} /></th></tr></tfoot>
              </table>
            </div>
          ))}
        </div>
      </div>
    </>
  );
}
