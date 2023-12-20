import { useState } from 'react';
import { useAuth } from '../auth';
import { useSubmit } from '../hooks';

export default function Login() {
  const { login } = useAuth();
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const { saving, error, submit } = useSubmit();

  const onSubmit = (e) => {
    e.preventDefault();
    submit(() => login(email, password));
  };

  return (
    <div className="login-bg d-flex align-items-center justify-content-center p-3">
      <div className="card shadow-sm" style={{ width: '100%', maxWidth: 420 }}>
        <div className="card-body p-4 p-md-5">
          <div className="d-flex align-items-center gap-2 mb-4">
            <span className="brand-icon"><i className="bi bi-mortarboard-fill" /></span>
            <div className="lh-sm"><div className="fw-semibold">Gestion des Etudiants</div><small className="text-secondary">Front end for the REST API</small></div>
          </div>
          <h1 className="h4 page-title mb-1">Sign in</h1>
          <p className="text-secondary mb-4">Use an account created by the administrator.</p>
          {error && <div className="alert alert-danger py-2">{error.status === 401 ? 'Wrong email or password.' : error.message}</div>}
          <form onSubmit={onSubmit} className="d-grid gap-3">
            <div>
              <label className="form-label" htmlFor="email">Email</label>
              <input id="email" type="email" className="form-control form-control-lg" value={email} onChange={(e) => setEmail(e.target.value)} required autoFocus />
            </div>
            <div>
              <label className="form-label" htmlFor="password">Password</label>
              <input id="password" type="password" className="form-control form-control-lg" value={password} onChange={(e) => setPassword(e.target.value)} required />
            </div>
            <button className="btn btn-primary btn-lg" disabled={saving}>
              {saving && <span className="spinner-border spinner-border-sm me-2" />}Sign in
            </button>
          </form>
        </div>
      </div>
    </div>
  );
}
