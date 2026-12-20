import { Link } from 'react-router-dom';

export function PageHeader({ title, subtitle, children }) {
  return (
    <div className="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
      <div>
        <h1 className="h3 page-title mb-1">{title}</h1>
        {subtitle && <p className="text-secondary mb-0">{subtitle}</p>}
      </div>
      {children && <div className="d-flex gap-2 no-print">{children}</div>}
    </div>
  );
}

export function Note({ note }) {
  if (note === null || note === undefined) return <span className="text-secondary">—</span>;
  const color = note >= 10 ? 'success' : 'danger';
  return <span className={`badge note bg-${color}-subtle text-${color}-emphasis fs-6 fw-semibold`}>{Number(note).toFixed(2)}</span>;
}

export function Decision({ decision }) {
  if (!decision) return <span className="text-secondary">—</span>;
  const ok = decision === 'Admis';
  return (
    <span className={`badge rounded-pill bg-${ok ? 'success' : 'danger'}`}>
      <i className={`bi ${ok ? 'bi-check2' : 'bi-x'} me-1`} />{decision}
    </span>
  );
}

export function Avatar({ etudiant, large }) {
  const cls = `avatar${large ? ' avatar-lg' : ''}`;
  if (etudiant?.photo_url) return <img src={etudiant.photo_url} alt="" className={cls} />;
  const initials = `${etudiant?.prenom?.[0] ?? ''}${etudiant?.nom?.[0] ?? ''}`.toUpperCase();
  return <span className={cls}>{initials}</span>;
}

export function FiliereBadge({ filiere }) {
  if (!filiere) return null;
  return (
    <Link to={`/filieres/${filiere.codefiliere}`} className="badge bg-primary-subtle text-primary-emphasis text-decoration-none">
      {filiere.codefiliere}
    </Link>
  );
}

export function Loading() {
  return <div className="text-center text-secondary py-5"><div className="spinner-border spinner-border-sm me-2" />Loading…</div>;
}

export function ErrorBox({ error }) {
  if (!error) return null;
  return <div className="alert alert-danger"><i className="bi bi-exclamation-triangle me-2" />{error.message}</div>;
}

export function Empty({ cols, children }) {
  return <tr><td colSpan={cols} className="text-center text-secondary py-5">{children}</td></tr>;
}

export function RowActions({ view, edit, onDelete }) {
  return (
    <div className="d-flex justify-content-end gap-1">
      {view && <Link to={view} className="btn btn-sm btn-light" title="View"><i className="bi bi-eye" /></Link>}
      {edit && <Link to={edit} className="btn btn-sm btn-light" title="Edit"><i className="bi bi-pencil" /></Link>}
      {onDelete && <button type="button" onClick={onDelete} className="btn btn-sm btn-light text-danger" title="Delete"><i className="bi bi-trash" /></button>}
    </div>
  );
}

/** Text, number, date, email, select or file input with its validation message. */
export function Field({ label, name, errors, type = 'text', options, col = 'col-md-6', ...props }) {
  const error = errors?.[name]?.[0];
  const cls = `${type === 'select' ? 'form-select' : 'form-control'}${error ? ' is-invalid' : ''}`;
  return (
    <div className={col}>
      <label htmlFor={name} className="form-label">{label}</label>
      {type === 'select' ? (
        <select id={name} name={name} className={cls} {...props}>
          <option value="">Select…</option>
          {options.map(([value, text]) => <option key={value} value={value}>{text}</option>)}
        </select>
      ) : (
        <input id={name} name={name} type={type} className={cls} {...props} />
      )}
      {error && <div className="invalid-feedback">{error}</div>}
    </div>
  );
}

export function FormCard({ onSubmit, cancel, saving, error, children, submitLabel = 'Save' }) {
  return (
    <form onSubmit={onSubmit} className="card" style={{ maxWidth: 760 }}>
      <div className="card-body row g-3">
        {error && !Object.keys(error.errors || {}).length && <div className="col-12"><div className="alert alert-danger mb-0">{error.message}</div></div>}
        {children}
      </div>
      <div className="card-footer bg-light d-flex justify-content-end gap-2">
        <Link to={cancel} className="btn btn-outline-secondary">Cancel</Link>
        <button type="submit" className="btn btn-primary" disabled={saving}>
          {saving && <span className="spinner-border spinner-border-sm me-2" />}{submitLabel}
        </button>
      </div>
    </form>
  );
}
