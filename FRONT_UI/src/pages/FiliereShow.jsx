import { Link, useParams } from 'react-router-dom';
import { useApi } from '../hooks';
import { Decision, ErrorBox, Loading, Note, PageHeader } from '../components/ui';

export default function FiliereShow() {
  const { code } = useParams();
  const [pv, error] = useApi(`/pv/${code}`);

  if (error) return <ErrorBox error={error} />;
  if (!pv) return <Loading />;

  const { filiere, modules, etudiants, resume } = pv;
  const tiles = [
    ['Inscrits', `${resume.inscrits} / ${filiere.effectif}`],
    ['Moyenne', resume.moyenne ?? '—'],
    ['Max / Min', `${resume.max ?? '—'} / ${resume.min ?? '—'}`],
    ['Admis', resume.admis],
  ];

  return (
    <>
      <PageHeader title={`PV · ${filiere.codefiliere}`} subtitle={filiere.libelle}>
        <button className="btn btn-outline-secondary" onClick={() => window.print()}><i className="bi bi-printer me-1" />Print</button>
        <Link to={`/filieres/${code}/edit`} className="btn btn-primary"><i className="bi bi-pencil me-1" />Edit</Link>
      </PageHeader>

      <div className="row g-3 mb-4">
        {tiles.map(([label, value]) => (
          <div className="col-6 col-lg-3" key={label}>
            <div className="card h-100"><div className="card-body"><div className="text-secondary small">{label}</div><div className="h4 fw-bold mb-0">{value}</div></div></div>
          </div>
        ))}
      </div>

      <div className="card">
        <div className="card-header">Procès-verbal des notes</div>
        <div className="table-responsive">
          <table className="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th>Rang</th><th>Etudiant</th>
                {modules.map((m) => <th key={m.id} className="text-center" title={m.libellemodule}>{m.codemodule}<div className="fw-normal text-lowercase">× {m.coef}</div></th>)}
                <th className="text-center">Moyenne</th><th>Décision</th>
              </tr>
            </thead>
            <tbody>
              {etudiants.length === 0 && <tr><td colSpan={modules.length + 4} className="text-center text-secondary py-5">No students enrolled.</td></tr>}
              {etudiants.map((row) => (
                <tr key={row.etudiant.id}>
                  <td className="fw-semibold">{row.rang ?? '—'}</td>
                  <td><Link to={`/etudiants/${row.etudiant.id}`} className="fw-medium text-decoration-none">{row.etudiant.prenom} {row.etudiant.nom}</Link><div><code className="small">{row.etudiant.cne}</code></div></td>
                  {modules.map((m) => <td key={m.id} className="text-center"><Note note={row.notes[m.codemodule]} /></td>)}
                  <td className="text-center"><Note note={row.moyenne} /></td>
                  <td><Decision decision={row.decision} /></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </>
  );
}
