import { useCallback, useEffect, useState } from 'react';
import { api } from './api';

/** Load a GET endpoint; returns [data, error, reload]. */
export function useApi(path) {
  const [state, setState] = useState({ data: null, error: null });

  const load = useCallback(() => {
    if (!path) return;
    api(path)
      .then((data) => setState({ data, error: null }))
      .catch((error) => setState({ data: null, error }));
  }, [path]);

  useEffect(load, [load]);

  return [state.data, state.error, load];
}

/** Submit helper: returns { saving, error, submit(fn) }. */
export function useSubmit() {
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState(null);

  const submit = async (fn) => {
    setSaving(true);
    setError(null);
    try {
      await fn();
    } catch (e) {
      setError(e);
    } finally {
      setSaving(false);
    }
  };

  return { saving, error, errors: error?.errors, submit };
}

/** Ask, then DELETE and reload the list. */
export async function confirmDelete(path, label, reload) {
  if (!window.confirm(`Delete ${label}?`)) return;
  try {
    await api(path, { method: 'DELETE' });
    reload();
  } catch (e) {
    window.alert(e.message);
  }
}
