import { createContext, useContext, useEffect, useState } from 'react';
import { api, token } from './api';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null);
  const [ready, setReady] = useState(!token.get());

  useEffect(() => {
    if (!token.get()) return;
    api('/profile')
      .then((d) => setUser(d.profile))
      .catch(() => token.clear())
      .finally(() => setReady(true));
  }, []);

  const login = async (email, password) => {
    const d = await api('/login', { method: 'POST', body: { email, password } });
    token.set(d.success.token);
    const p = await api('/profile');
    setUser(p.profile);
  };

  const logout = async () => {
    await api('/logout', { method: 'POST' }).catch(() => {});
    token.clear();
    setUser(null);
  };

  return <AuthContext.Provider value={{ user, ready, login, logout }}>{children}</AuthContext.Provider>;
}

export const useAuth = () => useContext(AuthContext);
