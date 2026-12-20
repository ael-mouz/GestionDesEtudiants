import { Link } from 'react-router-dom';
import { useApi } from '../hooks';
import { ErrorBox, Loading, Note, PageHeader } from '../components/ui';

const stats = [
  ['etudiants', 'Etudiants', 'bi-people', 'primary', '/etudiants'],
  ['filieres', 'Filieres', 'bi-mortarboard', 'info', '/filieres'],
  ['modules', 'Modules', 'bi-book', 'warning', '/modules'],
  ['efms', 'Notes EFM', 'bi-clipboard-data', 'success', '/notes'],
];

export default function Dashboard() {
  const [data, error] = useApi('/dashboard');

  if (error) return <ErrorBox error={error} />;
  if (!data) return <Loading />;

  return (
    <>
      <PageHeader title="Dashboard" subtitle="Overview of students, filieres and results." />

      <div className="row g-3 mb-4">
        {stats.map(([key, label, icon, color, to]) => (
          <div className="col-sm-6 col-xl-3" key={key}>
            <Link to={to} className="card h-100 text-decoration-none">
              <div className="card-body d-flex align-items-center gap-3">
                <span className={`stat-icon bg-${color}-subtle text-${color}-emphasis`}><i className={`bi ${icon}`} /></span>
                <div><div className="text-secondary small">{label}</div><div className="h3 mb-0 fw-bold text-body">{data.totaux[key]}</div></div>
              </div>
            </Link>
          </div>
        ))}
      </div>

      <div className="row g-3 mb-4">
        <div className="col-md-6">
          <div className="card h-100"><div className="card-body">
            <div className="text-secondary small mb-1">Moyenne générale</div>
            <div className="display-6 fw-bold">{data.moyenne_generale ?? '—'}<span className="fs-5 text-secondary"> / 20</span></div>
          </div></div>
        </div>
        <div className="col-md-6">
          <div className="card h-100"><div className="card-body">
            <div className="text-secondary small mb-1">Taux de réussite</div>
            <div className="display-6 fw-bold">{data.taux_reussite ?? 0}%</div>
            <div className="progress mt-2" style={{ height: 8 }}><div className="progress-bar" style={{ width: `${data.taux_reussite ?? 0}%` }} /></div>
          </div></div>
        </div>
      </div>

      <div className="card">
        <div className="card-header">Filieres</div>
        <div className="table-responsive">
          <table className="table table-hover align-middle mb-0">
            <thead><tr><th>Filiere</th><th>Inscrits</th><th style={{ width: '30%' }}>Places</th><th>Moyenne</th><th /></tr></thead>
            <tbody>
              {data.filieres.map((f) => (
                <tr key={f.id}>
                  <td><div className="fw-medium">{f.libelle}</div><code className="small">{f.codefiliere}</code></td>
                  <td>{f.inscrits} / {f.effectif}</td>
                  <td><div className="progress" style={{ height: 8 }}><div className="progress-bar" style={{ width: `${Math.min(100, (f.inscrits / f.effectif) * 100)}%` }} /></div></td>
                  <td><Note note={f.moyenne} /></td>
                  <td className="text-end"><Link to={`/filieres/${f.codefiliere}`} className="btn btn-sm btn-light">PV <i className="bi bi-arrow-right" /></Link></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </>
  );
}
