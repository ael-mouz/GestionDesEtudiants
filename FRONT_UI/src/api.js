// Small client for V1_API. The token is kept in localStorage.
export const API_URL = (import.meta.env.VITE_API_URL || 'http://localhost:8000/api').replace(/\/$/, '');

const TOKEN_KEY = 'ge_token';

export const token = {
  get: () => localStorage.getItem(TOKEN_KEY),
  set: (value) => localStorage.setItem(TOKEN_KEY, value),
  clear: () => localStorage.removeItem(TOKEN_KEY),
};

export class ApiError extends Error {
  constructor(status, body) {
    super(body?.message || body?.error || `Request failed (${status})`);
    this.status = status;
    this.errors = body?.errors || (typeof body?.error === 'object' ? body.error : {});
  }
}

export async function api(path, { method = 'GET', body, form } = {}) {
  const headers = { Accept: 'application/json' };
  const t = token.get();
  if (t) headers.Authorization = `Bearer ${t}`;

  let payload;
  if (form) {
    // Files need multipart; PHP only parses it on POST, so updates are spoofed.
    payload = form;
    if (method !== 'POST') {
      form.append('_method', method);
      method = 'POST';
    }
  } else if (body) {
    headers['Content-Type'] = 'application/json';
    payload = JSON.stringify(body);
  }

  const res = await fetch(`${API_URL}${path}`, { method, headers, body: payload });
  const data = res.status === 204 ? null : await res.json().catch(() => null);

  if (res.status === 401 && t) {
    token.clear();
    window.location.assign('/login');
  }
  if (!res.ok) throw new ApiError(res.status, data);

  return data;
}
